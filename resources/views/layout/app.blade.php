<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('images/logo-kokola.jpg') }}" />
    <title>@yield('title', 'Tes Rekrutmen Kokola')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-hidden bg-amber-100">

    <main class="flex h-screen">
        @yield('content')
    </main>
    
    @vite('resources/js/app.js')

    @yield('scripts')
</body>
</html>