// Menu mobile + pencarian. Teks & URL dari window.MV (dirender di layout).
import { esc, lockScroll } from "./ui";

const MV = window.MV;
const $ = (id) => document.getElementById(id);

// ================= Menu mobile =================
const menu = $("mobileMenu");
const menuBd = $("menuBackdrop");
function setMenu(open) {
    if (!menu) return;
    menu.classList.toggle("is-open", open);
    menuBd.classList.toggle("is-open", open);
    $("menuBtn")?.setAttribute("aria-expanded", String(open));
    lockScroll("menu", open);
    if (open) $("menuClose")?.focus({ preventScroll: true });
    else if (document.activeElement && menu.contains(document.activeElement))
        $("menuBtn")?.focus({ preventScroll: true });
}
document.addEventListener("click", (e) => {
    if (e.target.closest("[data-menu-open]")) setMenu(true);
    else if (e.target.closest("[data-menu-close]") || e.target === menuBd)
        setMenu(false);
    else if (
        menu?.classList.contains("is-open") &&
        e.target.closest("#mobileMenu a")
    )
        setMenu(false);
});

// ================= Pencarian =================
const panel = $("searchPanel");
if (panel && MV) {
    const input = $("searchInput");
    const bd = $("searchBackdrop");
    const idle = $("searchIdle");
    const recentBox = $("searchRecent");
    const results = $("searchResults");
    const clearBtn = $("searchClear");
    const cache = new Map();
    let timer = null;
    let abort = null;
    let trigger = null;

    const loadRecent = () => {
        try {
            return JSON.parse(localStorage.getItem("mv_recent") || "[]");
        } catch (_) {
            return [];
        }
    };
    const saveRecent = (q) => {
        try {
            const list = [q, ...loadRecent().filter((x) => x !== q)].slice(
                0,
                5,
            );
            localStorage.setItem("mv_recent", JSON.stringify(list));
        } catch (_) {
            /* storage penuh/diblokir: abaikan */
        }
    };

    // Hapus satu kata dari riwayat, atau seluruhnya
    const writeRecent = (list) => {
        try {
            if (list.length) localStorage.setItem("mv_recent", JSON.stringify(list));
            else localStorage.removeItem("mv_recent");
        } catch (_) {
            /* storage diblokir: abaikan */
        }
    };

    function showIdle() {
        results.hidden = true;
        results.innerHTML = "";
        idle.hidden = false;
        const recent = loadRecent();
        recentBox.hidden = recent.length === 0;
        const removeLabel = recentBox.dataset.removeLabel || "Remove :q";
        recentBox.querySelector("[data-list]").innerHTML = recent
            .map(
                (q) =>
                    `<span class="mv-chip mv-chip--recent"><button type="button" class="mv-chip__main" data-recent="${esc(q)}"><i class="bi bi-clock-history text-sm" aria-hidden="true"></i>${esc(q)}</button><button type="button" class="mv-chip__del" data-recent-del="${esc(q)}" aria-label="${esc(removeLabel.replace(":q", q))}"><i class="bi bi-x-lg" aria-hidden="true"></i></button></span>`,
            )
            .join("");
    }

    function setOpen(open, from) {
        panel.classList.toggle("is-open", open);
        bd.classList.toggle("is-open", open);
        document
            .querySelectorAll("[data-search-open]")
            .forEach((b) => b.setAttribute("aria-expanded", String(open)));
        lockScroll("search", open);
        if (open) {
            trigger = from || document.activeElement;
            input.focus({ preventScroll: true });
            if (!input.value.trim()) showIdle();
        } else {
            clearTimeout(timer);
            abort?.abort();
            trigger?.focus?.({ preventScroll: true });
        }
    }

    const highlight = (name, q) => {
        const i = name.toLowerCase().indexOf(q.toLowerCase());
        if (i < 0) return esc(name);
        return (
            esc(name.slice(0, i)) +
            '<mark class="bg-transparent font-extrabold">' +
            esc(name.slice(i, i + q.length)) +
            "</mark>" +
            esc(name.slice(i + q.length))
        );
    };

    function render(list, q) {
        idle.hidden = true;
        results.hidden = false;
        if (!list.length) {
            results.innerHTML = `<p class="py-8 text-center text-sm text-muted">${esc(MV.i18n.nav.searchEmpty)}</p>`;
            return;
        }
        results.innerHTML = list
            .map(
                (
                    it,
                    i,
                ) => `<a href="${esc(it.url)}" class="mv-result" style="--i:${i}" data-q="${esc(q)}">
                <span class="w-14 h-14 rounded-xl overflow-hidden bg-black shrink-0 flex items-center justify-center">${
                    it.image
                        ? `<img src="${esc(it.image)}" alt="" width="56" height="56" loading="lazy" class="w-full h-full object-cover">`
                        : '<i class="bi bi-image text-white/30" aria-hidden="true"></i>'
                }</span>
                <span class="flex flex-col min-w-0"><span class="text-sm font-semibold truncate">${highlight(it.name, q)}</span>
                <span class="text-xs text-muted">${esc(it.category)} - ${esc(it.price)}</span></span></a>`,
            )
            .join("");
    }

    function skeleton() {
        idle.hidden = true;
        results.hidden = false;
        results.innerHTML = [0, 1, 2]
            .map(
                () =>
                    '<div class="flex items-center gap-3 p-2"><div class="mv-skel w-14 h-14 shrink-0"></div><div class="flex-1 flex flex-col gap-2"><div class="mv-skel h-3 w-2/3"></div><div class="mv-skel h-3 w-1/3"></div></div></div>',
            )
            .join("");
    }

    function run(q) {
        if (cache.has(q)) return render(cache.get(q), q);
        skeleton();
        abort?.abort();
        abort = new AbortController();
        fetch(`${MV.search}?q=${encodeURIComponent(q)}`, {
            headers: { Accept: "application/json" },
            signal: abort.signal,
        })
            .then((r) => {
                if (!r.ok) throw new Error("HTTP " + r.status);
                return r.json();
            })
            .then((d) => {
                cache.set(q, d.results || []);
                render(d.results || [], q);
            })
            .catch((err) => {
                if (err.name === "AbortError") return;
                results.innerHTML = `<p class="py-8 text-center text-sm text-muted">${esc(MV.i18n.nav.searchError)}</p>`;
            });
    }

    input.addEventListener("input", () => {
        const q = input.value.trim();
        clearBtn.hidden = !input.value;
        clearTimeout(timer);
        if (q.length < 2) {
            abort?.abort();
            showIdle();
            return;
        }
        timer = setTimeout(() => run(q), 220);
    });

    clearBtn.addEventListener("click", () => {
        input.value = "";
        clearBtn.hidden = true;
        showIdle();
        input.focus();
    });

    input.addEventListener("keydown", (e) => {
        const items = [...results.querySelectorAll("a.mv-result")];
        const cur = items.findIndex((a) => a.classList.contains("is-active"));
        if (e.key === "ArrowDown" || e.key === "ArrowUp") {
            if (!items.length) return;
            e.preventDefault();
            const next =
                e.key === "ArrowDown"
                    ? (cur + 1) % items.length
                    : (cur - 1 + items.length) % items.length;
            items.forEach((a) => a.classList.remove("is-active"));
            items[next].classList.add("is-active");
            items[next].scrollIntoView({ block: "nearest" });
        } else if (e.key === "Enter") {
            const target = items[cur] || items[0];
            if (target) {
                e.preventDefault();
                saveRecent(input.value.trim());
                location.href = target.href;
            }
        }
    });

    document.addEventListener("click", (e) => {
        const open = e.target.closest("[data-search-open]");
        if (open) return setOpen(true, open);
        if (e.target.closest("[data-search-close]") || e.target === bd)
            return setOpen(false);
        const del = e.target.closest("[data-recent-del]");
        if (del) {
            writeRecent(loadRecent().filter((x) => x !== del.dataset.recentDel));
            showIdle();
            return;
        }
        if (e.target.closest("[data-recent-clear]")) {
            writeRecent([]);
            showIdle();
            return;
        }
        const rec = e.target.closest("[data-recent]");
        if (rec) {
            input.value = rec.dataset.recent;
            clearBtn.hidden = false;
            run(rec.dataset.recent);
            return;
        }
        const hit = e.target.closest("a.mv-result");
        if (hit) saveRecent(hit.dataset.q);
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && panel.classList.contains("is-open"))
            setOpen(false);
        if (
            e.key === "/" &&
            !e.metaKey &&
            !e.ctrlKey &&
            !e.altKey &&
            !panel.classList.contains("is-open")
        ) {
            const t = e.target;
            if (t.closest?.("input,textarea,select,[contenteditable]")) return;
            e.preventDefault();
            setOpen(true);
        }
    });
}

document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && menu?.classList.contains("is-open"))
        setMenu(false);
});
