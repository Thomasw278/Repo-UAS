<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <p class="text-gray-900">
                    Selamat Datang, <b>{{ auth()->user()->name }}</b>
                    <span class="ms-1 px-2 py-1 text-xs rounded bg-indigo-100 text-indigo-800 uppercase">{{ auth()->user()->role }}</span>
                </p>
                <p class="text-sm text-gray-500 mt-1">
                    @if(auth()->user()->role === 'manager')
                        Ringkasan seluruh tugas tim.
                    @else
                        Ringkasan tugas yang ditugaskan kepada Anda.
                    @endif
                </p>
            </div>

            {{-- Ringkasan jumlah tugas per status --}}
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">Total Tugas</div>
                    <div class="text-2xl font-semibold text-gray-800">{{ $ringkasan['total'] }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">Todo</div>
                    <div class="text-2xl font-semibold text-gray-800">{{ $ringkasan['todo'] }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">In Progress</div>
                    <div class="text-2xl font-semibold text-yellow-700">{{ $ringkasan['in_progress'] }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">Done</div>
                    <div class="text-2xl font-semibold text-green-700">{{ $ringkasan['done'] }}</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-4">
                    <div class="text-sm text-gray-500">Lewat Deadline</div>
                    <div class="text-2xl font-semibold text-red-700">{{ $ringkasan['terlambat'] }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 {{ auth()->user()->role === 'manager' ? 'lg:grid-cols-2' : '' }} gap-6">
                {{-- Tugas belum selesai dengan deadline terdekat --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-gray-800">Deadline Terdekat</h3>
                        <a href="{{ route('tasks.index') }}" class="text-sm text-indigo-600 hover:underline">Lihat semua tugas</a>
                    </div>
                    <table class="min-w-full border border-gray-300 text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="border px-3 py-2 text-left">Judul Tugas</th>
                                @if(auth()->user()->role === 'manager')
                                    <th class="border px-3 py-2 text-left">Penanggung Jawab</th>
                                @endif
                                <th class="border px-3 py-2">Status</th>
                                <th class="border px-3 py-2">Deadline</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deadlineTerdekat as $t)
                                <tr>
                                    <td class="border px-3 py-2">{{ $t->title }}</td>
                                    @if(auth()->user()->role === 'manager')
                                        <td class="border px-3 py-2">{{ $t->user->name ?? '-' }}</td>
                                    @endif
                                    <td class="border px-3 py-2 text-center">{{ $t->status }}</td>
                                    <td class="border px-3 py-2 text-center {{ $t->deadline->isPast() ? 'text-red-600 font-semibold' : '' }}">
                                        {{ $t->deadline->format('Y-m-d') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="border px-3 py-4 text-center text-gray-500">Tidak ada tugas yang menunggu.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Beban kerja per staff (khusus manager) --}}
                @if(auth()->user()->role === 'manager')
                    <div class="bg-white shadow-sm sm:rounded-lg p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-semibold text-gray-800">Beban Kerja Staff</h3>
                            <a href="{{ route('tasks.create') }}" class="text-sm text-indigo-600 hover:underline">+ Tambah Tugas</a>
                        </div>
                        <table class="min-w-full border border-gray-300 text-sm">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="border px-3 py-2 text-left">Nama Staff</th>
                                    <th class="border px-3 py-2">Total</th>
                                    <th class="border px-3 py-2">Todo</th>
                                    <th class="border px-3 py-2">In Progress</th>
                                    <th class="border px-3 py-2">Done</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bebanStaff as $s)
                                    <tr>
                                        <td class="border px-3 py-2">{{ $s->name }}</td>
                                        <td class="border px-3 py-2 text-center">{{ $s->tasks_count }}</td>
                                        <td class="border px-3 py-2 text-center">{{ $s->todo_count }}</td>
                                        <td class="border px-3 py-2 text-center">{{ $s->in_progress_count }}</td>
                                        <td class="border px-3 py-2 text-center">{{ $s->done_count }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="border px-3 py-4 text-center text-gray-500">Belum ada akun staff.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
