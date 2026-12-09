<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KursusKu')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    {{-- Navbar utama disembunyikan khusus halaman profil --}}
    @if (!request()->routeIs('profile'))
        @include('partials.navbar')
    @endif

    <main class="container py-4">
        @yield('content')
    </main>

    @stack('scripts')

</body>
</html>
