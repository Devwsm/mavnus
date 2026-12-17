{{-- escapeHtml didefinisikan di template/layout.blade.php, tetapi halaman login/daftar/akun/dashboard
     memakai layout lain. Tanpa fallback ini, popup error di halaman-halaman itu tidak muncul sama sekali
     (ReferenceError di dalam DOMContentLoaded). --}}
<script>
    if (typeof window.escapeHtml !== 'function') {
        window.escapeHtml = function(value) {
            return String(value ?? '').replace(/[&<>"']/g, (ch) => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            })[ch]);
        };
    }
</script>

@php
    // Area staf (dashboard & login crew) selalu berbahasa Indonesia, apa pun bahasa toko yang dipilih
    $alertLocale =
        request()->routeIs('crew.*') || request()->is('dashboard', 'dashboard/*') ? 'id' : app()->getLocale();
@endphp
@if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'error',
                title: @json(__('site.alerts.error_title', [], $alertLocale)),
                // Pesan di-escape lewat JS (bukan disisipkan mentah ke template literal) supaya
                // karakter ` atau ${ di pesan error tidak bisa merusak/menyuntik script ini
                html: '<ul class="mv-swal-list">' +
                    @json($errors->all()).map(msg => '<li>' + escapeHtml(msg) + '</li>').join('') +
                    '</ul>',
                confirmButtonText: @json(__('site.alerts.ok', [], $alertLocale)),
                customClass: {
                    confirmButton: 'mv-btn mv-btn--hot'
                },
            });
        });
    </script>
@endif
@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Kabar baik tampil sebagai toast kecil di atas, hilang sendiri
            Swal.fire({
                toast: true,
                position: 'top',
                icon: 'success',
                iconHtml: '<i class="bi bi-check-lg" aria-hidden="true"></i>',
                title: @json(session('success')),
                showConfirmButton: false,
                timer: 3500,
                timerProgressBar: true,
                customClass: {
                    popup: 'mv-toast'
                },
                showClass: {
                    popup: 'mv-swal-show'
                },
                hideClass: {
                    popup: 'mv-swal-hide'
                },
            });
        });
    </script>
@endif
@if (session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: 'error',
                title: @json(__('site.alerts.failed_title', [], $alertLocale)),
                text: @json(session('error')),
                confirmButtonText: @json(__('site.alerts.ok', [], $alertLocale)),
                customClass: {
                    confirmButton: 'mv-btn mv-btn--hot'
                },
            });
        });
    </script>
@endif
