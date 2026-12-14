@extends('layouts.store')

@section('title', __('site.listing.accessories_title'))
@section('meta_description', __('site.listing.accessories_description'))

@section('content')
    <main id="main-content" class="flex flex-col justify-center items-center bg-ground w-full">
        <div class="relative flex flex-col justify-center items-center w-full h-full">
            @include('partials.shop.listing-accessories')
        </div>
    </main>
@endsection
