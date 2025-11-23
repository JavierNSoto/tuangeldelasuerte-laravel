<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Tickets')</title>
    @vite('resources/js/app.js')
</head>
<body class="min-h-screen bg-gradient-to-br from-yellow-200 via-yellow-300 to-green-400">
<div class="max-w-5xl mx-auto p-4">
    <header class="mb-4 flex items-center justify-between">
        <h1 class="text-lg font-bold text-green-900">Tu Ángel de la Suerte</h1>
        <nav class="text-xs sm:text-sm space-x-4 text-green-900/80">
            <a href="/events" class="hover:underline">Eventos</a>
            <a href="/admin/orders" class="hover:underline">Órdenes</a>
        </nav>
    </header>

    <main class="flex justify-center">
        @yield('content')
    </main>
</div>
</body>
</html>
