@php
    // ?price_min[]=1 menghasilkan array -> htmlspecialchars() error 500. Tampilkan hanya angka biasa.
    $priceMin = is_string(request('price_min')) && ctype_digit(request('price_min')) ? request('price_min') : '';
    $priceMax = is_string(request('price_max')) && ctype_digit(request('price_max')) ? request('price_max') : '';
@endphp
<form method="GET" action="{{ route(request()->route()->getName()) }}" class="flex flex-col gap-4">
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label for="price_min" class="mv-label text-muted!">{{ __('site.listing.min') }}</label>
            <input type="number" inputmode="numeric" min="0" id="price_min" name="price_min"
                value="{{ $priceMin }}" placeholder="0" class="mv-field min-h-12!">
        </div>
        <div>
            <label for="price_max" class="mv-label text-muted!">{{ __('site.listing.max') }}</label>
            <input type="number" inputmode="numeric" min="0" id="price_max" name="price_max"
                value="{{ $priceMax }}" placeholder="1000000" class="mv-field min-h-12!">
        </div>
    </div>
    <div class="flex items-center gap-2">
        <button type="submit" class="mv-btn mv-btn--ink flex-1">{{ __('site.listing.apply') }}</button>
        @if ($priceMin !== '' || $priceMax !== '')
            <a href="{{ route(request()->route()->getName()) }}"
                class="mv-btn mv-btn--ghost">{{ __('site.listing.reset') }}</a>
        @endif
    </div>
</form>
