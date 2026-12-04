<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Peminjaman Ruangan</title>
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
            --staff-bg: #eff6ff;
            --staff-border: #93c5fd;
            --staff-text: #1d4ed8;
            --danger-bg: #fef2f2;
            --danger-border: #fca5a5;
            --danger-text: #991b1b;
            --success-soft: #ecfdf5;
            --success-text: #047857;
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
            max-width: 980px;
            margin: 0 auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .page-title {
            margin: 0;
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .page-subtitle {
            margin: 4px 0 0;
            font-size: 14px;
            color: var(--muted);
        }

        .nav-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-outline {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 14px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--card);
            color: var(--text);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            transition: all 0.15s ease;
        }

        .btn-outline:hover {
            background: #f8fafc;
            border-color: #94a3b8;
        }

        .layout-grid {
            display: grid;
            grid-template-columns: 1fr 300px;
            gap: 20px;
            align-items: start;
        }

        @media (max-width: 860px) {
            .layout-grid {
                grid-template-columns: 1fr;
            }
        }

        .card {
            background: var(--card);
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 25px -15px rgba(15, 23, 42, 0.18);
        }

        .section-title {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--muted);
            margin: 22px 0 12px;
            padding-bottom: 6px;
            border-bottom: 1px solid #f1f5f9;
        }

        .section-title:first-child {
            margin-top: 0;
        }

        .staff-card {
            background: var(--staff-bg);
            border: 1px solid var(--staff-border);
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 20px;
        }

        .staff-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 14px;
        }

        .staff-title {
            margin: 0;
            font-size: 15px;
            font-weight: 700;
            color: var(--staff-text);
        }

        .staff-badge {
            font-size: 11.5px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            background: #dbeafe;
            color: var(--staff-text);
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .row-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        @media (max-width: 640px) {
            .row-3 {
                grid-template-columns: 1fr;
            }
        }

        label.field-label {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #1e293b;
        }

        .hint {
            font-size: 12px;
            color: var(--muted);
            margin-top: 5px;
        }

        input[type="text"],
        input[type="date"],
        input[type="time"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            font-size: 14px;
            font-family: inherit;
            color: var(--text);
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14);
        }

        textarea {
            resize: vertical;
            min-height: 78px;
        }

        .tier-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 12px;
        }

        .payment-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
        }

        .option-card {
            position: relative;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 13px 14px;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #fff;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .option-card:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }

        .option-card input {
            margin-top: 2px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .option-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            display: block;
        }

        .option-price {
            font-size: 12.5px;
            font-weight: 700;
            color: var(--primary);
            display: block;
            margin-top: 2px;
        }

        .option-desc {
            font-size: 12px;
            color: var(--muted);
            display: block;
            margin-top: 4px;
            line-height: 1.4;
        }

        .extras-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 10px;
        }

        .error-box {
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 18px;
            font-size: 13.5px;
        }

        .error-box ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }

        .summary-card {
            position: sticky;
            top: 24px;
        }

        .summary-title {
            margin: 0 0 14px;
            font-size: 16px;
            font-weight: 700;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            font-size: 13.5px;
            padding: 8px 0;
            border-bottom: 1px dashed #e2e8f0;
            color: #334155;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 2px solid #e2e8f0;
        }

        .summary-total-label {
            font-size: 14px;
            font-weight: 700;
        }

        .summary-total-value {
            font-size: 19px;
            font-weight: 800;
            color: var(--primary);
        }

        .summary-note {
            margin-top: 12px;
            padding: 10px 12px;
            border-radius: 10px;
            background: var(--success-soft);
            color: var(--success-text);
            font-size: 12px;
            line-height: 1.45;
        }

        .btn-submit {
            width: 100%;
            margin-top: 16px;
            padding: 12px 18px;
            border: none;
            border-radius: 11px;
            background: var(--primary);
            color: #fff;
            font-size: 14.5px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s ease, transform 0.08s ease;
        }

        .btn-submit:hover {
            background: var(--primary-hover);
        }

        .btn-submit:active {
            transform: scale(0.99);
        }
    </style>
