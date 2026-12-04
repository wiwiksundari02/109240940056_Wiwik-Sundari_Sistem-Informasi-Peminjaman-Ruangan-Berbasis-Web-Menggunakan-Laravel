<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Pilihan Ruangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white flex items-center justify-center p-4">
    <div class="w-full max-w-2xl rounded-2xl border border-indigo-500/30 bg-indigo-950/70 p-6 shadow-xl">
        {{-- Header halaman & tombol ke daftar peminjaman --}}
        <div class="flex items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-xl font-bold text-white">Pilih Ruangan</h1>
                <p class="text-xs text-indigo-200 mt-1">
                    Total {{ count($rooms ?? []) }} ruangan tersedia untuk diajukan
                </p>
            </div>
            <a href="{{ url('/bookings') }}"
               class="rounded-lg border border-indigo-400/40 bg-indigo-900/60 px-3.5 py-2 text-xs font-semibold text-indigo-100 hover:bg-indigo-800 transition">
                Lihat Daftar Peminjaman
            </a>
        </div>

        {{-- Form GET mengarah ke /bookings/create?room=... --}}
        <form action="{{ url('/bookings/create') }}" method="GET" class="space-y-5">
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="block text-xs font-semibold text-indigo-100">
                        Daftar Ruangan
                    </span>
                    <span class="text-[11px] text-indigo-300">
                        Gulir ke bawah untuk melihat lainnya
                    </span>
                </div>

                {{-- Wadah grid 2 kolom dengan scroll (max-h-64 overflow-y-auto) --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-64 overflow-y-auto rounded-xl border border-indigo-400/30 bg-slate-900/70 p-3">
                    @forelse ($rooms ?? [] as $room)
                        @php
                            $isSelected = old('room', request('room')) === $room;
                        @endphp
                        <label class="flex items-center gap-2.5 rounded-lg border px-3 py-2 text-xs sm:text-sm cursor-pointer transition {{ $isSelected ? 'border-amber-300 bg-indigo-800/80 text-white font-semibold' : 'border-indigo-500/20 bg-indigo-950/60 text-indigo-100 hover:bg-indigo-900/70' }}">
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

            {{-- Tombol aksi bawah --}}
            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ url('/bookings/create') }}"
                   class="rounded-lg border border-indigo-400/30 px-4 py-2.5 text-xs font-semibold text-indigo-100 hover:bg-indigo-900/60 transition">
                    Lewati & Isi Form
                </a>
                <button type="submit"
                        class="rounded-lg bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs font-bold px-5 py-2.5 transition">
                    Lanjut ke Form Peminjaman
                </button>
            </div>
        </form>
    </div>
</body>
</html>