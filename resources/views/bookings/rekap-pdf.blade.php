<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Peminjaman 30 Hari</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111827; margin: 20px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px; }
        .no-print { margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #374151; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; }
        .total-row th { background: #e5e7eb; }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak / Simpan sebagai PDF</button>
    </div>

    <div class="header">
        <div>
            <h2 style="margin:0 0 4px 0;">Rekap Peminjaman Ruangan & Pengunjung (30 Hari)</h2>
            <div>Mencakup seluruh pendaftaran mandiri maupun yang didaftarkan admin/petugas</div>
        </div>
        <div style="text-align:right;">
            <div>Dicetak: {{ $generatedAt }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Pengunjung / Pemohon</th>
                <th>Didaftarkan Oleh</th>
                <th>Ruangan</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Orang</th>
                <th>Paket</th>
                <th>Status</th>
                <th>Total Biaya</th>
            </tr>
        </thead>
        <tbody>
            @php $sumTotal = 0; @endphp
            @forelse ($bookings as $i => $row)
                @php $sumTotal += (int) $row->total_cost; @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $row->user_name }}</td>
                    <td>{{ $row->registered_by ?: 'Mandiri' }}</td>
                    <td>{{ $row->room }}</td>
                    <td>{{ $row->date ? $row->date->format('d/m/Y') : '-' }}</td>
                    <td>{{ $row->start_time }} WIB</td>
                    <td>{{ $row->participants }}</td>
                    <td>{{ $row->service_tier }}</td>
                    <td>{{ $row->status }}</td>
                    <td>Rp {{ number_format($row->total_cost, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align:center;">Tidak ada data peminjaman pada rentang 30 hari.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <th colspan="9" style="text-align:right;">TOTAL KESELURUHAN</th>
                <th>Rp {{ number_format($sumTotal, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</body>
</html>