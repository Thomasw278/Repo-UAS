<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Manager melihat seluruh tugas tim, staff hanya tugas miliknya (pola yang sama dengan TaskController)
        $tasks = Task::with('user')
            ->when($user->role === 'staff', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->get();

        $ringkasan = [
            'total' => $tasks->count(),
            'todo' => $tasks->where('status', 'todo')->count(),
            'in_progress' => $tasks->where('status', 'in_progress')->count(),
            'done' => $tasks->where('status', 'done')->count(),
            'terlambat' => $tasks->filter(fn ($t) => $t->status !== 'done' && $t->deadline && $t->deadline->isPast())->count(),
        ];

        // 5 tugas belum selesai dengan deadline terdekat
        $deadlineTerdekat = $tasks->where('status', '!=', 'done')
            ->filter(fn ($t) => $t->deadline)
            ->sortBy('deadline')
            ->take(5);

        // Beban kerja per staff (khusus manager)
        $bebanStaff = collect();
        if ($user->role === 'manager') {
            $bebanStaff = User::where('role', 'staff')
                ->withCount([
                    'tasks',
                    'tasks as todo_count' => fn ($q) => $q->where('status', 'todo'),
                    'tasks as in_progress_count' => fn ($q) => $q->where('status', 'in_progress'),
                    'tasks as done_count' => fn ($q) => $q->where('status', 'done'),
                ])
                ->orderBy('name')
                ->get();
        }

        return view('dashboard', compact('ringkasan', 'deadlineTerdekat', 'bebanStaff'));
    }
}
