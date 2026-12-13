@extends('template.layout')

@section('title', __('site.home.title'))
@section('meta_description', __('site.home.description'))

@section('content')
    <main id="main-content" class="flex flex-col items-center bg-ground w-full">
        <h1 class="sr-only">{{ __('site.home.heading') }}</h1>
        @include('components/banner')
        @include('components/merch')
    </main>
@endsection
