<?php

// Semua nilai env() yang dipakai aplikasi ditaruh di sini, BUKAN dibaca langsung
// pakai env() di kode. Setelah `php artisan config:cache` (wajib di production),
// env() di luar folder config/ selalu return null — jadi nilai di .env diam-diam
// diabaikan dan jatuh ke default.
return [
    // Berapa menit pesanan "pending & belum dibayar" dibiarkan sebelum otomatis dibatalkan
    'order_expire_minutes' => (int) env('ORDER_EXPIRE_MINUTES', 60),

    // Jeda minimal (menit) antar pengecekan pesanan kedaluwarsa
    'order_cleanup_throttle_minutes' => (int) env('ORDER_CLEANUP_THROTTLE_MINUTES', 5),

    // Isi keranjang yang tidak disentuh selama ini (hari) akan dibersihkan
    'cart_retention_days' => (int) env('CART_RETENTION_DAYS', 30),

    // Kirim email konfirmasi ke pembeli setelah checkout. Default MATI: aktifkan hanya setelah
    // MAIL_* di .env server (SMTP) sudah diisi dan diuji.
    'order_email_enabled' => (bool) env('ORDER_EMAIL_ENABLED', false),

    // Bahasa yang tersedia di website (kode => nama asli bahasanya). File terjemahan ada di folder lang/.
    // Dibaca langsung dari config (bukan APP_LOCALE di .env) supaya default selalu Bahasa Indonesia.
    'locales' => [
        'id' => 'Bahasa Indonesia',
        'en' => 'English',
    ],

    // Bahasa yang dipakai kalau pengunjung belum pernah memilih
    'default_locale' => 'id',

    // Data kontak & identitas resmi, dipakai di halaman Info & Bantuan. Sumber: whisnusantika.com
    // (halaman /privasi dan /profile). Kalau ada perubahan, cukup ubah di sini (lalu config:cache).
    'contact' => [
        'company' => 'PT Whisnu Santika Musik',
        'website' => 'https://whisnusantika.com',
        'privacy_url' => 'https://whisnusantika.com/privasi',
        // Pertanyaan umum & pesanan
        'email' => 'info@whisnusantika.com',
        // Kolaborasi brand & partnership
        'email_brand' => 'marketing@whisnusantika.com',
        // Data pribadi / pelindungan data (pengendali data)
        'email_privacy' => 'legal@whisnusantika.com',
        'instagram' => 'https://www.instagram.com/whisnusantika',
        'tiktok' => 'https://www.tiktok.com/@whisnusantika',
        'youtube' => 'https://youtube.com/@whisnusantika',
        'spotify' => 'https://open.spotify.com/artist/6gvsmDZKW5wRvjKCPnbHDh',
    ],
];