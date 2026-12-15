@extends('layouts.bare')
@section('content')
    <main id="main-content" class="min-h-dvh bg-ground flex flex-col items-center justify-center text-center px-5 py-16">
        <span class="inline-flex items-center justify-center h-24 w-24 rounded-full bg-hot text-white text-4xl rotate-6 mb-6"><i class="bi bi-hourglass-split" aria-hidden="true"></i></span>
        <p class="mv-display text-8xl md:text-9xl text-cobalt">429</p>
        <h1 class="mv-display text-3xl md:text-4xl mt-2">{{ __('site.errors.too_many_title') }}</h1>
        <p class="text-muted mt-3 max-w-md">{{ __('site.errors.too_many_text') }}</p>
        <a href="{{ route('home') }}" class="mv-btn mv-btn--ink mt-8 min-h-14! px-8!"><i class="bi bi-arrow-left" aria-hidden="true"></i>{{ __('site.errors.back_home') }}</a>
    </main>
@endsection