</head>
<body>
    @php
        $availablePayments = !empty($paymentMethods) ? $paymentMethods : [
            'Cash' => [
                'label' => 'Cash / Tunai',
                'description' => 'Pembayaran langsung tunai ke petugas atau kasir.',
            ],
            'QRIS' => [
                'label' => 'QRIS',
                'description' => 'Pembayaran scan QRIS melalui mobile banking atau e-wallet.',
            ],
            'Transfer' => [
                'label' => 'Transfer Bank',
                'description' => 'Pembayaran melalui transfer rekening bank.',
            ],
        ];
        $selectedPayment = old('payment_method', 'Cash');
    @endphp

    <div class="container">
        <div class="page-header">
            <div>
                <h1 class="page-title">Form Peminjaman Ruangan</h1>
                <p class="page-subtitle">Atur jadwal ruangan, paket layanan, konsumsi/perlengkapan, metode pembayaran, dan data pengunjung.</p>
            </div>
            <div class="nav-actions">
                <a href="{{ url('/menu-ruangan') }}" class="btn-outline">Menu Ruangan</a>
                <a href="{{ url('/bookings') }}" class="btn-outline">Daftar &amp; Rekap</a>
            </div>
        </div>

        @if ($errors->any())
            <div class="error-box">
                <strong>Mohon periksa kembali data yang diinput:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ url('/bookings') }}" id="bookingForm">
            @csrf

            <div class="layout-grid">
                <div class="card">
                    @if (!empty($canRegisterForOthers))
                        <div class="staff-card">
                            <div class="staff-header">
                                <h2 class="staff-title">Mode Admin / Petugas: Pendaftaran Pengunjung</h2>
                                <span class="staff-badge">Akses Staf</span>
                            </div>

                            <div class="form-group">
                                <label for="visitor_name" class="field-label">Nama Pengunjung / Tamu (Opsional)</label>
                                <input
                                    type="text"
                                    id="visitor_name"
                                    name="visitor_name"
                                    value="{{ old('visitor_name') }}"
                                    placeholder="Kosongkan jika mendaftar atas akun Anda sendiri"
                                >
                                <div class="hint">Data tetap akan masuk ke rekap keseluruhan untuk semua admin/petugas.</div>
                            </div>

                            <div class="form-group">
                                <label for="target_user_id" class="field-label">Atau Pilih Akun Pengguna Terdaftar (Opsional)</label>
                                <select id="target_user_id" name="target_user_id">
                                    <option value="">-- Tidak dipilih / Sesuai Nama Pengunjung --</option>
                                    @foreach ($registeredUsers as $u)
                                        <option value="{{ $u->id }}" @selected(old('target_user_id') == $u->id)>
                                            {{ $u->name }} ({{ $u->email }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif

                    <div class="section-title">Informasi Ruangan &amp; Jadwal</div>

                    <div class="form-group">
                        <label for="room" class="field-label">Ruangan</label>
                        <select id="room" name="room" required>
                            <option value="">-- Pilih Ruangan --</option>
                            @foreach ($rooms as $roomName)
                                <option value="{{ $roomName }}" @selected(old('room', $selectedRoom ?? '') === $roomName)>
                                    {{ $roomName }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row-3 form-group">
                        <div>
                            <label for="date" class="field-label">Tanggal Kunjungan</label>
                            <input
                                type="date"
                                id="date"
                                name="date"
                                value="{{ old('date', now('Asia/Jakarta')->toDateString()) }}"
                                required
                            >
                        </div>

                        <div>
                            <label for="start_time" class="field-label">Jam Masuk (WIB)</label>
                            <input
                                type="time"
                                id="start_time"
                                name="start_time"
                                value="{{ old('start_time', '09:00') }}"
                                required
                            >
                        </div>

                        <div>
                            <label for="participants" class="field-label">Banyak Orang</label>
                            <input
                                type="number"
                                id="participants"
                                name="participants"
                                min="1"
                                value="{{ old('participants', 1) }}"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="guest_list" class="field-label">Daftar Nama Peserta / Pengunjung</label>
                        <textarea
                            id="guest_list"
                            name="guest_list"
                            placeholder="Contoh: Andi, Budi, Citra (bisa dipisah koma atau baris baru)"
                        >{{ old('guest_list') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label for="purpose" class="field-label">Keperluan Peminjaman</label>
                        <input
                            type="text"
                            id="purpose"
                            name="purpose"
                            value="{{ old('purpose') }}"
                            placeholder="Contoh: Rapat koordinasi tim / presentasi proyek"
                            required
                        >
                    </div>

                    <div class="section-title">Kelas Layanan</div>

                    <div class="form-group tier-grid">
                        @foreach ($serviceTiers as $tierKey => $tier)
                            <label class="option-card">
                                <input
                                    type="radio"
                                    name="service_tier"
                                    value="{{ $tierKey }}"
                                    data-fee="{{ (int) $tier['fee'] }}"
                                    @checked(old('service_tier', 'Reguler') === $tierKey)
                                >
                                <span>
                                    <span class="option-name">{{ $tier['label'] }}</span>
                                    <span class="option-price">Rp {{ number_format($tier['fee'], 0, ',', '.') }}</span>
                                    <span class="option-desc">{{ $tier['description'] }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>

                    <div class="section-title">Konsumsi &amp; Perlengkapan Tambahan</div>

                    <div class="form-group extras-grid">
                        @foreach ($extras as $extraName => $extraMeta)
                            <label class="option-card">
                                <input
                                    type="checkbox"
                                    name="extras[]"
                                    value="{{ $extraName }}"
                                    data-price="{{ (int) $extraMeta['price'] }}"
                                    data-per-participant="{{ !empty($extraMeta['per_participant']) ? '1' : '0' }}"
                                    @checked(in_array($extraName, old('extras', []), true))
                                >
                                <span>
                                    <span class="option-name">{{ $extraName }}</span>
                                    <span class="option-price">
                                        Rp {{ number_format($extraMeta['price'], 0, ',', '.') }}
                                        {{ !empty($extraMeta['per_participant']) ? '/ orang' : '/ paket' }}
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>

                    <div class="section-title">Metode Pembayaran</div>

                    <div class="form-group payment-grid">
                        @foreach ($availablePayments as $methodKey => $methodMeta)
                            <label class="option-card">
                                <input
                                    type="radio"
                                    name="payment_method"
                                    value="{{ $methodKey }}"
                                    data-label="{{ $methodMeta['label'] ?? $methodKey }}"
                                    @checked($selectedPayment === $methodKey)
                                >
                                <span>
                                    <span class="option-name">{{ $methodMeta['label'] ?? $methodKey }}</span>
                                    @if (!empty($methodMeta['description']))
                                        <span class="option-desc">{{ $methodMeta['description'] }}</span>
                                    @endif
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <aside class="card summary-card">
                    <h2 class="summary-title">Ringkasan Biaya</h2>

                    <div class="summary-row">
                        <span>Paket Layanan</span>
                        <strong id="summaryTierFee">Rp 0</strong>
                    </div>

                    <div class="summary-row">
                        <span>Tambahan &amp; Konsumsi</span>
                        <strong id="summaryExtrasFee">Rp 0</strong>
                    </div>

                    <div class="summary-row">
                        <span>Jumlah Orang</span>
                        <strong id="summaryParticipants">1 orang</strong>
                    </div>

                    <div class="summary-row">
                        <span>Metode Bayar</span>
                        <strong id="summaryPayment">{{ $availablePayments[$selectedPayment]['label'] ?? $selectedPayment }}</strong>
                    </div>

                    <div class="summary-total">
                        <span class="summary-total-label">Estimasi Total</span>
                        <span class="summary-total-value" id="summaryTotal">Rp 0</span>
                    </div>

                    <div class="summary-note">
                        Data yang disimpan akan langsung tercatat dan tampil pada daftar &amp; rekap keseluruhan.
                    </div>

                    <button type="submit" class="btn-submit">Simpan Peminjaman</button>
                </aside>
            </div>
        </form>
    </div>

    <script>
        (function () {
            const form = document.getElementById('bookingForm');
            if (!form) return;

            const participantsInput = document.getElementById('participants');
            const guestListInput = document.getElementById('guest_list');
            const tierInputs = form.querySelectorAll('input[name="service_tier"]');
            const extraInputs = form.querySelectorAll('input[name="extras[]"]');
            const paymentInputs = form.querySelectorAll('input[name="payment_method"]');

            const summaryTierFee = document.getElementById('summaryTierFee');
            const summaryExtrasFee = document.getElementById('summaryExtrasFee');
            const summaryParticipants = document.getElementById('summaryParticipants');
            const summaryPayment = document.getElementById('summaryPayment');
            const summaryTotal = document.getElementById('summaryTotal');

            const formatRupiah = (num) => 'Rp ' + Number(num || 0).toLocaleString('id-ID');

            const getEffectiveParticipants = () => {
                let count = Math.max(1, parseInt(participantsInput?.value || '1', 10) || 1);
                const rawGuests = (guestListInput?.value || '')
                    .split(/[\r\n,]+/)
                    .map((s) => s.trim())
                    .filter(Boolean);

                if (rawGuests.length > count) {
                    count = rawGuests.length;
                }
                return count;
            };

            const updateSummary = () => {
                const count = getEffectiveParticipants();
                let tierFee = 0;

                tierInputs.forEach((radio) => {
                    if (radio.checked) {
                        tierFee = parseInt(radio.dataset.fee || '0', 10) || 0;
                    }
                });

                let extrasFee = 0;
                extraInputs.forEach((chk) => {
                    if (chk.checked) {
                        const price = parseInt(chk.dataset.price || '0', 10) || 0;
                        const perPerson = chk.dataset.perParticipant === '1';
                        extrasFee += perPerson ? (price * count) : price;
                    }
                });

                let paymentLabel = 'Cash / Tunai';
                paymentInputs.forEach((radio) => {
                    if (radio.checked) {
                        paymentLabel = radio.dataset.label || radio.value;
                    }
                });

                const total = tierFee + extrasFee;

                if (summaryTierFee) summaryTierFee.textContent = formatRupiah(tierFee);
                if (summaryExtrasFee) summaryExtrasFee.textContent = formatRupiah(extrasFee);
                if (summaryParticipants) summaryParticipants.textContent = count + ' orang';
                if (summaryPayment) summaryPayment.textContent = paymentLabel;
                if (summaryTotal) summaryTotal.textContent = formatRupiah(total);
            };

            participantsInput?.addEventListener('input', updateSummary);
            guestListInput?.addEventListener('input', updateSummary);
            tierInputs.forEach((el) => el.addEventListener('change', updateSummary));
            extraInputs.forEach((el) => el.addEventListener('change', updateSummary));
            paymentInputs.forEach((el) => el.addEventListener('change', updateSummary));

            updateSummary();
        })();
    </script>
</body>
</html>