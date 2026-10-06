<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

         $mahasiswas= [
            [
            'nim' => '251011700182',
            'nama' => 'Rahmahdianty Sakinah',
            'prodi' => 'Sistem Informasi',
            'kampus' => 'Universitas pamulang',
            'email' => 'amaeee296@gmail.com',
            'status' => 'aktif',
            ],
        ];

         foreach ($mahasiswas as $mahasiswa) {
            mahasiswa::create($mahasiswa);
        }
    }
}