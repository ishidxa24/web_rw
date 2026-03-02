<?php

namespace App\Http\Controllers;

use App\Models\Warga; // Pastikan Model Warga di-import
use Illuminate\Http\Request;

class WargaController extends Controller
{
    /**
     * Menampilkan Halaman Depan (Landing Page)
     * dengan data statistik ringkas.
     */
    public function landing()
    {
        // Perbaikan penulisan variabel untuk halaman landing
        $totalWarga = Warga::count();
        $wargaTetap = Warga::where('status', 'tetap')->count();
        $wargaKontrak = Warga::where('status', 'kontrak')->count();

        return view('landing', compact('totalWarga', 'wargaTetap', 'wargaKontrak'));
    }

    // =================================================================
    // TAMBAHAN FUNGSI UNTUK HALAMAN PENGUNJUNG (MULTI-PAGE)
    // =================================================================
    public function profil()
    {
        return view('warga.profil');
    }

    public function visimisi()
    {
        return view('warga.visimisi');
    }

    public function struktur()
    {
        return view('warga.struktur');
    }

    public function kegiatan()
    {
        return view('warga.kegiatan');
    }

    public function administrasi()
    {
        return view('warga.administrasi');
    }
    // =================================================================


    /**
     * Menampilkan Halaman Dashboard Admin (Tabel Data)
     * dengan fitur Pencarian dan Pagination.
     */
    public function index(Request $request)
    {
        $query = Warga::query();

        // Logika Pencarian
        if ($request->has('search')) {
            $keyword = $request->search;
            $query->where('nama_lengkap', 'like', '%' . $keyword . '%')
                  ->orWhere('nik', 'like', '%' . $keyword . '%');
        }

        // Ambil data (10 per halaman) urut dari yang terbaru
        $wargas = $query->latest()->paginate(10);

        return view('warga.index', compact('wargas'));
    }

    /**
     * 1. FORM TAMBAH (Create)
     * Menampilkan formulir kosong untuk input warga baru.
     */
    public function create()
    {
        return view('warga.create');
    }

    /**
     * 2. PROSES SIMPAN (Store)
     * Menerima data dari form tambah dan menyimpannya ke database.
     */
    public function store(Request $request)
    {
        // Validasi input agar tidak boleh kosong
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik'          => 'required|numeric|unique:wargas,nik', // NIK harus unik (tidak boleh kembar)
            'no_hp'        => 'nullable|string|max:20',
            'alamat'       => 'required|string',
            'status'       => 'required|in:tetap,kontrak',
        ]);

        // Simpan ke database
        Warga::create($request->all());

        // Kembali ke tabel dengan pesan sukses
        return redirect()->route('warga.index')->with('success', 'Data warga berhasil ditambahkan!');
    }

    /**
     * 3. FORM EDIT (Edit)
     * Menampilkan formulir berisi data lama untuk diedit.
     */
    public function edit(Warga $warga)
    {
        // Laravel otomatis mencarikan data warga berdasarkan ID yang dikirim
        return view('warga.edit', compact('warga'));
    }

    /**
     * 4. PROSES UPDATE (Update)
     * Menyimpan perubahan data yang diedit ke database.
     */
    public function update(Request $request, Warga $warga)
    {
        // Validasi input
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nik'          => 'required|numeric', // NIK boleh sama dengan dirinya sendiri
            'no_hp'        => 'nullable|string|max:20',
            'alamat'       => 'required|string',
            'status'       => 'required|in:tetap,kontrak',
        ]);

        // Update data di database
        $warga->update($request->all());

        // Kembali ke tabel dengan pesan sukses
        return redirect()->route('warga.index')->with('success', 'Data warga berhasil diperbarui!');
    }

    /**
     * 5. PROSES HAPUS (Destroy)
     * Menghapus data warga dari database.
     */
    public function destroy(Warga $warga)
    {
        // Hapus data
        $warga->delete();

        // Kembali ke tabel dengan pesan sukses
        return redirect()->route('warga.index')->with('success', 'Data warga berhasil dihapus.');
    }

    // =================================================================
    // FUNGSI UNTUK UPDATE PROFIL ADMIN
    // =================================================================
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        // Validasi data yang diinput
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:6', // Password boleh kosong jika tidak ingin diganti
        ]);

        // Simpan Nama dan Email baru
        $user->name = $request->name;
        $user->email = $request->email;

        // Jika form password diisi, maka update passwordnya
        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil Admin berhasil diperbarui!');
    }
}
