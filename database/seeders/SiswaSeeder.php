<?php

namespace Database\Seeders;

use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        Siswa::create([
            'nama'  => 'Aditya Pratama',
            'kelas' => 'XII RPL 1',
        ]);

        Siswa::create([
            'nama'  => 'Siti Nurhaliza',
            'kelas' => 'XII RPL 2',
        ]);
    }
}
