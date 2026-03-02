@extends('layouts.public')

@section('content')
<section class="py-20 bg-gray-50 min-h-[80vh]">
    <div class="max-w-7xl mx-auto px-4 mt-10">
        <h2 class="text-3xl font-bold text-center text-teal-800 mb-12">Struktur Organisasi</h2>

        <div id="struktur-rw" class="mb-16">
            <h3 class="text-xl font-bold text-gray-700 mb-6 text-center bg-white py-2 shadow-sm rounded-lg mx-auto w-64">Pengurus Inti RW 01</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                <div class="bg-white p-6 rounded-xl shadow hover:-translate-y-1 transition duration-300">
                    <div class="w-24 h-24 bg-gray-200 rounded-full mx-auto mb-4 overflow-hidden">
                        <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=random" alt="Ketua">
                    </div>
                    <h4 class="font-bold text-lg text-gray-800">Bpk. Budi Santoso</h4>
                    <span class="text-teal-600 font-medium text-sm">Ketua RW</span>
                </div>
                <div class="bg-white p-6 rounded-xl shadow hover:-translate-y-1 transition duration-300">
                    <div class="w-24 h-24 bg-gray-200 rounded-full mx-auto mb-4 overflow-hidden">
                        <img src="https://ui-avatars.com/api/?name=Siti+Aminah&background=random" alt="Sekretaris">
                    </div>
                    <h4 class="font-bold text-lg text-gray-800">Ibu Siti Aminah</h4>
                    <span class="text-teal-600 font-medium text-sm">Sekretaris</span>
                </div>
                <div class="bg-white p-6 rounded-xl shadow hover:-translate-y-1 transition duration-300">
                    <div class="w-24 h-24 bg-gray-200 rounded-full mx-auto mb-4 overflow-hidden">
                        <img src="https://ui-avatars.com/api/?name=Ahmad+Yani&background=random" alt="Bendahara">
                    </div>
                    <h4 class="font-bold text-lg text-gray-800">Bpk. Ahmad Yani</h4>
                    <span class="text-teal-600 font-medium text-sm">Bendahara</span>
                </div>
            </div>
        </div>

        <div id="struktur-rt" class="bg-white p-8 rounded-2xl shadow-lg border-l-8 border-teal-600">
            <h3 class="text-2xl font-bold text-gray-800 mb-6">Daftar Ketua RT (001 - 005)</h3>
            <div class="grid md:grid-cols-2 gap-4">
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                    <span class="font-bold text-gray-700">RT 001</span>
                    <span class="text-gray-600">Bpk. Joko Susilo</span>
                </div>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded">
                    <span class="font-bold text-gray-700">RT 002</span>
                    <span class="text-gray-600">Bpk. Hendra Gunawan</span>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
