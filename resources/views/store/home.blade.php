@extends('layouts.store')

@section('title', __('site.home.title'))
@section('meta_description', __('site.home.description'))

@section('content')
    <main id="main-content" class="flex flex-col items-center w-full">
        @include('partials.shop.hero')
        @include('partials.shop.home-sections')
    </main>
@endsection
