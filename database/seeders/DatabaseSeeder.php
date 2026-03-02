<?php

namespace Database\Seeders;

// Jangan lupa import Model Warga di sini
use App\Models\User;
use App\Models\Warga;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat 1 User Admin dengan password yang kita tentukan sendiri
        User::factory()->create([
            'name'     => 'Admin RW',
            'email'    => 'admin@rw.com',
            'password' => bcrypt('rahasia123'), // <-- Di sinilah passwordnya kita atur!
        ]);

        // 2. (INTI) Membuat 50 Data Warga Palsu
        // Ini akan memanggil WargaFactory.php yang tadi Anda buat
        Warga::factory(50)->create();
    }
}
