@include('partials.shop.listing', [
    'title' => __('site.nav.accessories'),
    'kicker' => __('site.listing.accessories_kicker'),
    'tone' => 'bg-lime text-ink',
    'icon' => 'bi-box-seam',
    'detailRoute' => 'product_detail.accessories',
    'emptyText' => __('site.listing.empty_accessories'),
])
