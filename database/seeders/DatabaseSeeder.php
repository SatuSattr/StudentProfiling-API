<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Ahmad Sattar',
            'email' => 'me@sattr.click',
            'password' => 'sattar12345',
            'tempat_lahir' => 'Bogor',
            'tanggal_lahir' => '21 November 2008',
            'agama' => 'Islam',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Selakopi No. 21, Bogor',
            'sosmed' => 'github.com/satusattr',
            'jurusan' => 'Rekayasa Perangkat Lunak',
            'kelas' => 'XI-3',
        ]);
    }
}
