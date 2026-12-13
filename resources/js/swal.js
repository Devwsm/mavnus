// SweetAlert2 cukup berat dan jarang dipakai (konfirmasi, error). Jadi baru
// diunduh saat pertama kali dipanggil. Cara pakai di Blade tidak berubah:
// Swal.fire({...}).then(...). Method lain (mis. showValidationMessage) hanya
// dipanggil dari dalam dialog yang sedang terbuka, jadi library-nya sudah termuat.
let real = null;
let loading = null;

function load() {
    if (!loading) {
        loading = import("sweetalert2").then((m) => {
            real = m.default.mixin({
                buttonsStyling: false,
                reverseButtons: true,
                customClass: {
                    popup: "mv-swal",
                    confirmButton: "mv-btn mv-btn--ink",
                    cancelButton: "mv-btn mv-btn--ghost",
                    denyButton: "mv-btn mv-btn--brick",
                },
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
                return (...args) => load().then((S) => S.fire(...args));
            if (key === "then") return undefined;
            return (...args) =>
                real && typeof real[key] === "function"
                    ? real[key](...args)
                    : undefined;
        },
    },
);
