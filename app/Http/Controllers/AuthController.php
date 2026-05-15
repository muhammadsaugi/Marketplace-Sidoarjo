<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // ==========================
    // FORM TAMPILAN
    // ==========================
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    // ==========================
    // PROSES LOGIN (ANTI-BRUTE FORCE)
    // ==========================
    public function login(Request $request)
    {
        // 1. Validasi input dasar
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 2. Cek Rate Limiter (Anti-Brute Force)
        // Kunci unik berdasarkan email + IP address (Lebih aman dari hanya email saja)
        $throttleKey = Str::lower($request->email) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        // 3. Proses Autentikasi
        if (!Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->boolean('remember'))) {
            // Catat percobaan gagal
            RateLimiter::hit($throttleKey, 60); // Kunci 60 detik per hit, max 5x

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi yang Anda masukkan salah.',
            ]);
        }

        // 4. Reset penghitung jika berhasil
        RateLimiter::clear($throttleKey);

        // 5. Regenerate sesi (Mencegah Session Fixation Attack)
        $request->session()->regenerate();

        // 6. Redirect berdasarkan ROLE pengguna
        $role = Auth::user()->role;
        if ($role === 'owner') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'driver') {
            return redirect()->route('driver.dashboard');
        }

        // Default: Arahkan ke halaman utama untuk pembeli
        return redirect()->intended(route('home'));
    }

    // ==========================
    // PROSES REGISTER (PEMBELI BARU)
    // ==========================
    public function register(Request $request)
    {
        // 1. Validasi & Sanitasi Input
        $validated = $request->validate([
            'name'                  => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z\s]+$/'],
            'email'                 => ['required', 'email:rfc,dns', 'unique:users,email', 'max:255'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.regex'       => 'Nama hanya boleh berisi huruf dan spasi.',
            'email.unique'     => 'Email ini sudah terdaftar. Silakan gunakan email lain.',
            'password.min'     => 'Kata sandi minimal 8 karakter.',
            'password.confirmed'   => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        // 2. Buat Akun Baru (role selalu 'buyer' untuk registrasi publik)
        $user = User::create([
            'name'     => strip_tags($validated['name']), // Sanitasi XSS
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'buyer', // Hardcoded: Tidak bisa mendaftar sebagai owner
        ]);

        // 3. Login otomatis setelah registrasi
        Auth::login($user);

        // 4. Regenerate sesi
        $request->session()->regenerate();

        return redirect()->route('home');
    }

    // ==========================
    // PROSES LOGOUT (AMAN)
    // ==========================
    public function logout(Request $request)
    {
        Auth::logout();

        // Hapus sesi dan regenerate token untuk mencegah CSRF reuse
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
