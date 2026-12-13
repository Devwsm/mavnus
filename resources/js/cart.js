// Keranjang (drawer kanan). Fungsi global dipertahankan karena dipakai halaman detail produk:
// openCart, closeCart, fetchCart, renderCart, changeQty, removeCartItem, updateCartBadge.
import { esc, lockScroll, countTo } from "./ui";

const MV = window.MV;
const $ = (id) => document.getElementById(id);
const drawer = $("cartDrawer");

if (drawer && MV) {
    const t = MV.i18n.cart;
    const backdrop = $("cartBackdrop");
    const list = $("cartItems");
    const empty = $("cartEmpty");
    const footer = $("cartFooter");
    const totalEl = $("cartTotal");
    const countEl = $("cartCount");
    const csrf = () =>
        document.querySelector('meta[name="csrf-token"]')?.content || "";
    let busy = false;
    let loaded = false;
    let prevTotal = 0;
    let prevCount = null;
    let opener = null;

    const skeleton = () =>
        [0, 1]
            .map(
                () =>
                    '<div class="flex gap-4 py-4"><div class="mv-skel bg-white/10! w-20 h-20 shrink-0"></div><div class="flex-1 flex flex-col gap-2 pt-1"><div class="mv-skel bg-white/10! h-3 w-3/4"></div><div class="mv-skel bg-white/10! h-3 w-1/3"></div></div></div>',
            )
            .join("");

    function updateCartBadge(count) {
        document.querySelectorAll(".cart-badge").forEach((b) => {
            b.textContent = count > 99 ? "99+" : count;
            b.classList.toggle("is-on", count > 0);
            if (prevCount !== null && count > prevCount) {
                b.classList.remove("bump");
                void b.offsetWidth;
                b.classList.add("bump");
            }
        });
        prevCount = count;
        if (countEl) countEl.textContent = count > 0 ? `(${count})` : "";
    }

    function renderCart(data) {
        loaded = true;
        updateCartBadge(data.count);
        const has = data.items.length > 0;
        empty.hidden = has;
        footer.hidden = !has;
        countTo(totalEl, data.total, {
            from: prevTotal,
            dur: 600,
            type: "idr",
        });
        prevTotal = data.total;

        list.innerHTML = data.items
            .map(
                (
                    item,
                    i,
                ) => `<div class="mv-cart-row" data-id="${Number(item.id)}" style="--i:${i}"><div>
            <div class="flex gap-4 py-4 border-b border-white/10">
              <div class="w-20 h-20 rounded-2xl overflow-hidden bg-[#111] shrink-0 flex items-center justify-center">${
                  item.image
                      ? `<img src="${esc(item.image)}" alt="${esc(item.name)}" width="80" height="80" loading="lazy" class="w-full h-full object-cover">`
                      : '<i class="bi bi-image text-white/20 text-xl" aria-hidden="true"></i>'
              }</div>
              <div class="flex-1 min-w-0 flex flex-col gap-1">
                <div class="flex items-start justify-between gap-2">
                  <span class="font-semibold leading-snug line-clamp-2">${esc(item.name)}</span>
                  <button type="button" data-act="rm" data-id="${Number(item.id)}" aria-label="${esc(t.removeItem.replace(":name", item.name))}" class="mv-iconbtn w-9! h-9! -mr-2 -mt-1 text-base!"><i class="bi bi-trash" aria-hidden="true"></i></button>
                </div>
                ${item.size ? `<span class="text-xs text-white/60">${esc(t.size)}: ${esc(item.size)}</span>` : ""}
                <div class="flex items-center justify-between gap-2 pt-2">
                  <div class="mv-stepper">
                    <button type="button" data-act="dec" data-id="${Number(item.id)}" data-q="${Number(item.quantity)}" aria-label="${esc(t.decreaseItem.replace(":name", item.name))}">-</button>
                    <span class="min-w-6 text-center text-sm font-semibold" aria-live="polite">${Number(item.quantity)}</span>
                    <button type="button" data-act="inc" data-id="${Number(item.id)}" data-q="${Number(item.quantity)}" ${item.quantity >= item.max ? "disabled" : ""} aria-label="${esc(t.increaseItem.replace(":name", item.name))}">+</button>
                  </div>
                  <span class="text-sm font-semibold">${esc(item.subtotal)}</span>
                </div>
              </div>
            </div></div></div>`,
            )
            .join("");
    }

    function fetchCart() {
        return fetch(MV.cart.index, { headers: { Accept: "application/json" } })
            .then((r) => {
                if (!r.ok) throw new Error("HTTP " + r.status);
                return r.json();
            })
            .then(renderCart)
            .catch(() => {
                empty.hidden = true;
                list.innerHTML = `<p class="py-10 text-center text-sm text-white/60">${esc(t.loadFailed)}</p>`;
            });
    }

    function openCart() {
        opener = document.activeElement;
        if (!loaded) {
            empty.hidden = true;
            list.innerHTML = skeleton();
        }
        fetchCart();
        drawer.classList.add("is-open");
        backdrop.classList.add("is-open");
        lockScroll("cart", true);
        $("cartClose").focus({ preventScroll: true });
    }

    function closeCart() {
        drawer.classList.remove("is-open");
        backdrop.classList.remove("is-open");
        lockScroll("cart", false);
        opener?.focus?.({ preventScroll: true });
    }

    function send(method, id, body, failTitle) {
        if (busy) return;
        busy = true;
        list.querySelectorAll("button").forEach((b) => (b.disabled = true));
        fetch(`${MV.cart.base}/${id}`, {
            method,
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                "X-CSRF-TOKEN": csrf(),
            },
            body: body ? JSON.stringify(body) : undefined,
        })
            .then((r) => r.json())
            .then(renderCart)
            .catch(() => {
                fetchCart();
                Swal.fire({
                    icon: "error",
                    title: failTitle,
                    text: t.errorText,
                });
            })
            .finally(() => (busy = false));
    }

    function removeCartItem(id) {
        // baris langsung menciut supaya terasa responsif, datanya menyusul dari server
        list.querySelector(`.mv-cart-row[data-id="${id}"]`)?.classList.add(
            "is-leaving",
        );
        send("DELETE", id, null, t.removeFailed);
    }

    function changeQty(id, quantity) {
        if (quantity < 1) return removeCartItem(id);
        send("PATCH", id, { quantity }, t.updateFailed);
    }

    list.addEventListener("click", (e) => {
        const b = e.target.closest("[data-act]");
        if (!b || b.disabled) return;
        const id = Number(b.dataset.id);
        const q = Number(b.dataset.q);
        if (b.dataset.act === "rm") removeCartItem(id);
        else changeQty(id, b.dataset.act === "inc" ? q + 1 : q - 1);
    });
    document.addEventListener("click", (e) => {
        if (e.target.closest("[data-cart-open]")) openCart();
        else if (e.target.closest("[data-cart-close]") || e.target === backdrop)
            closeCart();
    });
    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && drawer.classList.contains("is-open"))
            closeCart();
    });
    // Tombol Back dari cache browser (bfcache): angka badge bisa basi
    addEventListener("pageshow", (e) => {
        if (e.persisted) fetchCart();
    });

    prevCount = Number(document.querySelector(".cart-badge")?.textContent) || 0;
    Object.assign(window, {
        openCart,
        closeCart,
        fetchCart,
        renderCart,
        changeQty,
        removeCartItem,
        updateCartBadge,
    });
}
