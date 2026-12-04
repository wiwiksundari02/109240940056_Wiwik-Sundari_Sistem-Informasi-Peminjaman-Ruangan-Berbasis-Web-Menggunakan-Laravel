<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $billNumber }} - Tagihan Peminjaman Ruangan</title>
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
            --success-soft: #ecfdf5;
            --success-text: #047857;
            --amber-soft: #fffbeb;
            --amber-text: #b45309;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, Arial, sans-serif;
            background: var(--bg);
            color: var(--text);
            padding: 28px 16px 48px;
        }

        .container {
            max-width: 780px;
            margin: 0 auto;
        }

        .no-print {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 16px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 15px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #fff;
            color: var(--text);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }

        .btn:hover {
            background: #f8fafc;
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
        }

        .bill-card {
            background: var(--card);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 28px 30px;
            box-shadow: 0 12px 28px -18px rgba(15, 23, 42, 0.22);
        }

        .bill-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 14px;
            padding-bottom: 18px;
            border-bottom: 2px solid #e2e8f0;
        }

        .brand-title {
            margin: 0 0 4px;
            font-size: 21px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .brand-sub {
            font-size: 13px;
            color: var(--muted);
        }

        .bill-meta {
            text-align: right;
        }

        .bill-number {
            font-size: 16px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 6px;
        }

        .status-pill {
            display: inline-block;
            padding: 3px 10px;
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
            color: var(--success-text);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px 24px;
            margin: 20px 0;
            padding: 16px 18px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
        }

        @media (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            .bill-meta {
                text-align: left;
            }
        }

        .info-item-label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
            margin-bottom: 3px;
        }

        .info-item-value {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            line-height: 1.45;
        }

        .payment-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 8px;
            background: var(--primary-soft);
            color: var(--primary);
            font-size: 13px;
            font-weight: 700;
        }

        .payment-note {
            margin-top: 4px;
            font-size: 12.5px;
            color: var(--muted);
            font-weight: 400;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            font-size: 13.5px;
        }

        th, td {
            padding: 11px 10px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            vertical-align: top;
        }

        th {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #475569;
            background: #f8fafc;
        }

        .text-right {
            text-align: right;
        }

        .summary-wrap {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 18px;
        }

        .payment-box {
            flex: 1 1 260px;
            padding: 14px 16px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 13px;
        }

        .payment-box-title {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
            margin-bottom: 6px;
        }

        .total-box {
            flex: 0 1 320px;
            margin-left: auto;
            width: 100%;
            max-width: 320px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            font-size: 13.5px;
            color: #334155;
        }

        .grand-total {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-top: 8px;
            padding-top: 10px;
            border-top: 2px solid #0f172a;
            font-size: 17px;
            font-weight: 800;
            color: var(--primary);
        }

        .bill-footer {
            margin-top: 26px;
            padding-top: 14px;
            border-top: 1px dashed #cbd5e1;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 12px;
            color: var(--muted);
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .bill-card {
                border: none;
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    @php
        $isDone = ($booking->status ?? '') === 'Selesai';
        $registeredBy = data_get($booking, 'registered_by');
        $paymentKey = $paymentMethodKey ?? (data_get($booking, 'payment_method') ?: 'Cash');
        $paymentLabel = $paymentMethodLabel ?? $paymentKey;
        $paymentDesc = $paymentMethods[$paymentKey]['description'] ?? 'Pembayaran sesuai metode yang dipilih.';
        $formattedDate = $booking->date
            ? \Carbon\Carbon::parse($booking->date, 'Asia/Jakarta')->format('d/m/Y')
            : '-';
        $guestList = is_array($booking->guest_list ?? null) ? $booking->guest_list : [];
    @endphp

    <div class="container">
        <div class="no-print">
            <a href="{{ url('/bookings') }}" class="btn">&larr; Kembali ke Daftar &amp; Rekap</a>
            <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Bill / Simpan PDF</button>
        </div>

        <div class="bill-card">
            <div class="bill-header">
                <div>
                    <h1 class="brand-title">Tagihan Peminjaman Ruangan</h1>
                    <div class="brand-sub">Bukti Pemesanan &amp; Rincian Biaya Layanan</div>
                </div>

                <div class="bill-meta">
                    <div class="bill-number">{{ $billNumber }}</div>
                    <span class="status-pill {{ $isDone ? 'status-done' : 'status-active' }}">
                        {{ $booking->status }}
                    </span>
                </div>
            </div>

            <div class="info-grid">
                <div>
                    <div class="info-item-label">Pengunjung / Pemohon</div>
                    <div class="info-item-value">{{ $booking->user_name ?: 'Tamu' }}</div>
                </div>

                <div>
                    <div class="info-item-label">Didaftarkan Oleh</div>
                    <div class="info-item-value">{{ $registeredBy ?: 'Mandiri' }}</div>
                </div>

                <div>
                    <div class="info-item-label">Ruangan</div>
                    <div class="info-item-value">{{ $booking->room }}</div>
                </div>

                <div>
                    <div class="info-item-label">Tanggal &amp; Jam Masuk</div>
                    <div class="info-item-value">
                        {{ $formattedDate }} &bull; {{ $booking->start_time }} WIB
                    </div>
                </div>

                <div>
                    <div class="info-item-label">Jumlah Peserta</div>
                    <div class="info-item-value">{{ $booking->participants }} orang</div>
                </div>

                <div>
                    <div class="info-item-label">Metode Pembayaran</div>
                    <div class="info-item-value">
                        <span class="payment-badge">{{ $paymentLabel }}</span>
                    </div>
                </div>

                <div style="grid-column: 1 / -1;">
                    <div class="info-item-label">Keperluan</div>
                    <div class="info-item-value">{{ $booking->purpose }}</div>
                </div>

                @if (!empty($guestList))
                    <div style="grid-column: 1 / -1;">
                        <div class="info-item-label">Daftar Peserta / Pengunjung</div>
                        <div class="info-item-value" style="font-weight:500;">
                            {{ implode(', ', $guestList) }}
                        </div>
                    </div>
                @endif
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Deskripsi Layanan / Item</th>
                        <th>Keterangan</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Paket Layanan: {{ $tierLabel }}</strong></td>
                        <td>Biaya paket ruangan</td>
                        <td class="text-right">Rp {{ number_format($tierFee, 0, ',', '.') }}</td>
                    </tr>

                    @forelse ($extraItems as $extra)
                        <tr>
                            <td>{{ $extra['name'] }}</td>
                            <td>
                                @if (!empty($extra['per_participant']))
                                    Rp {{ number_format($extra['unit_price'], 0, ',', '.') }} &times; {{ $extra['participants'] }} orang
                                @else
                                    Paket (Rp {{ number_format($extra['unit_price'], 0, ',', '.') }})
                                @endif
                            </td>
                            <td class="text-right">Rp {{ number_format($extra['subtotal'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="color:#64748b; font-style:italic;">
                                Tidak ada konsumsi atau perlengkapan tambahan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="summary-wrap">
                <div class="payment-box">
                    <div class="payment-box-title">Informasi Pembayaran</div>
                    <div><strong>Metode:</strong> {{ $paymentLabel }}</div>
                    <div class="payment-note">{{ $paymentDesc }}</div>
                </div>

                <div class="total-box">
                    <div class="total-row">
                        <span>Subtotal Paket Layanan</span>
                        <span>Rp {{ number_format($tierFee, 0, ',', '.') }}</span>
                    </div>
                    <div class="total-row">
                        <span>Subtotal Tambahan</span>
                        <span>Rp {{ number_format($extrasTotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="grand-total">
                        <span>Total Biaya</span>
                        <span>Rp {{ number_format($totalCost, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <div class="bill-footer">
                <div>Dicetak pada: {{ $printedAt }}</div>
                <div>
                    @if ($booking->closed_at)
                        Closing: {{ $booking->closed_at }} ({{ $booking->closed_by ?? 'Admin' }})
                    @else
                        Status penggunaan: {{ $booking->status }}
                    @endif
                </div>
            </div>
        </div>
    </div>
</body>
</html>