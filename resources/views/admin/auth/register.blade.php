<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Platform Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50">
    <div class="min-h-screen flex">
        <!-- Left Column - Registration Form -->
        <div class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8">
            <div class="max-w-md w-full space-y-8">
                <div>
                    <h2 class="mt-6 text-4xl font-bold text-gray-900">
                        Daftar
                    </h2>
                    <p class="mt-2 text-sm text-gray-600">
                        Akses akun Anda untuk mulai membuat, memantau, dan mengoptimalkan iklan digital dengan lebih efisien.
                    </p>
                    <div class="mt-2 w-16 h-1 bg-blue-600"></div>
                </div>

                <!-- Alert untuk pesan sukses atau error -->
                @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
                @endif

                @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
                @endif

                <form class="mt-8 space-y-6" method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">
                                Nama *
                            </label>
                            <input id="name" name="name" type="text" required
                                class="mt-1 appearance-none relative block w-full px-0 py-2 border-0 border-b border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-0 focus:border-blue-500 focus:z-10 sm:text-sm"
                                placeholder="Masukkan nama lengkap Anda"
                                value="{{ old('name') }}">
                            @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">
                                    Email *
                                </label>
                                <input id="email" name="email" type="email" required
                                    class="mt-1 appearance-none relative block w-full px-0 py-2 border-0 border-b border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-0 focus:border-blue-500 focus:z-10 sm:text-sm"
                                    placeholder="Masukkan email Anda"
                                    value="{{ old('email') }}">
                                @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700">
                                    No Telepon *
                                </label>
                                <input id="phone" name="phone" type="tel" required
                                    class="mt-1 appearance-none relative block w-full px-0 py-2 border-0 border-b border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-0 focus:border-blue-500 focus:z-10 sm:text-sm"
                                    placeholder="Masukkan nomor telepon"
                                    value="{{ old('phone') }}">
                                @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            </div>

                        <div>
                            <label for="mb_id" class="block text-sm font-medium text-gray-700">
                                MB ID (Opsional)
                            </label>
                            <input id="mb_id" name="mb_id" type="text"
                                class="mt-1 appearance-none relative block w-full px-0 py-2 border-0 border-b border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-0 focus:border-blue-500 focus:z-10 sm:text-sm"
                                placeholder="Masukkan MB ID jika ada"
                                value="{{ old('mb_id') }}">
                            @error('mb_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="referral_code" class="block text-sm font-medium text-gray-700">
                                Referral Code (Opsional)
                            </label>
                            <input id="referral_code" name="referral_code" type="text"
                                class="mt-1 appearance-none relative block w-full px-0 py-2 border-0 border-b border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-0 focus:border-blue-500 focus:z-10 sm:text-sm"
                                placeholder="Masukkan kode referral jika ada"
                                value="{{ old('referral_code') }}">
                            @error('referral_code')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">
                                Password
                            </label>
                            <input id="password" name="password" type="password" required
                                class="mt-1 appearance-none relative block w-full px-0 py-2 border-0 border-b border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-0 focus:border-blue-500 focus:z-10 sm:text-sm"
                                placeholder="Masukkan password Anda">
                            @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700">
                                Konfirmasi Password
                            </label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required
                                class="mt-1 appearance-none relative block w-full px-0 py-2 border-0 border-b border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-0 focus:border-blue-500 focus:z-10 sm:text-sm"
                                placeholder="Masukkan konfirmasi password Anda">
                            @error('password_confirmation')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <button type="submit"
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                            Daftar
                        </button>
                    </div>

                    <div class="text-center">
                        <p class="text-sm text-gray-600">
                            Sudah punya akun?
                            <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:text-blue-500">
                                Login
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>

        <!-- Right Column - Promotional Content -->
        <div class="hidden lg:flex lg:flex-1 lg:items-center lg:justify-center relative">
            <!-- Background dengan gradient dan bentuk abstrak -->
            <div class="absolute inset-0 bg-gradient-to-br from-blue-900 via-purple-800 to-blue-700">
                <!-- Bentuk abstrak dengan SVG -->
                <svg class="absolute inset-0 w-full h-full" viewBox="0 0 1000 1000" preserveAspectRatio="xMidYMid slice">
                    <defs>
                        <linearGradient id="grad1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#1e3a8a;stop-opacity:0.8" />
                            <stop offset="50%" style="stop-color:#7c3aed;stop-opacity:0.6" />
                            <stop offset="100%" style="stop-color:#3b82f6;stop-opacity:0.4" />
                        </linearGradient>
                    </defs>
                    <!-- Bentuk abstrak -->
                    <path d="M0,300 Q250,200 500,300 T1000,300 L1000,0 L0,0 Z" fill="url(#grad1)" opacity="0.3" />
                    <path d="M0,600 Q300,500 600,600 T1000,600 L1000,400 Q750,350 500,400 T0,400 Z" fill="url(#grad1)" opacity="0.2" />
                    <path d="M0,800 Q200,700 400,800 T800,800 T1000,800 L1000,600 Q800,550 600,600 T200,600 T0,600 Z" fill="url(#grad1)" opacity="0.4" />
                </svg>
            </div>

            <!-- Content -->
            <div class="relative z-10 text-center px-8">
                <h1 class="text-4xl font-bold text-white mb-6">
                    Platform Pembelian Iklan Digital yang Efisien
                </h1>
                <p class="text-lg text-white opacity-90 mb-4">
                    Kelola kampanye iklan Anda dengan mudah, cepat, dan terukur dalam satu platform.
                    Jangkau audiens yang tepat dan maksimalkan hasil pemasaran Anda.
                </p>
                <div class="w-16 h-1 bg-white mx-auto"></div>
            </div>
        </div>
    </div>
</body>

</html>