{{-- Tampilan saat belum ada produk. Props: $text, $reset (opsional, boolean) --}}
<div class="col-span-full rounded-4xl border-2 border-dashed border-line bg-paper py-14 px-6 text-center rv">
    <span class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-hot text-white text-2xl rotate-6">
        <i class="bi bi-emoji-sunglasses" aria-hidden="true"></i>
    </span>
    <p class="mv-display text-2xl">{{ __('site.listing.empty_title') }}</p>
    <p class="text-muted mt-2">{{ $text }}</p>
    @if (!empty($reset))
        <a href="{{ route(request()->route()->getName()) }}" class="mv-btn mv-btn--ink mt-6">{{ __('site.listing.reset') }}</a>
    @endif
</div>
