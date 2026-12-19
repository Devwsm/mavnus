@extends('layouts.dashboard')
@section('title', 'Anggota')
@section('content')
    @php $rupiah = fn($amount) => 'Rp' . number_format($amount, 0, ',', '.'); @endphp

    <x-dash.page title="Anggota"
        subtitle="Pembeli yang sudah membuat akun. Pembeli tanpa akun (guest) tidak tercatat di sini." />

    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4">
        <x-dash.stat label="Total Anggota" :value="$stats['total']" icon="bi-people" />
        <x-dash.stat label="Baru Bulan Ini" :value="$stats['newMonth']" icon="bi-person-plus" tone="good" />
        <x-dash.stat label="Pernah Memesan" :value="$stats['withOrders']" icon="bi-bag-check" tone="brand"
            class="col-span-2 sm:col-span-1" :note="$stats['total'] > 0
                ? round(($stats['withOrders'] / $stats['total']) * 100) . '% dari seluruh anggota'
                : null" />
    </div>

    <form method="GET" action="{{ route('dashboard.members') }}" class="mt-4 flex flex-wrap items-center gap-3">
        <div class="relative flex-1 min-w-60">
            <i class="bi bi-search absolute left-4 top-1/2 -translate-y-1/2 text-zinc-500" aria-hidden="true"></i>
            <label for="member-q" class="sr-only">Cari anggota</label>
            <input type="search" id="member-q" name="q" value="{{ $q }}" maxlength="100"
                placeholder="Cari nama, email, atau nomor HP"
                class="w-full rounded-full border border-white/10 bg-zinc-900/60 py-3 pl-11 pr-4 text-sm text-white placeholder:text-zinc-500 focus:border-hot focus:outline-none">
        </div>
        <x-dash.btn type="submit" variant="primary" icon="bi-search">Cari</x-dash.btn>
        @if ($q !== '')
            <a href="{{ route('dashboard.members') }}"
                class="text-sm text-zinc-400 underline underline-offset-4 hover:text-white">Reset</a>
        @endif
    </form>

    <x-dash.card class="mt-4" flush :title="$q !== '' ? 'Hasil pencarian (' . $members->total() . ')' : 'Daftar Anggota (' . $members->total() . ')'">
        <div class="flex flex-col px-2 pb-2 sm:px-3 sm:pb-3">
            @forelse ($members as $member)
                <a href="{{ route('dashboard.members.show', $member) }}"
                    class="flex items-center gap-4 rounded-2xl px-3 py-3 transition hover:bg-white/5">
                    <x-dash.avatar :name="$member->name" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-medium text-white">{{ $member->name }}</p>
                        <p class="truncate text-sm text-zinc-500">{{ $member->email }}</p>
                        <p class="truncate text-xs text-zinc-500 sm:hidden">{{ $member->phone ?: 'Belum ada nomor HP' }}</p>
                    </div>
                    <div class="hidden md:block text-sm text-zinc-400 w-36 truncate">{{ $member->phone ?: '-' }}</div>
                    <div class="hidden lg:block text-sm text-zinc-500 w-28">
                        {{ $member->created_at->translatedFormat('d M Y') }}</div>
                    <div class="text-right shrink-0">
                        <p class="text-sm font-medium text-white">{{ $member->orders_count }} pesanan</p>
                        <p class="text-xs text-emerald-300">{{ $rupiah($member->total_spent ?? 0) }}</p>
                    </div>
                </a>
            @empty
                <x-dash.empty icon="bi-people" :title="$q !== '' ? 'Tidak ada anggota yang cocok dengan pencarian.' : 'Belum ada anggota yang mendaftar.'" :text="$q !== '' ? 'Coba nama, email, atau nomor HP yang lain.' : 'Anggota akan muncul di sini setelah pembeli membuat akun di toko.'" />
            @endforelse
        </div>
        @if ($members->hasPages())
            <div class="border-t border-white/8 p-4">{{ $members->links() }}</div>
        @endif
    </x-dash.card>
@endsection
