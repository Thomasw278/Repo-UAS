<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Data tugas awal (setara dengan INSERT INTO tasks pada Modul Bagian 1 langkah 6).
     */
    public function run(): void
    {
        $dimas = User::where('email', 'dimas@tim.test')->first();
        $siti = User::where('email', 'siti@tim.test')->first();

        $tasks = [
            [
                'user_id' => $dimas->id,
                'title' => 'Susun Wireframe Modul Laporan',
                'description' => 'Membuat rancangan tampilan rekap tugas per periode',
                'priority' => 'high',
                'status' => 'in_progress',
                'deadline' => '2026-12-20',
            ],
            [
                'user_id' => $dimas->id,
                'title' => 'Pengujian Endpoint API Tugas',
                'description' => 'Verifikasi validasi input dan respon status HTTP',
                'priority' => 'medium',
                'status' => 'todo',
                'deadline' => '2026-12-22',
            ],
            [
                'user_id' => $siti->id,
                'title' => 'Dokumentasi Alur Otentikasi',
                'description' => 'Menyusun panduan login dan hak akses peran tim',
                'priority' => 'low',
                'status' => 'done',
                'deadline' => '2026-12-18',
            ],
            [
                'user_id' => $siti->id,
                'title' => 'Optimasi Query Daftar Tugas',
                'description' => 'Menambahkan eager loading relasi pengguna dan filter status',
                'priority' => 'high',
                'status' => 'in_progress',
                'deadline' => '2026-12-24',
            ],
        ];

        foreach ($tasks as $task) {
            Task::updateOrCreate(
                ['title' => $task['title']],
                $task
            );
        }
    }
}
