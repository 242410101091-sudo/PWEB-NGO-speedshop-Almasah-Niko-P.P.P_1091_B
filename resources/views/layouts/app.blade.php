<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NGO Speedshop') — Fast Style. Elegant.</title>
    <link rel="stylesheet" href="{{ asset('css/ngo.css') }}">
    @stack('styles')
</head>
<body>

    @if(session('username'))
        <x-navbar :username="session('username')" :active="$active ?? ''" />
    @endif

    <main class="main-wrapper">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <x-footer />

    @stack('scripts')

</body>
</html>