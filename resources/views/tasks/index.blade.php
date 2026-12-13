<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manajemen Tugas Tim
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
                    <div class="flex items-center gap-2">
                        @if(auth()->user()->role === 'manager')
                            <a href="{{ route('tasks.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">
                                + Tambah Tugas
                            </a>
                        @else
                            <span class="px-3 py-2 text-sm bg-gray-200 text-gray-700 rounded">Mode Staff [{{ auth()->user()->role }}]</span>
                        @endif

                        <a href="{{ route('tasks.pdf', ['status' => $statusFilter]) }}" target="_blank" class="px-4 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700">
                            Cetak Laporan PDF
                        </a>
                    </div>

                    <form method="GET" action="{{ route('tasks.index') }}" class="flex items-center gap-2">
                        <select name="status" class="border-gray-300 rounded-md shadow-sm text-sm">
                            <option value="">-- Semua Status --</option>
                            <option value="todo" {{ $statusFilter === 'todo' ? 'selected' : '' }}>Todo</option>
                            <option value="in_progress" {{ $statusFilter === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="done" {{ $statusFilter === 'done' ? 'selected' : '' }}>Done</option>
                        </select>
                        <button type="submit" class="px-3 py-2 bg-gray-700 text-white text-sm rounded hover:bg-gray-800">
                            Filter
                        </button>
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full border border-gray-300 text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-3 py-2">No.</th>
                                <th class="border px-3 py-2 text-left">Judul Tugas</th>
                                <th class="border px-3 py-2 text-left">Penanggung Jawab</th>
                                <th class="border px-3 py-2">Prioritas</th>
                                <th class="border px-3 py-2">Status</th>
                                <th class="border px-3 py-2">Deadline</th>
                                <th class="border px-3 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $t)
                                <tr>
                                    <td class="border px-3 py-2 text-center">{{ $loop->iteration }}</td>
                                    <td class="border px-3 py-2">
                                        <div class="font-medium">{{ $t->title }}</div>
                                        <div class="text-xs text-gray-500">{{ $t->description }}</div>
                                    </td>
                                    <td class="border px-3 py-2">{{ $t->user->name ?? '-' }}</td>
                                    <td class="border px-3 py-2 text-center">{{ strtoupper($t->priority) }}</td>
                                    <td class="border px-3 py-2 text-center">
                                        @if($t->status === 'done')
                                            <span class="px-2 py-1 text-xs rounded bg-green-100 text-green-800">Done</span>
                                        @elseif($t->status === 'in_progress')
                                            <span class="px-2 py-1 text-xs rounded bg-yellow-100 text-yellow-800">In Progress</span>
                                        @else
                                            <span class="px-2 py-1 text-xs rounded bg-gray-100 text-gray-800">Todo</span>
                                        @endif
                                    </td>
                                    <td class="border px-3 py-2 text-center">{{ $t->deadline ? $t->deadline->format('Y-m-d') : '-' }}</td>
                                    <td class="border px-3 py-2 text-center whitespace-nowrap">
                                        <a href="{{ route('tasks.edit', $t->id) }}" class="px-3 py-1 bg-amber-500 text-white text-xs rounded hover:bg-amber-600">
                                            Edit
                                        </a>

                                        @if(auth()->user()->role === 'manager')
                                            <form action="{{ route('tasks.destroy', $t->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="border px-3 py-4 text-center text-gray-500">Belum ada data tugas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
