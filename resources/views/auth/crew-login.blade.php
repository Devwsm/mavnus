@extends('layouts.bare')
@section('title', 'Masuk · Mavnus')
@section('content')
    <main id="main-content" class="fixed inset-0 z-50 overflow-y-auto bg-zinc-950 text-zinc-100" style="color-scheme: dark">
        <div class="relative flex min-h-full items-center justify-center px-4 py-10">
            {{-- Hiasan lembut di latar --}}
            <span class="pointer-events-none absolute -top-32 -left-24 h-96 w-96 rounded-full bg-hot/20 blur-3xl"
                aria-hidden="true"></span>
            <span class="pointer-events-none absolute -bottom-32 -right-24 h-96 w-96 rounded-full bg-cobalt/20 blur-3xl"
                aria-hidden="true"></span>

            <div class="relative w-full max-w-sm">
                <div class="mb-8 flex flex-col items-center gap-3 text-center">
                    <span
                        class="flex h-14 w-14 items-center justify-center rounded-3xl bg-hot text-2xl font-extrabold text-white">M</span>
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-white">Selamat datang kembali</h1>
                        <p class="mt-1 text-sm text-zinc-400">Masuk untuk mengelola toko Mavnus.</p>
                    </div>
                </div>

                <form action="{{ route('crew.login.proses') }}" method="POST" data-enter-next
                    class="flex flex-col gap-4 rounded-3xl border border-white/10 bg-zinc-900/70 p-6 backdrop-blur">
                    @csrf
                    @include('partials.alerts')

                    <div class="flex flex-col gap-1.5">
                        <label for="username" class="text-sm font-medium text-zinc-200">Username</label>
                        <input type="text" id="username" name="username" value="{{ old('username') }}"
                            autocomplete="username" autofocus required placeholder="contoh: nama.kamu"
                            class="w-full rounded-2xl border border-white/10 bg-zinc-950 px-4 py-3 text-base text-white placeholder:text-zinc-600 focus:border-hot focus:outline-none focus:ring-4 focus:ring-hot/15">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="password" class="text-sm font-medium text-zinc-200">Password</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" autocomplete="current-password" required
                                placeholder="Password kamu"
                                class="w-full rounded-2xl border border-white/10 bg-zinc-950 py-3 pl-4 pr-12 text-base text-white placeholder:text-zinc-600 focus:border-hot focus:outline-none focus:ring-4 focus:ring-hot/15">
                            <button type="button" id="toggle-password" aria-label="Tampilkan password"
                                class="absolute right-2 top-1/2 flex h-9 w-9 -translate-y-1/2 items-center justify-center rounded-xl text-zinc-500 transition hover:bg-white/8 hover:text-white">
                                <i class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                        class="mt-2 w-full rounded-full bg-hot py-3.5 text-base font-semibold text-white transition hover:bg-hot/85">
                        Masuk
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-zinc-500">
                    Lupa password atau belum punya akun? Hubungi owner toko ya.
                </p>
            </div>
        </div>
    </main>
    <script>
        // Tombol mata: lihat password yang sedang diketik
        document.getElementById('toggle-password')?.addEventListener('click', (e) => {
            const input = document.getElementById('password');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            e.currentTarget.innerHTML = '<i class="bi ' + (show ? 'bi-eye-slash' : 'bi-eye') + '"></i>';
            e.currentTarget.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    </script>
@endsection
