<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Warga>
 */
class WargaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Menggunakan Faker versi Indonesia
        $faker = fake('id_ID');

        return [
            // Membuat NIK palsu 16 digit (diawali 317 agar terlihat seperti KTP DKI)
            'nik' => $faker->numerify('317#############'),

            // Nama lengkap orang Indonesia acak
            'nama_lengkap' => $faker->name(),

            // Alamat lengkap acak
            'alamat' => $faker->address(),

            // Nomor HP format Indonesia
            'no_hp' => $faker->phoneNumber(),

            // Memilih acak status warga (sesuai Enum di database)
            'status' => $faker->randomElement(['tetap', 'kontrak']),
        ];
    }
}
