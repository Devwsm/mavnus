@extends('layouts.store')
@section('title', __('info.title'))
@section('meta_description', __('info.description'))
@section('content')
    @php
        // id => [ikon, kunci terjemahan]. Urutan = urutan di menu & di halaman.
        $topics = [
            'store' => ['bi-search-heart', 'search'],
            'returns' => ['bi-arrow-repeat', 'returns'],
            'contact' => ['bi-chat-heart', 'contact'],
            'channels' => ['bi-people', 'channels'],
            'terms' => ['bi-file-earmark-text', 'terms'],
            'privacy' => ['bi-shield-check', 'privacy'],
            'cookie' => ['bi-cookie', 'cookie'],
        ];
        $scrollMt = 'scroll-margin-top: calc(var(--hh) + 4.5rem);';

        // Data resmi dari config/mavnus.php (sumber: whisnusantika.com)
        $contact = config('mavnus.contact');

        // Pintasan kontak: warnanya selalu beda dengan tetangganya (biru | putih | merah)
        $shortcuts = [
            [
                'label' => __('info.contact.general'),
                'email' => $contact['email'],
                'icon' => 'bi-chat-heart',
                'card' => 'bg-cobalt text-white border-cobalt',
                'sub' => 'text-white/80',
                'badge' => 'bg-white text-cobalt',
            ],
            [
                'label' => __('info.contact.brand'),
                'email' => $contact['email_brand'],
                'icon' => 'bi-megaphone',
                'card' => 'bg-paper text-ink border-line hover:border-ink',
                'sub' => 'text-muted',
                'badge' => 'bg-ink text-white',
            ],
            [
                'label' => __('info.contact.privacy'),
                'email' => $contact['email_privacy'],
                'icon' => 'bi-shield-lock',
                'card' => 'bg-hot text-white border-hot',
                'sub' => 'text-white/85',
                'badge' => 'bg-white text-hot',
            ],
        ];

        // Kanal resmi: hitam | merah | putih | hitam (tidak ada yang sama bersebelahan, juga di 2 kolom)
        $channels = [
            [
                'name' => 'Instagram',
                'icon' => 'bi-instagram',
                'url' => $contact['instagram'],
                'handle' => '@whisnusantika',
                'card' => 'bg-ink text-white',
                'dot' => 'bg-hot',
            ],
            [
                'name' => 'TikTok',
                'icon' => 'bi-tiktok',
                'url' => $contact['tiktok'],
                'handle' => '@whisnusantika',
                'card' => 'bg-hot text-white',
                'dot' => 'bg-ink',
            ],
            [
                'name' => 'YouTube',
                'icon' => 'bi-youtube',
                'url' => $contact['youtube'],
                'handle' => '@whisnusantika',
                'card' => 'bg-paper text-ink border border-line',
                'dot' => 'bg-cobalt',
            ],
            [
                'name' => 'Spotify',
                'icon' => 'bi-spotify',
                'url' => $contact['spotify'],
                'handle' => 'Whisnu Santika',
                'card' => 'bg-ink text-white',
                'dot' => 'bg-cobalt',
            ],
        ];
    @endphp
    <main id="main-content" class="w-full max-w-400 px-4 md:px-8 lg:px-12 pb-16"
        style="padding-top: calc(var(--hh) + 1.5rem);">
        {{-- Pembuka --}}
        <header class="rounded-4xl bg-ink text-white px-6 py-9 md:px-12 md:py-14 relative overflow-hidden">
            <p class="text-sm font-bold">{{ __('info.kicker') }}</p>
            <h1 class="mv-display mv-h-page mt-1 rv-title"><span>{{ __('info.heading') }}</span></h1>
            <p class="mt-4 max-w-xl text-lg">{{ __('info.subheading') }}</p>
            <span
                class="absolute -right-4 -bottom-10 text-9xl md:scale-200 origin-bottom-right leading-none opacity-15 -rotate-12 select-none"
                aria-hidden="true"><i class="bi bi-life-preserver"></i></span>
        </header>

        {{-- Jalan pintas kontak: email asli dari whisnusantika.com --}}
        <div class="grid gap-3 md:grid-cols-3 mt-4">
            @foreach ($shortcuts as $n => $c)
                <div class="rv" style="--i:{{ $n }}">
                    <a href="mailto:{{ $c['email'] }}"
                        class="h-full rounded-4xl border p-5 flex items-center gap-4 transition hover:-translate-y-0.5 {{ $c['card'] }}">
                        <span
                            class="w-12 h-12 shrink-0 rounded-full flex items-center justify-center text-xl {{ $c['badge'] }}"><i
                                class="bi {{ $c['icon'] }}" aria-hidden="true"></i></span>
                        <span class="min-w-0"><span
                                class="block text-sm {{ $c['sub'] }}">{{ $c['label'] }}</span><span
                                class="text-sm font-bold sm:text-base">{!! str_replace('@', '@<wbr>', e($c['email'])) !!}</span></span>
                    </a>
                </div>
            @endforeach
        </div>

        {{-- Menu topik: menempel di bawah header, bisa digeser di layar kecil --}}
        <nav aria-label="{{ __('info.heading') }}" class="sticky z-30 -mx-4 px-4 md:mx-0 md:px-0 py-3 mt-3"
            style="top: calc(var(--hh) - 0.25rem);">
            <div
                class="mv-help-nav flex gap-1 overflow-x-auto no-scrollbar rounded-full bg-paper/90 backdrop-blur border border-line p-1.5 w-fit max-w-full">
                @foreach ($topics as $id => [$icon, $key])
                    <a href="#{{ $id }}" data-help-link><i class="bi {{ $icon }}"
                            aria-hidden="true"></i>{{ __("info.$key.title") }}</a>
                @endforeach
            </div>
        </nav>

        {{-- Isi --}}
        <div class="grid gap-4 mt-3 lg:grid-cols-2">
            <section id="store" style="{{ $scrollMt }}" class="mv-panel p-6 md:p-8 flex flex-col gap-3 rv">
                <h2 class="mv-display text-3xl flex items-center gap-3"><i class="bi bi-search-heart text-cobalt"
                        aria-hidden="true"></i>{{ __('info.search.title') }}</h2>
                <p class="text-muted leading-relaxed">{{ __('info.search.p1') }}</p>
                <p class="text-muted leading-relaxed">{{ __('info.search.p2') }}</p>
            </section>

            <section id="returns" style="{{ $scrollMt }}" class="mv-panel p-6 md:p-8 flex flex-col gap-3 rv">
                <h2 class="mv-display text-3xl flex items-center gap-3"><i class="bi bi-arrow-repeat text-hot"
                        aria-hidden="true"></i>{{ __('info.returns.title') }}</h2>
                <p class="text-muted leading-relaxed">{{ __('info.returns.p1') }}</p>
                <ul class="grid gap-2">
                    @foreach (['li1', 'li2', 'li3'] as $li)
                        <li class="flex gap-3 text-muted leading-relaxed"><i class="bi bi-check-circle-fill text-hot mt-0.5"
                                aria-hidden="true"></i><span>{{ __("info.returns.$li") }}</span></li>
                    @endforeach
                </ul>
            </section>

            <section id="contact" style="{{ $scrollMt }}"
                class="lg:col-span-2 relative overflow-hidden rounded-4xl bg-cobalt text-white on-dark p-6 md:p-10 flex flex-col md:flex-row md:items-center justify-between gap-6 rv">
                <span class="absolute -right-12 -top-16 h-56 w-56 rounded-full bg-ink" aria-hidden="true"></span>
                <span class="absolute right-48 -bottom-10 h-24 w-24 rounded-full bg-hot" aria-hidden="true"></span>
                <div class="relative max-w-xl">
                    <h2 class="mv-display text-4xl md:text-5xl text-white">{{ __('info.contact.title') }}</h2>
                    <p class="mt-3 text-white/85 leading-relaxed">{{ __('info.contact.p1') }}</p>
                </div>
                <a href="mailto:{{ $contact['email'] }}"
                    class="relative mv-btn bg-white text-ink hover:bg-white/90 min-h-14! px-8! shrink-0"><i
                        class="bi bi-envelope" aria-hidden="true"></i>{{ $contact['email'] }}</a>
            </section>

            {{-- Kanal resmi --}}
            <section id="channels" style="{{ $scrollMt }}" class="lg:col-span-2 flex flex-col gap-4">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-1 md:gap-6 px-1 rv">
                    <h2 class="mv-display text-3xl md:text-4xl">{{ __('info.channels.title') }}</h2>
                    <p class="text-muted md:max-w-sm md:text-right">{{ __('info.channels.text') }}</p>
                </div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-4">
                    @foreach ($channels as $n => $ch)
                        <div class="rv" style="--i:{{ $n }}">
                            <a href="{{ $ch['url'] }}" target="_blank" rel="noopener noreferrer"
                                class="group relative overflow-hidden rounded-4xl {{ $ch['card'] }} on-dark h-full p-4 md:p-6 min-h-40 md:min-h-48 flex flex-col justify-between transition hover:-translate-y-1">
                                <span class="absolute -right-6 -top-8 h-24 w-24 rounded-full {{ $ch['dot'] }}"
                                    aria-hidden="true"></span>
                                <i class="relative bi {{ $ch['icon'] }} text-4xl" aria-hidden="true"></i>
                                <span class="relative">
                                    <span class="block mv-display text-xl md:text-2xl">{{ $ch['name'] }}</span>
                                    <span
                                        class="mt-0.5 inline-flex items-center gap-1 text-xs font-semibold opacity-80 sm:text-sm">{{ $ch['handle'] }}<i
                                            class="bi bi-arrow-up-right hidden transition sm:inline group-hover:translate-x-0.5 group-hover:-translate-y-0.5"
                                            aria-hidden="true"></i></span>
                                </span>
                            </a>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Kebijakan: akordeon supaya ringkas dan enak dipindai --}}
            <div class="lg:col-span-2 grid gap-3 mt-2">
                <details id="terms" style="{{ $scrollMt }}" class="mv-acc rv" open>
                    <summary>{{ __('info.terms.title') }}<i class="bi bi-plus-lg" aria-hidden="true"></i></summary>
                    <div class="px-5 pb-5 flex flex-col gap-2 text-muted leading-relaxed">
                        <p>{{ __('info.terms.p1') }}</p>
                        <ul class="list-disc pl-5 grid gap-1">
                            @foreach (['li1', 'li2', 'li3', 'li4'] as $li)
                                <li>{{ __("info.terms.$li") }}</li>
                            @endforeach
                        </ul>
                    </div>
                </details>
                <details id="privacy" style="{{ $scrollMt }}" class="mv-acc rv">
                    <summary>{{ __('info.privacy.title') }}<i class="bi bi-plus-lg" aria-hidden="true"></i></summary>
                    <div class="px-5 pb-5 flex flex-col gap-2 text-muted leading-relaxed">
                        <p>{{ __('info.privacy.p1', ['company' => $contact['company']]) }}</p>
                        <p>{{ __('info.privacy.p2') }}</p>
                        <p>{{ __('info.privacy.p3', ['email' => $contact['email_privacy']]) }}</p>
                        <a href="{{ $contact['privacy_url'] }}" target="_blank" rel="noopener noreferrer"
                            class="mv-chip w-fit mt-1 text-ink">{{ __('info.privacy.full') }}<i
                                class="bi bi-arrow-up-right" aria-hidden="true"></i></a>
                    </div>
                </details>
                <details id="cookie" style="{{ $scrollMt }}" class="mv-acc rv">
                    <summary>{{ __('info.cookie.title') }}<i class="bi bi-plus-lg" aria-hidden="true"></i></summary>
                    <div class="px-5 pb-5 text-muted leading-relaxed">
                        <p>{{ __('info.cookie.p1') }}</p>
                    </div>
                </details>
            </div>
        </div>
    </main>
    @once
        <script>
            (function() {
                const links = [...document.querySelectorAll('[data-help-link]')];
                const sections = links.map(l => document.getElementById(l.getAttribute('href').slice(1))).filter(Boolean);
                if (!links.length) return;

                // Tandai topik yang sedang dibaca & geser menu horizontal supaya tab aktif selalu terlihat
                function mark() {
                    const line = window.innerHeight * 0.3;
                    let current = sections[0] ? sections[0].id : '';
                    sections.forEach(s => {
                        if (s.getBoundingClientRect().top <= line) current = s.id;
                    });
                    links.forEach(l => {
                        const on = l.getAttribute('href') === '#' + current;
                        l.classList.toggle('is-active', on);
                        if (on) {
                            const box = l.parentElement;
                            const target = l.offsetLeft - (box.clientWidth - l.offsetWidth) / 2;
                            if (Math.abs(box.scrollLeft - target) > 24) box.scrollTo({
                                left: target,
                                behavior: 'smooth'
                            });
                        }
                    });
                }
                let ticking = false;
                window.addEventListener('scroll', () => {
                    if (ticking) return;
                    ticking = true;
                    requestAnimationFrame(() => {
                        mark();
                        ticking = false;
                    });
                }, {
                    passive: true
                });

                // Klik topik: buka akordeon yang dituju lalu geser halus (offset diatur CSS scroll-margin)
                links.forEach(l => l.addEventListener('click', e => {
                    const t = document.getElementById(l.getAttribute('href').slice(1));
                    if (!t) return;
                    e.preventDefault();
                    if (t.tagName === 'DETAILS') t.open = true;
                    t.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    history.replaceState(null, '', '#' + t.id);
                }));
                // Datang dari link footer (#terms dst.): pastikan akordeon terbuka
                if (location.hash) {
                    const t = document.getElementById(location.hash.slice(1));
                    if (t && t.tagName === 'DETAILS') t.open = true;
                }
                mark();
            })
            ();
        </script>
    @endonce
@endsection
