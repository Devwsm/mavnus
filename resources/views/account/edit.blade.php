{{--
    Halaman "Edit Profil" - terpisah dari halaman overview akun.
    Diakses lewat pensil di pages.account. Gaya "app shell": top bar dengan
    tombol back, background abu-abu muda, card putih shadow lembut, input
    besar & nyaman disentuh, tombol simpan sticky di bawah layar buat mobile.
--}}
@extends('layouts.account')
@section('hideBottomNav', 'yes')
@section('content')
    <section id="main-content"
        class="flex flex-col w-full bg-ground gap-4 px-3 sm:px-6 lg:px-12 pt-(--hh) pb-28 lg:pb-14 min-h-screen max-w-400 mx-auto w-full">
        @include('partials.alerts')

        {{-- Top bar: back + judul --}}
        <div class="flex items-center gap-3 mv-panel px-4 py-3.5 lg:bg-transparent lg:shadow-none lg:px-0 lg:py-0">
            <a href="{{ route('account') }}" aria-label="{{ __('account.edit.back') }}"
                class="w-11 h-11 rounded-full bg-ground lg:bg-white lg:border lg:border-line flex items-center justify-center shrink-0 hover:bg-black hover:text-white active:scale-90 transition">
                <i class="bi bi-arrow-left text-lg"></i>
            </a>
            <div>
                <h1 class="mv-display text-xl lg:text-4xl">
                    {{ __('account.edit.title') }}</h1>
                <p class="hidden lg:block text-muted mt-1">{{ __('account.edit.subtitle') }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-6 items-start">
            <div class="lg:col-span-8">
                <form id="editProfileForm" action="{{ route('account.update') }}" method="POST"
                    class="flex flex-col gap-5 mv-panel p-4 sm:p-6">
                    @csrf

                    <div>
                        <label for="name" class="mv-label">{{ __('account.name') }}</label>
                        <div class="relative">
                            <i class="bi bi-person absolute left-4 top-1/2 -translate-y-1/2 text-muted"></i>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                class="mv-field pl-11!">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="mv-label">{{ __('account.email') }}</label>
                        <div class="relative">
                            <i class="bi bi-envelope absolute left-4 top-1/2 -translate-y-1/2 text-muted"></i>
                            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                                class="mv-field pl-11!">
                        </div>
                    </div>

                    <div>
                        <label for="phone" class="mv-label">{{ __('account.phone') }}</label>
                        <div class="relative">
                            <i class="bi bi-telephone absolute left-4 top-1/2 -translate-y-1/2 text-muted"></i>
                            <input type="tel" id="phone" name="phone" inputmode="numeric" pattern="[0-9]{9,15}"
                                minlength="9" maxlength="15" autocomplete="tel" data-digits-only
                                value="{{ old('phone', preg_replace('/\D/', '', $user->phone ?? '')) }}"
                                class="mv-field pl-11!" placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    <div>
                        <label for="address" class="mv-label">{{ __('account.address') }}</label>
                        <div class="relative">
                            <i class="bi bi-geo-alt absolute left-4 top-3.5 text-muted"></i>
                            <textarea id="address" name="address" rows="3" class="mv-field pl-11!"
                                placeholder="{{ __('account.edit.address_placeholder') }}">{{ old('address', $user->address) }}</textarea>
                        </div>
                    </div>

                    <input type="hidden" name="current_password" id="currentPasswordField">

                    {{-- Tombol simpan: dalam form buat desktop --}}
                    <button type="button" onclick="confirmSaveProfile()" class="hidden lg:flex mv-btn mv-btn--ink mt-2">
                        <i class="bi bi-check2-circle"></i> {{ __('account.edit.save') }}
                    </button>
                </form>

                {{-- Danger zone: hapus akun --}}
                <div class="mv-panel p-4 sm:p-6 mt-4 flex flex-col gap-2">
                    <h2 class="text-sm font-bold text-[#B71C1C]">{{ __('account.edit.delete_title') }}</h2>
                    <p class="text-xs text-muted">
                        {{ __('account.edit.delete_text') }}
                    </p>
                    <form id="deleteAccountForm" action="{{ route('account.destroy') }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="password" id="deleteAccountPasswordField">
                    </form>
                    <button type="button" onclick="confirmDeleteAccount()"
                        class="self-start flex items-center gap-2 text-xs font-semibold text-[#B71C1C] hover:underline mt-1">
                        <i class="bi bi-trash3"></i> {{ __('account.edit.delete_button') }}
                    </button>
                </div>
            </div>
            <div class="lg:col-span-4 hidden lg:block">
                @include('partials.account.aside', ['withInfo' => false])
            </div>
        </div>
    </section>

    @once
        <script>
            function confirmSaveProfile() {
                const form = document.getElementById('editProfileForm');

                // Validasi bawaan browser dulu (required, format email, dst)
                // sebelum nembak popup password - biar gak nanya password
                // duluan padahal ada field lain yang belum keisi bener.
                if (!form.reportValidity()) return;

                Swal.fire({
                    icon: 'question',
                    title: @json(__('account.edit.save_title')),
                    text: @json(__('account.edit.save_text')),
                    input: 'password',
                    inputPlaceholder: @json(__('account.edit.password_placeholder')),
                    inputAttributes: {
                        autocapitalize: 'off',
                        autocomplete: 'current-password',
                    },
                    showCancelButton: true,
                    confirmButtonText: @json(__('account.edit.yes_save')),
                    cancelButtonText: @json(__('account.logout.cancel')),
                    preConfirm: (password) => {
                        if (!password) {
                            Swal.showValidationMessage(@json(__('account.edit.password_required')));
                        }
                        return password;
                    },
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('currentPasswordField').value = result.value;
                        form.submit();
                    }
                });
            }

            function confirmDeleteAccount() {
                Swal.fire({
                    icon: 'warning',
                    title: @json(__('account.edit.delete_confirm_title')),
                    text: @json(__('account.edit.delete_confirm_text')),
                    input: 'password',
                    inputPlaceholder: @json(__('account.edit.delete_password_placeholder')),
                    inputAttributes: {
                        autocapitalize: 'off',
                        autocomplete: 'current-password',
                    },
                    showCancelButton: true,
                    confirmButtonText: @json(__('account.edit.yes_delete')),
                    cancelButtonText: @json(__('account.logout.cancel')),
                    preConfirm: (password) => {
                        if (!password) {
                            Swal.showValidationMessage(@json(__('account.edit.password_required')));
                        }
                        return password;
                    },
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('deleteAccountPasswordField').value = result.value;
                        document.getElementById('deleteAccountForm').submit();
                    }
                });
            }
        </script>
    @endonce

    {{-- Tombol simpan sticky di mobile, gaya app e-commerce --}}
    <div class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-line p-3 shadow-[0_-4px_16px_rgba(0,0,0,0.06)] z-40"
        style="padding-bottom: calc(env(safe-area-inset-bottom, 0px) + 0.75rem);">
        <button type="button" onclick="confirmSaveProfile()" class="mv-btn mv-btn--ink w-full">
            <i class="bi bi-check2-circle"></i> {{ __('account.edit.save') }}
        </button>
    </div>
@endsection
