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

    <!-- Minimalist Sans Font -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f0e8 0%, #e8e0d5 100%);
        }

        .font-serif,
        .font-outfit {
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
        }

        .login-card {
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            backdrop-filter: blur(10px);
        }

        .login-input {
            border: 1px solid #e8e0d5;
            transition: all 0.3s ease;
        }

        .login-input:focus {
            border-color: #d4b88c;
            box-shadow: 0 0 0 3px rgba(212, 184, 140, 0.1);
        }

        .login-button {
            background: linear-gradient(135deg, #d4b88c 0%, #c4a26a 100%);
            transition: all 0.3s ease;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(212, 184, 140, 0.3);
        }
    </style>
</head>
<body>
    @isset($slot)
        <div class="min-h-screen flex items-center justify-center p-4">
            <div class="max-w-md w-full bg-white rounded-3xl login-card p-8 md:p-10">
                <!-- Logo & Branding -->
                <div class="text-center mb-10">
                    <div class="w-20 h-20 bg-gradient-to-br from-[#d4b88c] to-[#c4a26a] rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                        <i class="fas fa-ring text-white text-3xl"></i>
                    </div>
                    <h1 class="text-4xl font-serif font-bold text-[#3c2a1f] mb-2">WedBook</h1>
                    <p class="text-sm text-[#8b7355] font-light tracking-wide">Event Management & Guest Tracking</p>
                </div>

                <!-- Content -->
                {{ $slot }}
            </div>
        </div>
    @else
        @yield('content')
    @endisset
</body>
</html>