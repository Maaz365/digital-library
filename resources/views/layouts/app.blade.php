<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Library') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    {{-- font awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
      <!-- font aswesome offline link -->
    <link rel="stylesheet" href="'{{ asset('css/bootstrap.css') }}">
    <link rel="stylesheet" href="'{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{asset('brows-books.css')}}">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- bootstrap icons link --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">


        <div class="d-flex">

            <!-- Sidebar -->
            @if(Auth::check() && Auth::user()->usertype == 'admin')
                @include('admin.sidebar')
            @elseif(Auth::check() && Auth::user()->usertype == 'user')
                @include('users.sidebar')
            @endif

            <div class="flex-grow-1" style="margin-left:250px; margin-top:70px;">
                @include('layouts.navigation')
                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- Page Content -->
                {{ $slot }}

            </div>

        </div>

    </div>
    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <p class="mb-0">© 2026 All rights reserved with ❤️.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function () {

            let toggleBtn = document.getElementById("toggleSidebar");

            if (!toggleBtn) return;

            toggleBtn.addEventListener("click", function () {

                let sidebar = document.getElementById("sidebar");
                let icon = document.getElementById("toggleIcon");
                let content = document.querySelector(".flex-grow-1");
                let nav = document.getElementById("navigation");

                sidebar.classList.toggle("collapsed");

                if (sidebar.classList.contains("collapsed")) {
                    sidebar.style.width = "80px";
                    content.style.marginLeft = "80px";
                    nav.style.marginLeft = "80px";
                } else {
                    sidebar.style.width = "250px";
                    content.style.marginLeft = "250px";
                    nav.style.marginLeft = "250px";
                }
                icon.classList.toggle("fa-angles-left");
                icon.classList.toggle("fa-angles-right");
            });

        });
    </script>
    
</body>

</html>