<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Resmi RW 01 - Pegangsaan Dua</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .group:hover .group-hover\:block { display: block; }
        /* Animasi halus untuk dropdown */
        .dropdown-menu { transition: all 0.3s ease; transform: translateY(10px); opacity: 0; pointer-events: none; }
        .group:hover .dropdown-menu { transform: translateY(0); opacity: 1; pointer-events: auto; }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased pt-24 relative selection:bg-teal-200 selection:text-teal-900">

    <div class="fixed inset-0 w-full h-full overflow-hidden -z-10 pointer-events-none opacity-40">
        <div class="absolute top-[-5%] left-[10%] w-72 md:w-96 h-72 md:h-96 bg-cyan-200 rounded-full mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute top-[20%] right-[10%] w-72 md:w-96 h-72 md:h-96 bg-green-200 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
        <div class="absolute bottom-[-10%] left-[35%] w-72 md:w-96 h-72 md:h-96 bg-emerald-100 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000"></div>
    </div>
    <div id="preloader" class="fixed inset-0 z-[9999] bg-white flex flex-col items-center justify-center transition-opacity duration-700 ease-in-out">
        <div class="relative flex items-center justify-center">
            <div class="absolute animate-ping w-16 h-16 rounded-full bg-teal-400 opacity-40"></div>
            <div class="relative animate-spin rounded-full h-20 w-20 border-t-4 border-b-4 border-teal-600"></div>
        </div>
        <p class="mt-6 text-teal-700 font-semibold tracking-widest animate-pulse text-sm uppercase">Menyiapkan Ruang...</p>
    </div>

    <nav class="bg-white/80 backdrop-blur-lg border-b border-slate-200/80 text-slate-700 fixed top-0 w-full z-50 shadow-sm transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">

                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('landing') }}" class="font-extrabold text-2xl tracking-tight text-slate-800 flex items-center gap-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-teal-500 to-emerald-400 rounded-xl flex items-center justify-center text-white shadow-lg shadow-teal-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        </div>
                        <div>
                            RW <span class="text-teal-600">01</span>
                            <span class="text-slate-400 text-[10px] block font-bold uppercase tracking-widest mt-0.5">Pegangsaan Dua</span>
                        </div>
                    </a>
                </div>

                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-1 relative h-20 items-center">
                        <a href="{{ route('landing') }}" class="px-4 py-2 rounded-full font-medium text-sm transition-all duration-300 {{ request()->routeIs('landing') ? 'bg-teal-50 text-teal-700' : 'text-slate-500 hover:text-teal-600 hover:bg-slate-50' }}">Beranda</a>

                        <div class="relative group h-full flex items-center">
                            <button class="px-4 py-2 rounded-full font-medium text-sm inline-flex items-center transition-all duration-300 {{ request()->routeIs('profil', 'visimisi') ? 'bg-teal-50 text-teal-700' : 'text-slate-500 hover:text-teal-600 hover:bg-slate-50' }}">
                                Tentang Kami <svg class="w-4 h-4 ml-1 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>

                            <div class="dropdown-menu absolute left-0 top-full pt-3 w-52 z-50">
                                <div class="bg-white border border-slate-100 shadow-[0_10px_40px_rgb(0,0,0,0.08)] rounded-2xl py-2 overflow-hidden">
                                    <a href="{{ route('profil') }}" class="block px-5 py-2.5 text-sm text-slate-500 hover:bg-teal-50 hover:text-teal-700 font-medium transition-colors">Profil Wilayah</a>
                                    <a href="{{ route('visimisi') }}" class="block px-5 py-2.5 text-sm text-slate-500 hover:bg-teal-50 hover:text-teal-700 font-medium transition-colors">Visi & Misi</a>
                                </div>
                            </div>
                        </div>

                        <div class="relative group h-full flex items-center">
                            <button class="px-4 py-2 rounded-full font-medium text-sm inline-flex items-center transition-all duration-300 {{ request()->routeIs('struktur') ? 'bg-teal-50 text-teal-700' : 'text-slate-500 hover:text-teal-600 hover:bg-slate-50' }}">
                                Struktur <svg class="w-4 h-4 ml-1 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>

                            <div class="dropdown-menu absolute left-0 top-full pt-3 w-52 z-50">
                                <div class="bg-white border border-slate-100 shadow-[0_10px_40px_rgb(0,0,0,0.08)] rounded-2xl py-2 overflow-hidden">
                                    <a href="{{ route('struktur') }}#struktur-rw" class="block px-5 py-2.5 text-sm text-slate-500 hover:bg-teal-50 hover:text-teal-700 font-medium transition-colors">Pengurus RW</a>
                                    <a href="{{ route('struktur') }}#struktur-rt" class="block px-5 py-2.5 text-sm text-slate-500 hover:bg-teal-50 hover:text-teal-700 font-medium transition-colors">Ketua RT</a>
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('kegiatan') }}" class="px-4 py-2 rounded-full font-medium text-sm transition-all duration-300 {{ request()->routeIs('kegiatan') ? 'bg-teal-50 text-teal-700' : 'text-slate-500 hover:text-teal-600 hover:bg-slate-50' }}">Pelayanan & Kegiatan</a>
                        <a href="{{ route('administrasi') }}" class="px-4 py-2 rounded-full font-medium text-sm transition-all duration-300 {{ request()->routeIs('administrasi') ? 'bg-teal-50 text-teal-700' : 'text-slate-500 hover:text-teal-600 hover:bg-slate-50' }}">Administrasi</a>
                    </div>
                </div>

                <div class="hidden md:block">
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ route('warga.index') }}" class="bg-gradient-to-r from-teal-600 to-emerald-500 hover:from-teal-700 hover:to-emerald-600 text-white text-sm font-semibold py-2.5 px-6 rounded-full shadow-md shadow-teal-500/30 transition-all flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                Dashboard Pengurus
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold py-2.5 px-6 rounded-full shadow-md transition-all">
                                Login Pengurus
                            </a>
                        @endauth
                    @endif
                </div>

            </div>
        </div>
    </nav>

    <main class="min-h-screen">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 mt-20 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <div class="w-12 h-12 bg-teal-100 text-teal-600 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Sekretariat RW 01</h3>
            <p class="text-slate-500 mb-8 max-w-md mx-auto">Jl. Kelapa Lilin Raya No. 1A, Pegangsaan Dua, Kelapa Gading, Jakarta Utara.</p>
            <div class="border-t border-slate-100 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-sm text-slate-400">© 2026 Web_RW Project. Hak Cipta Dilindungi.</p>
                <div class="flex space-x-4">
                    <span class="text-sm text-slate-400 hover:text-teal-600 cursor-pointer transition">Kebijakan Privasi</span>
                    <span class="text-sm text-slate-400 hover:text-teal-600 cursor-pointer transition">Bantuan</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const preloader = document.getElementById('preloader');
            if (!sessionStorage.getItem('preloaderShown')) {
                window.addEventListener('load', function () {
                    setTimeout(function () {
                        preloader.classList.add('opacity-0');
                        setTimeout(function () {
                            preloader.style.display = 'none';
                            sessionStorage.setItem('preloaderShown', 'true');
                        }, 700);
                    }, 1000);
                });
            } else {
                preloader.style.display = 'none';
            }
        });
    </script>
</body>
</html>
