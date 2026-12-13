@if (($part ?? 'button') === 'button')
    <button type="button" data-cart-open aria-label="{{ __('site.cart.open') }}" class="mv-iconbtn">
        <i class="bi bi-bag" aria-hidden="true"></i>
        {{-- Jumlah dirender server ($cartCount dari View composer), jadi tidak perlu fetch() tambahan tiap halaman dibuka --}}
        <span
            class="cart-badge mv-badge {{ ($cartCount ?? 0) > 0 ? 'is-on' : '' }}">{{ ($cartCount ?? 0) > 0 ? $cartCount : '' }}</span>
    </button>
@else
    <div id="cartBackdrop" class="mv-backdrop" data-cart-close></div>
    <div id="cartDrawer" class="mv-drawer mv-drawer--right on-dark" role="dialog" aria-modal="true"
        aria-label="{{ __('site.cart.label') }}">
        <div class="flex items-center justify-between h-16 px-5 border-b border-white/10 shrink-0">
            <h2 class="mv-display text-3xl">{{ __('site.cart.title') }} <span id="cartCount"
                    class="text-white/50 text-2xl"></span></h2>
            <button id="cartClose" type="button" data-cart-close aria-label="{{ __('site.cart.close') }}"
                class="mv-iconbtn text-3xl! -mr-2">
                <i class="bi bi-x" aria-hidden="true"></i>
            </button>
        </div>

        <div class="flex-1 overflow-y-auto overscroll-contain px-5">
            <div id="cartItems"></div>
            <div id="cartEmpty" class="flex flex-col items-center text-center gap-4 py-16">
                <span
                    class="w-20 h-20 rounded-full bg-white/10 flex items-center justify-center text-3xl text-white/60">
                    <i class="bi bi-bag" aria-hidden="true"></i>
                </span>
                <p class="text-white/70">{{ __('site.cart.empty') }}</p>
                <a href="{{ route('clothes') }}"
                    class="mv-btn bg-white text-black hover:bg-white/90">{{ __('site.cart.empty_cta') }}</a>
            </div>
        </div>

        <div id="cartFooter" hidden class="shrink-0 border-t border-white/10 p-5 flex flex-col gap-4"
            style="padding-bottom: calc(1.25rem + env(safe-area-inset-bottom, 0px));">
            <div class="flex items-baseline justify-between">
                <span class="text-white/60">{{ __('site.cart.total') }}</span>
                <span id="cartTotal" class="mv-display normal-case text-4xl">Rp0</span>
            </div>
            <a href="{{ route('order.checkout') }}"
                class="mv-btn mv-btn--brick w-full min-h-14! text-base">{{ __('site.cart.checkout') }}</a>
        </div>
    </div>
@endif
