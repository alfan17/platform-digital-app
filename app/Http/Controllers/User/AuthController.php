<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationCodeMail;

class AuthController extends Controller
{
    public function showRegistrationForm()
    {
        return view('user.auth.register');
    }

    public function showLoginForm()
    {
        return view('user.auth.login');
    }

    public function register(Request $request)
    {
        // Validasi form dengan pesan custom
        // |exists:users,referral_code
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|min:2',
            'email' => 'required|string|email|max:255|unique:users',
            'no_telp' => 'required|string|max:20|min:10|regex:/^[0-9+\-\s()]+$/',
            'mb_id' => 'nullable|string|max:255',
            'referral_code' => 'nullable|string|max:255',
            'password' => 'required|string|min:6',
            'password_confirmation' => 'required|string|min:6|same:password',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 2 karakter.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'no_telp.required' => 'Nomor telepon wajib diisi.',
            'no_telp.min' => 'Nomor telepon minimal 10 karakter.',
            'no_telp.max' => 'Nomor telepon maksimal 20 karakter.',
            'no_telp.regex' => 'Format nomor telepon tidak valid.',
            'mb_id.max' => 'MB ID maksimal 255 karakter.',
            'referral_code.max' => 'Referral code maksimal 255 karakter.',
            // 'referral_code.exists' => 'Referral code tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password_confirmation.required' => 'Konfirmasi password wajib diisi.',
            'password_confirmation.min' => 'Konfirmasi password minimal 6 karakter.',
            'password_confirmation.same' => 'Konfirmasi password tidak sama dengan password.',
        ]);

        // Jika validasi gagal, redirect kembali dengan error
        if ($validator->fails()) {
            // dd($validator->errors());
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Generate referral code unik untuk user baru
            $userReferralCode = 'REF' . strtoupper(substr(md5($request->email . time()), 0, 8));

            // Pastikan referral code unik
            // while (User::where('referral_code', $userReferralCode)->exists()) {
            //     $userReferralCode = 'REF' . strtoupper(substr(md5($request->email . time() . rand()), 0, 8));
            // }

            $code = rand(100000, 999999);


            // Buat user baru
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password), // Password default, bisa diganti sesuai kebutuhan
                'no_telp' => $request->no_telp, // Sesuaikan dengan field di database
                // 'mb_id' => $request->mb_id,
                'referral_code' => $request->referral_code, // Generate referral code untuk user baru
                'role' => 2, // Default role
                // 'verification_code' => $code,
                // 'verification_expires_at' => now()->addMinutes(10),
            ]);

            // Mail::to($user->email)->send(new VerificationCodeMail($code));
            // dd($mail);

            // Redirect dengan pesan sukses
            return redirect()->route('user.login')->with('success', 'Registrasi berhasil! Silakan login dengan email: ' . $user->email);
            // . '. Referral code Anda: ' . $userReferralCode
        } catch (\Exception $e) {
            // Jika terjadi error, redirect kembali dengan pesan error
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat registrasi. Silakan coba lagi.' . $e->getMessage())
                ->withInput();
        }
    }

    public function login(Request $request)
    {
        // Validasi form dengan pesan custom
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:6',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 255 karakter.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        // Cek apakah user ada di database
        $validator->after(function ($validator) use ($request) {
            $user = User::where('email', $request->email)->first();
            if (!$user) {
                // Menambahkan error ke field 'email'
                $validator->errors()->add('email', 'Email belum terdaftar.');
            }
        });

        // Jika validasi gagal, redirect kembali dengan error
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except('password'));
        }

        $user = User::where('email', $request->email)->where('role', 2)->first();

        // if (!$user) {
        //     return redirect()->back()
        //         ->with('error', 'Email tidak terdaftar.')
        //         ->withInput($request->except('password'));
        // }

        // Cek password (karena kita menggunakan password default, kita cek dengan password default)
        if (!Hash::check($request->password, $user->password)) {
            return redirect()->back()
                ->with('error', 'Password salah.')
                ->withInput($request->except('password'));
        }

        // Login user dengan Auth facade
        Auth::login($user, $request->has('remember'));

        // Redirect ke dashboard atau halaman yang diinginkan
        return redirect()->route('user.home')->with('success', 'Login berhasil! Selamat datang, ' . $user->name);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logout berhasil!');
    }
}
