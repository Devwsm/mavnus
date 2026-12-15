@include('partials.shop.listing', [
    'title' => __('site.nav.accessories'),
    'kicker' => __('site.listing.accessories_kicker'),
    'tone' => 'bg-ink text-white',
    'icon' => 'bi-box-seam',
    'detailRoute' => 'product_detail.accessories',
    'emptyVariant' => 'accessories',
    'emptyText' => __('site.listing.empty_accessories'),
])
