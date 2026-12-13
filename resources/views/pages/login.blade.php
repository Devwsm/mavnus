{{-- Halaman login CUSTOMER --}}
@extends('template.bare-layout')
@section('title', __('auth.login.title'))
@section('content')
    <x-auth-shell :heading="__('auth.login.heading')" :sub="__('auth.login.subheading')">
        <form action="{{ route('login.proses') }}" method="POST" class="flex flex-col gap-5">
            @csrf
            @include('components/errors/alerts')

            <div>
                <label for="email" class="mv-label">{{ __('auth.email') }}</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                    inputmode="email" autocapitalize="off" required
                    @if ($errors->has('email')) aria-invalid="true" @endif class="mv-field"
                    placeholder="{{ __('auth.email_placeholder') }}">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="text-sm font-semibold">{{ __('auth.password') }}</label>
                    <a href="#"
                        class="text-sm text-muted hover:text-black transition min-h-11 inline-flex items-center">{{ __('auth.login.forgot') }}</a>
                </div>
                <div class="relative">
                    <input type="password" id="password" name="password" autocomplete="current-password" required
                        class="mv-field pr-12!" placeholder="••••••••">
                    <button type="button" data-toggle-pw="password" aria-pressed="false"
                        aria-label="{{ __('auth.show_password') }}"
                        class="absolute right-1 top-1/2 -translate-y-1/2 mv-iconbtn text-black/60! hover:bg-black/5!">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>

            <button type="submit" data-loading
                class="mv-btn mv-btn--ink min-h-14! text-base mt-1">{{ __('auth.login.submit') }}</button>
        </form>

        <p class="text-muted text-center mt-8">
            {{ __('auth.login.no_account') }}
            <a href="{{ route('register') }}"
                class="text-black font-semibold underline underline-offset-4 decoration-black/30 hover:decoration-black transition">{{ __('auth.login.register_here') }}</a>
        </p>
    </x-auth-shell>
@endsection
