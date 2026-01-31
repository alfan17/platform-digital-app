<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - PayApp</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .my-popup {
            border-radius: 20px;
            background: linear-gradient(145deg, #ffffff, #e6e6e6);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        .my-title {
            color: #223a8f;
            font-weight: bold;
        }

        .my-confirm {
            background-color: #223a8f !important;
            border-radius: 12px !important;
        }
    </style>

    @stack('styles')
</head>

<body class="min-h-screen bg-gray-50">
    <div class="flex min-h-screen">
        <!-- Overlay untuk mobile -->
        <div id="overlay" class="overlay"></div>

        <!-- Sidebar -->
        @include('admin.layouts.sidebar')

        <!-- Main Content -->
        <div class="main-content flex-1 flex flex-col">
            <!-- Header Bar -->
            @include('admin.layouts.header')

            <!-- Main Content Area -->
            <main class="flex-1 bg-gray-50">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/sweetalert2.js') }}"></script>
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/script.js') }}"></script>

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
