<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - Evently Curator')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Liberation+Serif&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Manrope', sans-serif; background-color: #ffffff; }
        .serif-font { font-family: 'Liberation Serif', serif; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-stone-900">

    <x-sidebar :subtitle="$subtitle ?? 'Event Manager'" />

    <main class="flex-1 flex flex-col h-full overflow-hidden bg-white">
        <div class="flex-1 overflow-y-auto p-10 pt-4">
            @yield('content')
        </div>
    </main>

    @stack('scripts')

</body>
</html>
