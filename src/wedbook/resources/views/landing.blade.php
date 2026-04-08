@extends('layouts.guest')

@section('title', 'HeritageEvents - Meaningful Gatherings, Masterfully Managed')

@section('content')
<style>
    :root {
        --primary: #7a5d47;
        --primary-dark: #6a4f3d;
        --accent: #8b7355;
        --light-bg: #faf8f6;
    }

    body {
        font-family: 'Manrope', sans-serif;
    }

    .serif-font {
        font-family: 'Liberation Serif', serif;
    }

    .hover-lift:hover {
        transform: translateY(-4px);
        transition: all 0.3s ease;
    }

    .bento-grid {
        display: grid;
        grid-auto-rows: minmax(250px, auto);
        gap: 1.5rem;
    }

    .bento-item {
        border-radius: 1.5rem;
        padding: 2.5rem;
        transition: all 0.3s ease;
    }

    .bento-item.large {
        grid-column: 1 / -1;
        grid-row: span 2;
    }

    @media (min-width: 768px) {
        .bento-grid {
            grid-template-columns: repeat(2, 1fr);
        }
        .bento-item.large {
            grid-column: 1 / -1;
        }
    }
</style>

<!-- Navigation Bar -->
<nav class="sticky top-0 z-50 bg-stone-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-8 py-4">
        <div class="flex items-center justify-between">
            <div class="serif-font text-2xl font-normal text-stone-600">
                HeritageEvents
            </div>
            <div class="hidden md:flex items-center gap-8">
                <a href="#" class="text-stone-600 text-base font-medium hover:text-stone-900">Dashboard</a>
                <a href="#" class="text-stone-500 text-base font-medium hover:text-stone-900">Invitations</a>
                <a href="#" class="text-stone-500 text-base font-medium hover:text-stone-900">Guest List</a>
                <a href="#" class="text-stone-500 text-base font-medium hover:text-stone-900">Check-in</a>
                <a href="#" class="text-stone-500 text-base font-medium hover:text-stone-900">Souvenirs</a>
            </div>
            <div class="flex items-center gap-4">
                <div class="hidden md:flex items-center gap-4 px-4 py-2 bg-stone-200 rounded-full">
                    <svg class="w-2.5 h-2.5 text-stone-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                    </svg>
                    <input type="text" placeholder="Search events..." class="bg-transparent placeholder-stone-500/60 text-sm outline-none w-48">
                </div>
                <button class="p-2 text-stone-700 hover:bg-stone-100 rounded-lg">
                    <svg class="w-5 h-5" fill-rule="currentColor" viewBox="0 0 20 20">
                        <path d="M10.5 1.5H9.5C4.253 1.5 0 5.753 0 11s4.253 9.5 9.5 9.5h1c5.247 0 9.5-4.253 9.5-9.5S15.747 1.5 10.5 1.5Z" />
                    </svg>
                </button>
                <button class="w-8 h-8 bg-stone-300 rounded-full"></button>
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="px-8 py-32 bg-stone-50">
    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-12 items-start">
        <div class="space-y-6">
            <!-- Premium Badge -->
            <div class="inline-block px-4 py-1.5 bg-stone-600/10 rounded-full">
                <span class="text-stone-600 text-xs font-normal uppercase tracking-wider">Premium Management Platform</span>
            </div>

            <!-- Heading -->
            <h1 class="serif-font text-6xl md:text-7xl font-normal leading-[1.1] text-stone-900">
                Meaningful<br/>Gatherings,<br/>Masterfully<br/>Managed.
            </h1>

            <!-- Description -->
            <p class="text-stone-700 text-lg leading-7 max-w-md">
                From intimate weddings to prestigious corporate summits,<br/>HeritageEvents provides the digital architecture for<br/>unforgettable human connections.
            </p>

            <!-- CTA Buttons -->
            <div class="flex gap-4 pt-4">
                <button class="px-8 py-4 bg-stone-600 text-white rounded-xl font-medium text-sm shadow-lg hover-lift">
                    Create New Event
                </button>
                <button class="px-8 py-4 border border-stone-500 text-stone-900 rounded-xl font-medium text-sm hover-lift">
                    View Portfolio
                </button>
            </div>
        </div>

        <!-- Hero Image -->
        <div class="relative">
            <div class="absolute -top-20 -right-20 w-64 h-64 bg-stone-200 rounded-full blur-3xl opacity-50"></div>
            <div class="relative bg-white rounded-3xl shadow-2xl overflow-hidden p-8">
                <div class="aspect-square bg-gradient-to-br from-stone-200 to-stone-300 rounded-2xl flex items-center justify-center">
                    <img src="https://images.unsplash.com/photo-1519671482749-fd09be7ccebf?w=600&h=740&fit=crop" alt="Wedding" class="w-full h-full object-cover rounded-2xl">
                </div>
            </div>
            <!-- Stats Card -->
            <div class="absolute bottom-10 right-10 bg-white rounded-2xl p-6 shadow-xl border border-stone-300/10">
                <div class="serif-font text-4xl font-normal text-stone-600">98%</div>
                <p class="text-stone-700 text-[10px] font-normal uppercase mt-2 tracking-wider">Guest Satisfaction Rate</p>
            </div>
        </div>
    </div>
