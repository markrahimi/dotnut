/* =============================================================
   DOT NUT — theme behaviour (vanilla JS, no jQuery needed).
   Menu · reveal · sliders · filters · AJAX cart drawer ·
   favourites · product page · forms · contact · account.
   Settings come from window.DN (printed by WordPress).
   ============================================================= */
(function () {
  "use strict";

  var DN = window.DN || { ajax: "", nonce: "", i18n: {} };
  var T = DN.i18n || {};
  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var body = document.body;
  var $ = function (id) { return document.getElementById(id); };
  var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
  var clampQty = function (v, max) { v = parseInt(v, 10); return isNaN(v) ? 1 : Math.min(max || 99, Math.max(1, v)); };
  var ARROW = '<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"/></svg>';
  var esc = function (s) {
    return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
    });
  };
  var store = {
    get: function (k, d) { try { var v = JSON.parse(localStorage.getItem(k)); return v == null ? d : v; } catch (e) { return d; } },
    set: function (k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} }
  };

  function post(action, data) {
    var fd = data instanceof FormData ? data : new FormData();
    if (!(data instanceof FormData) && data) Object.keys(data).forEach(function (k) { fd.append(k, data[k]); });
    fd.append("action", action);
    fd.append("nonce", DN.nonce);
    return fetch(DN.ajax, { method: "POST", body: fd, credentials: "same-origin" })
      .then(function (r) { return r.json().catch(function () { return { success: false }; }); });
  }

  /* ---------- toast ---------- */
  var toastEl = $("toast"), toastTimer;
  function toast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add("is-on");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { toastEl.classList.remove("is-on"); }, 2400);
  }

  /* ---------- header shadow ---------- */
  var header = $("pageHeader");
  if (header) {
    var onScroll = function () { header.classList.toggle("is-scrolled", window.scrollY > 8); };
    window.addEventListener("scroll", onScroll, { passive: true });
    onScroll();
  }

  /* ---------- full-screen menu ---------- */
  var menu = $("siteMenu"), toggle = $("menuToggle"), lastFocus = null;
  function openMenu() {
    lastFocus = document.activeElement;
    menu.hidden = false;
    void menu.offsetWidth;
    menu.classList.add("is-open");
    body.classList.add("menu-open");
    toggle.setAttribute("aria-expanded", "true");
    setTimeout(function () { var f = menu.querySelector(".menu-nav a"); if (f) f.focus({ preventScroll: true }); }, 250);
  }
  function closeMenu() {
    if (!menu || !menu.classList.contains("is-open")) return;
    menu.classList.remove("is-open");
    body.classList.remove("menu-open");
    toggle.setAttribute("aria-expanded", "false");
    setTimeout(function () { if (!menu.classList.contains("is-open")) menu.hidden = true; }, 700);
    if (lastFocus) lastFocus.focus({ preventScroll: true });
  }
  if (menu && toggle) {
    toggle.addEventListener("click", openMenu);
    $$("[data-menu-close]", menu).forEach(function (el) { el.addEventListener("click", closeMenu); });
    $$("a.is-soon", menu).forEach(function (el) { el.addEventListener("click", function (e) { e.preventDefault(); }); });
  }
  $$(".ph-nav a.is-soon, .footer-links .is-soon").forEach(function (el) { el.addEventListener("click", function (e) { e.preventDefault(); }); });

  /* ---------- per-section behaviours (also re-run by the Elementor editor) ---------- */
  var io = ("IntersectionObserver" in window) && !reduceMotion ? new IntersectionObserver(function (entries) {
    entries.forEach(function (en) {
      if (en.isIntersecting) { en.target.classList.add("is-in"); io.unobserve(en.target); }
    });
  }, { threshold: 0.12 }) : null;

  function init(root) {
    root = root || document;
    var editor = body.classList.contains("elementor-editor-active");

    /* reveal + staggered groups */
    $$("[data-stagger], [data-grid]", root).forEach(function (group) {
      Array.prototype.forEach.call(group.children, function (el, i) { el.style.setProperty("--i", i); });
    });
    $$(".reveal, [data-stagger], [data-grid], .pcta", root).forEach(function (el) {
      if (io && !editor) io.observe(el); else el.classList.add("is-in");
    });

    /* ribbons: double the track so the -50% loop is seamless */
    $$(".ribbon-track", root).forEach(function (t) {
      if (t.dataset.doubled) return;
      t.dataset.doubled = "1";
      t.innerHTML += t.innerHTML;
    });

    /* page hero entrance */
    $$(".phero", root).forEach(function (hero) {
      requestAnimationFrame(function () { hero.classList.add("is-in"); });
      setTimeout(function () { hero.classList.add("is-settled"); }, reduceMotion || editor ? 0 : 2000);
    });

    /* banner slider */
    $$("[data-slider]", root).forEach(function (sl) {
      if (sl.dataset.ready) return;
      sl.dataset.ready = "1";
      var track = sl.querySelector(".hs-track");
      var slides = $$(".slide", track);
      if (slides.length < 2) return;
      var ctr = sl.querySelector(".hs-controls"), dots = sl.querySelector(".hs-dots");
      var idx = 0, timer, every = +sl.getAttribute("data-interval") || 6500;
      ctr.hidden = false;
      slides.forEach(function (_, i) {
        var b = document.createElement("button");
        b.type = "button"; b.setAttribute("aria-label", "Go to slide " + (i + 1));
        b.addEventListener("click", function () { go(i); restart(); });
        dots.appendChild(b);
      });
      function go(i) {
        idx = (i + slides.length) % slides.length;
        track.style.transform = "translateX(" + (-100 * idx) + "%)";
        $$("button", dots).forEach(function (d, k) { d.setAttribute("aria-current", String(k === idx)); });
        slides.forEach(function (s, k) { s.setAttribute("aria-hidden", String(k !== idx)); s.tabIndex = k === idx ? 0 : -1; });
      }
      function restart() { clearInterval(timer); if (!reduceMotion && !editor) timer = setInterval(function () { go(idx + 1); }, every); }
      $$(".hs-arrow", ctr).forEach(function (b) { b.addEventListener("click", function () { go(idx + +b.getAttribute("data-dir")); restart(); }); });
      sl.addEventListener("mouseenter", function () { clearInterval(timer); });
      sl.addEventListener("mouseleave", restart);
      var x0 = null;
      sl.addEventListener("touchstart", function (e) { x0 = e.touches[0].clientX; }, { passive: true });
      sl.addEventListener("touchend", function (e) {
        if (x0 === null) return;
        var dx = e.changedTouches[0].clientX - x0; x0 = null;
        if (Math.abs(dx) > 40) { go(idx + (dx < 0 ? 1 : -1)); restart(); }
      });
      go(0); restart();
    });

    /* about: the pistachio travels Kerman → Canberra */
    $$(".ab-map", root).forEach(function (map) {
      var route = map.querySelector("#abRoute"), traveller = map.querySelector(".ab-traveller");
      if (!route || !traveller || map.dataset.ready) return;
      map.dataset.ready = "1";
      var len = route.getTotalLength();
      var place = function (t) {
        var p = route.getPointAtLength(len * t);
        traveller.style.left = (p.x / 560 * 100) + "%";
        traveller.style.top = (p.y / 420 * 100) + "%";
      };
      if (reduceMotion) { place(0.5); return; }
      var t0 = null, DUR = 5200, HOLD = 900;
      var ease = function (x) { return x < .5 ? 2 * x * x : 1 - Math.pow(-2 * x + 2, 2) / 2; };
      var tick = function (ts) {
        if (!document.body.contains(map)) return;
        if (t0 === null) t0 = ts;
        var e = (ts - t0) % (DUR + HOLD);
        place(ease(Math.min(1, e / DUR)));
        traveller.style.opacity = e > DUR ? String(1 - (e - DUR) / HOLD) : String(Math.min(1, e / 300));
        requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    });

    /* filter tabs + sort (one per shop section) */
    $$("[data-filter]", root).forEach(function (filter) {
      var section = filter.closest("section") || document;
      var grid = section.querySelector("[data-grid]");
      if (!grid || filter.dataset.ready) return;
      filter.dataset.ready = "1";
      var tabs = $$("button", filter);
      var count = section.querySelector("[data-count]");
      var sortSel = section.querySelector("[data-sort]");
      var moveIndicator = function () {
        var a = tabs.filter(function (t) { return t.getAttribute("aria-selected") === "true"; })[0];
        if (!a) return;
        filter.style.setProperty("--x", a.offsetLeft + "px");
        filter.style.setProperty("--w", a.offsetWidth + "px");
        var ind = filter.querySelector(".filter-indicator"); if (ind) ind.style.top = a.offsetTop + "px";
      };
      var apply = function (value) {
        var shown = 0;
        $$(":scope > li", grid).forEach(function (li) {
          var cat = li.getAttribute("data-cat");
          var on = value === "all" || cat === value || cat === "always";
          li.classList.toggle("is-hidden", !on);
          if (on && cat !== "always") shown++;
        });
        if (count) count.textContent = "Showing " + shown + " product" + (shown === 1 ? "" : "s");
        var i = 0;
        $$(":scope > li:not(.is-hidden)", grid).forEach(function (li) { li.style.setProperty("--i", i++); });
        grid.classList.remove("is-in"); void grid.offsetWidth; grid.classList.add("is-in");
      };
      tabs.forEach(function (t, idx) {
        t.addEventListener("click", function () {
          tabs.forEach(function (o) { var on = o === t; o.setAttribute("aria-selected", String(on)); o.tabIndex = on ? 0 : -1; });
          moveIndicator(); apply(t.getAttribute("data-filter-value"));
        });
        t.addEventListener("keydown", function (e) {
          if (e.key !== "ArrowRight" && e.key !== "ArrowLeft") return;
          e.preventDefault();
          var n = tabs[(idx + (e.key === "ArrowRight" ? 1 : tabs.length - 1)) % tabs.length];
          n.click(); n.focus();
        });
      });
      if (sortSel) sortSel.addEventListener("change", function () {
        var key = sortSel.value;
        $$(":scope > li", grid).sort(function (a, b) {
          if (a.getAttribute("data-cat") === "always") return 1;
          if (b.getAttribute("data-cat") === "always") return -1;
          if (key === "featured") return a.getAttribute("data-order") - b.getAttribute("data-order");
          var x = (a.getAttribute("data-name") || "").toLowerCase(), y = (b.getAttribute("data-name") || "").toLowerCase();
          return key === "az" ? x.localeCompare(y) : y.localeCompare(x);
        }).forEach(function (li) { grid.appendChild(li); });
        var cur = tabs.filter(function (t) { return t.getAttribute("aria-selected") === "true"; })[0];
        apply(cur ? cur.getAttribute("data-filter-value") : "all");
      });
      moveIndicator();
      window.addEventListener("resize", moveIndicator);
      if (document.fonts && document.fonts.ready) document.fonts.ready.then(moveIndicator);
    });

    /* product tabs (description / details / reviews) */
    $$("[data-tabs]", root).forEach(initTabs);

    /* favourites state */
    paintWishes(root);

    /* home: the docking logo follows the hero widget (Elementor editor re-renders it) */
    if (window.DNHomeRefresh && root !== document) window.DNHomeRefresh();
  }
  window.DNInit = init;

  /* ---------- quantity steppers ---------- */
  document.addEventListener("click", function (e) {
    var b = e.target.closest("[data-step]");
    if (!b) return;
    var input = b.parentNode.querySelector("input");
    var min = input.min !== "" ? +input.min : 1;
    var v = (parseInt(input.value, 10) || 0) + +b.getAttribute("data-step");
    input.value = Math.min(+input.max || 99, Math.max(min, v));
    input.dispatchEvent(new Event("change", { bubbles: true }));
  });

  /* ---------- favourites (device + account) ---------- */
  var WKEY = "dn-wish";
  var wishes = store.get(WKEY, []).map(String);
  function paintWishes(root) {
    $$("[data-wish]", root || document).forEach(function (w) {
      w.setAttribute("aria-pressed", String(wishes.indexOf(w.getAttribute("data-wish")) > -1));
    });
  }
  function syncWishes(merge) {
    if (!DN.loggedIn) return;
    post("dn_wish", { ids: wishes.join(","), merge: merge ? 1 : "" }).then(function (r) {
      if (r && r.success && merge) { wishes = r.data.ids.map(String); store.set(WKEY, wishes); paintWishes(); }
    });
  }
  document.addEventListener("click", function (e) {
    var w = e.target.closest("[data-wish]");
    if (!w) return;
    e.preventDefault();
    var id = w.getAttribute("data-wish"), on = wishes.indexOf(id) === -1;
    wishes = on ? wishes.concat(id) : wishes.filter(function (x) { return x !== id; });
    store.set(WKEY, wishes);
    paintWishes();
    toast(on ? T.saved : T.unsaved);
    syncWishes(false);
    var wc = document.querySelector("[data-wish-count]"); if (wc) wc.textContent = wishes.length;
    if (!on) { var card = w.closest("[data-wish-grid] .pcard"); if (card) card.remove(); }
  });
  if (DN.loggedIn && !sessionStorage.getItem("dn-wish-synced")) { sessionStorage.setItem("dn-wish-synced", "1"); syncWishes(true); }

  /* ---------- cart drawer (WooCommerce via AJAX) ---------- */
  var drawer = $("cartDrawer"), scrim = $("cartScrim"), cartBtn = $("cartToggle");
  var list = $("cartList"), empty = $("cartEmpty"), foot = $("cartFoot");
  var cartLoaded = false;

  function paintCount(n) {
    if ($("cartCount")) $("cartCount").textContent = n;
    if (cartBtn) cartBtn.setAttribute("aria-label", "Your order, " + n + " item" + (n === 1 ? "" : "s"));
  }
  function renderCart(c) {
    cartLoaded = true;
    paintCount(c.count);
    if (!list) return;
    list.innerHTML = c.items.map(function (it) {
      return '<li class="cd-item" data-key="' + esc(it.key) + '">' + (it.img ? '<img src="' + esc(it.img) + '" alt="" width="64" height="64">' : "<span></span>") +
        '<div><p class="cd-name"><a href="' + esc(it.url) + '">' + esc(it.title) + "</a></p>" +
        (it.variant ? '<p class="cd-variant">' + esc(it.variant) + "</p>" : "") +
        '<div class="qty"><button type="button" data-cart-step="-1" aria-label="Less">–</button>' +
        '<input type="number" value="' + it.qty + '" min="1" max="999" data-cart-qty aria-label="Quantity">' +
        '<button type="button" data-cart-step="1" aria-label="More">+</button></div></div>' +
        '<button class="cd-remove" type="button" data-cart-remove>Remove</button></li>';
    }).join("");
    empty.hidden = c.items.length > 0;
    foot.hidden = c.items.length === 0;
    if ($("cartTotal")) $("cartTotal").textContent = c.count;
  }
  function loadCart() { return post("dn_cart").then(function (r) { if (r.success) renderCart(r.data); return r; }); }
  function openDrawer() {
    if (!drawer) { if (DN.cartUrl) location.href = DN.cartUrl; return; }
    if (!cartLoaded) loadCart();
    drawer.hidden = false; scrim.hidden = false;
    void drawer.offsetWidth;
    drawer.classList.add("is-open"); scrim.classList.add("is-open");
    body.classList.add("drawer-open");
    if (cartBtn) cartBtn.setAttribute("aria-expanded", "true");
    $("cartClose").focus({ preventScroll: true });
  }
  function closeDrawer() {
    if (!drawer || !drawer.classList.contains("is-open")) return;
    drawer.classList.remove("is-open"); scrim.classList.remove("is-open");
    body.classList.remove("drawer-open");
    if (cartBtn) { cartBtn.setAttribute("aria-expanded", "false"); cartBtn.focus({ preventScroll: true }); }
    setTimeout(function () { if (!drawer.classList.contains("is-open")) { drawer.hidden = true; scrim.hidden = true; } }, 500);
  }
  if (cartBtn) cartBtn.addEventListener("click", openDrawer);
  if (scrim) scrim.addEventListener("click", closeDrawer);
  if ($("cartClose")) $("cartClose").addEventListener("click", closeDrawer);
  if (document.cookie.indexOf("woocommerce_items_in_cart=") > -1 && list) loadCart();

  function addToCart(id, qty, roast, title, btn) {
    if (btn) btn.classList.add("is-busy");
    var data = { id: id, qty: qty };
    if (roast) data.dn_roast = roast;
    return post("dn_cart_add", data).then(function (r) {
      if (btn) btn.classList.remove("is-busy");
      if (!r.success) { toast((r.data && r.data.message) || T.error); return r; }
      renderCart(r.data);
      if (cartBtn) { cartBtn.classList.remove("is-bumped"); void cartBtn.offsetWidth; cartBtn.classList.add("is-bumped"); }
      toast((T.added || "Added") + (title ? " — " + title + (roast ? " (" + roast + ")" : "") : ""));
      document.dispatchEvent(new CustomEvent("dn:cart", { detail: r.data }));
      return r;
    });
  }
  window.DotNut = { toast: toast, openCart: openDrawer, add: addToCart, store: store };

  document.addEventListener("click", function (e) {
    var add = e.target.closest("[data-add]");
    if (add) {
      e.preventDefault();
      var card = add.closest(".shop-card, .bulk-card, .cmp-card, .pcard");
      var qtyInput = card ? card.querySelector(".qty input") : null;
      var r = card ? card.querySelector(".roast input:checked") : null;
      addToCart(add.getAttribute("data-add"), qtyInput ? clampQty(qtyInput.value) : 1, r ? r.value : "", add.getAttribute("data-title"), add)
        .then(function () { if (qtyInput) qtyInput.value = 1; });
      return;
    }
    var item = e.target.closest(".cd-item");
    if (!item) return;
    var key = item.getAttribute("data-key");
    if (e.target.closest("[data-cart-remove]")) {
      item.style.opacity = ".4";
      post("dn_cart_remove", { key: key }).then(function (r) { if (r.success) renderCart(r.data); });
      return;
    }
    var step = e.target.closest("[data-cart-step]");
    if (step) {
      var inp = item.querySelector("[data-cart-qty]");
      var q = Math.max(0, (+inp.value || 1) + +step.getAttribute("data-cart-step"));
      post(q ? "dn_cart_qty" : "dn_cart_remove", { key: key, qty: q }).then(function (r) { if (r.success) renderCart(r.data); });
    }
  });
  document.addEventListener("change", function (e) {
    var q = e.target.closest("[data-cart-qty]");
    if (!q) return;
    var key = q.closest(".cd-item").getAttribute("data-key");
    post("dn_cart_qty", { key: key, qty: clampQty(q.value, 999) }).then(function (r) { if (r.success) renderCart(r.data); });
  });

  /* ---------- keyboard: Esc closes menu/drawer, Tab stays in the menu ---------- */
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") { closeDrawer(); closeMenu(); return; }
    if (e.key === "Tab" && menu && menu.classList.contains("is-open")) {
      var items = menu.querySelectorAll("a[href], button");
      var first = items[0], last = items[items.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  /* ---------- tabs ---------- */
  function initTabs(box) {
    if (box.dataset.ready) return;
    box.dataset.ready = "1";
    var tabs = $$('[role="tab"]', box), ink = box.querySelector(".pd-tab-ink");
    var moveInk = function () {
      var a = tabs.filter(function (t) { return t.getAttribute("aria-selected") === "true"; })[0];
      if (a && ink) { ink.style.width = a.offsetWidth + "px"; ink.style.transform = "translateX(" + a.offsetLeft + "px)"; }
    };
    var open = function (t) {
      tabs.forEach(function (o) { var on = o === t; o.setAttribute("aria-selected", String(on)); o.tabIndex = on ? 0 : -1; $(o.getAttribute("aria-controls")).hidden = !on; });
      moveInk();
    };
    tabs.forEach(function (t, i) {
      t.addEventListener("click", function () { open(t); });
      t.addEventListener("keydown", function (e) {
        if (e.key !== "ArrowRight" && e.key !== "ArrowLeft") return;
        e.preventDefault();
        var n = tabs[(i + (e.key === "ArrowRight" ? 1 : tabs.length - 1)) % tabs.length]; open(n); n.focus();
      });
    });
    $$('[data-open-tab]').forEach(function (a) {
      a.addEventListener("click", function () { var t = $(a.getAttribute("data-open-tab")); if (t) open(t); });
    });
    if (location.hash === "#reviews" || /comment-/.test(location.hash)) { var rt = $("tReviews"); if (rt) open(rt); }
    moveInk();
    window.addEventListener("resize", moveInk);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(moveInk);
  }

  /* ---------- single product ---------- */
  var pdForm = $("pdForm");
  if (pdForm) (function () {
    var stage = $("pdStage"), slides = $$(".pd-slide", stage), thumbs = $$("[data-thumb]"), cur = 0;
    var show = function (i) {
      if (!slides.length) return;
      cur = (i + slides.length) % slides.length;
      slides.forEach(function (s, k) { s.classList.toggle("is-active", k === cur); });
      thumbs.forEach(function (t, k) { t.setAttribute("aria-selected", String(k === cur)); });
    };
    thumbs.forEach(function (t) { t.addEventListener("click", function () { show(+t.getAttribute("data-thumb")); }); });
    $$("[data-gal]").forEach(function (b) { b.addEventListener("click", function () { show(cur + +b.getAttribute("data-gal")); }); });
    var x0 = null;
    stage.addEventListener("touchstart", function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    stage.addEventListener("touchend", function (e) { if (x0 === null) return; var dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 40) show(cur + (dx < 0 ? 1 : -1)); x0 = null; });
    if (window.matchMedia("(hover: hover)").matches) {
      stage.addEventListener("mousemove", function (e) {
        if (e.target.closest("button")) { stage.classList.remove("is-zoom"); return; }
        var r = stage.getBoundingClientRect();
        stage.style.setProperty("--zx", ((e.clientX - r.left) / r.width * 100) + "%");
        stage.style.setProperty("--zy", ((e.clientY - r.top) / r.height * 100) + "%");
        stage.classList.add("is-zoom");
      });
      stage.addEventListener("mouseleave", function () { stage.classList.remove("is-zoom"); });
    }

    var roast = function () { var r = pdForm.querySelector('input[name="dn_roast"]:checked'); return r ? r.value : ""; };
    var stickyVar = $("pdStickyVar");
    var syncSticky = function () { if (stickyVar) stickyVar.textContent = [stickyVar.getAttribute("data-base"), roast()].filter(Boolean).join(" · "); };
    $$('input[name="dn_roast"]', pdForm).forEach(function (r) {
      r.addEventListener("change", function () { if ($("pdRoastVal")) $("pdRoastVal").textContent = r.value; syncSticky(); });
    });
    syncSticky();

    var id = pdForm.getAttribute("data-product"), title = (document.querySelector(".product_title") || {}).textContent;
    function flyToCart() {
      var img = document.querySelector(".pd-slide.is-active img");
      if (reduceMotion || !cartBtn || !img) return;
      var a = img.getBoundingClientRect(), b = cartBtn.getBoundingClientRect();
      var f = img.cloneNode(); f.className = "pd-fly"; f.removeAttribute("loading"); f.removeAttribute("srcset");
      f.style.cssText = "left:" + a.left + "px;top:" + a.top + "px;width:" + a.width + "px;height:" + a.height + "px";
      document.body.appendChild(f);
      requestAnimationFrame(function () {
        f.style.transform = "translate(" + (b.left + b.width / 2 - a.left - a.width / 2) + "px," + (b.top + b.height / 2 - a.top - a.height / 2) + "px) scale(.06)";
        f.style.opacity = ".4";
      });
      setTimeout(function () { if (f.parentNode) f.parentNode.removeChild(f); }, 900);
    }
    var addNow = function (q) {
      var btn = $("pdAdd");
      addToCart(id, q, roast(), title, btn).then(function (r) {
        if (!r.success) return;
        btn.classList.remove("is-added"); void btn.offsetWidth; btn.classList.add("is-added");
        flyToCart();
      });
    };
    pdForm.addEventListener("submit", function (e) {
      if (!$("pdAdd")) return;
      e.preventDefault();
      addNow(clampQty($("pdQty").value));
      $("pdQty").value = 1;
    });
    if ($("pdStickyAdd")) $("pdStickyAdd").addEventListener("click", function () { addNow(1); });

    var sticky = $("pdSticky"), buy = $("pdAdd");
    if (sticky && buy && "IntersectionObserver" in window) {
      new IntersectionObserver(function (en) {
        var past = !en[0].isIntersecting && en[0].boundingClientRect.top < 0;
        sticky.classList.toggle("is-on", past); sticky.setAttribute("aria-hidden", String(!past));
        $("pdStickyAdd").tabIndex = past ? 0 : -1;
      }).observe(buy);
    }
  })();

  /* ---------- cart page: quantity changes update the cart ---------- */
  var cartForm = document.querySelector(".woocommerce-cart-form");
  if (cartForm) {
    var upd = cartForm.querySelector('[name="update_cart"]'), t;
    cartForm.addEventListener("change", function (e) {
      if (!e.target.matches("[data-autosubmit]")) return;
      clearTimeout(t);
      t = setTimeout(function () { upd.disabled = false; upd.click(); }, 500);
    });
  }

  /* ---------- order received: confetti of little nuts ---------- */
  var burst = $("orBurst");
  if (burst && !reduceMotion) {
    var colors = ["#74931e", "#584189", "#d6ec8f", "#c9a45a", "#e6dcf2"];
    for (var i = 0; i < 46; i++) {
      var s = document.createElement("i");
      s.style.cssText = "--x:" + (Math.random() * 100) + "%;--d:" + (Math.random() * 1.2).toFixed(2) + "s;--r:" + (Math.random() * 720 - 360) + "deg;--c:" + colors[i % colors.length] + ";--s:" + (6 + Math.random() * 8) + "px";
      burst.appendChild(s);
    }
  }

  /* ---------- account: login / register tabs, password tools ---------- */
  var tabL = $("tabLogin"), tabR = $("tabRegister");
  if (tabL && tabR) {
    var ink = document.querySelector(".auth-tab-ink");
    var mode = function (m) {
      $("loginForm").hidden = m !== "login"; $("registerForm").hidden = m !== "register";
      tabL.setAttribute("aria-selected", String(m === "login")); tabR.setAttribute("aria-selected", String(m === "register"));
      tabL.tabIndex = m === "login" ? 0 : -1; tabR.tabIndex = m === "register" ? 0 : -1;
      var a = m === "register" ? tabR : tabL;
      if (ink) { ink.style.width = a.offsetWidth + "px"; ink.style.transform = "translateX(" + a.offsetLeft + "px)"; }
    };
    tabL.addEventListener("click", function () { history.replaceState(null, "", "#login"); mode("login"); });
    tabR.addEventListener("click", function () { history.replaceState(null, "", "#register"); mode("register"); });
    mode(location.hash === "#register" || tabR.getAttribute("aria-selected") === "true" ? "register" : "login");
  }
  document.addEventListener("click", function (e) {
    var eye = e.target.closest(".pw-eye");
    if (!eye) return;
    var inp = eye.parentNode.querySelector("input");
    inp.type = inp.type === "password" ? "text" : "password";
    eye.classList.toggle("is-on", inp.type === "text");
  });
  var rp = $("reg_password");
  if (rp) rp.addEventListener("input", function () {
    var v = rp.value, sc = 0, box = rp.closest(".field");
    if (v.length >= 8) sc++; if (/[A-Z]/.test(v) && /[a-z]/.test(v)) sc++; if (/\d/.test(v)) sc++; if (/[^A-Za-z0-9]/.test(v)) sc++;
    box.querySelector(".pw-meter").setAttribute("data-score", v ? sc : 0);
    box.querySelector(".pw-hint").textContent = !v ? "Use 8+ characters with a mix of letters, numbers & symbols." : ["Too weak", "Weak", "Okay", "Good", "Strong — nice!"][sc];
  });

  /* ---------- forms: contact + wholesale enquiry (AJAX) ---------- */
  function validate(form) {
    var ok = true;
    $$("[required]", form).forEach(function (f) {
      var bad = !f.value.trim() || (f.type === "email" && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(f.value));
      var wrap = f.closest(".field"); if (wrap) wrap.classList.toggle("has-error", bad);
      if (bad && ok) { f.focus(); ok = false; }
    });
    return ok;
  }
  $$(".dn-form").forEach(function (form) {
    var note = form.querySelector(".enq-note");
    var setNote = function (txt, cls) { if (note) { note.textContent = txt; note.className = "enq-note " + (cls || ""); } };
    form.addEventListener("input", function (e) { var f = e.target.closest(".field"); if (f) f.classList.remove("has-error"); });
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      if (!validate(form)) { setNote(T.required, "is-err"); return; }
      var btn = form.querySelector('[type="submit"]');
      btn.disabled = true; btn.classList.add("is-busy");
      var fd = new FormData(form);
      fd.append("form", form.getAttribute("data-form"));
      post("dn_form", fd).then(function (r) {
        btn.disabled = false; btn.classList.remove("is-busy");
        if (r && r.success) {
          setNote((r.data && r.data.message) || T.sent, "is-ok");
          btn.classList.remove("is-sent"); void btn.offsetWidth; btn.classList.add("is-sent");
          form.reset();
          if ($("cCount")) $("cCount").textContent = "0";
          toast(T.sent);
        } else {
          setNote((r && r.data && r.data.message) || T.error, "is-err");
        }
      }).catch(function () { btn.disabled = false; setNote(T.error, "is-err"); });
    });
  });

  /* wholesale: "Request a quote" ticks the product and notes it in the message */
  var enq = $("enquiryForm");
  if (enq) {
    var pick = function (slug) { var box = enq.querySelector('input[name="products[]"][value="' + slug + '"]'); if (box) box.checked = true; };
    var note = function (label) {
      var msg = enq.querySelector("#fMsg"); if (!msg) return;
      var line = "• " + label;
      if (msg.value.indexOf(line) === -1) msg.value = (msg.value ? msg.value + "\n" : "I'd like a quote for:\n") + line;
    };
    document.addEventListener("click", function (e) {
      var a = e.target.closest("[data-quote]");
      if (!a) return;
      pick(a.getAttribute("data-quote"));
      var card = a.closest(".bulk-card"), r = card ? card.querySelector(".roast input:checked") : null;
      if (r) {
        var cur = enq.querySelector('input[name="roast"]:checked');
        var want = cur && cur.value !== r.value ? "Both" : r.value;
        var rr = enq.querySelector('input[name="roast"][value="' + want + '"]'); if (rr) rr.checked = true;
      }
      note(a.getAttribute("data-quote-label") + (r ? " (" + r.value.toLowerCase() + ")" : ""));
    });
    var qs = new URLSearchParams(location.search).get("quote");
    if (qs) {
      pick(qs);
      var box = enq.querySelector('input[name="products[]"][value="' + qs + '"]');
      if (box) note(box.getAttribute("data-label"));
    }
  }

  /* ---------- contact page ---------- */
  var ctTime = $("ctTime");
  if (ctTime) {
    var hours = DN.hours || [9, 18];
    var tick = function () {
      var now = new Date();
      ctTime.textContent = now.toLocaleTimeString("en-AU", { timeZone: "Australia/Sydney", hour: "numeric", minute: "2-digit" });
      var h = +now.toLocaleString("en-AU", { timeZone: "Australia/Sydney", hour: "numeric", hour12: false });
      var day = now.toLocaleString("en-AU", { timeZone: "Australia/Sydney", weekday: "short" });
      var open = h >= hours[0] && h < hours[1] && day !== "Sat" && day !== "Sun";
      $("ctStatus").classList.toggle("is-off", !open);
      $("ctMood").textContent = open ? T.open : T.closed;
    };
    tick(); setInterval(tick, 30000);
  }
  document.addEventListener("click", function (e) {
    var b = e.target.closest("[data-copy]");
    if (!b) return;
    var v = b.getAttribute("data-copy"), label = b.lastChild;
    var done = function () {
      b.classList.add("is-done"); label.textContent = T.copied || "Copied";
      toast((T.copied || "Copied") + " " + v);
      setTimeout(function () { b.classList.remove("is-done"); label.textContent = "Copy"; }, 1800);
    };
    if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(v).then(done, done); return; }
    var t = document.createElement("textarea"); t.value = v; document.body.appendChild(t); t.select();
    try { document.execCommand("copy"); } catch (err) {}
    document.body.removeChild(t); done();
  });
  var cMsg = $("cMsg");
  if (cMsg) cMsg.addEventListener("input", function () { $("cCount").textContent = cMsg.value.length; });
  var cform = $("contactForm");
  if (cform) cform.addEventListener("change", function (e) {
    if (e.target.name === "topic" && $("ctWsTip")) $("ctWsTip").hidden = !/wholesale/i.test(e.target.value);
  });

  init(document);
})();
