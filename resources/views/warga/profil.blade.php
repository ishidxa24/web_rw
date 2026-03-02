@extends('layouts.public')

@section('content')
<section class="relative py-20 bg-white min-h-screen overflow-hidden">

    <div class="absolute top-0 right-0 -translate-y-12 translate-x-1/3 w-96 h-96 bg-cyan-50 rounded-full mix-blend-multiply filter blur-3xl opacity-70 -z-10"></div>
    <div class="absolute bottom-0 left-0 translate-y-1/3 -translate-x-1/3 w-96 h-96 bg-green-50 rounded-full mix-blend-multiply filter blur-3xl opacity-70 -z-10"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="text-center max-w-3xl mx-auto mb-16 md:mb-20">
            <h2 class="text-sm font-bold tracking-widest text-cyan-600 uppercase mb-3">Tentang Lingkungan</h2>
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight mb-6">
                Profil <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-500 to-green-400">Wilayah Kami</span>
            </h1>
            <div class="w-24 h-1.5 bg-gradient-to-r from-cyan-500 to-green-400 mx-auto rounded-full mt-6"></div>
        </div>

        <div class="flex flex-col lg:flex-row items-center gap-12 lg:gap-20">

            <div class="lg:w-1/2 w-full">
                <h3 class="text-3xl font-bold text-slate-800 mb-6 relative inline-block">
                    RW 01 Pegangsaan Dua
                    <div class="absolute -bottom-2 left-0 w-1/3 h-1 bg-cyan-200 rounded-full"></div>
                </h3>

                <p class="text-lg text-slate-600 leading-relaxed mb-10">
                    Terletak di pusat Kecamatan Kelapa Gading, Jakarta Utara. Wilayah kami terdiri dari 7 RT dengan karakteristik lingkungan yang asri, aman, dan tata letak geografis yang sangat strategis, berdekatan dengan pusat perbelanjaan, sekolah, dan akses tol utama.
                </p>

                <div class="space-y-4">

                    <div class="flex items-center p-5 bg-slate-50 rounded-2xl border border-slate-100 hover:border-cyan-200 hover:shadow-md hover:shadow-cyan-500/5 transition-all duration-300 group">
                        <div class="w-14 h-14 bg-white text-cyan-500 rounded-xl flex items-center justify-center shadow-sm mr-5 group-hover:bg-cyan-500 group-hover:text-white transition-colors duration-300 shrink-0">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Luas Wilayah</p>
                            <p class="text-lg font-extrabold text-slate-800">± 5 Hektar</p>
                        </div>
                    </div>

                    <div class="flex items-center p-5 bg-slate-50 rounded-2xl border border-slate-100 hover:border-green-200 hover:shadow-md hover:shadow-green-500/5 transition-all duration-300 group">
                        <div class="w-14 h-14 bg-white text-green-500 rounded-xl flex items-center justify-center shadow-sm mr-5 group-hover:bg-green-500 group-hover:text-white transition-colors duration-300 shrink-0">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Batas Utara</p>
                            <p class="text-lg font-extrabold text-slate-800">RW 02 Pegangsaan</p>
                        </div>
                    </div>

                    <div class="flex items-center p-5 bg-slate-50 rounded-2xl border border-slate-100 hover:border-cyan-200 hover:shadow-md hover:shadow-cyan-500/5 transition-all duration-300 group">
                        <div class="w-14 h-14 bg-white text-cyan-600 rounded-xl flex items-center justify-center shadow-sm mr-5 group-hover:bg-cyan-600 group-hover:text-white transition-colors duration-300 shrink-0">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Batas Selatan</p>
                            <p class="text-lg font-extrabold text-slate-800">Jalan Raya Boulevard</p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="lg:w-1/2 w-full">
                <div class="relative rounded-[2.5rem] overflow-hidden shadow-[0_20px_50px_rgb(0,0,0,0.07)] border-[6px] border-white group bg-slate-100">

                    <div class="absolute -inset-4 bg-gradient-to-tr from-cyan-300 to-green-300 opacity-30 blur-2xl group-hover:opacity-50 transition-opacity duration-500 -z-10"></div>

                    <div class="relative h-[450px] w-full rounded-[2rem] overflow-hidden">
                        <iframe
                            src="https://maps.google.com/maps?q=Kelapa+Gading,+Jakarta+Utara&t=&z=14&ie=UTF8&iwloc=&output=embed"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            class="grayscale-[30%] contrast-110 group-hover:grayscale-0 transition-all duration-700">
                        </iframe>
                    </div>

                    <div class="absolute bottom-6 left-6 right-6 bg-white/90 backdrop-blur-md p-4 rounded-2xl shadow-lg border border-white/50 flex items-center justify-between transform translate-y-2 opacity-90 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-500">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-cyan-100 text-cyan-600 rounded-full flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-800">Titik Koordinat RW</p>
                                <p class="text-xs text-slate-500">Kelapa Gading, Jakarta Utara</p>
                            </div>
                        </div>
                        <a href="https://maps.google.com/?q=Kelapa+Gading,+Jakarta+Utara" target="_blank" class="px-4 py-2 bg-slate-900 hover:bg-cyan-600 text-white text-xs font-bold rounded-xl transition-colors whitespace-nowrap hidden sm:block">
                            Buka Map
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