</section>

<!-- Curator's Toolkit Section -->
<section class="px-8 py-24 bg-stone-100">
    <div class="max-w-7xl mx-auto">
        <!-- Section Header -->
        <div class="text-center mb-16">
            <h2 class="serif-font text-4xl font-normal text-stone-900 mb-4">The Curator's Toolkit</h2>
            <p class="text-stone-700 text-base">Bespoke tools designed for weddings, meetings, reunions, and graduations.</p>
        </div>

        <!-- Bento Grid -->
        <div class="bento-grid">
            <!-- Gift Tracking - Dark Card -->
            <div class="bento-item bg-stone-600 text-white flex flex-col justify-between">
                <div>
                    <div class="w-6 h-6 bg-white/80 rounded mb-6"></div>
                    <h3 class="serif-font text-3xl font-normal mb-4">Souvenir & Gift Tracking</h3>
                    <p class="text-white/80 text-sm mb-6">Manage distribution logs and gift registries in real-time. Ensure every guest leaves with a memory.</p>
                </div>
                <div>
                    <div class="w-full h-1 bg-white/20 rounded-full mb-4 overflow-hidden">
                        <div class="w-2/3 h-1 bg-white"></div>
                    </div>
                    <p class="text-white text-[10px] font-normal uppercase tracking-wide">Inventory Management: 67% Distributed</p>
                </div>
            </div>

            <!-- Venue Mapping -->
            <div class="bento-item bg-white rounded-3xl border border-stone-300/10 flex flex-col items-center justify-center">
                <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center mb-4">
                    <div class="w-4 h-5 bg-stone-600"></div>
                </div>
                <h4 class="serif-font text-xl font-normal text-stone-900">Venue Masterplan</h4>
            </div>

            <!-- Quote Card -->
            <div class="bento-item bg-stone-100 rounded-3xl flex flex-col justify-between">
                <div>
                    <h4 class="serif-font text-xl font-normal text-stone-900 mb-3">
                        "The details are not the details. They<br/>make the design."
                    </h4>
                </div>
                <div class="flex gap-3">
                    <div class="w-8 h-8 bg-stone-300 rounded-full border-2 border-white"></div>
                    <div class="w-8 h-8 bg-stone-400 rounded-full border-2 border-white"></div>
                    <div class="w-8 h-8 bg-stone-500 rounded-full border-2 border-white"></div>
                </div>
            </div>

            <!-- Digital Invitations - Large Card -->
            <div class="bento-item large bg-white rounded-3xl border border-stone-300/10 relative overflow-hidden">
                <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=400&h=373&fit=crop" alt="Invitation" class="absolute right-0 top-0 w-96 h-96 object-cover opacity-20">
                <div class="relative z-10 flex flex-col justify-between h-full max-w-96">
                    <div>
                        <div class="w-4 h-4 bg-stone-600 mb-4"></div>
                        <h3 class="serif-font text-3xl font-normal text-stone-900 mb-4">Digital Invitations & QR Check-in</h3>
                        <p class="text-stone-700 text-base mb-8">Seamless guest entry through encrypted QR codes sent via curated digital stationery. No lines, just hospitality.</p>
                    </div>
                    <div class="bg-gray-200 p-4 rounded-2xl inline-flex items-center gap-4 max-w-xs">
                        <div class="w-12 h-12 bg-white rounded-lg border border-stone-300/20 flex items-center justify-center flex-shrink-0">
                            <div class="w-4 h-4 bg-stone-600"></div>
                        </div>
                        <div>
                            <p class="text-stone-500 text-xs font-normal uppercase">Live Status</p>
                            <p class="text-stone-900 text-sm font-bold">452/500 Scanned</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Live Analytics -->
            <div class="bento-item bg-stone-200 rounded-3xl relative">
                <div class="absolute top-10 right-20 w-7 h-7 bg-stone-400"></div>
                <h4 class="serif-font text-xl font-normal text-stone-900 mb-2">Live Analytics</h4>
                <p class="text-stone-700 text-xs">Real-time attendance and engagement heatmaps.</p>
            </div>
        </div>
    </div>
</section>

