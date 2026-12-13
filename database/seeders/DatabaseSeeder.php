<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserRoleSeeder::class, // akun manager & staff (Modul Bagian 2)
            TaskSeeder::class,     // data tugas awal (Modul Bagian 1)
        ]);
    }
}
