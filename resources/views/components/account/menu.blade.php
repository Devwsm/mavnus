{{--
    Menu navigasi akun, dipakai bareng di pages.account, account-orders, dan account-order-detail.
    Props: $active ('account' | 'orders')
    Mobile: cuma kartu profil (menu ada di bottom nav). Desktop: kartu profil + sidebar.
--}}
<div class="flex flex-col gap-3">
    <div class="relative overflow-hidden rounded-3xl bg-black text-white p-5 lg:p-6 on-dark">
        <div class="relative flex items-center gap-4">
            <div class="relative shrink-0">
                <div
                    class="mv-display w-16 h-16 rounded-full bg-white text-black flex items-center justify-center text-4xl pt-1">
                    {{ Str::substr($user->name, 0, 1) }}
                </div>
                <a href="{{ route('account.edit') }}" aria-label="{{ __('account.menu.edit_profile') }}"
                    class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-cobalt text-white flex items-center justify-center ring-2 ring-black transition active:scale-90">
                    <i class="bi bi-pencil-fill text-xs" aria-hidden="true"></i>
                </a>
            </div>
            <div class="min-w-0 flex-1">
                <p class="font-bold text-lg truncate leading-tight">{{ $user->name }}</p>
                <p class="text-sm text-white/60 truncate mt-0.5">{{ $user->email }}</p>
                @if ($user->created_at)
                    <p class="text-xs text-white/50 mt-1">
                        {{ __('account.member_since', ['year' => $user->created_at->format('Y')]) }}</p>
                @endif
            </div>
        </div>
    </div>

    <nav class="hidden lg:flex flex-col mv-panel overflow-hidden p-2 gap-1"
        aria-label="{{ __('account.bottom_nav.label') }}">
        <a href="{{ route('account') }}" @if ($active === 'account') aria-current="page" @endif
            class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold transition {{ $active === 'account' ? 'bg-black text-white' : 'text-muted hover:bg-ground hover:text-black' }}">
            <i class="bi bi-person-fill" aria-hidden="true"></i> {{ __('account.menu.profile') }}
        </a>
        <a href="{{ route('account.orders') }}" @if ($active === 'orders') aria-current="page" @endif
            class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold transition {{ $active === 'orders' ? 'bg-black text-white' : 'text-muted hover:bg-ground hover:text-black' }}">
            <i class="bi bi-bag-fill" aria-hidden="true"></i> {{ __('account.menu.orders') }}
        </a>
        <button type="button" onclick="confirmLogoutDesktop()"
            class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold text-muted hover:bg-ground hover:text-brick transition text-left">
            <i class="bi bi-box-arrow-right" aria-hidden="true"></i> {{ __('account.menu.logout') }}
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
