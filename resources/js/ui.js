// Perilaku UI umum: scroll-lock, muncul saat scroll, hitung angka, header, sheet, form.
const root = document.documentElement;
const reduced = matchMedia("(prefers-reduced-motion: reduce)").matches;

export const esc = (v) =>
    String(v ?? "").replace(
        /[&<>"']/g,
        (c) =>
            ({
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#39;",
            })[c],
    );

// Beberapa panel bisa membuka lock bersamaan; lock baru lepas kalau semuanya sudah tutup.
const locks = new Set();
export function lockScroll(key, on) {
    on ? locks.add(key) : locks.delete(key);
    root.classList.toggle("lock", locks.size > 0);
}

export function fmtNumber(v, type) {
    const n = Math.round(v).toLocaleString("id-ID");
    return type === "idr" ? "Rp" + n : n;
}

// Angka naik halus dari `from` ke `to`
export function countTo(el, to, { from = 0, dur = 900, type = "int" } = {}) {
    if (!el) return;
    if (reduced || from === to) {
        el.textContent = fmtNumber(to, type);
        return;
    }
    const t0 = performance.now();
    const step = (now) => {
        const p = Math.min(1, (now - t0) / dur);
        const eased = 1 - Math.pow(1 - p, 4);
        el.textContent = fmtNumber(from + (to - from) * eased, type);
        if (p < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
}
window.mvCountTo = countTo;

// ---------- Observer: .rv* (muncul) dan [data-count] (hitung angka) ----------
function observe() {
    const reveal = [
        ...document.querySelectorAll(
            ".rv:not(.is-in),.rv-card:not(.is-in),.rv-pop:not(.is-in),.rv-title:not(.is-in)",
        ),
    ];
    const counts = [
        ...document.querySelectorAll("[data-count]:not([data-counted])"),
    ];
    if (!reveal.length && !counts.length) return;

    if (!("IntersectionObserver" in window)) {
        reveal.forEach((e) => e.classList.add("is-in"));
        return;
    }
    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((e) => {
                if (!e.isIntersecting) return;
                const el = e.target;
                io.unobserve(el);
                if (el.hasAttribute("data-count")) {
                    el.setAttribute("data-counted", "1");
                    countTo(el, Number(el.dataset.count) || 0, {
                        type: el.dataset.format || "int",
                    });
                } else {
                    el.classList.add("is-in");
                }
            });
        },
        { rootMargin: "0px 0px -6% 0px", threshold: 0.1 },
    );
    reveal.forEach((e) => io.observe(e));
    counts.forEach((e) => io.observe(e));
    // Jaring pengaman: kalau observer gagal, konten tetap tampil
    setTimeout(() => reveal.forEach((e) => e.classList.add("is-in")), 4500);
}
observe();

// ---------- Header: sembunyi saat scroll turun, muncul saat scroll naik ----------
const header = document.getElementById("mvHeader");
if (header) {
    let last = 0;
    let tick = false;
    addEventListener(
        "scroll",
        () => {
            if (tick) return;
            tick = true;
            requestAnimationFrame(() => {
                const y = Math.max(0, scrollY);
                if (!root.classList.contains("lock")) {
                    header.classList.toggle(
                        "is-hidden",
                        y > last + 4 && y > 160,
                    );
                    if (y < last - 4 || y < 160)
                        header.classList.remove("is-hidden");
                }
                header.classList.toggle("is-stuck", y > 8);
                last = y;
                tick = false;
            });
        },
        { passive: true },
    );
}

// ---------- Sheet filter: <button data-sheet="id"> membuka #id ----------
document.addEventListener("click", (e) => {
    const btn = e.target.closest("[data-sheet]");
    const open = document.querySelector(".mv-sheet.is-open");
    if (btn) {
        const sheet = document.getElementById(btn.dataset.sheet);
        const willOpen = sheet && !sheet.classList.contains("is-open");
        document
            .querySelectorAll(".mv-sheet.is-open")
            .forEach((s) => closeSheet(s));
        if (willOpen) openSheet(sheet, btn);
        return;
    }
    if (
        open &&
        (e.target.closest("[data-sheet-close]") || !open.contains(e.target))
    )
        closeSheet(open);
});
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape")
        document
            .querySelectorAll(".mv-sheet.is-open")
            .forEach((s) => closeSheet(s));
});
function openSheet(sheet, btn) {
    sheet.classList.add("is-open");
    sheet.__btn = btn;
    btn.setAttribute("aria-expanded", "true");
    const bd = document.getElementById("sheetBackdrop");
    if (bd) bd.classList.add("is-open");
    if (innerWidth < 768) lockScroll("sheet", true);
    sheet.querySelector("input")?.focus({ preventScroll: true });
}
function closeSheet(sheet) {
    sheet.classList.remove("is-open");
    sheet.__btn?.setAttribute("aria-expanded", "false");
    document.getElementById("sheetBackdrop")?.classList.remove("is-open");
    lockScroll("sheet", false);
}

