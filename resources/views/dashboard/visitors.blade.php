@extends('layouts.dashboard')
@section('title', 'Pengunjung')
@section('content')
    @php
        $deviceLabels = [
            'desktop' => ['Desktop', 'bi-display'],
            'mobile'  => ['Mobile', 'bi-phone'],
            'tablet'  => ['Tablet', 'bi-tablet'],
            'bot'     => ['Bot', 'bi-robot'],
            'unknown' => ['Lainnya', 'bi-question-circle'],
        ];
    @endphp

    <x-dash.page title="Pengunjung" subtitle="Seberapa ramai tokomu: berapa orang datang, dari perangkat apa, dan halaman mana yang paling sering dibuka." />

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
        <x-dash.stat label="Total pengunjung" :value="number_format($totalUniqueVisitors, 0, ',', '.')" icon="bi-person" />
        <x-dash.stat label="Total kunjungan" :value="number_format($totalVisits, 0, ',', '.')" icon="bi-eye" />
        <x-dash.stat label="Pengunjung hari ini" :value="number_format($uniqueVisitorsToday, 0, ',', '.')" icon="bi-person-check" tone="good" />
        <x-dash.stat label="Kunjungan hari ini" :value="number_format($visitsToday, 0, ',', '.')" icon="bi-eye" tone="brand" />
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-5">
        <x-dash.card title="Kunjungan 7 hari terakhir" class="lg:col-span-3">
            <p class="-mt-3 mb-4 text-sm text-zinc-500">{{ number_format($visitsThisWeek, 0, ',', '.') }} kunjungan</p>
            <div class="flex items-end gap-2 sm:gap-3 h-48">
                @foreach ($dailyStats as $day)
                    @php
                        $heightPct = max(4, round(($day['total'] / $maxDaily) * 100));
                        $isToday = $day['date'] === now()->format('Y-m-d');
                    @endphp
                    <div class="flex-1 flex flex-col items-center justify-end gap-2 h-full min-w-0">
                        <span class="text-xs {{ $isToday ? 'text-white font-semibold' : 'text-zinc-500' }}">{{ $day['total'] }}</span>
                        <div class="w-full rounded-t-xl {{ $isToday ? 'bg-hot' : 'bg-white/15' }}" style="height: {{ $heightPct }}%"></div>
                        <span class="text-xs {{ $isToday ? 'text-white' : 'text-zinc-500' }}">{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </x-dash.card>

        <x-dash.card title="Perangkat" class="lg:col-span-2">
            <div class="flex flex-col gap-4">
                @forelse ($deviceStats as $type => $count)
                    @php
                        $meta = $deviceLabels[$type] ?? ['Lainnya', 'bi-question-circle'];
                        $pct = round(($count / $totalDeviceVisits) * 100);
                    @endphp
                    <div>
                        <div class="mb-1.5 flex items-center justify-between text-sm">
                            <span class="flex items-center gap-2 text-zinc-200"><i class="bi {{ $meta[1] }} text-zinc-500" aria-hidden="true"></i>{{ $meta[0] }}</span>
                            <span class="text-zinc-400">{{ $count }} · {{ $pct }}%</span>
                        </div>
                        <div class="h-2 rounded-full bg-white/8"><div class="h-2 rounded-full bg-hot" style="width: {{ $pct }}%"></div></div>
                    </div>
                @empty
                    <x-dash.empty icon="bi-phone" title="Belum ada data pengunjung." />
                @endforelse
            </div>
        </x-dash.card>
    </div>

    <x-dash.card title="Halaman populer" :href="route('dashboard.visitors.pages')" link="Lihat lebih banyak" class="mt-4">
        <div class="flex flex-col gap-4">
            @forelse ($topPages as $page)
                @php $pct = round(($page->total / $maxPageVisit) * 100); @endphp
                <div>
                    <div class="mb-1.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-white">{{ \App\Models\Visit::friendlyLabel($page->url) }}</p>
                            <p class="truncate text-xs text-zinc-500">{{ $page->url }}</p>
                        </div>
                        <span class="shrink-0 text-sm text-zinc-400">{{ $page->total }} views</span>
                    </div>
                    <div class="h-1.5 rounded-full bg-white/8"><div class="h-1.5 rounded-full bg-sky-400/70" style="width: {{ $pct }}%"></div></div>
                </div>
            @empty
                <x-dash.empty icon="bi-file-earmark" title="Belum ada data halaman." />
            @endforelse
        </div>
    </x-dash.card>

    <x-dash.card class="mt-4" flush>
        <div class="flex flex-wrap items-center justify-between gap-3 p-5 sm:p-6">
            <div>
                <h2 class="text-base font-semibold text-white">Riwayat kunjungan</h2>
                <p class="text-sm text-zinc-500">Menampilkan maksimal 100 kunjungan terakhir</p>
            </div>
            <form method="GET" action="{{ route('dashboard.visitors') }}" class="flex items-center gap-3">
                <label for="visit-page" class="sr-only">Saring halaman</label>
                <select id="visit-page" name="page_url" onchange="this.form.submit()"
                    class="max-w-56 rounded-full border border-white/10 bg-zinc-950 px-4 py-2.5 text-sm text-white focus:border-hot focus:outline-none">
                    <option value="">Semua Halaman</option>
                    @foreach ($allPageUrls as $url)
                        <option value="{{ $url }}" {{ $selectedUrl === $url ? 'selected' : '' }}>{{ \App\Models\Visit::friendlyLabel($url) }}</option>
                    @endforeach
                </select>
                @if ($selectedUrl)
                    <a href="{{ route('dashboard.visitors') }}" class="text-sm text-zinc-400 underline underline-offset-4 hover:text-white">Reset</a>
                @endif
            </form>
        </div>
        <div class="flex flex-col divide-y divide-white/6 border-t border-white/8">
            @forelse ($recentVisits as $visit)
                @php $meta = $deviceLabels[$visit->device_type] ?? ['Lainnya', 'bi-question-circle']; @endphp
                <div class="flex items-center justify-between gap-4 px-5 py-3 sm:px-6">
                    <div class="flex min-w-0 items-center gap-3">
                        <span class="w-9 h-9 shrink-0 rounded-xl bg-white/6 text-zinc-400 flex items-center justify-center"><i class="bi {{ $meta[1] }}" aria-hidden="true"></i></span>
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-white">{{ \App\Models\Visit::friendlyLabel($visit->url) }}</p>
                            <p class="truncate text-xs text-zinc-500">{{ $visit->ip_address ?? 'IP tidak diketahui' }} · {{ $visit->browser }} · {{ $meta[0] }}</p>
                        </div>
                    </div>
                    <span class="shrink-0 text-xs text-zinc-500">{{ $visit->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <x-dash.empty icon="bi-clock-history" title="Belum ada kunjungan tercatat." />
            @endforelse
        </div>
        @if ($recentVisits->hasPages())
            <div class="border-t border-white/8 p-4">{{ $recentVisits->links() }}</div>
        @endif
    </x-dash.card>
@endsection
