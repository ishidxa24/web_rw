@extends('layouts.public')

@section('content')
<section class="relative py-20 bg-slate-50 min-h-screen overflow-hidden">

    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full overflow-hidden -z-10 pointer-events-none opacity-40">
        <div class="absolute top-[10%] right-[5%] w-96 h-96 bg-teal-200 rounded-full mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute bottom-[10%] left-[10%] w-96 h-96 bg-emerald-200 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-sm font-bold tracking-widest text-teal-600 uppercase mb-3">Arah & Tujuan Kami</h2>
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight">
                Visi & Misi <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-teal-600 to-emerald-500">RW 01 Pegangsaan Dua</span>
            </h1>
            <div class="w-24 h-1.5 bg-gradient-to-r from-teal-500 to-emerald-400 mx-auto rounded-full mt-6"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">

            <div class="bg-white rounded-[2.5rem] p-8 md:p-10 shadow-[0_8px_30px_rgb(0,0,0,0.06)] border border-slate-100 relative overflow-hidden group hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] transition-all duration-300 hover:-translate-y-1">
                <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-teal-50/50 to-teal-100/50 rounded-bl-[5rem] -z-10 transition-transform duration-500 group-hover:scale-110"></div>

                <div class="w-20 h-20 bg-teal-100/80 text-teal-600 rounded-2xl flex items-center justify-center mb-8 shadow-sm group-hover:bg-teal-600 group-hover:text-white transition-colors duration-300">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                </div>

                <h3 class="text-3xl font-bold text-slate-800 mb-6 flex items-center">
                    Visi Kami
                    <div class="ml-4 h-px flex-grow bg-slate-200"></div>
                </h3>

                <blockquote class="text-xl md:text-2xl text-slate-600 italic leading-relaxed font-medium relative z-10 px-4 border-l-4 border-teal-400 bg-teal-50/30 py-4 rounded-r-xl">
                    "Terwujudnya lingkungan RW 01 yang <span class="text-teal-700 font-bold">Religius, Aman, Bersih, dan Guyub Rukun</span> berbasis gotong royong."
                </blockquote>
            </div>

            <div class="bg-white rounded-[2.5rem] p-8 md:p-10 shadow-[0_8px_30px_rgb(0,0,0,0.06)] border border-slate-100 relative overflow-hidden group hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] transition-all duration-300 hover:-translate-y-1 mt-0 md:mt-12">
                <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-emerald-50/50 to-emerald-100/50 rounded-bl-[5rem] -z-10 transition-transform duration-500 group-hover:scale-110"></div>

                <div class="w-20 h-20 bg-emerald-100/80 text-emerald-600 rounded-2xl flex items-center justify-center mb-8 shadow-sm group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                </div>

                <h3 class="text-3xl font-bold text-slate-800 mb-6 flex items-center">
                    Misi Kami
                    <div class="ml-4 h-px flex-grow bg-slate-200"></div>
                </h3>

                <ul class="space-y-5 relative z-10">
                    <li class="flex items-start gap-4 group/item">
                        <div class="flex-shrink-0 w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mt-0.5 group-hover/item:bg-emerald-600 group-hover/item:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <p class="text-lg text-slate-600 leading-relaxed">Meningkatkan pelayanan administrasi yang <span class="font-semibold text-slate-800">cepat dan transparan</span> bagi seluruh warga.</p>
                    </li>
                    <li class="flex items-start gap-4 group/item">
                        <div class="flex-shrink-0 w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mt-0.5 group-hover/item:bg-emerald-600 group-hover/item:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <p class="text-lg text-slate-600 leading-relaxed">Mengaktifkan siskamling dan optimalisasi <span class="font-semibold text-slate-800">pemantauan CCTV</span> untuk keamanan lingkungan.</p>
                    </li>
                    <li class="flex items-start gap-4 group/item">
                        <div class="flex-shrink-0 w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mt-0.5 group-hover/item:bg-emerald-600 group-hover/item:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <p class="text-lg text-slate-600 leading-relaxed">Mengadakan kegiatan <span class="font-semibold text-slate-800">sosial dan keagamaan</span> rutin untuk mempererat silaturahmi.</p>
                    </li>
                    <li class="flex items-start gap-4 group/item">
                        <div class="flex-shrink-0 w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mt-0.5 group-hover/item:bg-emerald-600 group-hover/item:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <p class="text-lg text-slate-600 leading-relaxed">Menjaga kebersihan lingkungan melalui program <span class="font-semibold text-slate-800">pengelolaan sampah mandiri</span> dan kerja bakti.</p>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</section>
@endsection
