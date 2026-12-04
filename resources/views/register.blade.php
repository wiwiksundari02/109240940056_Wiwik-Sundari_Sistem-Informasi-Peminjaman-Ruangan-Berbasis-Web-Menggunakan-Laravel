<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Peminjaman Ruangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 flex items-center justify-center p-4">

    <div class="w-full max-w-sm rounded-3xl bg-gradient-to-b from-indigo-600 via-blue-700 to-blue-800 text-white shadow-2xl p-7 text-center">

        <p class="text-[11px] uppercase tracking-widest text-blue-200 font-semibold mb-1">
            Buat Akun Baru
        </p>
        <h1 class="text-2xl font-extrabold text-amber-300 tracking-tight mb-1">
            Daftar Peminjaman
        </h1>
        <p class="text-xs text-blue-100 leading-relaxed mb-5 px-1">
            Lengkapi data di bawah untuk mulai mengajukan peminjaman ruangan.
        </p>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-rose-500/25 border border-rose-300/40 px-3 py-2 text-left text-xs text-rose-100">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/register') }}" class="space-y-3 text-left bg-white/10 border border-white/15 rounded-2xl p-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-semibold text-blue-100 mb-1">Nama Lengkap</label>
                <input id="name"
                       type="text"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       placeholder="Nama Anda"
                       class="w-full rounded-lg bg-white text-slate-900 placeholder-slate-400 text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-300">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-blue-100 mb-1">Email</label>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       placeholder="nama@contoh.com"
                       class="w-full rounded-lg bg-white text-slate-900 placeholder-slate-400 text-sm px-3.5 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-300">
            </div>

            <!-- Input Password + Ikon Mata -->
            <div>
                <label for="password" class="block text-xs font-semibold text-blue-100 mb-1">Password</label>
                <div class="relative flex items-center">
                    <input id="password"
                           type="password"
                           name="password"
                           required
                           placeholder="Minimal 6 karakter"
                           class="w-full rounded-lg bg-white text-slate-900 placeholder-slate-400 text-sm pl-3.5 pr-10 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-300">

                    <button type="button"
                            onclick="toggleVisibility('password', 'eye-open-password', 'eye-closed-password')"
                            aria-label="Tampilkan atau sembunyikan password"
                            class="absolute right-2.5 text-slate-500 hover:text-slate-800 p-1 rounded transition cursor-pointer">
                        <svg id="eye-open-password" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg id="eye-closed-password" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Input Konfirmasi Password + Ikon Mata -->
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-blue-100 mb-1">Konfirmasi Password</label>
                <div class="relative flex items-center">
                    <input id="password_confirmation"
                           type="password"
                           name="password_confirmation"
                           required
                           placeholder="Ulangi password"
                           class="w-full rounded-lg bg-white text-slate-900 placeholder-slate-400 text-sm pl-3.5 pr-10 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-300">

                    <button type="button"
                            onclick="toggleVisibility('password_confirmation', 'eye-open-confirm', 'eye-closed-confirm')"
                            aria-label="Tampilkan atau sembunyikan konfirmasi password"
                            class="absolute right-2.5 text-slate-500 hover:text-slate-800 p-1 rounded transition cursor-pointer">
                        <svg id="eye-open-confirm" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg id="eye-closed-confirm" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
            </div>

            <button type="submit"
                    class="w-full bg-amber-400 hover:bg-amber-300 text-slate-950 font-bold py-2.5 px-4 rounded-lg text-sm shadow transition cursor-pointer">
                Daftar Sekarang
            </button>

            <p class="text-xs text-center text-blue-100 pt-2">
                Sudah punya akun?
                <a href="{{ url('/') }}" class="font-bold text-amber-300 hover:underline">
                    Masuk di sini
                </a>
            </p>
        </form>

    </div>

    <script>
        function toggleVisibility(inputId, openIconId, closedIconId) {
            const input = document.getElementById(inputId);
            const eyeOpen = document.getElementById(openIconId);
            const eyeClosed = document.getElementById(closedIconId);

            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                if (eyeOpen) eyeOpen.classList.add('hidden');
                if (eyeClosed) eyeClosed.classList.remove('hidden');
            } else {
                input.type = 'password';
                if (eyeClosed) eyeClosed.classList.add('hidden');
                if (eyeOpen) eyeOpen.classList.remove('hidden');
            }
        }
    </script>

</body>
</html>