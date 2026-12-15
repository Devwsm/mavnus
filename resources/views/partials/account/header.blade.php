{{--
    Kepala halaman akun (dipakai di Akun Saya & Riwayat Pesanan).
    Props: $user, $active ('account' | 'orders'), $orderCounts (opsional, tampil sebagai angka ringkas di desktop)
    Mobile : kartu profil ringkas (menu ada di bottom nav).
    Desktop: kartu sambutan lebar + tab menu horizontal.
--}}
@php
    $initial = Str::upper(Str::substr($user->name, 0, 1));
    $memberSince = $user->created_at ? __('account.member_since', ['year' => $user->created_at->format('Y')]) : null;
    $tabs = [
        ['key' => 'account', 'href' => route('account'), 'icon' => 'bi-person-fill', 'label' => __('account.menu.profile')],
        ['key' => 'orders', 'href' => route('account.orders'), 'icon' => 'bi-bag-fill', 'label' => __('account.menu.orders')],
        ['key' => 'edit', 'href' => route('account.edit'), 'icon' => 'bi-pencil-fill', 'label' => __('account.menu.edit_profile')],
    ];
@endphp

{{-- Mobile --}}
<div class="lg:hidden relative overflow-hidden rounded-4xl bg-ink text-white p-5 on-dark">
    <span class="absolute -right-8 -top-10 h-36 w-36 rounded-full bg-cobalt" aria-hidden="true"></span>
    <div class="relative flex items-center gap-4">
        <div class="relative shrink-0">
            <div class="w-16 h-16 rounded-full bg-white text-ink flex items-center justify-center mv-display text-3xl">{{ $initial }}</div>
            <a href="{{ route('account.edit') }}" aria-label="{{ __('account.menu.edit_profile') }}"
                class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-hot text-white flex items-center justify-center ring-2 ring-ink transition active:scale-90">
                <i class="bi bi-pencil-fill text-xs" aria-hidden="true"></i>
            </a>
        </div>
        <div class="min-w-0 flex-1">
            <p class="font-bold text-lg truncate leading-tight">{{ $user->name }}</p>
            <p class="text-sm text-white/75 truncate mt-0.5">{{ $user->email }}</p>
            @if ($memberSince)
                <p class="text-xs text-white/70 mt-1">{{ $memberSince }}</p>
            @endif
        </div>
    </div>
</div>

{{-- Desktop --}}
<div class="hidden lg:block">
    <div class="relative overflow-hidden rounded-4xl bg-ink text-white p-10 xl:p-12 on-dark">
        <span class="absolute -right-16 -top-24 h-96 w-96 rounded-full bg-cobalt" aria-hidden="true"></span>
        <span class="absolute right-72 -bottom-12 h-32 w-32 rounded-full bg-hot" aria-hidden="true"></span>
        <div class="relative flex items-center justify-between gap-8">
            <div class="flex items-center gap-7 min-w-0">
                <div class="relative shrink-0">
                    <div class="w-28 h-28 rounded-full bg-white text-ink flex items-center justify-center mv-display text-6xl">{{ $initial }}</div>
                    <a href="{{ route('account.edit') }}" aria-label="{{ __('account.menu.edit_profile') }}"
                        class="absolute bottom-0 right-0 w-10 h-10 rounded-full bg-hot text-white flex items-center justify-center ring-4 ring-ink transition hover:bg-hot-deep">
                        <i class="bi bi-pencil-fill text-sm" aria-hidden="true"></i>
                    </a>
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-bold text-white/70">{{ __('account.hero_hi', ['name' => Str::before($user->name, ' ')]) }}</p>
                    <p class="mv-display text-5xl xl:text-6xl truncate mt-1">{{ $user->name }}</p>
                    <p class="flex flex-wrap items-center gap-x-3 gap-y-2 mt-3 text-sm text-white/80">
                        <span class="inline-flex items-center gap-2"><i class="bi bi-envelope" aria-hidden="true"></i>{{ $user->email }}</span>
                        @if ($memberSince)
                            <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-bold">{{ $memberSince }}</span>
                        @endif
                    </p>
                </div>
            </div>
            @isset($orderCounts)
                <dl class="hidden xl:grid grid-cols-4 gap-3 shrink-0">
                    @foreach (['pending', 'processing', 'shipped', 'completed'] as $st)
                        <a href="{{ route('account.orders', ['status' => $st]) }}"
                            class="rounded-3xl bg-white/10 hover:bg-white/20 transition px-5 py-4 text-center min-w-24">
                            <dd class="mv-display text-4xl leading-none" data-count="{{ $orderCounts[$st] ?? 0 }}">{{ $orderCounts[$st] ?? 0 }}</dd>
                            <dt class="text-xs text-white/70 mt-1.5">{{ __('order.status.' . $st) }}</dt>
                        </a>
                    @endforeach
                </dl>
            @endisset
        </div>
    </div>

    <nav aria-label="{{ __('account.bottom_nav.label') }}" class="mv-help-nav mt-3 flex w-fit items-center gap-1 rounded-full border border-line bg-paper p-1.5">
        @foreach ($tabs as $tab)
            <a href="{{ $tab['href'] }}" @if ($active === $tab['key']) aria-current="page" @endif
                class="{{ $active === $tab['key'] ? 'is-active' : '' }}">
                <i class="bi {{ $tab['icon'] }}" aria-hidden="true"></i>{{ $tab['label'] }}
            </a>
        @endforeach
        <button type="button" onclick="confirmLogoutDesktop()"
            class="flex items-center gap-2 rounded-full px-4 py-2.5 text-sm font-bold text-hot transition hover:bg-hot hover:text-white">
            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>{{ __('account.menu.logout') }}
        </button>
    </nav>
</div>

<form id="logoutFormDesktop" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
@once
    <script>
        // Konfirmasi dulu sebelum logout, konsisten dengan tombol "Keluar" di bottom nav mobile
        function confirmLogoutDesktop() {
            Swal.fire({
                icon: 'question',
                title: @json(__('account.logout.title')),
                text: @json(__('account.logout.text')),
                showCancelButton: true,
                confirmButtonText: @json(__('account.logout.confirm')),
                cancelButtonText: @json(__('account.logout.cancel')),
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logoutFormDesktop').submit();
                }
            });
        }
    </script>
@endonce