<!-- Guest Arrival Section -->
<section class="px-8 py-32 bg-white">
    <div class="max-w-7xl mx-auto grid md:grid-cols-2 gap-20 items-center">
        <!-- Images -->
        <div class="space-y-4">
            <div class="relative">
                <div class="absolute -top-4 -left-4 w-32 h-32 border-2 border-t-2 border-stone-600/20"></div>
                <div class="space-y-4">
                    <img src="https://images.unsplash.com/photo-1519167758481-dc542fa137e3?w=276&h=276&fit=crop" alt="Checkin 1" class="w-full rounded-2xl shadow-lg">
                    <img src="https://images.unsplash.com/photo-1519189350785-b3674ca1ee34?w=276&h=276&fit=crop" alt="Checkin 2" class="w-full rounded-2xl shadow-lg">
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="space-y-6">
            <div>
                <p class="text-stone-600 text-xs font-normal uppercase tracking-wider">Frictionless Experience</p>
            </div>
            <h2 class="serif-font text-4xl font-normal text-stone-900">
                The Guest Arrival,<br/>Refined.
            </h2>
            <p class="text-stone-700 text-base leading-6">
                Say goodbye to messy clipboards and guest list confusion. HeritageEvents<br/>transforms the arrival ritual into a moment of hospitality. Guests simply<br/>present their bespoke digital pass, and our concierge-grade check-in desk<br/>handles the rest.
            </p>
            <div class="space-y-4 pt-4">
                <div class="flex gap-4 items-center">
                    <div class="w-3.5 h-3.5 rounded-full bg-stone-600 flex-shrink-0"></div>
                    <p class="text-stone-900 text-base">Instant multi-device list synchronization</p>
                </div>
                <div class="flex gap-4 items-center">
                    <div class="w-3.5 h-3.5 rounded-full bg-stone-600 flex-shrink-0"></div>
                    <p class="text-stone-900 text-base">VIP arrival notifications for organizers</p>
                </div>
                <div class="flex gap-4 items-center">
                    <div class="w-3.5 h-3.5 rounded-full bg-stone-600 flex-shrink-0"></div>
                    <p class="text-stone-900 text-base">Dynamic table assignments and dietary alerts</p>
                </div>
            </div>
            <button class="text-stone-600 text-sm font-normal uppercase tracking-wider pt-6 flex items-center gap-2 hover-lift">
                Explore Check-in Features
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 10l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>
    </div>
</section>

<!-- Gift & Souvenir Section -->
<section class="px-8 py-24 bg-stone-100">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden grid md:grid-cols-2">
            <!-- Content -->
            <div class="p-20 flex flex-col justify-between">
                <div>
                    <h2 class="serif-font text-4xl font-normal text-stone-900 mb-6">Souvenir & Gift Logistics</h2>
                    <p class="text-stone-700 text-base leading-6 mb-6">
                        Manage your event's generosity with editorial precision. Our tracking system handles everything from registry updates to physical gift distribution logs at the exit.
                    </p>
                </div>
                <div class="flex gap-6">
                    <div class="bg-gray-200 p-6 rounded-2xl">
                        <p class="serif-font text-3xl font-normal text-stone-600">250+</p>
                        <p class="text-stone-500 text-xs font-normal uppercase tracking-wide mt-2">Items Logged</p>
                    </div>
                    <div class="bg-gray-200 p-6 rounded-2xl">
                        <p class="serif-font text-3xl font-normal text-stone-600">100%</p>
                        <p class="text-stone-500 text-xs font-normal uppercase tracking-wide mt-2">Traceability</p>
                    </div>
                </div>
            </div>
            <!-- Image -->
            <div class="relative min-h-96">
                <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=608&h=436&fit=crop" alt="Gifts" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-stone-600/10 mix-blend-multiply"></div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="px-8 py-12 bg-stone-200">
    <div class="max-w-7xl mx-auto border-t border-stone-600/10 pt-12">
        <!-- Main Footer -->
        <div class="grid md:grid-cols-2 gap-6 mb-12">
            <div>
                <h3 class="serif-font text-2xl font-normal text-stone-600 mb-6">HeritageEvents</h3>
                <p class="text-stone-600 text-xs leading-4">© 2024 HeritageEvents Curator. Designed for meaningful gatherings.<br/>Masterfully managed for those who appreciate the finer details.</p>
            </div>
            <div class="flex justify-end">
                <div class="space-y-6">
                    <div class="flex gap-8">
                        <a href="#" class="text-stone-600 text-xs font-normal">Privacy Policy</a>
                        <a href="#" class="text-stone-600 text-xs font-normal">Terms of Service</a>
                        <a href="#" class="text-stone-600 text-xs font-normal">Heritage Standards</a>
                        <a href="#" class="text-stone-600 text-xs font-normal">Contact</a>
                    </div>
                    <div class="flex gap-4 justify-end">
                        <button class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center hover-lift">
                            <div class="w-3.5 h-4 bg-stone-600"></div>
                        </button>
                        <button class="w-10 h-10 bg-gray-200 rounded-full flex items-center justify-center hover-lift">
                            <div class="w-4 h-4 bg-stone-600"></div>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

@endsection
