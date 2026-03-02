@extends('layouts.public')

@section('content')
<section class="relative py-20 bg-slate-50 min-h-screen">

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        <div class="text-center max-w-3xl mx-auto mb-16">
            <h2 class="text-sm font-bold tracking-widest text-cyan-600 uppercase mb-3">Pusat Layanan</h2>
            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-900 tracking-tight mb-6">
                Persyaratan <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-500 to-green-400">Administrasi</span>
            </h1>
            <p class="text-lg text-slate-600">
                Panduan lengkap dokumen yang perlu disiapkan oleh warga untuk berbagai keperluan administrasi kependudukan.
            </p>
            <div class="w-24 h-1.5 bg-cyan-500 mx-auto rounded-full mt-8"></div>
        </div>

        <div class="space-y-4">

            <div class="bg-white rounded-2xl p-6 shadow-[0_4px_20px_rgb(0,0,0,0.03)] border border-slate-100 flex flex-col md:flex-row gap-6 items-start hover:shadow-lg hover:shadow-cyan-500/10 transition-all duration-300 group">
                <div class="w-16 h-16 bg-gradient-to-br from-cyan-50 to-emerald-50 text-cyan-600 rounded-2xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div class="flex-grow">
                    <h3 class="text-xl font-bold text-slate-800 mb-3 group-hover:text-cyan-600 transition-colors">Surat Pengantar RT/RW</h3>
                    <ul class="space-y-2">
                        <li class="flex items-start text-slate-600 text-sm">
                            <svg class="w-5 h-5 text-green-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Fotocopy KTP & Kartu Keluarga (KK) pemohon.
                        </li>
                        <li class="flex items-start text-slate-600 text-sm">
                            <svg class="w-5 h-5 text-green-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Bukti lunas iuran bulanan warga / keamanan.
                        </li>
                    </ul>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-[0_4px_20px_rgb(0,0,0,0.03)] border border-slate-100 flex flex-col md:flex-row gap-6 items-start hover:shadow-lg hover:shadow-cyan-500/10 transition-all duration-300 group">
                <div class="w-16 h-16 bg-gradient-to-br from-cyan-50 to-emerald-50 text-cyan-600 rounded-2xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                </div>
                <div class="flex-grow">
                    <h3 class="text-xl font-bold text-slate-800 mb-3 group-hover:text-cyan-600 transition-colors">Pembuatan KTP Baru / Hilang</h3>
                    <ul class="space-y-2">
                        <li class="flex items-start text-slate-600 text-sm">
                            <svg class="w-5 h-5 text-green-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Surat Keterangan Kehilangan dari Kepolisian (jika KTP hilang).
                        </li>
                        <li class="flex items-start text-slate-600 text-sm">
                            <svg class="w-5 h-5 text-green-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Fotocopy Kartu Keluarga (KK).
                        </li>
                        <li class="flex items-start text-slate-600 text-sm">
                            <svg class="w-5 h-5 text-green-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Membawa Surat Pengantar asli dari RT & RW.
                        </li>
                    </ul>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-[0_4px_20px_rgb(0,0,0,0.03)] border border-slate-100 flex flex-col md:flex-row gap-6 items-start hover:shadow-lg hover:shadow-cyan-500/10 transition-all duration-300 group">
                <div class="w-16 h-16 bg-gradient-to-br from-cyan-50 to-emerald-50 text-cyan-600 rounded-2xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <div class="flex-grow">
                    <h3 class="text-xl font-bold text-slate-800 mb-3 group-hover:text-cyan-600 transition-colors">Surat Domisili Usaha</h3>
                    <ul class="space-y-2">
                        <li class="flex items-start text-slate-600 text-sm">
                            <svg class="w-5 h-5 text-green-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Fotocopy KTP Pemilik Usaha.
                        </li>
                        <li class="flex items-start text-slate-600 text-sm">
                            <svg class="w-5 h-5 text-green-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Bukti Kepemilikan Tempat Usaha (Sertifikat / Surat Perjanjian Sewa).
                        </li>
                        <li class="flex items-start text-slate-600 text-sm">
                            <svg class="w-5 h-5 text-green-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Membawa Surat Pengantar asli dari RT & RW.
                        </li>
                    </ul>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-[0_4px_20px_rgb(0,0,0,0.03)] border border-slate-100 flex flex-col md:flex-row gap-6 items-start hover:shadow-lg hover:shadow-cyan-500/10 transition-all duration-300 group">
                <div class="w-16 h-16 bg-gradient-to-br from-cyan-50 to-emerald-50 text-cyan-600 rounded-2xl flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <div class="flex-grow">
                    <h3 class="text-xl font-bold text-slate-800 mb-3 group-hover:text-cyan-600 transition-colors">Akta Kelahiran</h3>
                    <ul class="space-y-2">
                        <li class="flex items-start text-slate-600 text-sm">
                            <svg class="w-5 h-5 text-green-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Surat Keterangan Lahir Asli dari Rumah Sakit / Bidan.
                        </li>
                        <li class="flex items-start text-slate-600 text-sm">
                            <svg class="w-5 h-5 text-green-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Fotocopy Buku Nikah / Akta Perkawinan Orang Tua.
                        </li>
                        <li class="flex items-start text-slate-600 text-sm">
                            <svg class="w-5 h-5 text-green-500 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Fotocopy KTP & KK Orang Tua.
                        </li>
                    </ul>
                </div>
            </div>

        </div>

        <div class="mt-12 bg-gradient-to-r from-cyan-50 to-emerald-50 rounded-2xl p-6 md:p-8 flex flex-col md:flex-row items-center justify-between border border-cyan-100/50 shadow-sm">
            <div class="flex items-center gap-4 mb-4 md:mb-0">
                <div class="w-12 h-12 bg-slate-800 text-white rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h4 class="font-bold text-slate-900">Jam Operasional Pelayanan RT/RW</h4>
                    <p class="text-sm text-slate-600 mt-1">Senin - Jumat: <span class="font-semibold">18.00 - 21.00 WIB</span> | Sabtu - Minggu: <span class="font-semibold">Libur</span></p>
                </div>
            </div>
            <button class="w-full md:w-auto px-6 py-3 bg-slate-800 hover:bg-cyan-600 text-white font-medium rounded-full transition-colors duration-300 text-sm flex items-center justify-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                Hubungi Pengurus
            </button>
        </div>

    </div>
</section>
@endsection
