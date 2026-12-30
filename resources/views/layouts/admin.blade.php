<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title', 'Admin - Ermaya')</title>
</head>

<body class="bg-(--bg-primary) font-sans text-(--text-primary)">
    <x-admin-navbar />

    <main class="load-in mx-auto min-h-screen w-full max-w-6xl py-10 px-6 lg:px-6">
        @include('sweetalert2::index')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.26.25/dist/sweetalert2.all.min.js"
            integrity="sha384-nLoOnA/BDh8A/jxqtckg4DumuCGOBYUnNJLZdQz/zfYNp3wcjGSoWTAzgko06G/2" crossorigin="anonymous">
        </script>
        @yield('content')
        @stack('scripts')
    </main>
</body>

</html>
