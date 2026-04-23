<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Evently - Sistem Manajemen Tamu Digital')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@700&family=Manrope:wght@300;400;500;600;700&family=Liberation+Serif&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #7a5d47;
            --primary-dark: #6a4f3d;
            --accent: #8b7355;
            --light-bg: #faf8f6;
        }
        body { font-family: 'Manrope', sans-serif; }
        .serif-font { font-family: 'Liberation Serif', serif; }
        .hover-lift:hover { transform: translateY(-4px); transition: all 0.3s ease; }
        .bento-grid { display: grid; grid-auto-rows: minmax(250px, auto); gap: 1.5rem; }
        .bento-item { border-radius: 1.5rem; padding: 2.5rem; transition: all 0.3s ease; }
        .bento-item.large { grid-column: 1 / -1; grid-row: span 2; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        @media (max-width: 767px) {
            .bento-grid { grid-auto-rows: minmax(200px, auto); gap: 1rem; }
            .bento-item { padding: 1.5rem; }
        }
        @media (min-width: 768px) {
            .bento-grid { grid-template-columns: repeat(2, 1fr); }
            .bento-item.large { grid-column: 1 / -1; }
        }
    </style>
</head>
<body class="bg-stone-50 text-stone-900 antialiased">

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    @stack('scripts')

</body>
</html>