<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SpkBuyerController extends Controller
{
    // =====================================================
    // BOBOT KRITERIA SAW (Total harus = 1.0)
    // Ditentukan berdasarkan analisis preferensi pembeli
    // =====================================================
    private const WEIGHTS = [
        'serving_size'  => 0.35, // Porsi paling penting (35%)
        'taste_level'   => 0.30, // Intensitas rasa (30%)
        'sugar_level'   => 0.20, // Tingkat kesehatan gula (20%)
        'salt_level'    => 0.15, // Tingkat kesehatan garam (15%)
    ];

    // =====================================================
    // HALAMAN FORM REKOMENDASI
    // =====================================================
    public function index()
    {
        return view('spk.buyer.index');
    }

    // =====================================================
    // PROSES ALGORITMA SAW
    // =====================================================
    public function calculate(Request $request)
    {
        // 1. VALIDASI INPUT — whitelist nilai yang boleh masuk
        $validated = $request->validate([
            'portion' => ['required', 'in:1,3,5'],
            'taste'   => ['required', 'in:1,3,5'],
            'health'  => ['required', 'in:none,low_sugar,low_salt'],
        ]);

        // 2. KONVERSI INPUT USER ke nilai numerik SPK
        $userPortion = (int) $validated['portion']; // 1, 3, atau 5 orang
        $userTaste   = (int) $validated['taste'];   // 1=ringan, 3=sedang, 5=kuat

        // 3. AMBIL SEMUA PRODUK AKTIF dari DB (hanya kolom yang dibutuhkan)
        $products = Product::where('is_active', true)
            ->select('id', 'name', 'slug', 'image', 'price', 'rating_avg',
                     'serving_size', 'taste_level', 'sugar_level', 'salt_level', 'category_id')
            ->with('category:id,name')
            ->get();

        if ($products->isEmpty()) {
            return redirect()->route('spk_buyer.index')
                ->with('error', 'Belum ada produk tersedia untuk direkomendasikan.');
        }

        // 4. BANGUN MATRIKS KEPUTUSAN
        // Ubah nilai enum/kategori ke skala numerik 1–5
        $matrix = $this->buildDecisionMatrix($products, $userPortion, $userTaste, $validated['health']);

        // 5. NORMALISASI MATRIKS (metode SAW standar)
        $normalized = $this->normalizeMatrix($matrix);

        // 6. HITUNG SKOR AKHIR (nilai ternormalisasi × bobot)
        $scores = $this->calculateFinalScores($normalized);

        // 7. RANKING — urutkan dari skor tertinggi, ambil top 5
        arsort($scores);
        $topIds  = array_slice(array_keys($scores), 0, 5);

        // 8. SUSUN HASIL dengan data lengkap produk
        $results = [];
        foreach ($topIds as $rank => $productId) {
            $product = $products->firstWhere('id', $productId);
            $results[] = [
                'rank'         => $rank + 1,
                'product'      => $product,
                'score'        => round($scores[$productId], 4),
                'score_pct'    => round($scores[$productId] * 100, 1),
                'row_values'   => $matrix[$productId],      // Untuk tabel matriks
                'row_norm'     => $normalized[$productId],   // Untuk tabel normalisasi
            ];
        }

        // 9. Data pendukung untuk ditampilkan ke view
        $metadata = [
            'input'   => $validated,
            'weights' => self::WEIGHTS,
            'criteria'=> ['serving_size', 'taste_level', 'sugar_level', 'salt_level'],
            'total_products_evaluated' => $products->count(),
        ];

        return view('spk.buyer.result', compact('results', 'metadata'));
    }

    // =====================================================
    // STEP 4: Bangun Matriks Keputusan
    // Semua nilai dikonversi ke skala 1–5
    // =====================================================
    private function buildDecisionMatrix($products, int $userPortion, int $userTaste, string $health): array
    {
        $matrix = [];

        // Peta konversi enum level ke angka (benefit: makin tinggi makin baik)
        $levelMap = ['rendah' => 1, 'sedang' => 3, 'tinggi' => 5];

        foreach ($products as $product) {
            // Nilai SERVING SIZE: seberapa dekat porsi produk dengan keinginan user
            // Makin dekat selisihnya, makin tinggi skornya (benefit)
            $portionDiff  = abs($product->serving_size - $userPortion);
            $portionScore = max(1, 5 - $portionDiff); // 5 jika persis sama

            // Nilai TASTE LEVEL: seberapa dekat rasa produk dengan preferensi user
            $tasteDiff    = abs(($product->taste_level ?? 3) - $userTaste);
            $tasteScore   = max(1, 5 - $tasteDiff);

            // Nilai SUGAR LEVEL: preferensi kesehatan gula
            // Jika user pilih low_sugar → rendah=5, sedang=3, tinggi=1
            // Jika user tidak peduli (none) → semua dapat nilai sedang (3)
            if ($health === 'low_sugar') {
                // Cost criteria: semakin rendah gula, semakin baik
                $sugarScore = match($product->sugar_level) {
                    'rendah' => 5, 'sedang' => 3, 'tinggi' => 1, default => 3,
                };
            } else {
                $sugarScore = 3; // Netral
            }

            // Nilai SALT LEVEL: preferensi kesehatan garam
            if ($health === 'low_salt') {
                $saltScore = match($product->salt_level) {
                    'rendah' => 5, 'sedang' => 3, 'tinggi' => 1, default => 3,
                };
            } else {
                $saltScore = 3; // Netral
            }

            $matrix[$product->id] = [
                'serving_size' => $portionScore,
                'taste_level'  => $tasteScore,
                'sugar_level'  => $sugarScore,
                'salt_level'   => $saltScore,
            ];
        }

        return $matrix;
    }

    // =====================================================
    // STEP 5: Normalisasi Matriks (SAW)
    // r_ij = x_ij / max(x_ij) untuk kriteria BENEFIT
    // Semua kriteria kita perlakukan benefit (1–5, makin tinggi makin baik)
    // =====================================================
    private function normalizeMatrix(array $matrix): array
    {
        $criteria = array_keys(self::WEIGHTS);
        $maxValues = [];

        // Cari nilai maksimum per kriteria
        foreach ($criteria as $criterion) {
            $maxValues[$criterion] = max(array_column($matrix, $criterion));
        }

        // Normalisasi: r_ij = x_ij / max_j
        $normalized = [];
        foreach ($matrix as $productId => $values) {
            foreach ($criteria as $criterion) {
                $max = $maxValues[$criterion] ?: 1; // Hindari pembagian 0
                $normalized[$productId][$criterion] = round($values[$criterion] / $max, 4);
            }
        }

        return $normalized;
    }

    // =====================================================
    // STEP 6: Hitung Skor Akhir SAW
    // V_i = Σ (w_j × r_ij)
    // =====================================================
    private function calculateFinalScores(array $normalized): array
    {
        $scores = [];

        foreach ($normalized as $productId => $values) {
            $score = 0;
            foreach (self::WEIGHTS as $criterion => $weight) {
                $score += $weight * ($values[$criterion] ?? 0);
            }
            $scores[$productId] = round($score, 6);
        }

        return $scores;
    }
}
