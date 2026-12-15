{{--
    Kolom samping akun (desktop). Props: $user, $withInfo (true = tampilkan kartu informasi akun).
    Menempel di bawah header saat halaman di-scroll.
--}}
@php
    $infoRows = [
        ['icon' => 'bi-person', 'label' => __('account.name'), 'value' => $user->name],
        ['icon' => 'bi-envelope', 'label' => __('account.email'), 'value' => $user->email],
        ['icon' => 'bi-telephone', 'label' => __('account.phone'), 'value' => $user->phone ?: '—'],
        ['icon' => 'bi-geo-alt', 'label' => __('account.address'), 'value' => $user->address ?: '—'],
    ];
@endphp
<aside class="flex flex-col gap-4 lg:sticky" style="top: calc(var(--hh) + 1rem);">
    @if (!empty($withInfo))
        <div class="mv-panel p-5 xl:p-6">
            <h2 class="mv-display text-2xl">{{ __('account.info') }}</h2>
            <div class="mt-2 flex flex-col divide-y divide-line">
                @foreach ($infoRows as $row)
                    <div class="flex items-start gap-3.5 py-3.5">
                        <span class="w-10 h-10 rounded-full bg-ground flex items-center justify-center text-muted shrink-0">
                            <i class="bi {{ $row['icon'] }}" aria-hidden="true"></i>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs text-muted">{{ $row['label'] }}</p>
                            <p class="font-semibold wrap-break-word">{{ $row['value'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('account.edit') }}" class="mv-btn mv-btn--ink w-full mt-3">
                <i class="bi bi-pencil" aria-hidden="true"></i> {{ __('account.edit_data') }}
            </a>
        </div>
    @endif
    <div class="relative overflow-hidden rounded-4xl bg-cobalt text-white p-6 on-dark">
        <span class="absolute -right-8 -bottom-8 h-28 w-28 rounded-full bg-hot" aria-hidden="true"></span>
        <p class="mv-display text-3xl relative">{{ __('account.help_title') }}</p>
        <p class="text-white/85 mt-2 relative leading-relaxed">{{ __('account.help_text') }}</p>
        <a href="{{ route('footer') }}" class="mv-btn bg-white text-ink hover:bg-white/90 mt-5 relative">
            {{ __('account.help_cta') }}<i class="bi bi-arrow-up-right" aria-hidden="true"></i>
        </a>
    </div>
</aside>
