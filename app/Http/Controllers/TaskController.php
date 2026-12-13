<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $statusFilter = $request->query('status');

        $data = Task::with('user')
            ->when($user->role === 'staff', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($statusFilter, function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->orderBy('deadline', 'asc')
            ->get();

        return view('tasks.index', compact('data', 'statusFilter'));
    }

    public function create()
    {
        $staffList = User::where('role', 'staff')->orderBy('name')->get();
        return view('tasks.create', compact('staffList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string'],
            'priority' => ['required', 'in:low,medium,high'],
            'status' => ['required', 'in:todo,in_progress,done'],
            'deadline' => ['nullable', 'date'],
        ]);

        Task::create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas baru berhasil ditambahkan.');
    }

    public function edit(Task $task)
    {
        $user = auth()->user();

        if ($user->role === 'staff' && $task->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengubah tugas ini.');
        }

        $staffList = User::where('role', 'staff')->orderBy('name')->get();
        return view('tasks.edit', compact('task', 'staffList'));
    }

    public function update(Request $request, Task $task)
    {
        $user = auth()->user();

        if ($user->role === 'staff' && $task->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengubah tugas ini.');
        }

        if ($user->role === 'manager') {
            // Manager: boleh mengubah seluruh kolom tugas
            $validated = $request->validate([
                'user_id' => ['required', 'exists:users,id'],
                'title' => ['required', 'string', 'max:120'],
                'description' => ['nullable', 'string'],
                'priority' => ['required', 'in:low,medium,high'],
                'status' => ['required', 'in:todo,in_progress,done'],
                'deadline' => ['nullable', 'date'],
            ]);
        } else {
            // Staff: hanya boleh memperbarui status progres
            $validated = $request->validate([
                'status' => ['required', 'in:todo,in_progress,done'],
            ]);
        }

        $task->update($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil diperbarui.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    public function pdf(Request $request)
    {
        $user = auth()->user();
        $statusFilter = $request->query('status');

        $tasks = Task::with('user')
            ->when($user->role === 'staff', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($statusFilter, function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->orderBy('deadline', 'asc')
            ->get();

        $pdf = Pdf::loadView('tasks.pdf', compact('tasks', 'user', 'statusFilter'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan_Tugas_' . now()->format('Ymd_His') . '.pdf');
    }
}
