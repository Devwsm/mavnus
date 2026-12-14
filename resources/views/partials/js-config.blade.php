{{-- Konfigurasi untuk JavaScript (URL + teks sesuai bahasa). Dibaca app.js lewat window.MV --}}
<script>
    document.documentElement.classList.add('js');
    window.MV = @js([
    'search' => route('search', [], false),
    'cart' => ['index' => route('cart.index', [], false), 'base' => '/cart'],
    'i18n' => [
        'nav' => [
            'searchError' => __('site.nav.search_error'),
            'searchEmpty' => __('site.nav.search_empty'),
        ],
        'cart' => [
            'loadFailed' => __('site.cart.load_failed'),
            'size' => __('site.cart.size'),
            'decreaseItem' => __('site.cart.decrease_item', ['name' => ':name']),
            'increaseItem' => __('site.cart.increase_item', ['name' => ':name']),
            'removeItem' => __('site.cart.remove_item', ['name' => ':name']),
            'updateFailed' => __('site.cart.update_failed'),
            'removeFailed' => __('site.cart.remove_failed'),
            'errorText' => __('site.cart.error_text'),
        ],
    ],
]);
</script>
