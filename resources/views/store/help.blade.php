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
            'terms' => ['bi-file-earmark-text', 'terms'],
            'privacy' => ['bi-shield-check', 'privacy'],
            'cookie' => ['bi-cookie', 'cookie'],
        ];
        $scrollMt = 'scroll-margin-top: calc(var(--hh) + 4.5rem);';
    @endphp
    <main id="main-content" class="w-full max-w-400 px-4 md:px-8 lg:px-12 pb-16" style="padding-top: calc(var(--hh) + 1.5rem);">
        {{-- Pembuka --}}
        <header class="rounded-4xl bg-ink text-white px-6 py-9 md:px-12 md:py-14 relative overflow-hidden">
            <p class="text-sm font-bold">{{ __('info.kicker') }}</p>
            <h1 class="mv-display mv-h-page mt-1 rv-title"><span>{{ __('info.heading') }}</span></h1>
            <p class="mt-4 max-w-xl text-lg">{{ __('info.subheading') }}</p>
            <span class="absolute -right-4 -bottom-10 text-9xl md:scale-200 origin-bottom-right leading-none opacity-15 -rotate-12 select-none" aria-hidden="true"><i class="bi bi-life-preserver"></i></span>
        </header>

        {{-- Jalan pintas kontak --}}
        <div class="grid gap-3 md:grid-cols-3 mt-4">
            <a href="mailto:support@mavnus.com" class="mv-panel p-5 flex items-center gap-4 hover:border-ink transition rv">
                <span class="w-12 h-12 shrink-0 rounded-full bg-cobalt text-white flex items-center justify-center text-xl"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                <span><span class="block text-sm text-muted">{{ __('info.contact.email') }}</span><span class="font-bold break-all">support@mavnus.com</span></span>
            </a>
            <div class="mv-panel p-5 flex items-center gap-4 rv" style="--i:1">
                <span class="w-12 h-12 shrink-0 rounded-full bg-cobalt text-white flex items-center justify-center text-xl"><i class="bi bi-whatsapp" aria-hidden="true"></i></span>
                <span><span class="block text-sm text-muted">{{ __('info.contact.whatsapp') }}</span><span class="font-bold">+62 812-xxxx-xxxx</span></span>
            </div>
            <div class="mv-panel p-5 flex items-center gap-4 rv" style="--i:2">
                <span class="w-12 h-12 shrink-0 rounded-full bg-hot text-white flex items-center justify-center text-xl"><i class="bi bi-clock" aria-hidden="true"></i></span>
                <span><span class="block text-sm text-muted">{{ __('info.contact.hours_label') }}</span><span class="font-bold">{{ __('info.contact.hours_value') }}</span></span>
            </div>
        </div>

        {{-- Menu topik: menempel di bawah header, bisa digeser di layar kecil --}}
        <nav aria-label="{{ __('info.heading') }}" class="sticky z-30 -mx-4 px-4 md:mx-0 md:px-0 py-3 mt-3" style="top: calc(var(--hh) - 0.25rem);">
            <div class="mv-help-nav flex gap-1 overflow-x-auto no-scrollbar rounded-full bg-paper/90 backdrop-blur border border-line p-1.5 w-fit max-w-full">
                @foreach ($topics as $id => [$icon, $key])
                    <a href="#{{ $id }}" data-help-link><i class="bi {{ $icon }}" aria-hidden="true"></i>{{ __("info.$key.title") }}</a>
                @endforeach
            </div>
        </nav>

        {{-- Isi --}}
        <div class="grid gap-4 mt-3 lg:grid-cols-2">
            <section id="store" style="{{ $scrollMt }}" class="mv-panel p-6 md:p-8 flex flex-col gap-3 rv">
                <h2 class="mv-display text-3xl flex items-center gap-3"><i class="bi bi-search-heart text-cobalt" aria-hidden="true"></i>{{ __('info.search.title') }}</h2>
                <p class="text-muted leading-relaxed">{{ __('info.search.p1') }}</p>
                <p class="text-muted leading-relaxed">{{ __('info.search.p2') }}</p>
            </section>

            <section id="returns" style="{{ $scrollMt }}" class="mv-panel p-6 md:p-8 flex flex-col gap-3 rv">
                <h2 class="mv-display text-3xl flex items-center gap-3"><i class="bi bi-arrow-repeat text-cobalt" aria-hidden="true"></i>{{ __('info.returns.title') }}</h2>
                <p class="text-muted leading-relaxed">{{ __('info.returns.p1') }}</p>
                <ul class="grid gap-2">
                    @foreach (['li1', 'li2', 'li3'] as $li)
                        <li class="flex gap-3 text-muted leading-relaxed"><i class="bi bi-check-circle-fill text-cobalt mt-0.5" aria-hidden="true"></i><span>{{ __("info.returns.$li") }}</span></li>
                    @endforeach
                </ul>
            </section>

            <section id="contact" style="{{ $scrollMt }}" class="lg:col-span-2 rounded-4xl bg-ink text-white p-6 md:p-10 flex flex-col md:flex-row md:items-center justify-between gap-6 rv">
                <div class="max-w-xl">
                    <h2 class="mv-display text-4xl md:text-5xl text-white">{{ __('info.contact.title') }}</h2>
                    <p class="mt-3 text-white/70 leading-relaxed">{{ __('info.contact.p1') }}</p>
                </div>
                <a href="mailto:support@mavnus.com" class="mv-btn mv-btn--hot min-h-14! px-8! shrink-0"><i class="bi bi-envelope" aria-hidden="true"></i>support@mavnus.com</a>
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
                        <p>{{ __('info.privacy.p1') }}</p>
                        <p>{{ __('info.privacy.p2') }}</p>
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
                            if (Math.abs(box.scrollLeft - target) > 24) box.scrollTo({ left: target, behavior: 'smooth' });
                        }
                    });
                }
                let ticking = false;
                window.addEventListener('scroll', () => {
                    if (ticking) return;
                    ticking = true;
                    requestAnimationFrame(() => { mark(); ticking = false; });
                }, { passive: true });

                // Klik topik: buka akordeon yang dituju lalu geser halus (offset diatur CSS scroll-margin)
                links.forEach(l => l.addEventListener('click', e => {
                    const t = document.getElementById(l.getAttribute('href').slice(1));
                    if (!t) return;
                    e.preventDefault();
                    if (t.tagName === 'DETAILS') t.open = true;
                    t.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    history.replaceState(null, '', '#' + t.id);
                }));
                // Datang dari link footer (#terms dst.): pastikan akordeon terbuka
                if (location.hash) {
                    const t = document.getElementById(location.hash.slice(1));
                    if (t && t.tagName === 'DETAILS') t.open = true;
                }
                mark();
            })();
        </script>
    @endonce
@endsection