// ---------- Form: tombol loading, lihat/sembunyi password, kekuatan password ----------
document.addEventListener("submit", (e) => {
    const btn = e.target.querySelector?.("[data-loading]");
    if (btn && e.target.checkValidity())
        setTimeout(() => btn.classList.add("is-loading"), 0);
});
document.addEventListener("click", (e) => {
    const t = e.target.closest("[data-toggle-pw]");
    if (!t) return;
    const input = document.getElementById(t.dataset.togglePw);
    if (!input) return;
    const show = input.type === "password";
    input.type = show ? "text" : "password";
    t.setAttribute("aria-pressed", String(show));
    t.querySelector("i")?.classList.toggle("bi-eye", !show);
    t.querySelector("i")?.classList.toggle("bi-eye-slash", show);
});
document.addEventListener("input", (e) => {
    const el = e.target;
    if (!(el instanceof HTMLInputElement) || !el.dataset.strength) return;
    const meter = document.getElementById(el.dataset.strength);
    if (!meter) return;
    const v = el.value;
    let s = 0;
    if (v.length >= 8) s++;
    if (/[a-z]/.test(v) && /[A-Z]/.test(v)) s++;
    if (/\d/.test(v)) s++;
    if (/[^A-Za-z0-9]/.test(v) || v.length >= 12) s++;
    meter.dataset.level = v ? String(Math.max(1, s)) : "0";
});

// ---------- Form: Enter pindah ke kolom wajib yang masih kosong ----------
// Pasang `data-enter-next` di <form>. Tekan Enter: kalau masih ada kolom WAJIB yang kosong,
// kursor pindah ke sana (kolom opsional dilewati). Kalau semua sudah terisi, Enter mengirim form seperti biasa.
const NOT_TEXT = [
    "hidden",
    "checkbox",
    "radio",
    "file",
    "button",
    "submit",
    "reset",
    "image",
];
document.addEventListener("keydown", (e) => {
    if (e.key !== "Enter" || e.isComposing) return;
    if (e.shiftKey || e.ctrlKey || e.metaKey || e.altKey) return;
    const el = e.target;
    if (!(el instanceof HTMLInputElement) || NOT_TEXT.includes(el.type)) return;
    const form = el.form;
    if (!form || !form.hasAttribute("data-enter-next")) return;

    const empty = [...form.elements].filter(
        (f) =>
            f instanceof HTMLInputElement &&
            f.required &&
            !f.disabled &&
            !NOT_TEXT.includes(f.type) &&
            f.getClientRects().length > 0 &&
            (f.type === "password" ? f.value === "" : f.value.trim() === ""),
    );
    if (!empty.length) return; // semua terisi: biarkan Enter mengirim form

    e.preventDefault();
    const after = empty.find(
        (f) => el.compareDocumentPosition(f) & Node.DOCUMENT_POSITION_FOLLOWING,
    );
    const target = after || empty[0];
    target.focus();
    if (target === el) el.reportValidity();
});

// ---------- Stok: panah kiri/kanan pindah antar kolom ----------
// Pasang `data-arrow-nav` di pembungkus kolom-kolom angka (mis. stok S, M, L, XL).
document.addEventListener("keydown", (e) => {
    if (e.key !== "ArrowLeft" && e.key !== "ArrowRight") return;
    if (e.isComposing || e.shiftKey || e.ctrlKey || e.metaKey || e.altKey)
        return;
    const el = e.target;
    if (!(el instanceof HTMLInputElement)) return;
    const group = el.closest("[data-arrow-nav]");
    if (!group) return;

    const items = [
        ...group.querySelectorAll("input:not([disabled]):not([type=hidden])"),
    ];
    const next = items[items.indexOf(el) + (e.key === "ArrowRight" ? 1 : -1)];
    if (!next) return;
    e.preventDefault();
    next.focus();
    next.select?.(); // angka lama terblok, jadi langsung bisa diketik ulang
});
