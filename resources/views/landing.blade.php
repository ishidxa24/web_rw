@extends('layouts.public')

@section('content')
<section id="home" class="relative pt-32 pb-32 overflow-hidden min-h-[90vh] flex items-center">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 w-full">
        <div class="text-center max-w-4xl mx-auto">

            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/60 backdrop-blur-md text-cyan-800 font-semibold text-sm mb-8 shadow-sm border border-cyan-100/50">
                <span class="relative flex h-2.5 w-2.5">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-cyan-500"></span>
                </span>
                Portal Layanan Digital
            </div>

            <h1 class="text-5xl md:text-7xl font-extrabold text-slate-900 mb-6 tracking-tight leading-tight">
                Selamat Datang di <br class="hidden md:block" />
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-500 to-green-500">RW 01 Pegangsaan</span>
            </h1>

            <p class="text-lg md:text-xl text-slate-600 mb-14 leading-relaxed max-w-2xl mx-auto">
                Mewujudkan lingkungan yang aman, nyaman, dan harmonis. Website ini hadir sebagai pusat informasi dan pelayanan digital bagi seluruh warga.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">

            <div class="bg-white/80 backdrop-blur-xl border border-white p-8 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(6,182,212,0.15)] hover:-translate-y-2 transition-all duration-300 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-cyan-50 to-cyan-100 rounded-bl-[4rem] -z-10 transition-transform duration-500 group-hover:scale-125"></div>
                <div class="w-16 h-16 bg-white border border-cyan-100 rounded-2xl flex items-center justify-center mb-6 text-cyan-500 shadow-sm group-hover:bg-cyan-500 group-hover:text-white transition-colors duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h3 class="text-slate-500 font-medium text-lg mb-1">Total Warga</h3>
                <div class="flex items-baseline gap-2">
                    <span class="text-5xl font-black text-slate-800">{{ $totalWarga }}</span>
                    <span class="text-lg font-medium text-slate-400">Jiwa</span>
                </div>
            </div>

            <div class="bg-white/80 backdrop-blur-xl border border-white p-8 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(34,197,94,0.15)] hover:-translate-y-2 transition-all duration-300 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-bl-[4rem] -z-10 transition-transform duration-500 group-hover:scale-125"></div>
                <div class="w-16 h-16 bg-white border border-emerald-100 rounded-2xl flex items-center justify-center mb-6 text-emerald-500 shadow-sm group-hover:bg-emerald-500 group-hover:text-white transition-colors duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </div>
                <h3 class="text-slate-500 font-medium text-lg mb-1">Warga Tetap</h3>
                <div class="flex items-baseline gap-2">
                    <span class="text-5xl font-black text-slate-800">{{ $wargaTetap }}</span>
                    <span class="text-lg font-medium text-slate-400">Jiwa</span>
                </div>
            </div>

            <div class="bg-white/80 backdrop-blur-xl border border-white p-8 rounded-[2rem] shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:shadow-[0_8px_30px_rgb(15,23,42,0.15)] hover:-translate-y-2 transition-all duration-300 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-slate-100 to-slate-200 rounded-bl-[4rem] -z-10 transition-transform duration-500 group-hover:scale-125"></div>
                <div class="w-16 h-16 bg-white border border-slate-200 rounded-2xl flex items-center justify-center mb-6 text-slate-800 shadow-sm group-hover:bg-slate-800 group-hover:text-white transition-colors duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <h3 class="text-slate-500 font-medium text-lg mb-1">Warga Kontrak</h3>
                <div class="flex items-baseline gap-2">
                    <span class="text-5xl font-black text-slate-800">{{ $wargaKontrak }}</span>
                    <span class="text-lg font-medium text-slate-400">Jiwa</span>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
