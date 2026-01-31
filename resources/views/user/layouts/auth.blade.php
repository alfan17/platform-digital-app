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
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
    <div class="min-h-screen flex flex-col justify-center py-4 px-4 sm:py-8 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mx-auto w-full max-w-sm sm:max-w-md">
            <div class="text-center">
                <div class="mx-auto h-12 w-12 sm:h-16 sm:w-16 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-full flex items-center justify-center mb-3 sm:mb-4">
                    <svg class="h-6 w-6 sm:h-8 sm:w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-1 sm:mb-2">@yield('page-title')</h2>
                <p class="text-sm sm:text-base text-gray-600">@yield('page-description')</p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="mt-6 sm:mt-8 mx-auto w-full max-w-sm sm:max-w-md">
            <div class="bg-white py-6 px-4 sm:py-8 sm:px-6 lg:px-10 shadow-lg sm:shadow-xl rounded-xl sm:rounded-2xl border border-gray-100">
                @yield('content')
            </div>
        </div>

        <!-- Footer Links -->
        <div class="mt-4 sm:mt-8 text-center">
            @yield('footer-links')
        </div>
    </div>

    @stack('scripts')
</body>
</html>
