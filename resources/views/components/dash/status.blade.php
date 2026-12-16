{{-- Label status pesanan dengan warna yang enak dibaca di dark mode. Pesanan batal karena telat bayar tampil "Kedaluwarsa". --}}
@props(['order', 'icon' => true])
@php
    $expired = $order->isExpired();
    $meta = \App\Models\Order::STATUS_META[$order->status] ?? ['label' => ucfirst($order->status), 'icon' => 'bi-circle'];
    $tones = [
        'pending'    => 'bg-amber-400/15 text-amber-300',
        'processing' => 'bg-sky-400/15 text-sky-300',
        'shipped'    => 'bg-violet-400/15 text-violet-300',
        'completed'  => 'bg-emerald-400/15 text-emerald-300',
        'cancelled'  => 'bg-red-500/15 text-red-300',
    ];
    $tone = $expired ? 'bg-zinc-500/20 text-zinc-300' : ($tones[$order->status] ?? 'bg-zinc-500/20 text-zinc-300');
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold whitespace-nowrap {$tone}"]) }}>
    @if ($icon)<i class="bi {{ $expired ? 'bi-clock-history' : $meta['icon'] }}" aria-hidden="true"></i>@endif
    {{ $expired ? 'Kedaluwarsa' : $meta['label'] }}
</span>
