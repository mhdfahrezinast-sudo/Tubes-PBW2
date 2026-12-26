<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $role = Auth::user()->role;

            if ($role === 'admin' || $role === 'pemilik_wisata') {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Login berhasil. Selamat datang!');
            }

            return redirect()->intended('/')
                ->with('success', 'Login berhasil. Selamat datang!');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ])
            ->onlyInput('email');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:15'],
            'password' => ['required', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil! Silakan login menggunakan akun kamu.')
            ->with('registered_email', $validated['email']);
    }    

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda berhasil keluar.');
    }

    public function showOwnerRegister()
    {
        return view('auth.register-owner');
    }

    public function registerOwner(Request $request)
    {
        // Buang spasi dan tanda hubung sebelum divalidasi.
        $request->merge([
            'phone' => preg_replace('/[\s\-]+/', '', (string) $request->input('phone')),
        ]);

        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:120'],
            'business_name' => ['required', 'string', 'max:150'],
            'email'         => ['required', 'email', 'max:190', 'unique:users,email'],
            'phone'         => ['required', 'regex:/^(\+62|62|0)8[0-9]{8,12}$/'],
            'password'      => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'phone.regex'        => 'Nomor HP tidak valid. Contoh: 081234567890.',
            'email.unique'       => 'Email ini sudah terdaftar.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $user = new User([
            'name'          => $validated['name'],
            'business_name' => $validated['business_name'],
            'email'         => $validated['email'],
            'phone'         => preg_replace('/^(\+62|62)/', '0', $validated['phone']),
            'password'      => $validated['password'],
        ]);

        $user->role = 'user';            // belum punya akses kelola sampai disetujui admin
        $user->owner_status = 'pending';
        $user->save();

        return redirect()
            ->route('login')
            ->with('success', 'Pendaftaran mitra diterima. Admin akan meninjau dulu. Sementara itu kamu bisa masuk sebagai pengguna biasa.');
    }
}