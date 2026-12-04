<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Penjualan Keseluruhan</title>
</head>
<body>
    <h2>Rekap Pengunjung & Penjualan Keseluruhan</h2>

    @if(session('success'))
        <div style="color: green; margin-bottom: 12px;">
            {{ session('success') }}
        </div>
    @endif

    <div style="margin-bottom: 16px;">
        <a href="{{ route('admin.pengunjung.create') }}">+ Daftarkan Pengunjung Baru</a>
    </div>

    <form method="GET" action="{{ route('admin.rekap.index') }}" style="margin-bottom: 16px;">
        <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama pengunjung...">
        <button type="submit">Filter</button>
        <a href="{{ route('admin.rekap.index') }}">Reset</a>
    </form>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Pengunjung</th>
                <th>No. HP</th>
                <th>Didaftarkan Oleh</th>
                <th>Jumlah Transaksi</th>
                <th>Total Penjualan</th>
                <th>Tanggal Daftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekap as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->no_hp ?? '-' }}</td>
                    <td>{{ $item->pendaftar->name ?? 'Mandiri / Sistem' }}</td>
                    <td>{{ $item->penjualan_count }}</td>
                    <td>Rp {{ number_format($item->penjualan_sum_total_harga ?? 0, 0, ',', '.') }}</td>
                    <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" align="center">Belum ada data pengunjung.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" align="right">Grand Total Penjualan</th>
                <th colspan="2" align="left">
                    Rp {{ number_format($grandTotal ?? 0, 0, ',', '.') }}
                </th>
            </tr>
        </tfoot>
    </table>
</body>
</html>