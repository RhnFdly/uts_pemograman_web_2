<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        Jurusan::insert([
            ['nama_jurusan' => 'Teknik Informatika', 'akreditasi' => 'A', 'created_at' => now(), 'updated_at' => now()],
            ['nama_jurusan' => 'Sistem Informasi', 'akreditasi' => 'A', 'created_at' => now(), 'updated_at' => now()],
            ['nama_jurusan' => 'Manajemen', 'akreditasi' => 'B', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
