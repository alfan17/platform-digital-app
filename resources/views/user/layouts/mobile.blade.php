<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Platform Digital App</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        .my-popup {
            border-radius: 20px;
            background: linear-gradient(145deg, #ffffff, #e6e6e6);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        .my-title {
            color: #6C63FF;
            font-weight: bold;
        }

        .my-confirm {
            background-color: #6C63FF !important;
            border-radius: 12px !important;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-gray-50">
    <!-- Main Content -->
    <main class="pb-20">
        @yield('content')
    </main>

    <!-- Bottom Navigation -->
    <nav class="fixed bottom-0 left-0 right-0 z-50 border-t border-gray-200 bg-white shadow-lg">
        <div class="flex justify-around">
            <a href="{{ route('user.home') }}"
                class="{{ request()->routeIs('user.home') ? 'text-blue-600' : 'text-gray-500' }} flex flex-col items-center px-4 py-2 text-xs">
                <svg class="mb-1 h-6 w-6" fill="{{ request()->routeIs('user.home') ? 'currentColor' : 'none' }}"
                    stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        stroke-width="{{ request()->routeIs('user.home') ? '3' : '2' }}"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                    </path>
                </svg>
                Home
            </a>
            <a href="{{ route('user.adsaccount.index') }}"
                class="{{ request()->routeIs('user.adsaccount.index') ? 'text-blue-600' : 'text-gray-500' }} flex flex-col items-center px-4 py-2 text-xs">
                <svg class="mb-1 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                AdsAccount
            </a>
            <a href="{{ route('user.transaction.index') }}"
                class="{{ request()->routeIs('user.transaction.index') ? 'text-blue-600' : 'text-gray-500' }} flex flex-col items-center px-4 py-2 text-xs">
                <svg class="mb-1 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                    </path>
                </svg>
                Transaksi
            </a>
            <a href="{{ route('user.topup.index') }}"
                class="{{ request()->routeIs('user.topup.index') ? 'text-blue-600' : 'text-gray-500' }} flex flex-col items-center px-4 py-2 text-xs">
                <svg class="mb-1 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                    </path>
                </svg>
                Top Up
            </a>
            <a href="{{ route('user.setting') }}"
                class="{{ request()->routeIs('user.setting') ? 'text-blue-600' : 'text-gray-500' }} flex flex-col items-center px-4 py-2 text-xs">
                <svg class="mb-1 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                    </path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Setting
            </a>
        </div>
    </nav>

    <script src="{{ asset('js/sweetalert2.js') }}"></script>
    <script src="{{ asset('js/jquery.min.js') }}"></script>

    <script>
        function showAlert(title, text, icon, timer = null) {
            return Swal.fire({
                title,
                text,
                icon,
                showConfirmButton: !timer,
                confirmButtonText: 'OK',
                timer: timer,
                timerProgressBar: !!timer,
                customClass: {
                    popup: 'my-popup',
                    title: 'my-title',
                    confirmButton: 'my-confirm',
                }
            });
        }
    </script>

    @if (session('title'))
        <script>
            showAlert({!! json_encode(session('title')) !!}, {!! json_encode(session('text')) !!}, {!! json_encode(session('icon')) !!});
        </script>
    @endif

    @stack('scripts')
</body>

</html>
