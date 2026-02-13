<?php

namespace App\Imports;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SiswaImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        // Simpan/update tabel siswa
        $siswa = Siswa::updateOrCreate(
            ['nisn' => $row['nisn']],
            [
                'nama'    => $row['nama'],
                'kelas'   => $row['kelas'],
                'jurusan' => $row['jurusan'],
            ]
        );

        // Simpan/update akun login
        User::updateOrCreate(
            ['nisn' => $row['nisn']],
            [
                'username' => $row['nama'],          // username = NISN (lebih aman)
                'name'     => explode(' ', $row['nama'])[0],
                'password' => Hash::make($row['nisn']), // password = NISN
                'role'     => 'siswa',
            ]
        );

        return $siswa;
    }
}
