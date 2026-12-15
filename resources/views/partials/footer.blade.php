@php
    // Tautan footer. Label diambil dari file terjemahan (lang/*/site.php) supaya ikut bahasa yang dipilih.
    $footerShop = [
        ['label' => __('site.nav.home'), 'href' => route('home')],
        ['label' => __('site.nav.clothes'), 'href' => route('clothes')],
        ['label' => __('site.nav.accessories'), 'href' => route('accessoris')],
        ['label' => __('site.nav.my_account'), 'href' => route('account')],
    ];
    $footerHelp = [
        ['label' => __('site.footer.link_search'), 'href' => route('footer') . '#store'],
        ['label' => __('site.footer.link_returns'), 'href' => route('footer') . '#returns'],
        ['label' => __('site.footer.link_contact'), 'href' => route('footer') . '#contact'],
    ];
    $footerPolicy = [
        ['label' => __('site.footer.link_terms'), 'href' => route('footer') . '#terms'],
        ['label' => __('site.footer.link_privacy'), 'href' => route('footer') . '#privacy'],
        ['label' => __('site.footer.link_cookie'), 'href' => route('footer') . '#cookie'],
    ];
    $footerGroups = [
        ['id' => 'footerShopTitle', 'title' => __('site.footer.shop_title'), 'links' => $footerShop],
        ['id' => 'footerHelpTitle', 'title' => __('site.footer.help_title'), 'links' => $footerHelp],
        ['id' => 'footerPolicyTitle', 'title' => __('site.footer.policy_title'), 'links' => $footerPolicy],
    ];
    $footerLinkClass = 'inline-flex min-h-11 items-center text-[15px] text-white/80 hover:text-white transition';
