@include('partials.shop.listing', [
    'title' => __('site.nav.clothes'),
    'kicker' => __('site.listing.clothes_kicker'),
    'tone' => 'bg-cobalt text-white',
    'icon' => 'bi-handbag',
    'detailRoute' => 'product_detail.clothes',
    'emptyVariant' => 'clothes',
    'emptyText' => __('site.listing.empty_clothes'),
])
