// SweetAlert2 cukup berat dan jarang dipakai (konfirmasi, error). Jadi baru
// diunduh saat pertama kali dipanggil. Cara pakai di Blade tidak berubah:
// Swal.fire({...}).then(...). Method lain (mis. showValidationMessage) hanya
// dipanggil dari dalam dialog yang sedang terbuka, jadi library-nya sudah termuat.
//
// Tampilan alert (kartu bergaris, ikon stiker miring, toast pil) diatur di
// resources/css/app.css bagian "Alert (SweetAlert2)".
let real = null;
let loading = null;

// Ikon Bootstrap Icons menggantikan animasi ikon bawaan SweetAlert2.
const ICONS = {
    success: "bi-check-lg",
    error: "bi-x-lg",
    warning: "bi-exclamation-lg",
    info: "bi-info-lg",
    question: "bi-question-lg",
};

// Class dasar semua alert. SweetAlert2 menggabungkan `customClass` dari mixin dan dari
// pemanggilan SECARA DANGKAL: begitu sebuah alert mengirim customClass sendiri (mis. hanya
// tombolnya), seluruh class dasar ikut hilang dan alert tampil dengan gaya bawaan.
// Jadi class dasar digabung di sini supaya tampilan Mavnus selalu terpakai.
const BASE_CLASSES = {
    popup: "mv-swal",
    confirmButton: "mv-btn mv-btn--ink",
    cancelButton: "mv-btn mv-btn--ghost",
    denyButton: "mv-btn mv-btn--hot",
};

function decorate(options) {
    if (!options || typeof options !== "object") return options;

    const custom =
        typeof options.customClass === "string"
            ? { popup: options.customClass }
            : options.customClass || {};
    const next = { ...options, customClass: { ...BASE_CLASSES, ...custom } };

    if (next.icon && !next.iconHtml && ICONS[next.icon]) {
        next.iconHtml = `<i class="bi ${ICONS[next.icon]}" aria-hidden="true"></i>`;
    }
    return next;
}

function load() {
    if (!loading) {
        loading = import("sweetalert2").then((m) => {
            real = m.default.mixin({
                buttonsStyling: false,
                reverseButtons: true,
                showClass: { popup: "mv-swal-show" },
                hideClass: { popup: "mv-swal-hide" },
                customClass: BASE_CLASSES,
            });
            return real;
        });
    }
    return loading;
}

window.Swal = new Proxy(
    {},
    {
        get(_, key) {
            if (key === "fire")
                return (first, ...rest) =>
                    load().then((S) => S.fire(decorate(first), ...rest));
            if (key === "then") return undefined;
            return (...args) =>
                real && typeof real[key] === "function"
                    ? real[key](...args)
                    : undefined;
        },
    },
);
