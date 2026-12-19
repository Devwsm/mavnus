{{-- Halaman daftar akun CUSTOMER --}}
@extends('layouts.bare')
@section('title', __('auth.register.title'))
@section('content')
    <x-auth-shell :heading="__('auth.register.heading')" :sub="__('auth.register.subheading')">
        <form action="{{ route('register.proses') }}" method="POST" class="flex flex-col gap-5" data-enter-next>
            @csrf
            @include('partials.alerts')

            <div>
                <label for="name" class="mv-label">{{ __('auth.register.name') }}</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required
                    @if ($errors->has('name')) aria-invalid="true" @endif class="mv-field"
                    placeholder="{{ __('auth.register.name_placeholder') }}">
            </div>

            <div>
                <label for="email" class="mv-label">{{ __('auth.email') }}</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email"
                    inputmode="email" autocapitalize="off" required
                    @if ($errors->has('email')) aria-invalid="true" @endif class="mv-field"
                    placeholder="{{ __('auth.email_placeholder') }}">
            </div>

            <div>
                <label for="password" class="mv-label">{{ __('auth.password') }}</label>
                <div class="relative">
                    <input type="password" id="password" name="password" autocomplete="new-password" minlength="8"
                        required data-strength="pwStrength" @if ($errors->has('password')) aria-invalid="true" @endif
                        class="mv-field pr-12!" placeholder="{{ __('auth.register.password_placeholder') }}">
                    <button type="button" data-toggle-pw="password" aria-pressed="false"
                        aria-label="{{ __('auth.show_password') }}"
                        class="absolute right-1 top-1/2 -translate-y-1/2 mv-iconbtn text-black/60! hover:bg-black/5!">
                        <i class="bi bi-eye" aria-hidden="true"></i>
                    </button>
                </div>
                <div id="pwStrength" class="mv-strength" data-level="0" aria-hidden="true"><i></i><i></i><i></i><i></i>
                </div>
            </div>

            <div>
                <label for="password_confirmation" class="mv-label">{{ __('auth.register.confirm') }}</label>
                <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                    required class="mv-field" placeholder="{{ __('auth.register.confirm_placeholder') }}">
            </div>

            <button type="submit" data-loading
                class="mv-btn mv-btn--brick min-h-14! text-base mt-1">{{ __('auth.register.submit') }}</button>
        </form>

        <p class="text-muted text-center mt-8">
            {{ __('auth.register.have_account') }}
            <a href="{{ route('login') }}"
                class="whitespace-nowrap text-ink font-bold underline underline-offset-4 decoration-cobalt decoration-2 hover:text-cobalt-ink transition">{{ __('auth.register.login_here') }}</a>
        </p>
    </x-auth-shell>
@endsection
