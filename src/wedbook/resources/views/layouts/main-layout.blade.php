<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dasbor') — Evently</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500&display=swap" rel="stylesheet">

    {{-- Tailwind CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Font Awesome — aktifkan jika ada halaman yang masih membutuhkan ikon FA --}}
    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"> --}}

    <style>
        /* ── Design Tokens ─────────────────────────────────── */
        :root {
            /* Brand */
            --brand:            #8B5A2B;
            --brand-hover:      #7A4F25;
            --brand-light:      #F5EDE0;
            --brand-border:     #D6C4A8;

            /* Layout */
            --page-bg:          #FAF9F7;
            --card-bg:          #FFFFFF;
            --border:           #E7E5E4;
            --border-subtle:    #F5F5F4;

            /* Tipografi */
            --text-main:        #1C1917;
            --text-muted:       #78716C;
            --text-hint:        #A8A29E;

            /* Status */
            --success-bg:       #D1FAE5;
            --success-text:     #065F46;
            --warning-bg:       #FEF3C7;
            --warning-text:     #92400E;
            --error-bg:         #FEE2E2;
            --error-text:       #991B1B;
            --info-bg:          #EFF6FF;
            --info-text:        #1E40AF;

            /* Aksen per jenis acara */
            --c-pernikahan:     #EC4899;
            --c-pernikahan-bg:  #FDF2F8;
            --c-pernikahan-text:#9D174D;
            --c-graduation:     #3B82F6;
            --c-graduation-bg:  #EFF6FF;
            --c-graduation-text:#1E40AF;
            --c-ulang-tahun:    #F97316;
            --c-ulang-tahun-bg: #FFF7ED;
            --c-ulang-tahun-text:#C2410C;
            --c-seminar:        #22C55E;
            --c-seminar-bg:     #F0FDF4;
            --c-seminar-text:   #166534;
            --c-rapat:          #8B5CF6;
            --c-rapat-bg:       #F5F3FF;
            --c-rapat-text:     #5B21B6;
        }

        /* ── Tipografi Dasar ───────────────────────────────── */
        * { font-family: 'Manrope', ui-sans-serif, system-ui, sans-serif; }
        body { background: var(--page-bg); color: var(--text-main); }
        .serif { font-family: 'Playfair Display', Georgia, serif; }

        /* ── Scrollbar ─────────────────────────────────────── */
        ::-webkit-scrollbar { width: 4px; height: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 99px; }

        /* ── Komponen Global ───────────────────────────────── */

        /* Tombol utama */
        .btn-brand {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            background: var(--brand);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: opacity .15s, transform .1s;
            text-decoration: none;
        }
        .btn-brand:hover  { opacity: .88; }
        .btn-brand:active { transform: scale(.97); }

        /* Tombol sekunder (outline) */
        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            background: #fff;
            color: var(--text-main);
            font-size: 14px;
            font-weight: 700;
            border-radius: 12px;
            border: 1px solid var(--border);
            cursor: pointer;
            transition: border-color .15s, background .15s;
            text-decoration: none;
        }
        .btn-outline:hover  { border-color: var(--brand); background: var(--brand-light); }
        .btn-outline:active { transform: scale(.97); }

        /* Tombol bahaya */
        .btn-danger {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            background: #fee2e2;
            color: #991b1b;
            font-size: 14px;
            font-weight: 700;
            border-radius: 12px;
            border: 1px solid #fecaca;
            cursor: pointer;
            transition: background .15s;
            text-decoration: none;
        }
        .btn-danger:hover { background: #fecaca; }

        /* Tombol sukses (ekspor, impor) */
        .btn-success {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            background: var(--brand-light);
            color: var(--brand);
            font-size: 14px;
            font-weight: 700;
            border-radius: 12px;
            border: 1px solid var(--brand-border);
            cursor: pointer;
            transition: background .15s;
            text-decoration: none;
        }
        .btn-success:hover { background: #ead5bc; }

        /* Card */
        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }
        .card-hover {
            transition: box-shadow .2s, transform .2s;
        }
        .card-hover:hover {
            box-shadow: 0 8px 24px -8px rgba(0,0,0,.1);
            transform: translateY(-2px);
        }

        /* Badge status */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 99px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }
        .badge-aktif      { background: var(--success-bg);  color: var(--success-text); }
        .badge-draf       { background: var(--border-subtle); color: var(--text-muted); }
        .badge-menunggu   { background: var(--warning-bg);  color: var(--warning-text); }
        .badge-selesai    { background: var(--brand-light); color: var(--brand); }
        .badge-dibatalkan { background: var(--error-bg);    color: var(--error-text); }

        /* Input form */
        .form-input {
            width: 100%;
            padding: 10px 14px;
            background: #FAFAF9;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 14px;
            color: var(--text-main);
            transition: border-color .15s, box-shadow .15s;
            outline: none;
        }
        .form-input:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(139,90,43,.1);
        }
        .form-input::placeholder { color: var(--text-hint); }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .07em;
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .form-select {
            width: 100%;
            padding: 10px 14px;
            background: #FAFAF9;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-size: 14px;
            color: var(--text-main);
            outline: none;
            cursor: pointer;
            transition: border-color .15s;
        }
        .form-select:focus { border-color: var(--brand); }

        /* Tabel */
        .table-container {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }
        .table-head th {
            padding: 12px 24px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--text-hint);
            background: #FAFAF9;
            border-bottom: 1px solid var(--border);
        }
        .table-row {
            transition: background .15s;
            border-bottom: 1px solid var(--border-subtle);
        }
        .table-row:last-child { border-bottom: none; }
        .table-row:hover { background: var(--brand-light)/30; }
        .table-row td { padding: 14px 24px; font-size: 14px; color: var(--text-main); }

        /* Alert / notifikasi */
        .alert {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 12px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .alert-success { background: var(--success-bg); color: var(--success-text); border-left: 4px solid #10b981; }
        .alert-error   { background: var(--error-bg);   color: var(--error-text);   border-left: 4px solid #ef4444; }
        .alert-warning { background: var(--warning-bg); color: var(--warning-text); border-left: 4px solid #f59e0b; }
        .alert-info    { background: var(--info-bg);    color: var(--info-text);    border-left: 4px solid #3b82f6; }

        /* Garis aksen section header */
        .section-bar {
            display: inline-block;
            width: 4px;
            height: 18px;
            background: var(--brand);
            border-radius: 99px;
            margin-right: 8px;
            vertical-align: middle;
        }

        /* Row hover di tabel/list */
        .row-hover:hover { background: var(--brand-light); cursor: pointer; }

        /* Aksi ikon (edit/hapus) */
        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border);
            background: #fff;
            cursor: pointer;
            transition: background .15s, border-color .15s;
            color: var(--text-muted);
            text-decoration: none;
        }
        .action-btn:hover { border-color: var(--brand); color: var(--brand); background: var(--brand-light); }
        .action-btn.danger:hover { border-color: #ef4444; color: #ef4444; background: #fee2e2; }

        /* Pagination */
        .page-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text-muted);
            cursor: pointer;
            transition: all .15s;
            text-decoration: none;
        }
        .page-btn:hover   { border-color: var(--brand); color: var(--brand); }
        .page-btn.active  { background: var(--brand); color: #fff; border-color: var(--brand); }
        .page-btn.disabled { opacity: .4; pointer-events: none; }

        @yield('styles')
    </style>
</head>

<body class="flex h-screen overflow-hidden" style="background:var(--page-bg);">

    <x-sidebar :subtitle="$sidebarSubtitle ?? 'Pengelola Acara'" />

    <main class="flex-1 flex flex-col h-full overflow-hidden" style="background:var(--page-bg);">

        {{-- ── Tajuk Halaman ───────────────────────────────── --}}
        <header class="h-16 px-8 flex items-center justify-between flex-shrink-0 bg-white"
                style="border-bottom:1px solid var(--border); flex-shrink:0;">
            @yield('header')
        </header>

        {{-- ── Konten ──────────────────────────────────────── --}}
        <div class="flex-1 overflow-y-auto p-8">

            {{-- Notifikasi sukses --}}
            @if(session('success'))
            <div class="alert alert-success mb-6">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            {{-- Notifikasi error --}}
            @if(session('error'))
            <div class="alert alert-error mb-6">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            {{-- Notifikasi peringatan --}}
            @if(session('warning'))
            <div class="alert alert-warning mb-6">
                <i class="fas fa-triangle-exclamation"></i>
                <span>{{ session('warning') }}</span>
            </div>
            @endif

            {{-- Validasi error form --}}
            @if($errors->any())
            <div class="alert alert-error mb-6">
                <i class="fas fa-exclamation-circle flex-shrink-0"></i>
                <div>
                    <p class="font-bold mb-1">Terdapat kesalahan pada formulir:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                        <li class="text-sm">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            @yield('content')
        </div>

    </main>

    @stack('scripts')

</body>
</html>