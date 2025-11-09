<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::create([
            'nama'      => 'Zaa',
            'email'     => 'admin@gmail.com',
            'jabatan'   => 'Admin',
            'password'  => Hash::make('123456789'),
            'is_tugas'  => false,
        ]);

        User::create([
            'nama'      => 'Zai',
            'email'     => 'zai@gmail.com',
            'jabatan'   => 'Karyawan',
            'password'  => Hash::make('123456789'),
            'is_tugas'  => false,
        ]);

        User::create([
            'nama'      => 'Zaar',
            'email'     => 'zaar@gmail.com',
            'jabatan'   => 'Karyawan',
            'password'  => Hash::make('123456789'),
            'is_tugas'  => false,
        ]);

        User::create([
            'nama'      => 'Kai',
            'email'     => 'kai@gmail.com',
            'jabatan'   => 'Karyawan',
            'password'  => Hash::make('123456789'),
            'is_tugas'  => false,
        ]);
    }
}
