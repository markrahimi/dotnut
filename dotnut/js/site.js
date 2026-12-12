/* =============================================================
   DOT NUT — inner pages (Retail, Wholesale). Vanilla JS.
   Menu · header shadow · reveal & stagger · hero entrance ·
   ribbons · filter/sort · order list (local, sent as an email
   enquiry — no online payment) · wholesale enquiry form.
   ============================================================= */
(function () {
  "use strict";

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var body = document.body;
  var $ = function (id) { return document.getElementById(id); };
  var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
  var EMAIL = "info@dotnut.com.au";

  /* ---------- header shadow on scroll ---------- */
  var header = $("pageHeader");
  var onScroll = function () { if (header) header.classList.toggle("is-scrolled", window.scrollY > 8); };
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  /* ---------- full-screen menu (same behaviour as the home page) ---------- */
  var menu = $("siteMenu");
  var toggle = $("menuToggle");
  var lastFocus = null;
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
    if (!menu.classList.contains("is-open")) return;
    menu.classList.remove("is-open");
    body.classList.remove("menu-open");
    toggle.setAttribute("aria-expanded", "false");
    setTimeout(function () { if (!menu.classList.contains("is-open")) menu.hidden = true; }, 700);
    if (lastFocus) lastFocus.focus({ preventScroll: true });
  }
  if (menu && toggle) {
    toggle.addEventListener("click", openMenu);
    $$("[data-menu-close]", menu).forEach(function (el) { el.addEventListener("click", closeMenu); });
  }

  /* ---------- reveal + staggered groups ---------- */
  $$("[data-stagger], [data-grid]").forEach(function (group) {
    Array.prototype.forEach.call(group.children, function (el, i) { el.style.setProperty("--i", i); });
  });
  var revealables = $$(".reveal, [data-stagger], [data-grid], .pcta");
  if (reduceMotion || !("IntersectionObserver" in window)) {
    revealables.forEach(function (el) { el.classList.add("is-in"); });
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add("is-in"); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    revealables.forEach(function (el) { io.observe(el); });
  }

  /* ---------- hero entrance: drip falls, copy rises, products pop ---------- */
  var hero = document.querySelector(".phero");
  if (hero) {
    requestAnimationFrame(function () { hero.classList.add("is-in"); });
    setTimeout(function () { hero.classList.add("is-settled"); }, reduceMotion ? 0 : 2000);
  }

  /* ---------- hero slider (wholesale): auto-advances, swipe, dots ---------- */
  $$("[data-slider]").forEach(function (sl) {
    var track = sl.querySelector(".hs-track");
    var slides = $$(".slide", track);
    if (slides.length < 2) return;                     // one slide: nothing to slide
    var ctr = sl.querySelector(".hs-controls"), dots = sl.querySelector(".hs-dots");
    var idx = 0, timer;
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
      slides.forEach(function (s, k) { s.setAttribute("aria-hidden", String(k !== idx)); });
    }
    function restart() { clearInterval(timer); if (!reduceMotion) timer = setInterval(function () { go(idx + 1); }, 6500); }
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

  /* ---------- about: the pistachio travels the dotted route Kerman → Canberra ---------- */
  var route = $("abRoute"), traveller = document.querySelector(".ab-traveller");
  if (route && traveller) {
    var len = route.getTotalLength();
    var place = function (t) {
      var p = route.getPointAtLength(len * t);
      traveller.style.left = (p.x / 560 * 100) + "%";
      traveller.style.top = (p.y / 420 * 100) + "%";
    };
    if (reduceMotion) place(0.5);
    else {
      var t0 = null, DUR = 5200, HOLD = 900;
      var ease = function (x) { return x < .5 ? 2 * x * x : 1 - Math.pow(-2 * x + 2, 2) / 2; };
      var tick = function (ts) {
        if (t0 === null) t0 = ts;
        var e = (ts - t0) % (DUR + HOLD);
        place(ease(Math.min(1, e / DUR)));
        traveller.style.opacity = e > DUR ? String(1 - (e - DUR) / HOLD) : String(Math.min(1, e / 300));
        requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    }
  }

  /* ---------- ribbons: double the track so the -50% loop is seamless ---------- */
  $$(".ribbon-track").forEach(function (t) { t.innerHTML += t.innerHTML; });

  /* ---------- footer year ---------- */
  var yearEl = $("footerYear");
  if (yearEl) yearEl.textContent = String(new Date().getFullYear());

  /* ---------- filter tabs + sort ---------- */
  var filter = document.querySelector("[data-filter]");
  var grid = document.querySelector("[data-grid]");
  if (filter && grid) {
    var tabs = $$("button", filter);
    var count = document.querySelector("[data-count]");
    var sortSel = document.querySelector("[data-sort]");
    var moveIndicator = function () {
      var a = tabs.filter(function (t) { return t.getAttribute("aria-selected") === "true"; })[0];
      filter.style.setProperty("--x", a.offsetLeft + "px");
      filter.style.setProperty("--w", a.offsetWidth + "px");
      filter.querySelector(".filter-indicator").style.top = a.offsetTop + "px";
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
      // replay the staggered rise for the visible cards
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
      var items = $$(":scope > li", grid);
      var key = sortSel.value;
      items.sort(function (a, b) {
        if (key === "featured") return a.getAttribute("data-order") - b.getAttribute("data-order");
        var x = (a.getAttribute("data-name") || "").toLowerCase(), y = (b.getAttribute("data-name") || "").toLowerCase();
        return key === "az" ? x.localeCompare(y) : y.localeCompare(x);
      }).forEach(function (li) { grid.appendChild(li); });
      apply(tabs.filter(function (t) { return t.getAttribute("aria-selected") === "true"; })[0].getAttribute("data-filter-value"));
    });
    moveIndicator();
    window.addEventListener("resize", moveIndicator);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(moveIndicator);
  }

  /* ---------- quantity steppers ---------- */
  var clampQty = function (v) { v = parseInt(v, 10); return isNaN(v) ? 1 : Math.min(99, Math.max(1, v)); };
  document.addEventListener("click", function (e) {
    var b = e.target.closest("[data-step]");
    if (!b) return;
    var input = b.parentNode.querySelector("input");
    input.value = clampQty(+input.value + +b.getAttribute("data-step"));
    input.dispatchEvent(new Event("change", { bubbles: true }));
  });

  /* ---------- wishlist hearts (remembered on this device) ---------- */
  var store = {
    get: function (k, d) { try { return JSON.parse(localStorage.getItem(k)) || d; } catch (e) { return d; } },
    set: function (k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} }
  };
  var wishes = store.get("dotnut-wish", []);
  $$(".shop-card .wish").forEach(function (w) {
    var id = w.closest(".shop-card").querySelector("[data-add]").getAttribute("data-add");
    w.setAttribute("aria-pressed", String(wishes.indexOf(id) > -1));
    w.addEventListener("click", function () {
      var on = w.getAttribute("aria-pressed") !== "true";
      w.setAttribute("aria-pressed", String(on));
      wishes = on ? wishes.concat(id) : wishes.filter(function (x) { return x !== id; });
      store.set("dotnut-wish", wishes);
      toast(on ? "Saved to your favourites" : "Removed from favourites");
    });
  });

  /* ---------- toast ---------- */
  var toastEl = $("toast"), toastTimer;
  function toast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add("is-on");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { toastEl.classList.remove("is-on"); }, 2200);
  }

  /* ---------- order list ---------- */
  var cart = store.get("dotnut-cart", []);
  var drawer = $("cartDrawer"), scrim = $("cartScrim"), cartBtn = $("cartToggle");
  var list = $("cartList"), empty = $("cartEmpty"), foot = $("cartFoot");
  function saveCart() { store.set("dotnut-cart", cart); renderCart(); document.dispatchEvent(new CustomEvent("dotnut:cart")); }
  function renderCart() {
    var n = cart.reduce(function (s, it) { return s + it.qty; }, 0);
    if ($("cartCount")) $("cartCount").textContent = n;
    if (cartBtn) cartBtn.setAttribute("aria-label", "Your order, " + n + " item" + (n === 1 ? "" : "s"));
    if (!list) return;
    list.innerHTML = cart.map(function (it, i) {
      return '<li class="cd-item"><img src="' + it.img + '" alt="">' +
        '<div><p class="cd-name">' + (it.slug ? '<a href="product.html?p=' + it.slug + '">' + it.title + '</a>' : it.title) + '</p>' +
        (it.variant ? '<p class="cd-variant">' + it.variant + '</p>' : '') +
        '<div class="qty"><button type="button" data-cart-step="-1" data-i="' + i + '" aria-label="Less">–</button>' +
        '<input type="number" value="' + it.qty + '" min="1" max="99" data-cart-qty="' + i + '" aria-label="Quantity">' +
        '<button type="button" data-cart-step="1" data-i="' + i + '" aria-label="More">+</button></div></div>' +
        '<button class="cd-remove" type="button" data-remove="' + i + '">Remove</button></li>';
    }).join("");
    empty.hidden = cart.length > 0;
    foot.hidden = cart.length === 0;
    $("cartTotal").textContent = n;
  }
  function addToCart(item, q) {
    var id = item.id + (item.variant ? "|" + item.variant : "");
    var hit = cart.filter(function (it) { return it.key === id || (!it.key && it.id === id); })[0];
    if (hit) hit.qty = clampQty(hit.qty + q);
    else cart.push({ key: id, id: item.id, slug: item.slug || item.id, title: item.title, img: item.img, variant: item.variant || "", qty: q });
    saveCart();
    if (cartBtn) { cartBtn.classList.remove("is-bumped"); void cartBtn.offsetWidth; cartBtn.classList.add("is-bumped"); }
    toast("Added to your order — " + item.title.replace(/&amp;/g, "&") + (item.variant ? " (" + item.variant + ")" : ""));
  }
  function openDrawer() {
    if (!drawer) return;
    drawer.hidden = false; scrim.hidden = false;
    void drawer.offsetWidth;
    drawer.classList.add("is-open"); scrim.classList.add("is-open");
    body.classList.add("drawer-open");
    cartBtn.setAttribute("aria-expanded", "true");
    $("cartClose").focus({ preventScroll: true });
  }
  function closeDrawer() {
    if (!drawer || !drawer.classList.contains("is-open")) return;
    drawer.classList.remove("is-open"); scrim.classList.remove("is-open");
    body.classList.remove("drawer-open");
    cartBtn.setAttribute("aria-expanded", "false");
    setTimeout(function () { if (!drawer.classList.contains("is-open")) { drawer.hidden = true; scrim.hidden = true; } }, 500);
    cartBtn.focus({ preventScroll: true });
  }
  if (cartBtn) cartBtn.addEventListener("click", openDrawer);
  if (scrim) scrim.addEventListener("click", closeDrawer);
  if ($("cartClose")) $("cartClose").addEventListener("click", closeDrawer);

  document.addEventListener("click", function (e) {
    var add = e.target.closest("[data-add]");
    if (add) {
      var card = add.closest(".shop-card");
      var qtyInput = card ? card.querySelector(".qty input") : null;
      var q = qtyInput ? clampQty(qtyInput.value) : 1;
      addToCart({ id: add.getAttribute("data-add"), title: add.getAttribute("data-title"), img: add.getAttribute("data-img"), variant: add.getAttribute("data-variant") || "" }, q);
      if (qtyInput) qtyInput.value = 1;
      return;
    }
    var step = e.target.closest("[data-cart-step]");
    if (step) {
      var it = cart[+step.getAttribute("data-i")];
      it.qty = clampQty(it.qty + +step.getAttribute("data-cart-step"));
      saveCart(); return;
    }
    var rm = e.target.closest("[data-remove]");
    if (rm) { cart.splice(+rm.getAttribute("data-remove"), 1); saveCart(); }
  });
  document.addEventListener("change", function (e) {
    var q = e.target.closest("[data-cart-qty]");
    if (q) { cart[+q.getAttribute("data-cart-qty")].qty = clampQty(q.value); saveCart(); }
  });
  renderCart();

  // shared API for the shop pages (product, cart, checkout, account)
  window.DotNut = {
    store: store, toast: toast, clampQty: clampQty, openCart: openDrawer, EMAIL: EMAIL,
    cart: function () { return cart; },
    setCart: function (c) { cart = c; saveCart(); },
    add: addToCart,
    wishes: function () { return store.get("dotnut-wish", []); },
    toggleWish: function (id) {
      var w = store.get("dotnut-wish", []), on = w.indexOf(id) === -1;
      w = on ? w.concat(id) : w.filter(function (x) { return x !== id; });
      store.set("dotnut-wish", w); toast(on ? "Saved to your favourites" : "Removed from favourites");
      return on;
    }
  };

  /* ---------- keyboard: Esc closes menu/drawer, Tab stays inside the menu ---------- */
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") { closeDrawer(); closeMenu(); return; }
    if (e.key === "Tab" && menu && menu.classList.contains("is-open")) {
      var items = menu.querySelectorAll("a, button");
      var first = items[0], last = items[items.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  /* ---------- wholesale: quote / spec buttons pre-fill the enquiry ---------- */
  var form = $("enquiryForm");
  if (form) {
    var pick = function (value) {
      var box = form.querySelector('input[name="products"][value="' + value + '"]');
      if (box) box.checked = true;
    };
    // "Request a quote": tick the product, carry over Roasted / Raw, note it in the message
    $$("[data-quote]").forEach(function (a) {
      a.addEventListener("click", function () {
        pick(a.getAttribute("data-quote"));
        var card = a.closest(".bulk-card");
        var roast = card ? card.querySelector(".roast input:checked") : null;
        if (roast) {
          var cur = form.querySelector('input[name="roast"]:checked');
          var want = cur && cur.value !== roast.value ? "Both" : roast.value;
          var r = form.querySelector('input[name="roast"][value="' + want + '"]');
          if (r) r.checked = true;
        }
        var msg = form.querySelector("#fMsg");
        var line = "• " + a.getAttribute("data-quote-label") + (roast ? " (" + roast.value.toLowerCase() + ")" : "");
        if (msg.value.indexOf(line) === -1) msg.value = (msg.value ? msg.value + "\n" : "I'd like a quote for:\n") + line;
      });
    });
    $$("[data-spec]").forEach(function (a) {
      a.addEventListener("click", function () {
        var msg = form.querySelector("#fMsg");
        msg.value = "Please send me the spec sheet for " + a.getAttribute("data-spec") + ".";
        var card = a.closest(".bulk-card");
        if (card) pick(card.querySelector("[data-quote]").getAttribute("data-quote"));
      });
    });
    $$("[data-pricelist]").forEach(function (a) {
      a.addEventListener("click", function () { form.querySelector("#fMsg").value = "Please send me your wholesale price list."; });
    });

    // arriving from a product page: wholesale.html?quote=<slug>
    var qs = new URLSearchParams(location.search).get("quote");
    if (qs) {
      var qBtn = document.querySelector('[data-quote="' + qs + '"]');
      if (qBtn) {
        pick(qs);
        var m = form.querySelector("#fMsg"), l = "• " + qBtn.getAttribute("data-quote-label");
        if (m.value.indexOf(l) === -1) m.value = (m.value ? m.value + "\n" : "I'd like a quote for:\n") + l;
      }
    }

    var note = $("enqNote");
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var ok = true;
      $$("[required]", form).forEach(function (f) {
        var bad = !f.value.trim() || (f.type === "email" && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(f.value));
        f.closest(".field").classList.toggle("has-error", bad);
        if (bad && ok) { f.focus(); ok = false; }
      });
      if (!ok) { note.textContent = "Please fill in the required fields."; note.className = "enq-note is-err"; return; }
      var d = new FormData(form);
      var products = d.getAll("products").map(function (v) {
        var l = form.querySelector('input[value="' + v + '"]'); return l ? l.nextElementSibling.textContent : v;
      });
      var bodyText = [
        "Business: " + d.get("business"), "Name: " + d.get("name"), "Email: " + d.get("email"),
        "Phone: " + (d.get("phone") || "—"), "Business type: " + (d.get("type") || "—"),
        "Monthly volume: " + (d.get("volume") || "—"), "Products: " + (products.join(", ") || "—"),
        "Pistachio type: " + (d.get("roast") || "—"), "", d.get("message") || ""
      ].join("\n");
      // No server yet: open the visitor's email app with the enquiry ready to send.
      window.location.href = "mailto:" + EMAIL + "?subject=" + encodeURIComponent("Wholesale enquiry — " + d.get("business")) +
        "&body=" + encodeURIComponent(bodyText);
      note.textContent = "Thanks! Your email app has opened with the enquiry — just press send.";
      note.className = "enq-note is-ok";
    });
    form.addEventListener("input", function (e) {
      var f = e.target.closest(".field");
      if (f) f.classList.remove("has-error");
    });
  }

  /* ---------- contact page ---------- */
  // live Canberra clock
  var ctTime = $("ctTime");
  if (ctTime) {
    var tick = function () {
      var now = new Date();
      ctTime.textContent = now.toLocaleTimeString("en-AU", { timeZone: "Australia/Sydney", hour: "numeric", minute: "2-digit" });
      var h = +now.toLocaleString("en-AU", { timeZone: "Australia/Sydney", hour: "numeric", hour12: false });
      var day = now.toLocaleString("en-AU", { timeZone: "Australia/Sydney", weekday: "short" });
      var open = h >= 9 && h < 18 && day !== "Sat" && day !== "Sun";
      $("ctStatus").classList.toggle("is-off", !open);
      $("ctMood").textContent = open ? "we’re around — say hi!" : "we’ll reply next business day";
    };
    tick(); setInterval(tick, 30000);
  }
  // copy buttons
  $$("[data-copy]").forEach(function (b) {
    b.addEventListener("click", function () {
      var v = b.getAttribute("data-copy"), label = b.lastChild;
      var done = function () {
        b.classList.add("is-done"); label.textContent = "Copied";
        toast("Copied " + v);
        setTimeout(function () { b.classList.remove("is-done"); label.textContent = "Copy"; }, 1800);
      };
      if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(v).then(done, done); return; }
      var t = document.createElement("textarea"); t.value = v; document.body.appendChild(t); t.select();
      try { document.execCommand("copy"); } catch (err) {}
      document.body.removeChild(t); done();
    });
  });
  // contact form → mailto
  var cform = $("contactForm");
  if (cform) {
    var cMsg = $("cMsg"), cCount = $("cCount"), ctNote = $("ctNote"), tip = $("ctWsTip");
    cMsg.addEventListener("input", function () { cCount.textContent = cMsg.value.length; });
    cform.addEventListener("change", function (e) {
      if (e.target.name === "topic") tip.hidden = e.target.value !== "Wholesale";
    });
    cform.addEventListener("input", function (e) {
      var f = e.target.closest(".field"); if (f) f.classList.remove("has-error");
    });
    cform.addEventListener("submit", function (e) {
      e.preventDefault();
      var ok = true;
      $$("[required]", cform).forEach(function (f) {
        var bad = !f.value.trim() || (f.type === "email" && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(f.value));
        f.closest(".field").classList.toggle("has-error", bad);
        if (bad && ok) { f.focus(); ok = false; }
      });
      if (!ok) { ctNote.textContent = "Please fill in the required fields."; ctNote.className = "enq-note is-err"; return; }
      var d = new FormData(cform);
      var bodyText = [
        "Topic: " + d.get("topic"), "Name: " + d.get("name"), "Email: " + d.get("email"),
        "Phone: " + (d.get("phone") || "—"), "Company: " + (d.get("company") || "—"), "", d.get("message")
      ].join("\n");
      var btn = cform.querySelector(".ct-send");
      btn.classList.remove("is-sent"); void btn.offsetWidth; btn.classList.add("is-sent");
      window.location.href = "mailto:" + EMAIL + "?subject=" + encodeURIComponent(d.get("topic") + " — " + d.get("name")) +
        "&body=" + encodeURIComponent(bodyText);
      ctNote.textContent = "Thanks! Your email app has opened with the message — just press send.";
      ctNote.className = "enq-note is-ok";
    });
  }
})();
