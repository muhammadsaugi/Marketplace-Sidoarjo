<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class SpkSellerController extends Controller
{
    // =====================================================
    // MATRIKS PERBANDINGAN BERPASANGAN AHP
    // Skala Saaty: 1=sama, 3=sedikit lebih, 5=lebih, 7=sangat, 9=mutlak
    // Kriteria: [profit_margin, demand_score, production_ease, shelf_life]
    // =====================================================

    // AHP: Bobot berubah otomatis tergantung momen yang dipilih admin
    private const AHP_MATRICES = [

        // Hari Normal: margin & kemudahan produksi prioritas
        'normal' => [
            [1,   3,   2,   4  ],  // profit_margin vs semua
            [1/3, 1,   1/2, 2  ],  // demand_score
            [1/2, 2,   1,   3  ],  // production_ease
            [1/4, 1/2, 1/3, 1  ],  // shelf_life
        ],

        // Ramadhan: permintaan & shelf life sangat penting (parsel tahan lama)
        'ramadhan' => [
            [1,   2,   2,   1/2],
            [1/2, 1,   1,   1/3],
            [1/2, 1,   1,   1/3],
            [2,   3,   3,   1  ],
        ],

        // Liburan: shelf life & profit margin (oleh-oleh dibawa jauh)
        'holiday' => [
            [1,   2,   3,   2  ],
            [1/2, 1,   2,   1  ],
            [1/3, 1/2, 1,   1/2],
            [1/2, 1,   2,   1  ],
        ],
    ];

    // Nama label kriteria (untuk tampilan)
    private const CRITERIA_LABELS = [
        'profit_margin'   => 'Margin Keuntungan',
        'demand_score'    => 'Estimasi Permintaan',
        'production_ease' => 'Kemudahan Produksi',
        'shelf_life'      => 'Ketahanan Simpan',
    ];

    // =====================================================
    // FORM SPK PENJUAL
    // =====================================================
    public function index()
    {
        return view('admin.spk_seller.index');
    }

    // =====================================================
    // PROSES ALGORITMA AHP + SAW
    // =====================================================
    public function calculate(Request $request)
    {
        // 1. VALIDASI INPUT — whitelist ketat
        $validated = $request->validate([
            'season'          => ['required', 'in:normal,ramadhan,holiday'],
            'budget'          => ['required', 'in:high,medium,low'],
            'scarce_material' => ['required', 'in:none,ikan_bandeng,udang,tepung'],
        ]);

        // 2. TAHAP AHP: Hitung bobot kriteria dari matriks perbandingan
        $ahpMatrix  = self::AHP_MATRICES[$validated['season']];
        $ahpWeights = $this->calculateAhpWeights($ahpMatrix);
        $cr         = $this->calculateConsistencyRatio($ahpMatrix, $ahpWeights);

        // 3. Ambil produk aktif dari DB
        $products = Product::where('is_active', true)
            ->select('id', 'name', 'image', 'price', 'stock', 'profit_margin',
                     'production_difficulty', 'shelf_life_days', 'is_stock_surplus',
                     'is_material_expensive', 'contains_seafood', 'contains_fish',
                     'rating_count', 'rating_avg', 'category_id')
            ->with('category:id,name')
            ->get();

        if ($products->isEmpty()) {
            return redirect()->route('admin.spk.index')
                ->with('error', 'Belum ada produk aktif untuk dianalisis.');
        }

        // 4. BANGUN MATRIKS KEPUTUSAN SAW untuk setiap produk
        $matrix = $this->buildSellerMatrix($products, $validated);

        // 5. NORMALISASI MATRIKS SAW
        $normalized = $this->normalizeMatrix($matrix);

        // 6. HITUNG SKOR AKHIR dengan bobot dari AHP
        $scores = $this->calculateScores($normalized, $ahpWeights);

        // 7. RANKING — urutkan dari skor tertinggi
        arsort($scores);

        // 8. Susun hasil dengan label rekomendasi
        $rankings = [];
        $rank = 1;
        foreach ($scores as $productId => $score) {
            $product    = $products->firstWhere('id', $productId);
            $label      = $this->getProductionLabel($rank, count($products));
            $rankings[] = [
                'rank'       => $rank,
                'product'    => $product,
                'score'      => round($score, 4),
                'score_pct'  => round($score * 100, 1),
                'label'      => $label,
                'row_values' => $matrix[$productId],
                'row_norm'   => $normalized[$productId],
            ];
            $rank++;
        }

        // 9. Metadata untuk transparansi di view
        $metadata = [
            'season'          => $validated['season'],
            'budget'          => $validated['budget'],
            'scarce_material' => $validated['scarce_material'],
            'ahp_weights'     => $ahpWeights,
            'ahp_matrix'      => $ahpMatrix,
            'consistency_ratio' => round($cr, 4),
            'criteria_labels' => self::CRITERIA_LABELS,
            'criteria'        => array_keys(self::CRITERIA_LABELS),
        ];

        return view('admin.spk_seller.result', compact('rankings', 'metadata'));
    }

    // =====================================================
    // AHP: Hitung Bobot dari Matriks Berpasangan
    // Langkah: kolom normalisasi → rata-rata baris
    // =====================================================
    private function calculateAhpWeights(array $matrix): array
    {
        $n        = count($matrix);
        $colSums  = array_fill(0, $n, 0);
        $weights  = [];

        // Jumlahkan setiap kolom
        foreach ($matrix as $row) {
            foreach ($row as $j => $val) {
                $colSums[$j] += $val;
            }
        }

        // Normalisasi & rata-rata baris
        foreach ($matrix as $i => $row) {
            $rowSum = 0;
            foreach ($row as $j => $val) {
                $rowSum += ($colSums[$j] > 0) ? $val / $colSums[$j] : 0;
            }
            $weights[$i] = round($rowSum / $n, 6);
        }

        return $weights; // [w_profit, w_demand, w_ease, w_shelf]
    }

    // =====================================================
    // AHP: Hitung Consistency Ratio (CR)
    // CR < 0.1 = konsisten & dapat diterima
    // =====================================================
    private function calculateConsistencyRatio(array $matrix, array $weights): float
    {
        $n          = count($matrix);
        $lambdaMax  = 0;

        foreach ($matrix as $i => $row) {
            $weightedSum = 0;
            foreach ($row as $j => $val) {
                $weightedSum += $val * $weights[$j];
            }
            if ($weights[$i] > 0) {
                $lambdaMax += $weightedSum / $weights[$i];
            }
        }

        $lambdaMax /= $n;
        $ci = ($lambdaMax - $n) / ($n - 1);

        // Random Index (Saaty) untuk n=4
        $ri = [0, 0, 0.58, 0.90, 1.12, 1.24, 1.32, 1.41, 1.45, 1.49];
        $riN = $ri[$n] ?? 1.12;

        return $riN > 0 ? $ci / $riN : 0;
    }

    // =====================================================
    // SAW: Bangun Matriks Keputusan Penjual
    // Semua kriteria benefit (1–5, makin tinggi makin diprioritaskan)
    // =====================================================
    private function buildSellerMatrix($products, array $params): array
    {
        $matrix = [];

        // Peta konversi kesulitan produksi → skor kemudahan (benefit)
        $difficultyMap = ['mudah' => 5, 'sedang' => 3, 'sulit' => 1];

        foreach ($products as $product) {

            // C1 — PROFIT MARGIN: skala 1–5 dari persen (0–100%)
            $profitScore = match(true) {
                $product->profit_margin >= 40 => 5,
                $product->profit_margin >= 30 => 4,
                $product->profit_margin >= 20 => 3,
                $product->profit_margin >= 10 => 2,
                default                       => 1,
            };

            // C2 — ESTIMASI PERMINTAAN: Berdasarkan histori penjualan riil (Order Items)
            // Kita hitung total quantity yang terjual untuk produk ini
            $totalSold = \App\Models\OrderItem::where('product_id', $product->id)
                ->whereHas('order', function($q) {
                    $q->where('status', 'completed')->orWhere('status', 'paid');
                })
                ->sum('quantity');

            $demandScore = match(true) {
                $totalSold >= 50 => 5,
                $totalSold >= 30 => 4,
                $totalSold >= 15 => 3,
                $totalSold >= 5  => 2,
                default          => 1,
            };

            // Bonus permintaan jika musim Ramadhan (produk seafood / keluarga besar)
            if ($params['season'] === 'ramadhan' && ($product->contains_seafood || $product->contains_fish)) {
                $demandScore = min(5, $demandScore + 1);
            }

            // C3 — KEMUDAHAN PRODUKSI
            $easeScore = $difficultyMap[$product->production_difficulty] ?? 3;

            // Penalti jika budget terbatas dan bahan mahal
            if ($params['budget'] === 'low' && $product->is_material_expensive) {
                $easeScore = max(1, $easeScore - 2);
            }

            // Penalti jika bahan baku langka relevan dengan produk ini
            if ($params['scarce_material'] === 'ikan_bandeng' && $product->contains_fish) {
                $easeScore = max(1, $easeScore - 2);
            }
            if ($params['scarce_material'] === 'udang' && $product->contains_seafood) {
                $easeScore = max(1, $easeScore - 2);
            }

            // C4 — KETAHANAN SIMPAN (benefit: makin tahan lama makin baik untuk liburan)
            $shelfScore = match(true) {
                $product->shelf_life_days >= 30 => 5,
                $product->shelf_life_days >= 14 => 4,
                $product->shelf_life_days >= 7  => 3,
                $product->shelf_life_days >= 3  => 2,
                default                          => 1,
            };

            $matrix[$product->id] = [
                'profit_margin'   => $profitScore,
                'demand_score'    => $demandScore,
                'production_ease' => $easeScore,
                'shelf_life'      => $shelfScore,
            ];
        }

        return $matrix;
    }

    // =====================================================
    // SAW: Normalisasi r_ij = x_ij / max(x_j)
    // =====================================================
    private function normalizeMatrix(array $matrix): array
    {
        $criteria  = array_keys(self::CRITERIA_LABELS);
        $maxValues = [];

        foreach ($criteria as $c) {
            $maxValues[$c] = max(array_column($matrix, $c)) ?: 1;
        }

        $normalized = [];
        foreach ($matrix as $productId => $values) {
            foreach ($criteria as $c) {
                $normalized[$productId][$c] = round($values[$c] / $maxValues[$c], 4);
            }
        }

        return $normalized;
    }

    // =====================================================
    // SAW: Hitung V_i = Σ(W_j × r_ij)
    // Bobot W dari hasil AHP
    // =====================================================
    private function calculateScores(array $normalized, array $ahpWeights): array
    {
        $criteriaKeys = array_keys(self::CRITERIA_LABELS);
        $scores       = [];

        foreach ($normalized as $productId => $values) {
            $score = 0;
            foreach ($criteriaKeys as $idx => $criterion) {
                $score += ($ahpWeights[$idx] ?? 0) * ($values[$criterion] ?? 0);
            }
            $scores[$productId] = round($score, 6);
        }

        return $scores;
    }

    // =====================================================
    // Label Rekomendasi berdasarkan ranking
    // =====================================================
    private function getProductionLabel(int $rank, int $total): array
    {
        $topQuarter = max(1, (int) ceil($total * 0.25));
        $midThird   = max(1, (int) ceil($total * 0.50));

        return match(true) {
            $rank <= $topQuarter => [
                'text'  => 'FOKUS UTAMA',
                'color' => 'green',
                'icon'  => 'fa-rocket',
                'desc'  => 'Prioritaskan produksi produk ini bulan ini.',
            ],
            $rank <= $midThird => [
                'text'  => 'PRODUKSI NORMAL',
                'color' => 'blue',
                'icon'  => 'fa-industry',
                'desc'  => 'Pertahankan volume produksi seperti biasa.',
            ],
            $rank <= (int) ceil($total * 0.75) => [
                'text'  => 'PERTIMBANGKAN PROMO',
                'color' => 'yellow',
                'icon'  => 'fa-tag',
                'desc'  => 'Dorong permintaan dengan diskon atau bundling.',
            ],
            default => [
                'text'  => 'EVALUASI ULANG',
                'color' => 'red',
                'icon'  => 'fa-circle-exclamation',
                'desc'  => 'Tinjau ulang biaya produksi atau hentikan sementara.',
            ],
        };
    }
}
