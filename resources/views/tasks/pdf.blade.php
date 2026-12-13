<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Rekapitulasi Tugas</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 18px; border-bottom: 2px solid #2c3e50; padding-bottom: 10px; }
        .header h3 { margin: 0; color: #2c3e50; font-size: 16px; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #555; }
        .info-cetak { margin-bottom: 14px; line-height: 1.6; }
        .info-cetak b { display: inline-block; width: 120px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th { background-color: #2c3e50; color: #fff; padding: 8px; text-align: center; font-size: 11px; text-transform: uppercase; }
        td { border: 1px solid #ddd; padding: 7px 8px; text-align: left; }
        tbody tr:nth-child(even) { background-color: #f9f9f9; }
        .text-center { text-align: center; }
        .summary { margin-top: 14px; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h3>LAPORAN REKAPITULASI TUGAS PROYEK TIM</h3>
        <p>Sistem Manajemen Tugas &bull; Studi Kasus UAS Pemrograman Web Lanjut</p>
    </div>

    <div class="info-cetak">
        <b>Dicetak Oleh</b>: {{ $user->name }} ({{ strtoupper($user->role) }})<br>
        <b>Waktu Cetak</b>: {{ now()->format('d-m-Y H:i') }} WIB<br>
        <b>Filter Status</b>: {{ $statusFilter ? strtoupper($statusFilter) : 'SEMUA STATUS' }}
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No.</th>
                <th width="25%">Judul Tugas</th>
                <th width="27%">Deskripsi</th>
                <th width="16%">Penanggung Jawab</th>
                <th width="9%">Prioritas</th>
                <th width="9%">Status</th>
                <th width="9%">Deadline</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tasks as $t)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $t->title }}</td>
                    <td>{{ $t->description ?? '-' }}</td>
                    <td>{{ $t->user->name ?? '-' }}</td>
                    <td class="text-center">{{ strtoupper($t->priority) }}</td>
                    <td class="text-center">{{ $t->status }}</td>
                    <td class="text-center">{{ $t->deadline ? $t->deadline->format('Y-m-d') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data tugas.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <b>Total Tugas:</b> {{ $tasks->count() }} &nbsp;|&nbsp;
        <b>Todo:</b> {{ $tasks->where('status', 'todo')->count() }} &nbsp;|&nbsp;
        <b>In Progress:</b> {{ $tasks->where('status', 'in_progress')->count() }} &nbsp;|&nbsp;
        <b>Done:</b> {{ $tasks->where('status', 'done')->count() }}
    </div>
</body>
</html>
