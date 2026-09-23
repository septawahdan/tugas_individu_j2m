<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = [
            'nama' => 'Septa Wahdan Aditya',
            'nim' => '251011700258',
            'prodi' => 'Sistem Informasi',
            'kampus' => 'Universitas Pamulang'
        ];

        return view('mahasiswa', compact('mahasiswa'));
    }
}