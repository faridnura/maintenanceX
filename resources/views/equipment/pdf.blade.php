
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Equipment - Maintenance X</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #1e293b;
        }

        h2 {
            margin: 0 0 5px;
            font-size: 18px;
            color: #0f172a;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 15px;
        }

        .info {
            margin-bottom: 12px;
            line-height: 1.6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #e2e8f0;
            color: #0f172a;
            font-weight: bold;
            text-align: left;
        }

        th, td {
            border: 1px solid #cbd5e1;
            padding: 6px;
            vertical-align: top;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        .footer {
            margin-top: 15px;
            color: #64748b;
            font-size: 8px;
        }

        .text-center {
            text-align: center;
        }

        .nowrap {
            white-space: nowrap;
        }
    </style>
</head>
<body>

    <h2>Daftar Equipment</h2>
    <div class="subtitle">Maintenance X - Equipment Management System</div>

    <div class="info">
        <strong>Tanggal Export:</strong>
        {{ $printedAt->format('d-m-Y H:i') }}<br>

        <strong>Pencarian:</strong>
        {{ $search ?: 'Semua data' }}<br>

        <strong>Kelompok:</strong>
        {{ $group ?: 'Semua kelompok' }}<br>

        <strong>Total Equipment:</strong>
        {{ $equipment->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode</th>
                <th>Nama Equipment</th>
                <th>Kelompok</th>
                <th>Spesifikasi</th>
                <th>Lokasi</th>
                <th>Tahun</th>
                <th>Kondisi</th>
                <th>Qty</th>
                <th>Estimasi Nilai</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($equipment as $index => $e)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="nowrap">{{ $e->equipment_code }}</td>
                    <td>{{ $e->name }}</td>
                    <td>{{ $e->asset_group ?: '-' }}</td>
                    <td>{{ $e->specification ?: '-' }}</td>
                    <td>{{ $e->location ?: '-' }}</td>
                    <td class="text-center">{{ $e->year_acquired ?: '-' }}</td>
                    <td class="text-center">
                        {{ $e->condition_rate !== null
                            ? number_format((float) $e->condition_rate * 100, 0) . '%'
                            : '-' }}
                    </td>
                    <td class="text-center">{{ $e->quantity ?? '-' }}</td>
                    <td class="nowrap">
                        {{ $e->estimated_value !== null
                            ? 'Rp ' . number_format((float) $e->estimated_value, 0, ',', '.')
                            : '-' }}
                    </td>
                    <td>{{ $e->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center">
                        Tidak ada data equipment.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini dibuat secara otomatis oleh Maintenance X.
    </div>

</body>
</html>
