<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WedBook - @yield('title', 'Login')</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .font-serif {
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>
<body class="bg-gradient-to-r from-[#f5f0e8] to-[#e8e0d5]">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-md w-full bg-white rounded-2xl shadow-2xl p-8">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-gradient-to-br from-[#d4b88c] to-[#c4a26a] rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-ring text-white text-2xl"></i>
                </div>
                <h1 class="text-2xl font-serif font-bold text-[#3c2a1f]">WedBook</h1>
                <p class="text-sm text-[#8b7355] mt-1">Guest Management System</p>
            </div>
            
            <!-- Content -->
            {{ $slot }}
        </div>
    </div>
</body>
</html>