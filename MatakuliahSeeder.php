<?php

namespace Database\Seeders;

use App\Models\Matakuliah;
use Illuminate\Database\Seeder;

class MatakuliahSeeder extends Seeder
{
    public function run(): void
    {
        Matakuliah::insert([
            ['nama_matakuliah' => 'Pemrograman Web', 'sks' => 3, 'id_jurusan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_matakuliah' => 'Basis Data', 'sks' => 3, 'id_jurusan' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['nama_matakuliah' => 'Analisis Sistem', 'sks' => 3, 'id_jurusan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nama_matakuliah' => 'Manajemen Proyek', 'sks' => 2, 'id_jurusan' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['nama_matakuliah' => 'Manajemen Keuangan', 'sks' => 3, 'id_jurusan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['nama_matakuliah' => 'Perilaku Organisasi', 'sks' => 2, 'id_jurusan' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
