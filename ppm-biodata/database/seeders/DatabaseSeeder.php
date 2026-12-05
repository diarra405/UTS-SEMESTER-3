<?php

namespace Database\Seeders;

use App\Models\Biodata;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@ppm.ac.id'],
            ['name' => 'Admin Akademik', 'password' => Hash::make('password')]
        );

        $contoh = [
            ['2210512001', 'Aulia Rahma Putri', 'TI', 'P', '2004-01-15', '081234567801', 'Jl. Merdeka No. 12, Bogor'],
            ['2210512014', 'Bagas Pratama',      'SI', 'L', '2003-08-02', '081234567802', 'Jl. Sudirman No. 8, Bogor'],
            ['2210512027', 'Citra Maharani',     'MI', 'P', '2004-05-21', '081234567803', 'Jl. Pajajaran No. 5, Bogor'],
        ];

        foreach ($contoh as [$nim, $nama, $prodi, $jk, $lahir, $hp, $alamat]) {
            Biodata::firstOrCreate(['nim' => $nim], [
                'user_id' => $admin->id, 'nama_lengkap' => $nama, 'program_studi' => $prodi,
                'jenis_kelamin' => $jk, 'tanggal_lahir' => $lahir, 'no_hp' => $hp, 'alamat' => $alamat,
            ]);
        }
    }
}
