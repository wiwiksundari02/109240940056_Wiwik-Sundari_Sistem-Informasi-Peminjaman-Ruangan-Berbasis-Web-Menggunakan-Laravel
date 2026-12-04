<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar & Rekap Peminjaman Ruangan</title>
    <style>
        :root {
            --bg: #f1f5f9;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #64748b;
            --border: #cbd5e1;
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --primary-soft: #eef2ff;
            --success: #059669;
            --success-hover: #047857;
            --success-soft: #ecfdf5;
            --amber-soft: #fffbeb;
            --amber-text: #b45309;
            --danger: #dc2626;
            --danger-hover: #b91c1c;
            --danger-bg: #fef2f2;
            --danger-border: #fca5a5;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, Arial, sans-serif;
            background: linear-gradient(180deg, #e2e8f0 0%, var(--bg) 220px);
            color: var(--text);
            min-height: 100vh;
            padding: 28px 16px 48px;
        }

        .container {
            max-width: 1320px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 20px;
        }

        .page-title {
            margin: 0 0 6px;
            font-size: 25px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .meta-line {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 13.5px;
            color: var(--muted);
        }

        .badge-role {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background: var(--primary-soft);
            color: var(--primary);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px 18px;
            box-shadow: 0 8px 20px -16px rgba(15, 23, 42, 0.2);
        }

        .stat-label {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .stat-value {
            font-size: 20px;
            font-weight: 800;
            color: var(--text);
        }

        .stat-value.highlight {
            color: var(--primary);
        }

        .card {
            background: var(--card);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 10px 25px -15px rgba(15, 23, 42, 0.16);
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
        }

        .btn-group {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-form {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
            margin-bottom: 16px;
        }

        input[type="text"],
        select {
            padding: 9px 12px;
            font-size: 13.5px;
            font-family: inherit;
            color: var(--text);
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
        }

        input[type="text"] {
            min-width: 260px;
        }

        input[type="text"]:focus,
        select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 8px 13px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text);
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .btn:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .btn-success {
            background: var(--success);
            border-color: var(--success);
            color: #fff;
        }

        .btn-success:hover {
            background: var(--success-hover);
        }

        .btn-danger {
            background: var(--danger);
            border-color: var(--danger);
            color: #fff;
        }

        .btn-danger:hover {
            background: var(--danger-hover);
        }

        .alert-ok {
            background: var(--success-soft);
            border: 1px solid #6ee7b7;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 13.5px;
            font-weight: 500;
        }

        .alert-err {
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 13.5px;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            background: #fff;
        }

        th, td {
            padding: 11px 12px;
            text-align: left;
            vertical-align: top;
            border-bottom: 1px solid #e2e8f0;
        }

        th {
            background: #f8fafc;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #475569;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .status-pill {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .status-active {
            background: var(--amber-soft);
            color: var(--amber-text);
        }

        .status-done {
            background: var(--success-soft);
            color: var(--success-hover);
        }

        .subtext {
            display: block;
            margin-top: 3px;
            font-size: 12px;
            color: var(--muted);
            line-height: 1.35;
        }

        .action-stack {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 96px;
        }

        .empty-state {
            text-align: center;
            padding: 28px 16px;
            color: var(--muted);
        }
    </style>
</head>
<body>
    @php
        $totalParticipants = collect($bookings)->sum(fn ($row) => (int) ($row->participants ?? 0));
    @endphp

    <div class="container">
        <div class="page-header">
            <div>
                <h1 class="page-title">
                    {{ $canManageReports ? 'Rekap Keseluruhan Peminjaman & Pengunjung' : 'Daftar Peminjaman Saya' }}
                </h1>
                <div class="meta-line">
                    <span class="badge-role">{{ $roleLabel }}</span>
                    <span>Login sebagai: <strong style="color:#0f172a;">{{ $currentUserName }}</strong></span>
                </div>
            </div>

            <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button type="submit" class="btn">Logout</button>
            </form>
        </div>

        @if (session('success'))
            <div class="alert-ok">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-err">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Total Data Peminjaman</div>
                <div class="stat-value">{{ count($bookings) }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Orang / Peserta</div>
                <div class="stat-value">{{ number_format($totalParticipants, 0, ',', '.') }} orang</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Rekap Biaya</div>
                <div class="stat-value highlight">Rp {{ number_format($grandTotal ?? 0, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="card">
            <div class="toolbar">
                <div class="btn-group">
                    <a href="{{ url('/bookings/create') }}" class="btn btn-primary">+ Ajukan / Daftarkan Pengunjung</a>
                    <a href="{{ url('/menu-ruangan') }}" class="btn">Menu Ruangan</a>
                </div>

                @if ($canManageReports)
                    <div class="btn-group">
                        <a href="{{ url('/bookings/export-csv') }}" class="btn btn-success">Unduh Rekap CSV</a>
                        <a href="{{ url('/bookings/rekap-30-hari/pdf') }}" target="_blank" class="btn">Rekap PDF 30 Hari</a>
                    </div>
                @endif
            </div>

            <form method="GET" action="{{ url('/bookings') }}" class="filter-form">
                <input
                    type="text"
                    name="cari"
                    value="{{ request('cari') }}"
                    placeholder="Cari pengunjung, ruangan, keperluan, atau admin..."
                >

                @if ($canManageReports && isset($staffNames) && $staffNames->count() > 0)
                    <select name="pendaftar">
                        <option value="">-- Semua Admin Pendaftar --</option>
                        @foreach ($staffNames as $staffName)
                            <option value="{{ $staffName }}" @selected(request('pendaftar') === $staffName)>
                                {{ $staffName }}
                            </option>
                        @endforeach
                    </select>
                @endif

                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ url('/bookings') }}" class="btn">Reset</a>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Pengunjung / Pemohon</th>
                            @if ($canManageReports)
                                <th>Didaftarkan Oleh</th>
                            @endif
                            <th>Ruangan</th>
                            <th>Jadwal</th>
                            <th>Orang</th>
                            <th>Layanan & Tambahan</th>
                            <th>Total Biaya</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bookings as $index => $item)
                            @php
                                $isDone = ($item->status ?? '') === 'Selesai';
                                $registeredBy = data_get($item, 'registered_by');
                            @endphp
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $item->user_name }}</strong>
                                    @if (!empty($item->guest_list))
                                        <span class="subtext">Peserta: {{ implode(', ', $item->guest_list) }}</span>
                                    @endif
                                </td>
                                @if ($canManageReports)
                                    <td>
                                        <strong>{{ $registeredBy ?: 'Mandiri' }}</strong>
                                    </td>
                                @endif
                                <td>
                                    <strong>{{ $item->room }}</strong>
                                    <span class="subtext">{{ $item->purpose }}</span>
                                </td>
                                <td>
                                    <strong>{{ $item->date ? $item->date->format('d/m/Y') : '-' }}</strong>
                                    <span class="subtext">{{ $item->start_time }} WIB</span>
                                </td>
                                <td>{{ $item->participants }}</td>
                                <td>
                                    <div>Paket: <strong>{{ $item->service_tier }}</strong></div>
                                    @if (!empty($item->extras))
                                        <span class="subtext">{{ implode(', ', $item->extras) }}</span>
                                    @endif
                                </td>
                                <td><strong>Rp {{ number_format($item->total_cost, 0, ',', '.') }}</strong></td>
                                <td>
                                    <span class="status-pill {{ $isDone ? 'status-done' : 'status-active' }}">
                                        {{ $item->status }}
                                    </span>
                                    @if ($item->closed_at)
                                        <span class="subtext">{{ $item->closed_at }}</span>
                                        @if ($item->closed_by)
                                            <span class="subtext">Oleh: {{ $item->closed_by }}</span>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    <div class="action-stack">
                                        <a href="{{ url('/bookings/' . $item->id . '/bill') }}" target="_blank" class="btn">Cetak Bill</a>

                                        @if (! $isDone)
                                            <form method="POST" action="{{ url('/bookings/' . $item->id . '/finish') }}">
                                                @csrf
                                                <button type="submit" class="btn btn-success" style="width:100%;">Closing</button>
                                            </form>
                                        @elseif ($canManageReports)
                                            <form method="POST" action="{{ url('/bookings/' . $item->id . '/delete') }}" onsubmit="return confirm('Hapus data peminjaman yang sudah closing ini?');">
                                                @csrf
                                                <button type="submit" class="btn btn-danger" style="width:100%;">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $canManageReports ? 10 : 9 }}" class="empty-state">
                                    Belum ada data peminjaman yang sesuai dengan filter saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>