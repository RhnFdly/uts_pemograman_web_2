<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::insert([
            ['nim' => '2101001', 'nama' => 'Aulia Rahman', 'id_jurusan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nim' => '2101002', 'nama' => 'Dewi Putri', 'id_jurusan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nim' => '2102001', 'nama' => 'Budi Santoso', 'id_jurusan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nim' => '2102002', 'nama' => 'Intan Wulan', 'id_jurusan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nim' => '2103001', 'nama' => 'Rina Sari', 'id_jurusan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['nim' => '2103002', 'nama' => 'Fajar Nugraha', 'id_jurusan' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
