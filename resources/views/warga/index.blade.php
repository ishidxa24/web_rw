<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengurus - RW 01</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased min-h-screen selection:bg-cyan-200 selection:text-cyan-900 relative z-0">

    <div class="fixed inset-0 w-full h-full overflow-hidden -z-10 pointer-events-none opacity-40">
        <div class="absolute top-[-10%] left-[-5%] w-96 h-96 bg-cyan-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>
        <div class="absolute bottom-[-10%] right-[-5%] w-96 h-96 bg-emerald-200 rounded-full mix-blend-multiply filter blur-3xl opacity-50"></div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <div class="bg-white rounded-[2rem] p-6 sm:p-8 shadow-[0_10px_40px_rgb(0,0,0,0.04)] border border-slate-100 mb-10 flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-48 h-48 bg-gradient-to-bl from-cyan-50 to-transparent rounded-bl-full -z-10"></div>

            <div class="flex items-center gap-5 w-full md:w-auto">
                @php
                    $adminName = auth()->user()->name ?? 'Administrator';
                    $adminEmail = auth()->user()->email ?? 'admin@rw01.com';
                    $words = explode(' ', $adminName);
                    $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                @endphp

                <div class="w-16 h-16 bg-gradient-to-br from-cyan-500 to-emerald-400 text-white rounded-2xl flex items-center justify-center text-xl font-black shadow-lg shadow-cyan-500/30 shrink-0">
                    {{ $initials }}
                </div>
                <div>
                    <h2 class="text-xs font-bold tracking-widest text-cyan-600 uppercase mb-1">Administrator Aktif</h2>
                    <h1 class="text-2xl font-extrabold text-slate-900">{{ $adminName }}</h1>
                    <p class="text-slate-500 text-sm flex items-center gap-1.5 mt-1 font-medium">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        {{ $adminEmail }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-3 w-full md:w-auto">
                <button onclick="toggleModal('modal-profil')" class="px-5 py-3 bg-cyan-50 hover:bg-cyan-500 text-cyan-700 hover:text-white border border-cyan-100 text-sm font-bold rounded-xl transition-all flex items-center gap-2 group">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Edit Profil
                </button>

                <a href="{{ route('landing') }}" class="px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-colors border border-slate-200">
                    Ke Website
                </a>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="px-5 py-3 bg-red-50 hover:bg-red-500 hover:text-white text-red-600 border border-red-100 hover:border-red-500 text-sm font-bold rounded-xl transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-600 px-5 py-4 rounded-xl">
                <ul class="list-disc list-inside text-sm font-medium">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
            <div>
                <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Kelola <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-500 to-emerald-500">Data Warga</span>
                </h1>
            </div>

            <a href="{{ route('warga.create') }}" class="inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-cyan-600 to-emerald-500 hover:from-cyan-700 hover:to-emerald-600 text-white text-sm font-bold rounded-xl shadow-lg shadow-cyan-500/30 transition-all transform hover:-translate-y-1 whitespace-nowrap">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Data Baru
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-xl flex items-center gap-3 animate-pulse">
                <div class="w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
                <p class="font-medium text-sm">{{ session('success') }}</p>
            </div>
        @endif

        <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-100 mb-6 flex flex-col sm:flex-row gap-4">
            <form action="{{ route('warga.index') }}" method="GET" class="relative flex-grow flex gap-3">
                <div class="relative flex-grow">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pengurus atau NIK..."
                        class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all text-slate-800">
                </div>
                <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-6 py-3 rounded-xl text-sm font-semibold transition-colors shadow-sm whitespace-nowrap">
                    Filter
                </button>
            </form>
        </div>

        <div class="bg-white border border-slate-100 rounded-3xl shadow-[0_10px_40px_rgb(0,0,0,0.03)] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/80 border-b border-slate-100 text-slate-400 text-xs uppercase tracking-widest">
                            <th class="px-6 py-4 font-bold">Nama Pengurus / Warga</th>
                            <th class="px-6 py-4 font-bold">Kontak & Alamat</th>
                            <th class="px-6 py-4 font-bold">Status / Jabatan</th>
                            <th class="px-6 py-4 font-bold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($wargas as $warga)
                            <tr class="hover:bg-cyan-50/30 transition-colors group">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-4">
                                        @php
                                            $words = explode(' ', $warga->nama_lengkap);
                                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                                            $avatarColor = $warga->status == 'tetap' ? 'bg-cyan-100 text-cyan-600' : 'bg-emerald-100 text-emerald-600';
                                        @endphp
                                        <div class="w-11 h-11 rounded-full flex items-center justify-center font-bold text-sm shrink-0 {{ $avatarColor }}">
                                            {{ $initials }}
                                        </div>
                                        <div>
                                            <div class="font-extrabold text-slate-800 text-base mb-0.5">{{ $warga->nama_lengkap }}</div>
                                            <div class="text-xs text-slate-400 font-medium">NIK: {{ $warga->nik }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    <div class="text-sm text-slate-700 font-medium mb-1 truncate max-w-[250px]" title="{{ $warga->alamat }}">
                                        {{ $warga->alamat }}
                                    </div>
                                    <div class="text-xs text-slate-500 flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5 text-cyan-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                        {{ $warga->no_hp ?? 'Belum ada kontak' }}
                                    </div>
                                </td>
                                <td class="px-6 py-5">
                                    @if($warga->status == 'tetap')
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-cyan-50 text-cyan-700 border border-cyan-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-500 mr-2 shadow-[0_0_5px_#06b6d4]"></span> Tetap / Inti
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-2 shadow-[0_0_5px_#f59e0b]"></span> Kontrak / Staff
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <div class="flex items-center justify-center gap-2">
                                        <a href="{{ route('warga.edit', $warga->id) }}" class="p-2 text-slate-400 hover:text-cyan-600 hover:bg-cyan-50 rounded-xl transition-all" title="Edit Data">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>
                                        <form action="{{ route('warga.destroy', $warga->id) }}" method="POST" onsubmit="return confirm('Peringatan: Data ini akan dihapus secara permanen. Lanjutkan?');" class="inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-slate-400 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all" title="Hapus Data">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center">
                                    <p class="text-slate-500 font-medium text-lg">Belum ada data warga/pengurus.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($wargas->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $wargas->links() }}
                </div>
            @endif
        </div>
    </div>

    <div id="modal-profil" class="fixed inset-0 z-50 flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300">
        <div onclick="toggleModal('modal-profil')" class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm cursor-pointer"></div>

        <div class="relative bg-white rounded-3xl shadow-2xl w-full max-w-lg mx-4 overflow-hidden transform scale-95 transition-transform duration-300" id="modal-box">

            <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <h3 class="text-xl font-bold text-slate-800">Pengaturan Profil Admin</h3>
                <button onclick="toggleModal('modal-profil')" class="text-slate-400 hover:text-red-500 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="p-8">
                <form action="{{ route('admin.profile.update') }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ auth()->user()->name }}" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all text-slate-800">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Alamat Email</label>
                        <input type="email" name="email" value="{{ auth()->user()->email }}" required
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all text-slate-800">
                    </div>

                    <div class="pt-2 border-t border-slate-100">
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Password Baru <span class="text-xs font-normal text-slate-400">(Kosongkan jika tidak diubah)</span></label>
                        <input type="password" name="password" placeholder="Minimal 6 karakter..."
                            class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all text-slate-800">
                    </div>

                    <div class="pt-4 flex justify-end gap-3">
                        <button type="button" onclick="toggleModal('modal-profil')" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold rounded-xl transition-colors">
                            Batal
                        </button>
                        <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-cyan-600 to-emerald-500 hover:from-cyan-700 hover:to-emerald-600 text-white text-sm font-bold rounded-xl shadow-lg shadow-cyan-500/30 transition-all transform hover:-translate-y-0.5">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleModal(modalID) {
            const modal = document.getElementById(modalID);
            const box = document.getElementById('modal-box');

            if (modal.classList.contains('opacity-0')) {
                // Munculkan Modal
                modal.classList.remove('opacity-0', 'pointer-events-none');
                box.classList.remove('scale-95');
                box.classList.add('scale-100');
            } else {
                // Sembunyikan Modal
                modal.classList.add('opacity-0', 'pointer-events-none');
                box.classList.remove('scale-100');
                box.classList.add('scale-95');
            }
        }
    </script>
</body>
</html>
