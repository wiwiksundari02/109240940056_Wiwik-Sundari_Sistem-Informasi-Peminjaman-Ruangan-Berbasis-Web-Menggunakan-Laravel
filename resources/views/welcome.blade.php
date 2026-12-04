<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Peminjaman Ruangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white flex items-center justify-center p-4">
    <div class="w-full max-w-md rounded-3xl bg-gradient-to-b from-indigo-500 to-indigo-700 p-6 sm:p-8 shadow-2xl">
        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full border border-indigo-200/30 bg-indigo-400/25 text-amber-300 shadow-md">
            <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M3 21h18"></path>
                <path d="M5 21V7l8-4v18"></path>
                <path d="M19 21V11l-6-4"></path>
                <path d="M9 9v.01"></path>
                <path d="M9 12v.01"></path>
                <path d="M9 15v.01"></path>
                <path d="M9 18v.01"></path>
            </svg>
        </div>

        <p class="text-center text-[11px] font-semibold tracking-widest uppercase text-indigo-100">
            Selamat Datang Di
        </p>
        <h1 class="text-center text-2xl sm:text-3xl font-extrabold text-amber-300 mt-1">
            Peminjaman Ruangan
        </h1>
        <p class="text-center text-xs sm:text-sm text-indigo-100/90 mt-2 mb-6">
            Kelola jadwal rapat, diskusi, dan penggunaan ruangan dengan cepat dan teratur.
        </p>

        @if ($errors->any())
            <div class="mb-4 rounded-xl border border-rose-300/40 bg-rose-950/70 px-4 py-3 text-xs text-rose-100">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="rounded-2xl border border-indigo-300/25 bg-indigo-800/45 p-5 shadow-inner">
            <form action="{{ url('/login') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-indigo-100 mb-1.5">
                        Email
                    </label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           placeholder="nama@contoh.com"
                           class="w-full rounded-xl bg-white px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-300">
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-indigo-100 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <input type="password"
                               id="password"
                               name="password"
                               required
                               placeholder="Masukkan password"
                               class="w-full rounded-xl bg-white pl-4 pr-11 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-amber-300">
                        <button type="button"
                                onclick="togglePassword()"
                                aria-label="Tampilkan atau sembunyikan password"
                                class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-500 hover:text-slate-800">
                            <svg id="eye-icon" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-amber-400 hover:bg-amber-300 py-3 text-sm font-extrabold text-slate-950 shadow transition">
                    Masuk
                </button>
            </form>

            {{-- Tombol lanjut tanpa login sebagai tamu --}}
            <a href="{{ url('/menu-ruangan') }}"
               class="mt-3 flex w-full items-center justify-center rounded-xl border border-indigo-200/35 bg-indigo-900/50 hover:bg-indigo-900/80 py-2.5 text-xs sm:text-sm font-bold text-indigo-100 transition">
                Lanjut sebagai Tamu
            </a>

            <p class="mt-4 text-center text-xs text-indigo-100">
                Belum punya akun?
                <a href="{{ url('/register') }}" class="font-extrabold text-amber-300 hover:underline">
                    Daftar di sini
                </a>
            </p>
        </div>

        <p class="mt-6 text-center text-[11px] text-indigo-100/80 leading-relaxed">
            Dengan melanjutkan ke form peminjaman, Anda menyetujui
            <span class="underline">Ketentuan Penggunaan</span> dan <span class="underline">Kebijakan Privasi</span>.
        </p>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>