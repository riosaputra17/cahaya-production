<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin - Cahaya Production</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Yellowtail&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-slate-950 font-sans antialiased text-slate-900 relative overflow-x-hidden">
    <!-- Decorative background -->
    <div class="fixed inset-0 z-0">
        <img
            src="/img/slide.webp"
            alt="Cahaya Production"
            class="w-full h-full object-cover opacity-20"
            loading="eager"
        >
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950/95 via-slate-950/85 to-red-950/60"></div>
    </div>

    <div class="relative z-10 min-h-screen flex flex-col justify-center items-center px-4 py-10">
        <!-- Back to website link -->
        <div class="w-full max-w-md mb-6 flex items-center justify-between">
            <a
                href="{{ route('home') }}"
                class="inline-flex items-center gap-2 text-sm font-medium text-slate-300 hover:text-white transition-colors"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Beranda
            </a>
            <span class="text-[11px] font-semibold uppercase tracking-widest text-red-400">Admin Access</span>
        </div>

        <!-- Card -->
        <div class="w-full max-w-md bg-white rounded-lg shadow-2xl border border-slate-200/80 overflow-hidden">
            <!-- Header -->
            <div class="px-8 pt-8 pb-6 text-center bg-gradient-to-b from-slate-50 to-white border-b border-slate-100">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-lg bg-slate-950 shadow-lg mb-4 overflow-hidden ring-4 ring-red-500/15">
                    <img
                        src="/img/auth/Cm_Logo.webp"
                        alt="Logo Cahaya Production"
                        class="w-12 h-12 object-contain"
                    >
                </div>
                <div class="flex items-baseline justify-center leading-none mb-1">
                    <span class="font-gibson text-3xl text-slate-900 -rotate-2 inline-block">Cahaya</span>
                    <span class="text-red-600 font-black text-2xl ml-0.5">.</span>
                </div>
                <h1 class="text-lg font-bold text-slate-900 mt-1">Masuk ke Panel Admin</h1>
                <p class="text-sm text-slate-500 mt-1">Kelola foto, deskripsi, paket layanan &amp; informasi website</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('login.submit') }}" class="px-8 py-7 space-y-5">
                @csrf

                @if (session('status'))
                    <div class="flex items-start gap-2.5 rounded-md bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="flex items-start gap-2.5 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Email Admin
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="admin@cahayaproduction.com"
                        class="w-full rounded-md border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-900 placeholder-slate-400 focus:bg-white focus:border-red-500 focus:ring-4 focus:ring-red-500/10 outline-none transition"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Password
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full rounded-md border border-slate-300 bg-slate-50 pl-4 pr-11 py-3 text-sm text-slate-900 placeholder-slate-400 focus:bg-white focus:border-red-500 focus:ring-4 focus:ring-red-500/10 outline-none transition"
                        >
                        <button
                            type="button"
                            id="togglePassword"
                            aria-label="Tampilkan atau sembunyikan password"
                            class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 hover:text-slate-700 transition"
                        >
                            <svg id="eyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg id="eyeClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>

                <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                    <input
                        type="checkbox"
                        name="remember"
                        class="w-4 h-4 rounded border-slate-300 text-red-600 focus:ring-red-500"
                    >
                    <span class="text-sm text-slate-600">Ingat saya di perangkat ini</span>
                </label>

                <button
                    type="submit"
                    class="w-full flex items-center justify-center gap-2 rounded-md bg-red-600 hover:bg-red-700 active:bg-red-800 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-red-600/25 transition-all"
                >
                    <span>Masuk ke Dashboard</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>

            <div class="px-8 py-4 bg-slate-50 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-500">
                    Area khusus pengelola <strong>Cahaya Production</strong>. Pendaftaran publik dinonaktifkan.
                </p>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('togglePassword');
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');

            btn?.addEventListener('click', function () {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                eyeOpen.classList.toggle('hidden', isPassword);
                eyeClosed.classList.toggle('hidden', !isPassword);
            });
        })();
    </script>
</body>
</html>
