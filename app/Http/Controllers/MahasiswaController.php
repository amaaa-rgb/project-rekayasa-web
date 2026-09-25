<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    //
    public function index ()
    {
        $mahasiswa = [
            'nim' => '251011700182',
            'nama' => 'rahmahdianty sakinah',
            'prodi' => 'Sistem Informasi',
            'kampus' => 'Universitas pamulang',
            'email' => 'amaeee296@gmail.com',
            'status' => 'aktif',
        ];

        return view('mahasiswa', compact('mahasiswa'));
    }
}
