<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    // =====================================================
    // HALAMAN EDIT PROFIL
    // =====================================================
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    // =====================================================
    // UPDATE PROFIL — Validasi ketat & sanitasi input
    // =====================================================
    public function update(Request $request)
    {
        $user = Auth::user();

        $kecamatanSidoarjo = [
            'Sidoarjo','Buduran','Candi','Porong','Krembung',
            'Tulangan','Tanggulangin','Jabon','Krian','Balong Bendo',
            'Wonoayu','Tarik','Prambon','Taman','Waru',
            'Gedangan','Sedati','Sukodono',
        ];

        $validated = $request->validate([
            'name'              => ['required', 'string', 'max:100'],
            'phone'             => ['nullable', 'string', 'max:20', 'regex:/^[0-9\+\-\s]+$/'],
            'address_street'    => ['nullable', 'string', 'max:300'],
            'address_village'   => ['nullable', 'string', 'max:100'],
            'address_district'  => ['nullable', 'in:' . implode(',', $kecamatanSidoarjo)],
            'address_city'      => ['nullable', 'string', 'max:100'],
            'address_province'  => ['nullable', 'string', 'max:100'],
            'address_postal_code' => ['nullable', 'digits_between:4,6'],

            // Password — opsional, hanya diproses jika diisi
            'current_password'  => ['nullable', 'string'],
            'new_password'      => ['nullable', 'string', 'confirmed', Password::min(8)],
        ], [
            'phone.regex'           => 'Nomor telepon hanya boleh berisi angka, +, -, dan spasi.',
            'new_password.confirmed'=> 'Konfirmasi password baru tidak cocok.',
            'address_district.in'   => 'Kecamatan harus termasuk wilayah Kabupaten Sidoarjo.',
        ]);

        // 1. Jika user ingin ganti password
        if ($request->filled('new_password')) {
            // Wajib verifikasi password lama
            if (!$request->filled('current_password') || !Hash::check($request->current_password, $user->password)) {
                return redirect()->back()
                    ->withErrors(['current_password' => 'Password saat ini tidak benar.'])
                    ->withInput();
            }
            $user->password = Hash::make($validated['new_password']);
        }

        // 2. Update data profil (strip_tags untuk keamanan XSS)
        $user->name             = strip_tags($validated['name']);
        $user->phone            = strip_tags($validated['phone'] ?? '');
        $user->address_street   = strip_tags($validated['address_street'] ?? '');
        $user->address_village  = strip_tags($validated['address_village'] ?? '');
        $user->address_district = strip_tags($validated['address_district'] ?? '');
        $user->address_city     = 'Kabupaten Sidoarjo';
        $user->address_province = 'Jawa Timur';
        $user->address_postal_code = $validated['address_postal_code'] ?? '';

        $user->save();

        return redirect()->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
