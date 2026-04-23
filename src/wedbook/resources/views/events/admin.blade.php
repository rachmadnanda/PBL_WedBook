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

    @include('components.sidebar')

    <main class="flex-1 flex flex-col h-full overflow-hidden bg-white">
        
        <div class="flex-1 overflow-y-auto p-10 pt-4">
            @yield('content')
        </div>

    </main>

    <button class="fixed bottom-8 right-8 w-14 h-14 bg-[#7a5d47] text-white rounded-full shadow-xl shadow-[#7a5d47]/30 flex items-center justify-center hover:scale-105 active:scale-95 transition-all lg:hidden z-50">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </button>

    @stack('scripts')
</body>
</html>