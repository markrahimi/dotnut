/* =============================================================
   DOT NUT — shop pages: single product, cart, checkout,
   order received and my account. Vanilla JS, no build step.
   Front-end prototype of the WooCommerce flow: data lives in
   localStorage until the WordPress + Stripe version replaces it.
   ============================================================= */
(function () {
  "use strict";

  var C = window.DN_CATALOG, D = window.DotNut;
  if (!C || !D) return;
  var $ = function (id) { return document.getElementById(id); };
  var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
  var store = D.store;
  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var ARROW = '<svg viewBox="0 0 16 16" aria-hidden="true"><path d="M2 8h12M9 3l5 5-5 5"/></svg>';
  var HEART = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20.3S3 15 3 8.7A4.7 4.7 0 0 1 12 6a4.7 4.7 0 0 1 9 2.7C21 15 12 20.3 12 20.3z"/></svg>';
  var PLUS = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>';

  var esc = function (s) {
    return String(s == null ? "" : s).replace(/[&<>"']/g, function (c) {
      return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
    });
  };
  var tint = function (p) { return "radial-gradient(75% 75% at 50% 45%, " + p.tint[0] + ", " + p.tint[1] + ")"; };
  var fmtDate = function (t) { return new Date(t).toLocaleDateString("en-AU", { day: "numeric", month: "long", year: "numeric" }); };
  var itemCount = function () { return D.cart().reduce(function (s, it) { return s + it.qty; }, 0); };
  var lifestyle = function (p) {
    if (p.group === "paste") return { src: "images/story/05-paste.webp", alt: "Sketch: pistachio paste being made" };
    if (p.cat === "Figs") return { src: "images/story/04-shipment.webp", alt: "Sketch: a Dot Nut shipment on its way" };
    if (p.type === "retail") return { src: "images/about/market-tasting.webp", alt: "Customers tasting Dot Nut spreads at the market" };
    return { src: "images/story/01-kerman.webp", alt: "Sketch of the pistachio orchards of Kerman" };
  };

  /* ---------- users / session (local prototype) ---------- */
  var users = function () { return store.get("dotnut-users", {}); };
  var session = function () { var e = store.get("dotnut-session", null); return e ? users()[e] || null : null; };
  var saveUser = function (u) { var all = users(); all[u.email] = u; store.set("dotnut-users", all); };
  var orders = function () { return store.get("dotnut-orders", []); };

  // header account dot
  $$(".ph-account").forEach(function (a) { if (session()) { a.classList.add("is-in"); a.setAttribute("aria-label", "My account (logged in)"); } });

  /* ---------- product card (related, cross-sells, favourites) ---------- */
  function card(p) {
    var wished = D.wishes().indexOf(p.slug) > -1;
    return '<article class="pcard" data-slug="' + p.slug + '">' +
      '<a class="pcard-media" href="' + C.url(p.slug) + '" style="--tint:' + tint(p) + '"><img src="' + p.img + '" alt="' + esc(p.name) + '" width="' + p.w + '" height="' + p.h + '" loading="lazy"></a>' +
      '<button class="pcard-wish" type="button" data-wish="' + p.slug + '" aria-pressed="' + wished + '" aria-label="Save ' + esc(p.name) + '">' + HEART + '</button>' +
      '<div class="pcard-body"><p class="pcard-cat">' + esc(p.cat) + '</p>' +
      '<h3 class="pcard-name"><a href="' + C.url(p.slug) + '">' + esc(p.title) + '</a></h3>' +
      '<p class="pcard-var">' + esc(p.variantLabel || p.size || p.short) + '</p>' +
      '<div class="pcard-foot"><span class="pcard-price">Price on request</span>' +
      '<button class="pcard-add" type="button" data-quick="' + p.slug + '" aria-label="Add ' + esc(p.name) + ' to order">' + PLUS + '</button></div></div></article>';
  }
  function quickAdd(slug, variant) {
    var p = C.get(slug); if (!p) return;
    D.add({ id: p.slug, slug: p.slug, title: p.name, img: p.img, variant: variant || (p.roast ? "Roasted" : "") }, 1);
  }
  document.addEventListener("click", function (e) {
    var q = e.target.closest("[data-quick]");
    if (q) { quickAdd(q.getAttribute("data-quick")); q.classList.remove("is-pop"); void q.offsetWidth; q.classList.add("is-pop"); return; }
    var w = e.target.closest("[data-wish]");
    if (w) {
      var on = D.toggleWish(w.getAttribute("data-wish"));
      $$('[data-wish="' + w.getAttribute("data-wish") + '"]').forEach(function (b) { b.setAttribute("aria-pressed", String(on)); });
      document.dispatchEvent(new CustomEvent("dotnut:wish"));
    }
  });

  /* ---------- password eye + strength ---------- */
  document.addEventListener("click", function (e) {
    var b = e.target.closest("[data-eye]"); if (!b) return;
    var i = b.parentNode.querySelector("input"), show = i.type === "password";
    i.type = show ? "text" : "password";
    b.classList.toggle("is-on", show);
    b.setAttribute("aria-label", show ? "Hide password" : "Show password");
  });

  /* ---------- tiny validation helper ---------- */
  function validate(form) {
    var ok = true;
    $$("[required]", form).forEach(function (f) {
      if (f.closest("[hidden]")) return;
      var v = f.type === "checkbox" ? f.checked : f.value.trim();
      var bad = !v || (f.type === "email" && !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(f.value)) ||
        (f.minLength > 0 && f.value.length < f.minLength) || (f.pattern && f.value && !new RegExp("^" + f.pattern + "$").test(f.value));
      var wrap = f.closest(".field") || f.closest(".co-check");
      if (wrap) wrap.classList.toggle("has-error", !!bad);
      if (bad && ok) { f.focus(); ok = false; }
    });
    return ok;
  }
  document.addEventListener("input", function (e) {
    var w = e.target.closest(".has-error"); if (w) w.classList.remove("has-error");
  });
  document.addEventListener("change", function (e) {
    var w = e.target.closest(".co-check.has-error"); if (w) w.classList.remove("has-error");
  });

  /* =============================================================
     SINGLE PRODUCT
     ============================================================= */
  if ($("pd")) (function () {
    var slug = new URLSearchParams(location.search).get("p") || "pistachio-spread";
    var p = C.get(slug);
    if (!p) { location.replace("404.html"); return; }

    document.title = p.name + " — Dot Nut";
    var md = document.querySelector('meta[name="description"]'); if (md) md.setAttribute("content", p.short);
    var shopUrl = p.type === "retail" ? "retail.html" : "wholesale.html";
    $("crumbs").innerHTML = '<a href="index.html">Home</a><span aria-hidden="true">/</span><a href="' + shopUrl + '">' + (p.type === "retail" ? "Retail" : "Wholesale") +
      '</a><span aria-hidden="true">/</span><span aria-current="page">' + esc(p.title) + '</span>';
    document.body.classList.add("pd--" + p.accent);
    $("pdStage").style.setProperty("--tint", tint(p));

    /* gallery */
    var life = lifestyle(p);
    var gal = [
      { src: p.img, alt: p.name, w: p.w, h: p.h, fit: "contain" },
      { src: "images/gallery/" + p.slug + "-detail.webp", alt: p.name + " — label close-up", w: 1000, h: 800, fit: "cover" },
      { src: life.src, alt: life.alt, w: 900, h: 900, fit: "cover" }
    ];
    $("pdSlides").innerHTML = gal.map(function (g, i) {
      return '<figure class="pd-slide pd-slide--' + g.fit + (i === 0 ? " is-active" : "") + '" data-i="' + i + '"><img src="' + g.src + '" alt="' + esc(g.alt) + '" width="' + g.w + '" height="' + g.h + '"' + (i ? ' loading="lazy"' : ' fetchpriority="high"') + '></figure>';
    }).join("");
    $("pdThumbs").innerHTML = gal.map(function (g, i) {
      return '<button type="button" role="tab" class="pd-thumb pd-thumb--' + g.fit + '" aria-selected="' + (i === 0) + '" data-thumb="' + i + '" aria-label="Image ' + (i + 1) + '"><img src="' + g.src + '" alt="" width="' + g.w + '" height="' + g.h + '" loading="lazy"></button>';
    }).join("");
    var cur = 0, slides = $$(".pd-slide"), thumbs = $$(".pd-thumb");
    var show = function (i) {
      cur = (i + slides.length) % slides.length;
      slides.forEach(function (s, k) { s.classList.toggle("is-active", k === cur); });
      thumbs.forEach(function (t, k) { t.setAttribute("aria-selected", String(k === cur)); });
    };
    $("pdThumbs").addEventListener("click", function (e) { var t = e.target.closest("[data-thumb]"); if (t) show(+t.getAttribute("data-thumb")); });
    $$("[data-gal]").forEach(function (b) { b.addEventListener("click", function () { show(cur + +b.getAttribute("data-gal")); }); });
    var stage = $("pdStage"), x0 = null;
    stage.addEventListener("touchstart", function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    stage.addEventListener("touchend", function (e) { if (x0 === null) return; var dx = e.changedTouches[0].clientX - x0; if (Math.abs(dx) > 40) show(cur + (dx < 0 ? 1 : -1)); x0 = null; });

    /* hover zoom (desktop) */
    if (window.matchMedia("(hover: hover)").matches) {
      stage.addEventListener("mousemove", function (e) {
        if (e.target.closest("button")) { stage.classList.remove("is-zoom"); return; }
        var r = stage.getBoundingClientRect();
        var x = (e.clientX - r.left) / r.width * 100, y = (e.clientY - r.top) / r.height * 100;
        stage.style.setProperty("--zx", x + "%"); stage.style.setProperty("--zy", y + "%");
        stage.classList.add("is-zoom");
      });
      stage.addEventListener("mouseleave", function () { stage.classList.remove("is-zoom"); });
    }

    /* flags + wish */
    $("pdFlags").innerHTML = '<span class="pd-flag">' + (p.type === "retail" ? "Retail" : "Wholesale") + '</span>' + (p.size ? '<span class="pd-flag pd-flag--light">' + esc(p.size) + '</span>' : "");
    var wish = $("pdWish");
    wish.setAttribute("data-wish", p.slug);
    wish.setAttribute("aria-pressed", String(D.wishes().indexOf(p.slug) > -1));

    /* summary */
    $("pdCat").textContent = p.cat; $("pdCat").href = shopUrl + "#range";
    $("pdTitle").textContent = p.title;
    $("pdVariantLabel").textContent = p.variantLabel || "";
    $("pdVariantLabel").hidden = !p.variantLabel;
    $("pdShort").textContent = p.short;
    $("pdChips").innerHTML = p.badges.map(function (b) { return '<span class="chip">' + esc(b) + '</span>'; }).join("");

    // other pack sizes (grouped product)
    if (p.group) {
      $("pdSizes").hidden = false;
      $("pdSizeList").innerHTML = C.group(p.group).map(function (g) {
        return '<a class="pd-size' + (g.slug === p.slug ? " is-on" : "") + '" href="' + C.url(g.slug) + '"' + (g.slug === p.slug ? ' aria-current="true"' : "") + '>' +
          '<img src="' + g.img + '" alt="" width="' + g.w + '" height="' + g.h + '"><span>' + esc(g.variantLabel) + '</span></a>';
      }).join("");
    }
    if (p.roast) {
      $("pdRoast").hidden = false;
      $$('input[name="roast"]').forEach(function (r) { r.addEventListener("change", function () { $("pdRoastVal").textContent = r.value; syncSticky(); }); });
    }
    var variant = function () { var r = document.querySelector('input[name="roast"]:checked'); return p.roast && r ? r.value : ""; };

    if (p.type === "retail") $("pdQuote").hidden = true;
    else $("pdQuote").href = "wholesale.html?quote=" + p.slug + "#enquiry";
    $("pdAsk").href = "mailto:" + C.EMAIL + "?subject=" + encodeURIComponent("Question about " + p.name);

    var addNow = function (q) {
      D.add({ id: p.slug, slug: p.slug, title: p.name, img: p.img, variant: variant() }, q);
      var btn = $("pdAdd"); btn.classList.remove("is-added"); void btn.offsetWidth; btn.classList.add("is-added");
      flyToCart();
    };
    $("pdForm").addEventListener("submit", function (e) { e.preventDefault(); addNow(D.clampQty($("pdQty").value)); $("pdQty").value = 1; });
    $("pdStickyAdd").addEventListener("click", function () { addNow(1); });

    function flyToCart() {
      var cartBtn = $("cartToggle"), img = document.querySelector(".pd-slide.is-active img");
      if (reduceMotion || !cartBtn || !img) return;
      var a = img.getBoundingClientRect(), b = cartBtn.getBoundingClientRect();
      var f = img.cloneNode(); f.className = "pd-fly"; f.removeAttribute("loading");
      f.style.cssText = "left:" + a.left + "px;top:" + a.top + "px;width:" + a.width + "px;height:" + a.height + "px";
      document.body.appendChild(f);
      requestAnimationFrame(function () {
        f.style.transform = "translate(" + (b.left + b.width / 2 - a.left - a.width / 2) + "px," + (b.top + b.height / 2 - a.top - a.height / 2) + "px) scale(.06)";
        f.style.opacity = ".4";
      });
      setTimeout(function () { f.parentNode && f.parentNode.removeChild(f); }, 900);
    }

    /* accordions */
    var acc = [
      ["Ingredients", "<p>" + esc(p.ingredients) + "</p>"],
      ["Allergens", "<p>" + esc(p.allergens) + "</p>"],
      ["Storage", "<p>Store in a cool, dry place away from direct sunlight. Reseal after opening.</p>"],
      ["Delivery & payment", '<p>Order online and we’ll email you a confirmed price and delivery cost. No payment is taken until you approve it. <a href="legal.html#shipping">Shipping &amp; returns</a></p>']
    ];
    $("pdAcc").innerHTML = acc.map(function (a, i) {
      return '<details' + (i === 0 ? " open" : "") + '><summary>' + esc(a[0]) + '</summary><div>' + a[1] + '</div></details>';
    }).join("");

    $("pdMeta").innerHTML = '<div><dt>SKU</dt><dd>DN-' + p.slug.toUpperCase() + '</dd></div><div><dt>Category</dt><dd><a href="' + shopUrl + '#range">' + esc(p.cat) + '</a></dd></div>' + (p.specs.some(function (s) { return s[0] === "Origin"; }) ? '<div><dt>Origin</dt><dd>Iran</dd></div>' : "");

    /* made for */
    var useIcons = ['<path d="M4 14h16l-1.5 6h-13L4 14Z"/><path d="M8 14c0-3 1.8-5 4-5s4 2 4 5"/>', '<circle cx="12" cy="12" r="8"/><path d="M12 8v4l3 2"/>', '<path d="M5 20h14M7 16l2-9h6l2 9"/><path d="M10 7V4h4v3"/>', '<path d="M12 21c-4-3-7-6-7-10a7 7 0 0 1 14 0c0 4-3 7-7 10Z"/>'];
    $("pdUses").innerHTML = '<p class="pd-uses-title">Made for</p>' + p.uses.map(function (u, i) {
      return '<span class="pd-use"><svg viewBox="0 0 24 24" aria-hidden="true">' + useIcons[i % 4] + '</svg>' + esc(u) + '</span>';
    }).join("");

    /* tabs */
    $("tabDesc").innerHTML = '<div class="pd-desc"><div>' + p.desc.map(function (t) { return "<p>" + esc(t) + "</p>"; }).join("") + '</div>' +
      '<figure class="pd-desc-fig" style="--tint:' + tint(p) + '"><img src="' + p.shot + '" alt="" width="1000" height="800" loading="lazy"></figure></div>';
    $("tabSpecs").innerHTML = '<table class="pd-specs shop_attributes"><tbody>' + p.specs.map(function (s) {
      return '<tr><th scope="row">' + esc(s[0]) + '</th><td>' + esc(s[1]) + '</td></tr>';
    }).join("") + '<tr><th scope="row">Ingredients</th><td>' + esc(p.ingredients) + '</td></tr></tbody></table>';
    var tabs = $$(".pd-tablist [role=tab]"), ink = document.querySelector(".pd-tab-ink");
    var moveInk = function () { var a = tabs.filter(function (t) { return t.getAttribute("aria-selected") === "true"; })[0]; ink.style.width = a.offsetWidth + "px"; ink.style.transform = "translateX(" + a.offsetLeft + "px)"; };
    var openTab = function (t) {
      tabs.forEach(function (o) { var on = o === t; o.setAttribute("aria-selected", String(on)); o.tabIndex = on ? 0 : -1; $(o.getAttribute("aria-controls")).hidden = !on; });
      moveInk();
    };
    tabs.forEach(function (t, i) {
      t.addEventListener("click", function () { openTab(t); });
      t.addEventListener("keydown", function (e) {
        if (e.key !== "ArrowRight" && e.key !== "ArrowLeft") return;
        var n = tabs[(i + (e.key === "ArrowRight" ? 1 : tabs.length - 1)) % tabs.length]; openTab(n); n.focus();
      });
    });
    moveInk(); window.addEventListener("resize", moveInk);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(moveInk);
    $("pdRating").addEventListener("click", function (e) {
      e.preventDefault(); openTab($("tReviews"));
      $("reviews-anchor").scrollIntoView({ behavior: reduceMotion ? "auto" : "smooth", block: "start" });
    });

    /* reviews (local until WooCommerce) */
    var revKey = "dotnut-reviews-" + p.slug;
    var stars = function (n) { var s = ""; for (var i = 1; i <= 5; i++) s += '<i class="' + (i <= Math.round(n) ? "on" : "") + '">★</i>'; return '<span class="stars" aria-label="' + n.toFixed(1) + ' out of 5">' + s + "</span>"; };
    function renderReviews() {
      var rv = store.get(revKey, []);
      var avg = rv.length ? rv.reduce(function (s, r) { return s + r.rating; }, 0) / rv.length : 0;
      $("pdRevCount").textContent = rv.length;
      $("pdRating").innerHTML = rv.length ? stars(avg) + "<span>" + rv.length + " review" + (rv.length > 1 ? "s" : "") + "</span>" : stars(0) + "<span>Be the first to review</span>";
      $("rvSummary").innerHTML = '<div class="rv-avg"><b>' + (rv.length ? avg.toFixed(1) : "–") + '</b>' + stars(avg) + '<small>' + (rv.length ? "Based on " + rv.length + " review" + (rv.length > 1 ? "s" : "") : "No reviews yet") + '</small></div>' +
        '<div class="rv-bars">' + [5, 4, 3, 2, 1].map(function (n) {
          var c = rv.filter(function (r) { return r.rating === n; }).length, pc = rv.length ? c / rv.length * 100 : 0;
          return '<div class="rv-bar"><span>' + n + '★</span><i><b style="width:' + pc + '%"></b></i><span>' + c + "</span></div>";
        }).join("") + "</div>";
      $("rvList").innerHTML = rv.length ? rv.slice().reverse().map(function (r) {
        return '<article class="rv-item"><span class="rv-av">' + esc(r.name.charAt(0).toUpperCase()) + '</span><div><p class="rv-head"><b>' + esc(r.name) + "</b>" + stars(r.rating) + '<time>' + fmtDate(r.t) + '</time></p><p>' + esc(r.text) + "</p></div></article>";
      }).join("") : '<p class="rv-empty">There are no reviews yet. Tried it? Tell us what you think!</p>';
    }
    renderReviews();
    $("rvForm").addEventListener("submit", function (e) {
      e.preventDefault();
      var f = e.currentTarget, rating = f.querySelector('input[name="rating"]:checked');
      if (!rating) { $("rvNote").textContent = "Please choose a star rating."; $("rvNote").className = "enq-note is-err"; return; }
      if (!validate(f)) { $("rvNote").textContent = "Please fill in the required fields."; $("rvNote").className = "enq-note is-err"; return; }
      var rv = store.get(revKey, []);
      rv.push({ name: f.name.value.trim(), rating: +rating.value, text: f.text.value.trim(), t: Date.now() });
      store.set(revKey, rv); f.reset(); renderReviews();
      $("rvNote").textContent = "Thanks! Your review has been added."; $("rvNote").className = "enq-note is-ok";
    });
    var u = session(); if (u) { $("rvName").value = u.display || u.first || ""; $("rvEmail").value = u.email; }

    /* related + recently viewed */
    var rel = p.related.slice();
    C.all.forEach(function (x) { if (rel.length < 4 && x.slug !== p.slug && rel.indexOf(x.slug) === -1 && x.type === p.type) rel.push(x.slug); });
    C.all.forEach(function (x) { if (rel.length < 4 && x.slug !== p.slug && rel.indexOf(x.slug) === -1) rel.push(x.slug); });
    $("pdRelated").innerHTML = rel.map(C.get).filter(Boolean).map(card).join("");
    var recent = store.get("dotnut-recent", []).filter(function (s) { return s !== p.slug && C.get(s); });
    if (recent.length) { $("recentWrap").hidden = false; $("pdRecent").innerHTML = recent.slice(0, 4).map(function (s) { return card(C.get(s)); }).join(""); }
    store.set("dotnut-recent", [p.slug].concat(recent).slice(0, 8));

    /* sticky add bar */
    $("pdStickyImg").src = p.img; $("pdStickyTitle").textContent = p.title;
    function syncSticky() { $("pdStickyVar").textContent = [p.variantLabel || p.size, variant()].filter(Boolean).join(" · "); }
    syncSticky();
    var sticky = $("pdSticky"), buy = $("pdAdd");
    if ("IntersectionObserver" in window) {
      new IntersectionObserver(function (en) {
        var past = !en[0].isIntersecting && en[0].boundingClientRect.top < 0;
        sticky.classList.toggle("is-on", past); sticky.setAttribute("aria-hidden", String(!past));
        $("pdStickyAdd").tabIndex = past ? 0 : -1;
      }).observe(buy);
    }
  })();

  /* =============================================================
     CART PAGE
     ============================================================= */
  if ($("cartPage")) (function () {
    var note = $("orderNote");
    note.value = store.get("dotnut-note", "");
    note.addEventListener("input", function () { store.set("dotnut-note", note.value); });
    $("couponForm").addEventListener("submit", function (e) {
      e.preventDefault();
      var v = $("coupon").value.trim();
      D.toast(v ? "Coupon “" + v + "” will be checked when we confirm your price" : "Enter a coupon code");
    });
    function render() {
      var cart = D.cart();
      var empty = !cart.length;
      $("cartPage").hidden = empty; $("cartEmptyPage").hidden = !empty;
      $("sumItems").textContent = itemCount();
      $("cartRows").innerHTML = cart.map(function (it, i) {
        var p = C.get(it.slug || it.id);
        var url = p ? C.url(p.slug) : "#";
        return '<div class="cart-row" role="row" data-i="' + i + '">' +
          '<div class="cart-prod" role="cell"><a class="cart-img" href="' + url + '"' + (p ? ' style="--tint:' + tint(p) + '"' : "") + '><img src="' + it.img + '" alt="" width="96" height="96"></a>' +
          '<div><a class="cart-name" href="' + url + '">' + it.title + '</a>' +
          (it.variant ? '<p class="cart-var">' + esc(it.variant) + "</p>" : "") + (p && p.variantLabel ? '<p class="cart-var">' + esc(p.variantLabel) + "</p>" : "") + "</div></div>" +
          '<div class="cart-price" role="cell"><span class="cart-lbl">Price</span>On request</div>' +
          '<div role="cell"><div class="qty"><button type="button" data-cart-step="-1" data-i="' + i + '" aria-label="Less">–</button><input type="number" value="' + it.qty + '" min="1" max="99" data-cart-qty="' + i + '" aria-label="Quantity"><button type="button" data-cart-step="1" data-i="' + i + '" aria-label="More">+</button></div></div>' +
          '<div role="cell"><button class="cart-rm" type="button" data-remove="' + i + '" aria-label="Remove ' + esc(it.title) + '"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 7h14M10 7V4h4v3M7 7l1 13h8l1-13"/></svg></button></div></div>';
      }).join("");
      // cross-sells: related products not already in the cart
      var inCart = cart.map(function (it) { return it.slug || it.id; });
      var pool = [];
      cart.forEach(function (it) { var p = C.get(it.slug || it.id); if (p) pool = pool.concat(p.related); });
      if (!pool.length) pool = ["pistachio-spread", "sweet-pistachio", "almond-coconut", "paste-tin"];
      pool = pool.filter(function (s, i) { return pool.indexOf(s) === i && inCart.indexOf(s) === -1; }).slice(0, 4);
      $("crossSells").innerHTML = pool.map(C.get).filter(Boolean).map(card).join("");
      $("crossSells").classList.add("is-in");
    }
    render();
    document.addEventListener("dotnut:cart", render);
  })();

  /* =============================================================
     CHECKOUT
     ============================================================= */
  if ($("checkoutForm")) (function () {
    var form = $("checkoutForm");
    function render() {
      var cart = D.cart();
      form.hidden = !cart.length; $("coEmpty").hidden = !!cart.length; $("coLogin").hidden = !cart.length || !!session();
      $("coItems").innerHTML = cart.map(function (it) {
        return '<li><span class="co-thumb"><img src="' + it.img + '" alt="" width="56" height="56"><b>' + it.qty + "</b></span><span><b>" + it.title + "</b>" + (it.variant ? "<small>" + esc(it.variant) + "</small>" : "") + '</span><em>On request</em></li>';
      }).join("");
    }
    render(); document.addEventListener("dotnut:cart", render);

    // prefill from account
    var u = session();
    if (u) {
      var b = u.billing || {};
      var set = function (id, v) { if (v && $(id)) $(id).value = v; };
      set("bEmail", u.email); set("bPhone", b.phone); set("billingFirst", b.first || u.first); set("billingLast", b.last || u.last);
      set("billingCompany", b.company); set("billingAddr", b.addr); set("billingCity", b.city); set("billingState", b.state); set("billingPost", b.post);
      $("coCreateWrap").hidden = true;
    }
    $("coNote").value = store.get("dotnut-note", "");

    $("shipDiff").addEventListener("change", function () {
      $("shipFields").hidden = !this.checked;
      $$("#shipFields input:not([name$='company']):not([name$='address_2'])").forEach(function (i) { i.required = $("shipDiff").checked; });
    });
    $$('input[name="payment_method"]').forEach(function (r) {
      r.addEventListener("change", function () {
        $("stripeBox").hidden = r.value !== "stripe" || !r.checked;
        $("placeOrder").querySelector("span").textContent = r.value === "stripe" ? "Pay securely" : "Place order";
      });
    });
    $$('input[name="shipping_method"]').forEach(function (r) {
      r.addEventListener("change", function () { $("coShipVal").textContent = r.value === "Delivery" ? "Confirmed by email" : "Free pickup"; });
    });

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var msg = $("coNoteMsg");
      if (!validate(form)) { msg.textContent = "Please complete the highlighted fields."; msg.className = "enq-note co-note is-err"; return; }
      if (form.payment_method.value === "stripe") {
        msg.textContent = "Card payments open once prices are live — please choose “Confirm price first”.";
        msg.className = "enq-note co-note is-err";
        document.querySelector('input[value="quote"]').focus();
        return;
      }
      var d = new FormData(form), get = function (k) { return (d.get(k) || "").trim(); };
      var billing = { first: get("billing_first_name"), last: get("billing_last_name"), company: get("billing_company"), addr: get("billing_address_1"), addr2: get("billing_address_2"), city: get("billing_city"), state: get("billing_state"), post: get("billing_postcode"), phone: get("billing_phone") };
      var shipping = $("shipDiff").checked ? { first: get("shipping_first_name"), last: get("shipping_last_name"), company: get("shipping_company"), addr: get("shipping_address_1"), addr2: get("shipping_address_2"), city: get("shipping_city"), state: get("shipping_state"), post: get("shipping_postcode") } : billing;
      var all = orders();
      var num = 1000 + all.length + 1 + Math.floor(Math.random() * 9);
      var order = {
        n: num, t: Date.now(), status: "Awaiting price", email: get("billing_email"),
        items: D.cart().map(function (it) { return { slug: it.slug || it.id, title: it.title, img: it.img, variant: it.variant, qty: it.qty }; }),
        billing: billing, shipping: shipping, method: get("shipping_method"), payment: "Confirm price first", note: get("order_comments"),
        account: (session() || {}).email || ""
      };
      all.push(order); store.set("dotnut-orders", all);

      // optional: create an account from checkout
      if (!session() && $("coCreate").checked) {
        saveUser({ email: order.email, first: billing.first, last: billing.last, display: billing.first, pass: "", billing: billing, shipping: shipping, created: Date.now() });
        store.set("dotnut-session", order.email); order.account = order.email; store.set("dotnut-orders", all);
      } else if (session()) {
        var me = session(); me.billing = billing; if ($("shipDiff").checked) me.shipping = shipping; saveUser(me);
      }

      // email copy for the team (no server yet)
      var lines = order.items.map(function (it) { return "• " + it.title.replace(/&amp;/g, "&") + (it.variant ? " (" + it.variant + ")" : "") + " × " + it.qty; }).join("\n");
      store.set("dotnut-last-mail", "mailto:" + D.EMAIL + "?subject=" + encodeURIComponent("Order #" + num) + "&body=" + encodeURIComponent(
        "Order #" + num + "\n\n" + lines + "\n\nName: " + billing.first + " " + billing.last + "\nEmail: " + order.email + "\nPhone: " + billing.phone +
        "\nAddress: " + [billing.addr, billing.addr2, billing.city, billing.state, billing.post].filter(Boolean).join(", ") + "\nDelivery: " + order.method + "\n\n" + order.note));

      D.setCart([]); store.set("dotnut-note", "");
      var btn = $("placeOrder"); btn.classList.add("is-loading"); btn.disabled = true;
      setTimeout(function () { location.href = "order-received.html?order=" + num; }, 700);
    });
  })();

  /* =============================================================
     ORDER RECEIVED
     ============================================================= */
  if ($("orHero")) (function () {
    var n = +new URLSearchParams(location.search).get("order");
    var o = orders().filter(function (x) { return x.n === n; })[0] || orders().slice(-1)[0];
    if (!o) { $("orLead").textContent = "We couldn’t find that order on this device."; return; }
    $("orMeta").innerHTML = [["Order number", "#" + o.n], ["Date", fmtDate(o.t)], ["Email", esc(o.email)], ["Payment", "Confirm price first"]].map(function (m) {
      return "<li><span>" + m[0] + "</span><b>" + m[1] + "</b></li>";
    }).join("");
    $("orItems").innerHTML = o.items.map(function (it) {
      return '<li><span class="co-thumb"><img src="' + it.img + '" alt="" width="56" height="56"><b>' + it.qty + "</b></span><span><b>" + it.title + "</b>" + (it.variant ? "<small>" + esc(it.variant) + "</small>" : "") + "</span><em>On request</em></li>";
    }).join("");
    var a = o.shipping;
    $("orAddr").innerHTML = '<p class="dash-h">' + esc(o.method) + "</p><address>" + esc(a.first + " " + a.last) + "<br>" + esc(a.addr) + (a.addr2 ? "<br>" + esc(a.addr2) : "") + "<br>" + esc(a.city + " " + a.state + " " + a.post) + "</address>";
    // confetti of little nuts
    if (!reduceMotion) {
      var burst = $("orBurst"), colors = ["#74931e", "#584189", "#d6ec8f", "#c9a45a", "#e6dcf2"];
      for (var i = 0; i < 46; i++) {
        var s = document.createElement("i");
        s.style.cssText = "--x:" + (Math.random() * 100) + "%;--d:" + (Math.random() * 1.2).toFixed(2) + "s;--r:" + (Math.random() * 720 - 360) + "deg;--c:" + colors[i % colors.length] + ";--s:" + (6 + Math.random() * 8) + "px";
        burst.appendChild(s);
      }
    }
  })();

  /* =============================================================
     MY ACCOUNT
     ============================================================= */
  if ($("acc")) (function () {
    var authView = $("authView"), dashView = $("dashView");

    /* --- auth tabs --- */
    var tabL = $("tabLogin"), tabR = $("tabRegister"), ink = document.querySelector(".auth-tab-ink");
    function authMode(mode) {
      $("loginForm").hidden = mode !== "login"; $("registerForm").hidden = mode !== "register"; $("lostForm").hidden = mode !== "lost";
      document.querySelector(".auth-tabs").hidden = mode === "lost";
      tabL.setAttribute("aria-selected", String(mode === "login")); tabR.setAttribute("aria-selected", String(mode === "register"));
      tabL.tabIndex = mode === "login" ? 0 : -1; tabR.tabIndex = mode === "register" ? 0 : -1;
      var a = mode === "register" ? tabR : tabL;
      ink.style.width = a.offsetWidth + "px"; ink.style.transform = "translateX(" + a.offsetLeft + "px)";
    }
    tabL.addEventListener("click", function () { history.replaceState(null, "", "#login"); authMode("login"); });
    tabR.addEventListener("click", function () { history.replaceState(null, "", "#register"); authMode("register"); });

    /* --- password strength --- */
    $("rPass").addEventListener("input", function () {
      var v = this.value, s = 0;
      if (v.length >= 8) s++; if (/[A-Z]/.test(v) && /[a-z]/.test(v)) s++; if (/\d/.test(v)) s++; if (/[^A-Za-z0-9]/.test(v)) s++;
      $("pwMeter").setAttribute("data-score", v ? s : 0);
      $("pwHint").textContent = !v ? "Use 8+ characters with a mix of letters, numbers & symbols." : ["Too weak", "Weak", "Okay", "Good", "Strong — nice!"][s];
    });

    var note = function (id, txt, ok) { $(id).textContent = txt; $(id).className = "enq-note " + (ok ? "is-ok" : "is-err"); };
    $("loginForm").addEventListener("submit", function (e) {
      e.preventDefault();
      if (!validate(this)) return note("loginNote", "Please enter your email and password.");
      var id = this.username.value.trim().toLowerCase(), all = users();
      var u = all[id] || Object.keys(all).map(function (k) { return all[k]; }).filter(function (x) { return (x.display || "").toLowerCase() === id; })[0];
      if (!u) return note("loginNote", "We couldn’t find an account with that email. Try registering instead.");
      if (u.pass && u.pass !== this.password.value) return note("loginNote", "That password isn’t right. Try again or reset it.");
      store.set("dotnut-session", u.email); location.hash = "dashboard"; route();
      D.toast("Welcome back, " + (u.first || "friend") + "!");
    });
    $("registerForm").addEventListener("submit", function (e) {
      e.preventDefault();
      if (!validate(this)) return note("registerNote", "Please complete the highlighted fields (password: 8+ characters).");
      var email = this.email.value.trim().toLowerCase();
      if (users()[email]) return note("registerNote", "An account with this email already exists — please log in.");
      saveUser({ email: email, first: this.first_name.value.trim(), last: this.last_name.value.trim(), display: this.first_name.value.trim(), pass: this.password.value, created: Date.now(), billing: {}, shipping: {} });
      store.set("dotnut-session", email); location.hash = "dashboard"; route();
      D.toast("Account created — welcome to Dot Nut!");
    });
    $("lostForm").addEventListener("submit", function (e) {
      e.preventDefault();
      if (!validate(this)) return note("lostNote", "Please enter a valid email.");
      note("lostNote", "If an account exists for that email, a reset link is on its way. Check your inbox.", true);
    });
    $("logout").addEventListener("click", function () {
      store.set("dotnut-session", null); location.hash = "login"; route(); D.toast("You’ve been logged out");
      $$(".ph-account").forEach(function (a) { a.classList.remove("is-in"); });
    });

    /* --- dashboard views --- */
    var statusCls = function (s) { return s === "Completed" ? "is-ok" : s === "Cancelled" ? "is-bad" : "is-wait"; };
    function ordersTable(list) {
      if (!list.length) return '<div class="dash-empty"><img src="images/friends/cta-almond.webp" alt="" width="381" height="698"><p><b>No orders yet.</b> Your first jar is waiting.</p><a class="btn btn--primary btn--sm" href="retail.html#range">Browse products ' + ARROW + "</a></div>";
      return '<div class="otable" role="table"><div class="otable-row otable-head" role="row"><span>Order</span><span>Date</span><span>Status</span><span>Items</span><span></span></div>' +
        list.slice().reverse().map(function (o) {
          var n = o.items.reduce(function (s, it) { return s + it.qty; }, 0);
          return '<div class="otable-row" role="row"><span class="otable-n"><b>#' + o.n + '</b><span class="otable-imgs">' + o.items.slice(0, 3).map(function (it) { return '<img src="' + it.img + '" alt="" width="34" height="34">'; }).join("") + "</span></span>" +
            "<span>" + fmtDate(o.t) + '</span><span><em class="status ' + statusCls(o.status) + '">' + o.status + "</em></span><span>" + n + " item" + (n > 1 ? "s" : "") + '</span><span><a class="btn btn--outline btn--sm" href="#order/' + o.n + '">View</a></span></div>';
        }).join("") + "</div>";
    }
    function myOrders(u) { return orders().filter(function (o) { return o.account === u.email || o.email === u.email; }); }
    function addrBlock(a) {
      if (!a || !a.addr) return '<p class="addr-none">You haven’t set up this address yet.</p>';
      return "<address>" + esc((a.first || "") + " " + (a.last || "")) + (a.company ? "<br>" + esc(a.company) : "") + "<br>" + esc(a.addr) + "<br>" + esc((a.city || "") + " " + (a.state || "") + " " + (a.post || "")) + (a.phone ? "<br>" + esc(a.phone) : "") + "</address>";
    }

    function renderDash(view, arg) {
      var u = session();
      var initials = ((u.first || "")[0] || "") + ((u.last || "")[0] || "");
      $("dashAvatar").textContent = (initials || u.email[0]).toUpperCase();
      $("dashName").textContent = ((u.first || "") + " " + (u.last || "")).trim() || "Dot Nut friend";
      $("dashEmail").textContent = u.email;
      $$("[data-view-link]").forEach(function (a) {
        var on = a.getAttribute("data-view-link") === view || (view === "order" && a.getAttribute("data-view-link") === "orders") || (view === "edit-address" && a.getAttribute("data-view-link") === "addresses");
        a.classList.toggle("is-on", on); if (on) a.setAttribute("aria-current", "page"); else a.removeAttribute("aria-current");
      });
      $$(".dash-view").forEach(function (v) { v.hidden = v.getAttribute("data-view") !== view; });
      var mine = myOrders(u);

      if (view === "dashboard") {
        var h = new Date().toLocaleString("en-AU", { timeZone: "Australia/Sydney", hour: "numeric", hour12: false });
        $("dashGreet").textContent = h < 12 ? "Good morning" : h < 18 ? "Good afternoon" : "Good evening";
        $("dashFirst").textContent = u.first || "friend";
        $("stOrders").textContent = mine.length; $("stWish").textContent = D.wishes().length; $("stCart").textContent = itemCount();
        $("dashRecent").innerHTML = ordersTable(mine.slice(-3));
      }
      if (view === "orders") $("ordersList").innerHTML = ordersTable(mine);
      if (view === "order") {
        var o = mine.filter(function (x) { return String(x.n) === arg; })[0];
        $("orderDetail").innerHTML = !o ? "<p>Order not found.</p>" :
          '<div class="od-head"><h1 class="dash-title">Order #' + o.n + '</h1><em class="status ' + statusCls(o.status) + '">' + o.status + '</em></div>' +
          '<p class="dash-lead">Placed on ' + fmtDate(o.t) + " · " + esc(o.method) + "</p>" +
          '<ul class="co-items od-items">' + o.items.map(function (it) {
            return '<li><span class="co-thumb"><img src="' + it.img + '" alt="" width="56" height="56"><b>' + it.qty + '</b></span><span><a href="' + C.url(it.slug) + '"><b>' + it.title + "</b></a>" + (it.variant ? "<small>" + esc(it.variant) + "</small>" : "") + '</span><button class="btn btn--outline btn--sm" type="button" data-reorder="' + it.slug + '" data-variant="' + esc(it.variant) + '" data-qty="' + it.qty + '">Buy again</button></li>';
          }).join("") + '</ul><div class="sum-total"><span>Total</span><b>Price on request</b></div>' +
          '<div class="addr-grid"><div class="addr-card"><p class="dash-h">Billing address</p>' + addrBlock(o.billing) + '</div><div class="addr-card"><p class="dash-h">Shipping address</p>' + addrBlock(o.shipping) + "</div></div>" +
          (o.note ? '<p class="od-note"><b>Your note:</b> ' + esc(o.note) + "</p>" : "");
      }
      if (view === "wishlist") {
        var w = D.wishes().map(C.get).filter(Boolean);
        $("wishGrid").innerHTML = w.length ? w.map(card).join("") : '<div class="dash-empty"><img src="images/friends/cta-fig.webp" alt="" width="627" height="684"><p><b>No favourites yet.</b> Tap the heart on any product to save it here.</p><a class="btn btn--primary btn--sm" href="retail.html#range">Find favourites ' + ARROW + "</a></div>";
        $("wishGrid").classList.toggle("pcards", !!w.length);
      }
      if (view === "addresses") {
        $("addrGrid").innerHTML = ["billing", "shipping"].map(function (k) {
          return '<div class="addr-card"><div class="dash-block-head"><p class="dash-h">' + (k === "billing" ? "Billing" : "Shipping") + ' address</p><a class="link-arrow" href="#edit-address/' + k + '">' + (u[k] && u[k].addr ? "Edit" : "Add") + " " + ARROW + "</a></div>" + addrBlock(u[k]) + "</div>";
        }).join("");
      }
      if (view === "edit-address") {
        var kind = arg === "shipping" ? "shipping" : "billing", a = u[kind] || {}, f = $("addrForm");
        $("addrTitle").textContent = (kind === "billing" ? "Billing" : "Shipping") + " address";
        f.setAttribute("data-kind", kind);
        ["first", "last", "company", "addr", "city", "state", "post", "phone"].forEach(function (k) { if (f[k]) f[k].value = a[k] || (k === "first" ? u.first || "" : k === "last" ? u.last || "" : k === "state" ? "ACT" : ""); });
        f.querySelector("[data-billing-only]").hidden = kind !== "billing";
      }
      if (view === "account-details") {
        var df = $("detailsForm");
        df.first.value = u.first || ""; df.last.value = u.last || ""; df.display.value = u.display || ""; df.email.value = u.email;
      }
    }

    $("addrForm").addEventListener("submit", function (e) {
      e.preventDefault(); if (!validate(this)) return;
      var u = session(), f = this, a = {};
      ["first", "last", "company", "addr", "city", "state", "post", "phone"].forEach(function (k) { if (f[k]) a[k] = f[k].value.trim(); });
      u[f.getAttribute("data-kind")] = a; saveUser(u);
      D.toast("Address saved"); location.hash = "addresses";
    });
    $("detailsForm").addEventListener("submit", function (e) {
      e.preventDefault(); if (!validate(this)) return;
      var u = session(), f = this, oldEmail = u.email;
      if ($("dPass1").value) {
        if (u.pass && $("dPass0").value !== u.pass) { D.toast("Current password is incorrect"); $("dPass0").focus(); return; }
        if ($("dPass1").value.length < 8) { D.toast("New password needs 8+ characters"); $("dPass1").focus(); return; }
        u.pass = $("dPass1").value;
      }
      u.first = f.first.value.trim(); u.last = f.last.value.trim(); u.display = f.display.value.trim(); u.email = f.email.value.trim().toLowerCase();
      if (u.email !== oldEmail) { var all = users(); delete all[oldEmail]; store.set("dotnut-users", all); store.set("dotnut-session", u.email); }
      saveUser(u); $("dPass0").value = $("dPass1").value = "";
      D.toast("Account details saved"); renderDash("account-details");
    });
    document.addEventListener("click", function (e) {
      var r = e.target.closest("[data-reorder]"); if (!r) return;
      var p = C.get(r.getAttribute("data-reorder")); if (!p) return;
      D.add({ id: p.slug, slug: p.slug, title: p.name, img: p.img, variant: r.getAttribute("data-variant") }, +r.getAttribute("data-qty") || 1);
    });
    document.addEventListener("dotnut:wish", function () { if (session() && /wishlist|dashboard/.test(location.hash)) route(); });

    function route() {
      var h = location.hash.replace("#", ""), parts = h.split("/"), u = session();
      if (!u) {
        authView.hidden = false; dashView.hidden = true;
        document.title = "My account — Dot Nut";
        authMode(parts[0] === "register" ? "register" : parts[0] === "lost-password" ? "lost" : "login");
        return;
      }
      authView.hidden = true; dashView.hidden = false;
      var views = ["dashboard", "orders", "order", "wishlist", "addresses", "edit-address", "account-details"];
      var v = views.indexOf(parts[0]) > -1 ? parts[0] : "dashboard";
      renderDash(v, parts[1]);
      document.title = ({ dashboard: "My account", orders: "Orders", order: "Order", wishlist: "Favourites", addresses: "Addresses", "edit-address": "Edit address", "account-details": "Account details" })[v] + " — Dot Nut";
      window.scrollTo(0, 0);
    }
    window.addEventListener("hashchange", route);
    route();
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(function () { if (!authView.hidden) authMode($("registerForm").hidden ? ($("lostForm").hidden ? "login" : "lost") : "register"); });
  })();
})();
