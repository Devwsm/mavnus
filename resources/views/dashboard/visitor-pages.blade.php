@extends('layouts.dashboard')
@section('title', 'Semua halaman')
@section('content')
    <x-dash.page title="Semua halaman" subtitle="Daftar lengkap halaman beserta jumlah kunjungannya. Klik satu halaman untuk melihat riwayat kunjungannya."
        :back="route('dashboard.visitors')" backLabel="Kembali ke Pengunjung" />

    <x-dash.card flush>
        <div class="flex flex-col p-2 sm:p-3">
            @forelse ($pages as $page)
                @php $pct = round(($page->total / $maxPageVisit) * 100); @endphp
                <a href="{{ route('dashboard.visitors', ['page_url' => $page->url]) }}" class="rounded-2xl px-3 py-3 transition hover:bg-white/5">
                    <div class="mb-1.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-white">{{ \App\Models\Visit::friendlyLabel($page->url) }}</p>
                            <p class="truncate text-xs text-zinc-500">{{ $page->url }}</p>
                        </div>
                        <span class="shrink-0 text-sm text-zinc-400">{{ $page->total }} views</span>
                    </div>
                    <div class="h-1.5 rounded-full bg-white/8"><div class="h-1.5 rounded-full bg-sky-400/70" style="width: {{ $pct }}%"></div></div>
                </a>
            @empty
                <x-dash.empty icon="bi-file-earmark" title="Belum ada data halaman." />
            @endforelse
        </div>
        @if ($pages->hasPages())
            <div class="border-t border-white/8 p-4">{{ $pages->links() }}</div>
        @endif
    </x-dash.card>
@endsection
