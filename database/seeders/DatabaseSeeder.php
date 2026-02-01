<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        user::create([
            'nama'       => 'adi',
            'email'     => 'adi@gmail.com',
            'role'      => 'admin',
            'status'    => 'aktif',
            'password'  => bcrypt('adi123456'),
        ]);

        user::create([
            'nama'       => 'raya',
            'email'     => 'raya@gmail.com',
            'role'      => 'kasir',
            'status'    => 'aktif',
            'password'  => bcrypt('raya123456'),
        ]);

        user::create([
            'nama'       => 'aldi',
            'email'     => 'aldi@gmail.com',
            'role'      => 'kasir',
            'status'    => 'aktif',
            'password'  => bcrypt('aldi123456'),
        ]);
        user::create([
            'nama'       => 'aldo',
            'email'     => 'aldo@gmail.com',
            'role'      => 'kasir',
            'status'    => 'aktif',
            'password'  => bcrypt('aldo123456'),
        ]);
    }
}
