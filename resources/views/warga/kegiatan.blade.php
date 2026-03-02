@extends('layouts.public')

@section('content')
<section class="relative py-20 bg-white min-h-screen">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-sm font-bold tracking-widest text-cyan-600 uppercase mb-3">Agenda & Fasilitas</h2>
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight mb-6">
                Kegiatan & <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-500 to-green-400">Layanan Warga</span>
            </h1>
            <p class="text-lg text-slate-600">
                Program rutin dan fasilitas yang kami sediakan untuk menunjang kesejahteraan, kesehatan, dan keamanan lingkungan RW 01.
            </p>
            <div class="w-24 h-1.5 bg-cyan-500 mx-auto rounded-full mt-8"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_4px_20px_rgb(0,0,0,0.03)] hover:shadow-[0_8px_30px_rgb(6,182,212,0.1)] transition-all duration-300 hover:-translate-y-1 group">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-cyan-50 text-cyan-500 rounded-2xl flex items-center justify-center group-hover:bg-cyan-500 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </div>
                    <span class="bg-slate-900 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Kesehatan</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Posyandu Balita & Lansia</h3>
                <p class="text-slate-600 text-sm mb-6 leading-relaxed">
                    Pemeriksaan kesehatan rutin, penimbangan balita, pemberian vitamin, dan kontrol tensi darah untuk warga lanjut usia.
                </p>
                <div class="pt-4 border-t border-slate-100/80">
                    <div class="flex items-center text-sm text-slate-500 mb-2">
                        <svg class="w-4 h-4 mr-2 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Setiap Tanggal 15 Pagi
                    </div>
                    <div class="flex items-center text-sm text-slate-500">
                        <svg class="w-4 h-4 mr-2 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                        Balai Warga RW 01
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_4px_20px_rgb(0,0,0,0.03)] hover:shadow-[0_8px_30px_rgb(34,197,94,0.1)] transition-all duration-300 hover:-translate-y-1 group">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-green-50 text-green-500 rounded-2xl flex items-center justify-center group-hover:bg-green-500 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                    </div>
                    <span class="bg-slate-900 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Lingkungan</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Bank Sampah "Asri"</h3>
                <p class="text-slate-600 text-sm mb-6 leading-relaxed">
                    Kumpulkan sampah daur ulang Anda (plastik, kardus, botol) untuk ditukar dengan nilai ekonomis sekaligus menjaga kebersihan lingkungan.
                </p>
                <div class="pt-4 border-t border-slate-100/80">
                    <div class="flex items-center text-sm text-slate-500 mb-2">
                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Minggu ke-2 & ke-4
                    </div>
                    <div class="flex items-center text-sm text-slate-500">
                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                        Pos Kamling RT 03
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_4px_20px_rgb(0,0,0,0.03)] hover:shadow-[0_8px_30px_rgb(15,23,42,0.1)] transition-all duration-300 hover:-translate-y-1 group">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-slate-100 text-slate-800 rounded-2xl flex items-center justify-center group-hover:bg-slate-800 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <span class="bg-cyan-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Keamanan</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Siskamling & CCTV</h3>
                <p class="text-slate-600 text-sm mb-6 leading-relaxed">
                    Sistem keamanan lingkungan terpadu yang melibatkan warga bergantian ronda malam, didukung oleh 12 titik kamera CCTV aktif 24 jam.
                </p>
                <div class="pt-4 border-t border-slate-100/80">
                    <div class="flex items-center text-sm text-slate-500 mb-2">
                        <svg class="w-4 h-4 mr-2 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Setiap Malam (Jadwal RT)
                    </div>
                    <div class="flex items-center text-sm text-slate-500">
                        <svg class="w-4 h-4 mr-2 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                        Pos Utama RW 01
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_4px_20px_rgb(0,0,0,0.03)] hover:shadow-[0_8px_30px_rgb(6,182,212,0.1)] transition-all duration-300 hover:-translate-y-1 group">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-cyan-50 text-cyan-500 rounded-2xl flex items-center justify-center group-hover:bg-cyan-500 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <span class="bg-slate-900 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Olahraga</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Senam Pagi Bersama</h3>
                <p class="text-slate-600 text-sm mb-6 leading-relaxed">
                    Kegiatan olahraga senam aerobik dan jantung sehat yang terbuka untuk seluruh warga untuk menjaga kebugaran tubuh.
                </p>
                <div class="pt-4 border-t border-slate-100/80">
                    <div class="flex items-center text-sm text-slate-500 mb-2">
                        <svg class="w-4 h-4 mr-2 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Minggu Pukul 06.30 WIB
                    </div>
                    <div class="flex items-center text-sm text-slate-500">
                        <svg class="w-4 h-4 mr-2 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                        Lapangan Fasum RW 01
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_4px_20px_rgb(0,0,0,0.03)] hover:shadow-[0_8px_30px_rgb(34,197,94,0.1)] transition-all duration-300 hover:-translate-y-1 group">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-green-50 text-green-500 rounded-2xl flex items-center justify-center group-hover:bg-green-500 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <span class="bg-slate-900 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Sosial</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">PKK & Dasa Wisma</h3>
                <p class="text-slate-600 text-sm mb-6 leading-relaxed">
                    Pemberdayaan ibu-ibu RW 01 melalui pelatihan keterampilan, UMKM rumahan, arisan rutin, dan penyuluhan keluarga sejahtera.
                </p>
                <div class="pt-4 border-t border-slate-100/80">
                    <div class="flex items-center text-sm text-slate-500 mb-2">
                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Jumat Minggu Pertama
                    </div>
                    <div class="flex items-center text-sm text-slate-500">
                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                        Balai Warga RW 01
                    </div>
                </div>
            </div>

            <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_4px_20px_rgb(0,0,0,0.03)] hover:shadow-[0_8px_30px_rgb(15,23,42,0.1)] transition-all duration-300 hover:-translate-y-1 group">
                <div class="flex justify-between items-start mb-6">
                    <div class="w-14 h-14 bg-slate-100 text-slate-800 rounded-2xl flex items-center justify-center group-hover:bg-slate-800 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </div>
                    <span class="bg-cyan-500 text-white text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Layanan</span>
                </div>
                <h3 class="text-xl font-bold text-slate-900 mb-3">Layanan Pengaduan</h3>
                <p class="text-slate-600 text-sm mb-6 leading-relaxed">
                    Pusat layanan cepat tanggap untuk menampung aspirasi, laporan fasilitas rusak, atau keluhan warga terkait lingkungan RW 01.
                </p>
                <div class="pt-4 border-t border-slate-100/80">
                    <div class="flex items-center text-sm text-slate-500 mb-2">
                        <svg class="w-4 h-4 mr-2 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Online 24 Jam via WhatsApp
                    </div>
                    <div class="flex items-center text-sm text-slate-500">
                        <svg class="w-4 h-4 mr-2 text-slate-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                        Hubungi Sekretaris RW
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