@endphp
<div class="w-full px-2 sm:px-3 pt-16 pb-24 lg:pb-3">
<footer class="w-full max-w-400 mx-auto rounded-4xl bg-ink text-white on-dark">
    <div class="mx-auto w-full max-w-7xl px-6 lg:px-14">

        {{-- Newsletter --}}
        <div class="grid gap-8 lg:grid-cols-2 lg:items-end py-14 border-b border-white/10">
            <div class="rv">
                <h2 class="mv-display text-4xl sm:text-5xl max-w-md text-white">{{ __('site.footer.newsletter_title') }}</h2>
            </div>
            <div class="rv" style="--i:1">
                <form id="newsletterForm" action="{{ route('newsletter.subscribe') }}" method="POST" novalidate
                    class="flex items-center gap-1 rounded-full bg-white/10 pl-5 pr-1.5 focus-within:bg-white/15 transition">
                    @csrf
                    <label for="newsletterEmail" class="sr-only">{{ __('site.footer.email_label') }}</label>
                    <input type="email" id="newsletterEmail" name="email" inputmode="email"
                        placeholder="{{ __('site.footer.email_placeholder') }}" autocomplete="email" required
                        maxlength="255"
                        class="bg-transparent outline-none placeholder-white/60 text-white w-full text-base h-14">
                    {{-- Honeypot: manusia tidak melihatnya, bot biasanya mengisinya --}}
                    <input type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true"
                        class="absolute left-[-9999px] h-0 w-0 opacity-0">
                    <button type="submit" aria-label="{{ __('site.footer.subscribe_aria') }}"
                        class="mv-btn mv-btn--hot min-h-11! w-11! px-0! shrink-0">
                        <i class="bi bi-arrow-right text-lg" aria-hidden="true"></i>
                    </button>
                </form>
                <p id="newsletterMessage" role="status" aria-live="polite" class="text-sm mt-2 min-h-5 pl-5"></p>
                {{-- Tautan syarat & privasi diarahkan ke halaman /info --}}
                <p class="text-xs text-white/60 mt-2 pl-5 leading-relaxed">
                    {!! __('site.footer.newsletter_note', [
                        'brand' => '<a href="' . e(route('home')) . '" class="underline hover:text-white">Mavnus</a>',
                        'terms' =>
                            '<a href="' .
                            e(route('footer')) .
                            '#terms" class="underline hover:text-white">' .
                            e(__('site.footer.link_terms')) .
                            '</a>',
                        'privacy' =>
                            '<a href="' .
                            e(route('footer')) .
                            '#privacy" class="underline hover:text-white">' .
                            e(__('site.footer.link_privacy')) .
                            '</a>',
                    ]) !!}
                </p>
            </div>
        </div>

        {{-- Brand + menu --}}
        <div class="grid grid-cols-1 md:grid-cols-12 gap-x-10 gap-y-10 py-12">
            <div class="md:col-span-5 flex flex-col gap-5 rv">
                <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center">
                    <img src="{{ \App\Support\Img::url('aset/logo/Whisnu-Santika_Logo-2025-White.webp', 'aset/logo/Whisnu-Santika_Logo-2025-White.png') }}"
                        width="624" height="89" loading="lazy" decoding="async" alt="Whisnu Santika"
                        class="w-48 h-auto">
                </a>
                <p class="text-sm text-white/70 leading-relaxed max-w-xs">{{ __('site.footer.about') }}</p>
                <div class="flex items-center gap-2">
                    @foreach ([['https://www.instagram.com/whisnusantika/', 'bi-instagram', 'Instagram'], ['https://www.youtube.com/@WhisnuSantika', 'bi-youtube', 'YouTube'], ['https://open.spotify.com/artist/6gvsmDZKW5wRvjKCPnbHDh?si=7jt9_kpmTsCcL-pVJYnblQ', 'bi-spotify', 'Spotify']] as [$url, $icon, $name])
                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer"
                            aria-label="{{ $name }} Whisnu Santika"
                            class="inline-flex w-11 h-11 items-center justify-center rounded-full border border-white/20 text-lg hover:bg-hot hover:text-white hover:border-hot transition"><i
                                class="bi {{ $icon }}" aria-hidden="true"></i></a>
                    @endforeach
                </div>
            </div>

            <nav aria-label="{{ __('site.footer.nav_label') }}"
                class="md:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-x-8 gap-y-10">
                @foreach ($footerGroups as $n => $group)
                    <div class="rv" style="--i:{{ $n + 1 }}">
                        <h2 id="{{ $group['id'] }}" class="text-sm font-bold text-hot-soft mb-2">
                            {{ $group['title'] }}</h2>
                        <ul aria-labelledby="{{ $group['id'] }}" class="flex flex-col">
                            @foreach ($group['links'] as $link)
                                <li><a href="{{ $link['href'] }}"
                                        class="{{ $footerLinkClass }}">{{ $link['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>
        </div>

        {{-- Bahasa + wilayah + copyright --}}
        <div
            class="py-6 border-t border-white/10 flex flex-col-reverse md:flex-row items-center justify-between gap-4 text-xs text-white/70">
            <p class="text-center md:text-left">
                {!! __('site.footer.copyright', [
                    'year' => date('Y'),
                    'brand' => '<a href="' . e(route('home')) . '" class="hover:text-white">Mavnus</a>',
                ]) !!}
            </p>
            <div class="flex flex-col sm:flex-row items-center gap-3 sm:gap-6">
                {{-- Toko ini hanya melayani Indonesia & harga hanya dalam Rupiah --}}
                <p>
                    <span class="text-white/60">{{ __('site.footer.region_title') }}:</span>
                    <span class="font-semibold text-white">{{ __('site.footer.region_value') }}</span>
                </p>
                <div class="flex items-center gap-3">
                    <span class="text-white/60">{{ __('site.lang.label') }}:</span>
                    @include('partials.lang-switcher', ['variant' => 'pills', 'uid' => 'langFooter'])
                </div>
            </div>
        </div>
    </div>
</footer>

<script>
    // Teks untuk JavaScript (ikut bahasa yang dipilih)
    const footerI18n = @js([
    'sending' => __('site.footer.sending'),
    'subscribed' => __('site.footer.subscribed'),
    'tooMany' => __('site.footer.too_many'),
    'failed' => __('site.footer.failed'),
    'networkFailed' => __('site.footer.network_failed'),
]);

    // Kirim form newsletter lewat fetch supaya halaman tidak reload
    (function() {
        const form = document.getElementById('newsletterForm');
        if (!form) return;
        const message = document.getElementById('newsletterMessage');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            message.className = 'text-sm mt-2 min-h-5 pl-5 text-white/70';
            message.textContent = footerI18n.sending;

            try {
                const res = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                            .content,
                    },
                    body: new FormData(form),
                });
                const data = await res.json().catch(() => ({}));

                if (res.ok) {
                    message.className = 'text-sm mt-2 min-h-5 pl-5 text-white';
                    message.textContent = data.message || footerI18n.subscribed;
                    form.reset();
                } else {
                    const first = data.errors ? Object.values(data.errors)[0][0] : null;
                    message.className = 'text-sm mt-2 min-h-5 pl-5 text-hot-soft';
                    message.textContent = first || (res.status === 429 ?
                        footerI18n.tooMany :
                        footerI18n.failed);
                }
            } catch (err) {
                message.className = 'text-sm mt-2 min-h-5 pl-5 text-hot-soft';
                message.textContent = footerI18n.networkFailed;
            }
        });
    })();
</script>
