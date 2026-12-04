<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Peminjaman Ruangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white flex items-center justify-center p-4">
    <div class="w-full max-w-2xl rounded-2xl border border-indigo-500/30 bg-indigo-950/70 p-6 shadow-xl">
        {{-- Header halaman & tombol navigasi --}}
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-xl font-bold text-white">Form Pengajuan Peminjaman</h1>
                <p class="text-xs text-indigo-200 mt-1">
                    Pilih ruangan, tanggal, banyak orang, dan keperluan peminjaman
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ url('/menu-ruangan') }}"
                   class="rounded-lg border border-indigo-400/40 bg-indigo-900/60 px-3.5 py-2 text-xs font-semibold text-indigo-100 hover:bg-indigo-800 transition">
                    Menu Ruangan
                </a>
                <a href="{{ url('/bookings') }}"
                   class="rounded-lg border border-indigo-400/40 bg-indigo-900/60 px-3.5 py-2 text-xs font-semibold text-indigo-100 hover:bg-indigo-800 transition">
                    Daftar Peminjaman
                </a>
            </div>
        </div>

        {{-- Tampilkan pesan error validasi jika ada --}}
        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-rose-400/40 bg-rose-950/70 p-3.5 text-xs text-rose-100">
                <p class="font-semibold mb-1">Periksa kembali isian form:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/bookings') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Pilihan Ruangan: Grid 2 kolom scrollable --}}
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <span class="block text-xs font-semibold text-indigo-100">
                        Ruangan ({{ count($rooms ?? []) }} pilihan)
                    </span>
                    <span class="text-[11px] text-indigo-300">
                        Gulir ke bawah untuk melihat lainnya
                    </span>
                </div>

                <div id="room-grid" class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-64 overflow-y-auto rounded-xl border border-indigo-400/30 bg-slate-900/70 p-3">
                    @forelse ($rooms ?? [] as $room)
                        @php
                            $isSelected = old('room', $selectedRoom ?? request('room')) === $room;
                        @endphp
                        <label data-room-label class="flex items-center gap-2.5 rounded-lg border px-3 py-2 text-xs sm:text-sm cursor-pointer transition {{ $isSelected ? 'border-amber-300 bg-indigo-800/80 text-white font-semibold' : 'border-indigo-500/20 bg-indigo-950/60 text-indigo-100 hover:bg-indigo-900/70' }}">
                            <input type="radio"
                                   name="room"
                                   value="{{ $room }}"
                                   {{ $isSelected ? 'checked' : '' }}
                                   required
                                   class="accent-amber-400">
                            <span class="truncate">{{ $room }}</span>
                        </label>
                    @empty
                        <p class="col-span-full text-center text-xs text-indigo-300 py-6">
                            Belum ada data ruangan tersedia.
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- Tanggal & Banyak Orang --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="date" class="block text-xs font-semibold text-indigo-100 mb-1.5">
                        Tanggal Peminjaman
                    </label>
                    <input id="date"
                           type="date"
                           name="date"
                           value="{{ old('date', date('d-m-y')) }}"
                           required
                           class="w-full rounded-lg bg-white text-slate-900 text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-300">
                    <p id="date-preview" class="text-[11px] text-indigo-200 mt-1">
                        Hari/Bulan/Tahun: -
                    </p>
                </div>

                <div>
                    <label for="participants" class="block text-xs font-semibold text-indigo-100 mb-1.5">
                        Banyak Orang
                    </label>
                    <input id="participants"
                           type="number"
                           name="participants"
                           min="1"
                           value="{{ old('participants') }}"
                           required
                           placeholder="Contoh: 15"
                           class="w-full rounded-lg bg-white text-slate-900 text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-300">
                </div>
            </div>

            {{-- Keperluan Peminjaman --}}
            <div>
                <label for="purpose" class="block text-xs font-semibold text-indigo-100 mb-1.5">
                    Keperluan Peminjaman
                </label>
                <input id="purpose"
                       type="text"
                       name="purpose"
                       value="{{ old('purpose') }}"
                       required
                       placeholder="Contoh: Rapat koordinasi tim proyek"
                       class="w-full rounded-lg bg-white text-slate-900 text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-300">
            </div>

            {{-- Tombol aksi --}}
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ url('/bookings') }}"
                   class="rounded-lg border border-indigo-400/30 px-4 py-2.5 text-xs font-semibold text-indigo-100 hover:bg-indigo-900/60 transition">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-lg bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-bold px-5 py-2.5 transition">
                    Simpan Peminjaman
                </button>
            </div>
        </form>
    </div>

    {{-- Preview tanggal berformat Hari/Bulan/Tahun (dd/mm/yyyy) & sinkronisasi pilihan ruangan --}}
    <script>
        (function () {
            const dateInput = document.getElementById('date');
            const previewEl = document.getElementById('date-preview');

            function formatTanggalID(value) {
                if (!value) return '-';
                const parts = value.split('-'); // [YYYY, MM, DD]
                if (parts.length !== 3) return value;
                return `${parts[2]}/${parts[1]}/${parts[0]}`; // dd/mm/yyyy
            }

            function updatePreview() {
                if (dateInput && previewEl) {
                    previewEl.textContent = 'Hari/Bulan/Tahun: ' + formatTanggalID(dateInput.value);
                }
            }

            if (dateInput) {
                dateInput.addEventListener('input', updatePreview);
                dateInput.addEventListener('change', updatePreview);
                updatePreview();
            }

            const roomRadios = document.querySelectorAll('input[name="room"]');
            const activeClasses = ['border-amber-300', 'bg-indigo-800/80', 'text-white', 'font-semibold'];
            const inactiveClasses = ['border-indigo-500/20', 'bg-indigo-950/60', 'text-indigo-100', 'hover:bg-indigo-900/70'];

            function syncRoomHighlight() {
                roomRadios.forEach((radio) => {
                    const label = radio.closest('label[data-room-label]');
                    if (!label) return;
                    if (radio.checked) {
                        label.classList.remove(...inactiveClasses);
                        label.classList.add(...activeClasses);
                    } else {
                        label.classList.remove(...activeClasses);
                        label.classList.add(...inactiveClasses);
                    }
                });
            }

            roomRadios.forEach((radio) => {
                radio.addEventListener('change', syncRoomHighlight);
            });
            syncRoomHighlight();
        })();
    </script>
</body>
</html>