<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor - Evently Curator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Liberation+Serif&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Manrope', sans-serif; background-color: #ffffff; }
        .serif-font { font-family: 'Liberation Serif', serif; }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-stone-900">

    <aside class="w-64 bg-[#f8f6f4] h-full flex flex-col shadow-[4px_0_24px_rgba(0,0,0,0.02)] z-20 flex-shrink-0">
        <div class="p-8 pb-4">
            <h1 class="serif-font text-2xl text-[#8b7355] mb-1">Evently</h1>
            <p class="text-[10px] text-stone-500 font-bold uppercase tracking-widest">Curator</p>
        </div>

        <nav class="flex-1 px-4 pt-6 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 bg-white rounded-xl shadow-sm text-[#7a5d47] font-bold">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                Dasbor
            </a>
            <a href="{{ route('events.index') }}" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Acara
            </a>
            <a href="{{ route('guests.index') }}" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                Daftar Tamu
            </a>
            <a href="{{ route('invitation-templates.home') }}" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Templat Undangan
            </a>
            <a href="{{ route('scanners.index') }}" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2a2 2 0 002-2v-6a2 2 0 00-2-2h-2m0 10V4a2 2 0 00-2-2h-8a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2z"></path></svg>
                Kelola Scanner
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                Laporan
            </a>
        </nav>

        <div class="p-4 border-t border-stone-200 space-y-2">
            <a href="#" class="flex items-center gap-3 px-4 py-3 text-stone-600 hover:bg-stone-200/50 rounded-xl transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Pusat Bantuan
            </a>
            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 bg-[#7a5d47] text-white rounded-xl hover:bg-[#6a4f3d] transition-colors font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full overflow-hidden bg-white">
        
        <header class="h-20 px-10 flex items-center justify-end flex-shrink-0">
            <div class="flex items-center gap-4">
                <div class="text-right">
                    <p class="text-sm font-bold text-stone-900">Eleanor Vance</p>
                    <p class="text-[10px] font-bold text-stone-500 uppercase tracking-widest">Kurator Utama</p>
                </div>
                <img src="https://ui-avatars.com/api/?name=Eleanor+Vance&background=1c1917&color=fff" alt="Profile" class="w-10 h-10 rounded-full border border-stone-200">
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-10 pt-4">
            
            <div class="mb-10">
                <h2 class="font-bold text-4xl text-stone-900 mb-2">Selamat datang kembali, Kurator.</h2>
                <p class="text-stone-500 text-base">Berikut adalah ringkasan acara Anda untuk tanggal 12 Juni 2024.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                
                <div class="bg-[#fceded] rounded-2xl p-6 flex flex-col justify-between h-40">
                    <p class="text-[10px] font-bold text-stone-600 uppercase tracking-widest">Total Acara yang Dikelola</p>
                    <div class="flex items-end gap-3">
                        <span class="font-bold text-6xl text-[#7a5d47]">42</span>
                        <span class="text-xs font-bold text-[#7a5d47] mb-2">+3 minggu ini</span>
                    </div>
                </div>

                <div class="bg-[#7a5d47] rounded-2xl p-6 flex flex-col justify-between h-40 shadow-lg shadow-[#7a5d47]/20">
                    <p class="text-[10px] font-bold text-white/80 uppercase tracking-widest">Basis Tamu Aktif</p>
                    <span class="font-bold text-6xl text-white">1.284</span>
                </div>

                <div class="bg-[#ccfbf1] rounded-2xl p-6 flex items-center justify-between h-40">
                    <div class="flex flex-col justify-between h-full">
                        <p class="text-[10px] font-bold text-teal-800 uppercase tracking-widest">Rata-Rata<br>Kehadiran Tamu</p>
                        <span class="font-bold text-6xl text-teal-900">88<span class="text-3xl">%</span></span>
                    </div>
                    <div class="relative w-20 h-20 flex items-center justify-center">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 36 36">
                            <path class="text-teal-200" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                            <path class="text-teal-600" stroke-dasharray="88, 100" stroke-width="3" stroke="currentColor" fill="none" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" />
                        </svg>
                        <span class="absolute text-teal-900 font-bold text-xs">QR</span>
                    </div>
                </div>

                <div class="bg-[#fed7aa] rounded-2xl p-6 flex flex-col justify-between h-40">
                    <p class="text-[10px] font-bold text-orange-800 uppercase tracking-widest">Suvenir yang Dibagikan</p>
                    <div>
                        <span class="font-bold text-6xl text-orange-950 block leading-tight">942</span>
                        <span class="inline-block px-2 py-1 bg-orange-900/10 text-orange-800 text-[10px] font-bold rounded uppercase">Target 80%</span>
                    </div>
                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="lg:col-span-2">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="font-bold text-2xl text-stone-900">Jejak Acara</h3>
                        <a href="{{ route('events.index') }}" class="text-sm font-bold text-stone-500 hover:text-stone-900 uppercase tracking-widest underline">Lihat Arsip</a>
                    </div>

                    <div class="bg-[#faf9f8] rounded-2xl overflow-hidden border border-stone-200/60">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-stone-200/50 text-[10px] font-bold text-stone-500 uppercase tracking-widest border-b border-stone-200/60">
                                    <th class="px-6 py-4 font-bold">Acara</th>
                                    <th class="px-6 py-4 font-bold">Kehadiran Tamu</th>
                                    <th class="px-6 py-4 font-bold">Status</th>
                                    <th class="px-6 py-4 text-right font-bold">Aktivitas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-stone-200/60">
                                <tr class="hover:bg-white transition-colors">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-12 bg-stone-200 rounded-lg flex items-center justify-center text-stone-500">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                            </div>
                                            <div>
                                                <p class="font-bold text-sm text-stone-900">Daud dan Rosa Intimate Wedding</p>
                                                <p class="text-xs text-stone-500 mt-0.5">Convention Hall A • 14 Juni</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="font-bold text-2xl text-stone-900">450</span>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="inline-block px-3 py-1 bg-blue-100 text-blue-700 text-[10px] font-bold rounded-full uppercase">Aktif</span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <div class="flex justify-end -space-x-2">
                                            <img class="w-8 h-8 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?img=11" alt="Avatar">
                                            <img class="w-8 h-8 rounded-full border-2 border-white" src="https://i.pravatar.cc/100?img=12" alt="Avatar">
                                            <div class="w-8 h-8 rounded-full border-2 border-white bg-[#7a5d47] flex items-center justify-center text-[10px] font-bold text-white z-10">+42</div>
                                        </div>
                                    </td>
                                </tr>
                                <tr class="hover:bg-white transition-colors">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-12 bg-stone-200 rounded-lg flex items-center justify-center text-stone-500">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                                            </div>
                                            <div>
                                                <p class="font-bold text-sm text-stone-900">Class of 2024 Graduation</p>
                                                <p class="text-xs text-stone-500 mt-0.5">Ivy Ridge University • 18 Juni</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="font-bold text-2xl text-stone-900">820</span>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="inline-block px-3 py-1 bg-stone-200 text-stone-600 text-[10px] font-bold rounded-full uppercase">Draf</span>
                                    </td>
                                    <td class="px-6 py-5 text-right">
                                        <span class="text-xs font-bold text-stone-500">Menunggu RSVP</span>
                                    </td>
                                </tr>
                                <tr class="hover:bg-white transition-colors">
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">
                                            <div class="w-10 h-12 bg-stone-200 rounded-lg flex items-center justify-center text-stone-500">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                            </div>
                                            <div>
                                                <p class="font-bold text-sm text-stone-900">Miller Family Reunion</p>
                                                <p class="text-xs text-stone-500 mt-0.5">Sunset Estate • 22 Juni</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="font-bold text-2xl text-stone-900">120</span>
                                    </td>
                                    <td class="px-6 py-5">
                                        <span class="inline-block px-3 py-1 bg-orange-100 text-orange-700 text-[10px] font-bold rounded-full uppercase">Siap</span>
                                    </td>
                                    <td class="px-6 py-5 text-right flex justify-end">
                                        <svg class="w-6 h-6 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
 
                <div class="space-y-6">
                    
                    <div>
                        <h3 class="font-bold text-2xl text-stone-900 mb-6">Jurnal Aktivitas</h3>
                        <div class="bg-stone-50/80 backdrop-blur-sm border border-stone-200 rounded-2xl p-6">
                            
                            <div class="space-y-6 relative before:absolute before:inset-0 before:ml-5 before:-translate-x-px md:before:mx-auto md:before:translate-x-0 before:h-full before:w-0.5 before:bg-gradient-to-b before:from-transparent before:via-stone-300 before:to-transparent mb-6">
                                
                                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-white bg-white shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 shadow-sm z-10">
                                        <img class="w-full h-full rounded-full" src="https://i.pravatar.cc/100?img=5" alt="Avatar">
                                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-[#7a5d47] border-2 border-white rounded-full"></div>
                                    </div>
                                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] pl-4 md:pl-0 md:group-odd:pr-4 md:group-even:pl-4">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-bold text-stone-900">Diana Ross</p>
                                            <button class="text-stone-400 hover:text-stone-600">•••</button>
                                        </div>
                                        <p class="text-[10px] font-bold text-stone-500 uppercase tracking-wide mt-1">Melakukan check-in di Miller Reunion</p>
                                        <p class="text-[10px] text-stone-400 mt-1">2 MENIT YANG LALU</p>
                                    </div>
                                </div>
 
                                <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-white bg-white shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 shadow-sm z-10">
                                        <img class="w-full h-full rounded-full" src="https://i.pravatar.cc/100?img=11" alt="Avatar">
                                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-stone-600 border-2 border-white rounded-full"></div>
                                    </div>
                                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] pl-4 md:pl-0 md:group-odd:pr-4 md:group-even:pl-4">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-bold text-stone-900">Marcus Thorne</p>
                                            <button class="text-stone-400 hover:text-stone-600">•••</button>
                                        </div>
                                        <p class="text-[10px] font-bold text-stone-500 uppercase tracking-wide mt-1">Menerima Suvenir "Tech Gold"</p>
                                        <p class="text-[10px] text-stone-400 mt-1">14 MENIT YANG LALU</p>
                                    </div>
                                </div>
 
                                 <div class="relative flex items-center justify-between md:justify-normal md:odd:flex-row-reverse group is-active">
                                    <div class="flex items-center justify-center w-10 h-10 rounded-full border-4 border-white bg-white shrink-0 md:order-1 md:group-odd:-translate-x-1/2 md:group-even:translate-x-1/2 shadow-sm z-10">
                                        <img class="w-full h-full rounded-full" src="https://i.pravatar.cc/100?img=9" alt="Avatar">
                                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-[#7a5d47] border-2 border-white rounded-full"></div>
                                    </div>
                                    <div class="w-[calc(100%-4rem)] md:w-[calc(50%-2.5rem)] pl-4 md:pl-0 md:group-odd:pr-4 md:group-even:pl-4">
                                        <div class="flex items-center justify-between">
                                            <p class="text-sm font-bold text-stone-900">Lydia Grey</p>
                                            <button class="text-stone-400 hover:text-stone-600">•••</button>
                                        </div>
                                        <p class="text-[10px] font-bold text-stone-500 uppercase tracking-wide mt-1">Melakukan check-in di Miller Reunion</p>
                                        <p class="text-[10px] text-stone-400 mt-1">28 MENIT YANG LALU</p>
                                    </div>
                                </div>
 
                            </div>
 
                            <button class="w-full py-3 bg-stone-200/50 hover:bg-stone-200 text-stone-600 text-[10px] font-bold uppercase tracking-widest rounded-xl transition-colors">
                                Lihat Semua Aktivitas
                            </button>
                        </div>
                    </div>
 
                    <a href="{{ route('events.create') }}" class="relative bg-[#7a5d47] rounded-2xl p-8 overflow-hidden group hover:shadow-lg transition-shadow cursor-pointer block">
                        <div class="absolute -right-8 -top-8 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                        <div class="relative z-10">
                            <h4 class="font-bold text-2xl text-white mb-6">Rencanakan babak baru<br>acara Anda.</h4>
                            <div class="flex items-center gap-2 text-white border-b border-white/30 pb-2 w-max group-hover:border-white transition-colors">
                                <span class="text-[10px] font-bold uppercase tracking-widest">Buat Acara</span>
                                <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </div>
                        </div>
                    </a>
 
                </div>
            </div>
 
        </div>
 
    </main>
 
    <button class="fixed bottom-8 right-8 w-14 h-14 bg-[#7a5d47] text-white rounded-full shadow-xl shadow-[#7a5d47]/30 flex items-center justify-center hover:scale-105 active:scale-95 transition-all lg:hidden z-50">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
    </button>
 
</body>
</html>