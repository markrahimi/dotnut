/* =============================================================
   DOT NUT — v3 home interactions (vanilla JS, no libraries)
   1. Intro: the dot drops, splashes, and NUT builds itself
   2. Logo docking: on scroll the logo flies into the header
   3. Full-screen menu
   4. Reveal-on-scroll
   5. Story: pinned horizontal journey (desktop)
   ============================================================= */
(function () {
  "use strict";

  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var body = document.body;
  var $ = function (id) { return document.getElementById(id); };
  var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };
  var lerp = function (a, b, t) { return a + (b - a) * t; };
  var easeInOut = function (t) { return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2; };

  /* -----------------------------------------------------------
     2. LOGO DOCKING
     ----------------------------------------------------------- */
  var brand = $("brand");
  var heroSlot = $("heroSlot");
  var headerSlot = $("headerSlot");
  var header = $("siteHeader");
  var splash = $("lgSplash");
  var geo = null;

  function measure() {
    var h = heroSlot.getBoundingClientRect();
    var s = headerSlot.getBoundingClientRect();
    geo = {
      heroX: h.left, heroY: h.top + window.scrollY, heroW: h.width,
      headX: s.left, headY: s.top, headW: s.width,
      dist: Math.max(1, window.innerHeight * 0.55)
    };
    brand.style.width = geo.heroW + "px";
    dock();
  }

  function dock() {
    if (!geo) return;
    var p = clamp(window.scrollY / geo.dist, 0, 1);
    var e = easeInOut(p);
    var x = lerp(geo.heroX, geo.headX, e);
    var y = lerp(geo.heroY, geo.headY, e);
    var s = lerp(1, geo.headW / geo.heroW, e);
    brand.style.transform = "translate3d(" + x.toFixed(2) + "px," + y.toFixed(2) + "px,0) scale(" + s.toFixed(4) + ")";
    var d = clamp((p - 0.4) / 0.45, 0, 1);              // header fades in as the logo arrives
    header.style.setProperty("--dock", d.toFixed(3));
    var onGreen = d > 0.5;                                  // logo + menu button switch to cream on the green bar
    brand.classList.toggle("on-green", onGreen);
    header.classList.toggle("on-green", onGreen);
    splash.style.opacity = String(clamp(1 - p * 3, 0, 1));
    brand.classList.toggle("is-docked", p >= 1);
  }

  /* -----------------------------------------------------------
     1. INTRO
     ----------------------------------------------------------- */
  var SVGNS = "http://www.w3.org/2000/svg";
  var DOT = { x: 316.64, y: 445.02, r: 78.64 };
  var IMPACT = { x: DOT.x, y: DOT.y + DOT.r };
  // droplets around the dot: [dx, dy, r] relative to the dot centre — kept left of the N
  var DROPS = [
    [-128, -112, 13], [-205, -38, 9], [-232, 52, 15], [-150, 118, 10], [-58, 150, 7],
    [40, -150, 8], [-40, -178, 11], [118, -112, 9], [-268, -110, 6], [104, 138, 6],
    [-300, 8, 5], [-185, -172, 7]
  ];
  var running = [];

  function anim(el, frames, opts) {
    opts.fill = "both";
    var a = el.animate(frames, opts);
    running.push(a);
    return a;
  }

  function buildDrops() {
    return DROPS.map(function (d) {
      var c = document.createElementNS(SVGNS, "circle");
      c.setAttribute("cx", (DOT.x + d[0]).toFixed(2));
      c.setAttribute("cy", (DOT.y + d[1]).toFixed(2));
      c.setAttribute("r", d[2]);
      c.setAttribute("class", "lg-drop");
      splash.appendChild(c);
      return { el: c, dx: d[0], dy: d[1] };
    });
  }

  function playIntro() {
    var drops = buildDrops();
    var T_FALL = 120, FALL = 1700, IMPACT_AT = T_FALL + FALL * 0.8;
    var spring = "cubic-bezier(.34,1.56,.64,1)";

    // "falling through the hole": the dot starts big enough to fill the whole
    // screen, then closes in like an iris until it is the logo's dot, and lands
    var dot = $("lgDot");
    var r = dot.getBoundingClientRect();
    var cx = r.left + r.width / 2, cy = r.top + r.height / 2;
    var far = Math.max(
      Math.hypot(cx, cy), Math.hypot(window.innerWidth - cx, cy),
      Math.hypot(cx, window.innerHeight - cy), Math.hypot(window.innerWidth - cx, window.innerHeight - cy)
    );
    var S = Math.max(1, (far / (r.width / 2)) * 1.06);
    dot.style.transformOrigin = "50% 50%";
    anim(dot, [
      { transform: "scale(" + S.toFixed(2) + ")", easing: "cubic-bezier(.72,0,.18,1)" },
      { transform: "scale(1, 1)", offset: 0.8, easing: "ease-out" },
      { transform: "scale(1.22, .8)", offset: 0.88, easing: "ease-in-out" },
      { transform: "scale(.95, 1.05)", offset: 0.95, easing: "ease-in-out" },
      { transform: "scale(1, 1)" }
    ], { duration: FALL, delay: T_FALL });
    // green while it falls, brand purple the moment it lands beside NUT
    setTimeout(landDot, IMPACT_AT);
    // the inside of the hole is dark and lightens as we fall out of it
    anim($("lgDotShade"), [
      { opacity: 1 }, { opacity: 1, offset: 0.12 }, { opacity: 0, offset: 0.72 }, { opacity: 0 }
    ], { duration: FALL, delay: T_FALL, easing: "ease-in-out" });
    // the full-screen cover (same dark-centred purple) cross-fades into the huge dot
    var cover = $("introCover");
    if (cover) {
      cover.style.setProperty("--hx", cx.toFixed(1) + "px");
      cover.style.setProperty("--hy", cy.toFixed(1) + "px");
      requestAnimationFrame(function () {
        cover.classList.add("is-leaving");
        setTimeout(removeCover, 380);
      });
    }

    // ripple ring
    var ripple = $("lgRipple");
    ripple.setAttribute("rx", 230); ripple.setAttribute("ry", 34);
    ripple.style.transformBox = "fill-box"; ripple.style.transformOrigin = "center";
    anim(ripple, [
      { transform: "scale(.05)", opacity: 0.7 },
      { transform: "scale(1)", opacity: 0 }
    ], { duration: 750, delay: IMPACT_AT, easing: "cubic-bezier(.2,.7,.3,1)" });

    // droplets fly out from the impact point and land around the dot
    drops.forEach(function (d, i) {
      var fx = IMPACT.x - (DOT.x + d.dx);
      var fy = IMPACT.y - (DOT.y + d.dy);
      anim(d.el, [
        { transform: "translate(" + fx + "px," + fy + "px) scale(.2)", opacity: 0 },
        { transform: "translate(" + (fx * 0.4) + "px," + (fy * 0.4 - 70) + "px) scale(1.2)", opacity: 1, offset: 0.5 },
        { transform: "translate(0,0) scale(1)", opacity: 1 }
      ], { duration: 620 + (i % 4) * 70, delay: IMPACT_AT + (i % 3) * 25, easing: "cubic-bezier(.2,.75,.35,1)" });
    });

    // NUT builds itself
    var L = IMPACT_AT + 140;
    var rise = [{ transform: "scaleY(0)" }, { transform: "scaleY(1.08)", offset: 0.7 }, { transform: "scaleY(1)" }];
    anim($("lgN1"), rise, { duration: 560, delay: L, easing: "cubic-bezier(.2,.8,.3,1)" });
    anim($("lgN3"), rise, { duration: 560, delay: L + 90, easing: "cubic-bezier(.2,.8,.3,1)" });
    $("lgN2").style.transformOrigin = "50% 50%";
    anim($("lgN2"), [{ transform: "scale(0)", opacity: 0 }, { transform: "scale(1)", opacity: 1 }], { duration: 480, delay: L + 200, easing: spring });
    anim($("lgU"), [{ transform: "translateY(160px)", opacity: 0 }, { transform: "translateY(0)", opacity: 1 }], { duration: 620, delay: L + 270, easing: spring });
    anim($("lgT2"), rise, { duration: 560, delay: L + 380, easing: "cubic-bezier(.2,.8,.3,1)" });
    anim($("lgT1"), [
      { transform: "translateY(-220px)", opacity: 0, easing: "cubic-bezier(.55,0,1,.45)" },
      { transform: "translateY(0)", opacity: 1, offset: 0.6, easing: "ease-out" },
      { transform: "translateY(-26px)", offset: 0.8, easing: "ease-in" },
      { transform: "translateY(0)", opacity: 1 }
    ], { duration: 700, delay: L + 460 });
    anim($("lgText"), [{ transform: "translateY(36px)", opacity: 0 }, { transform: "translateY(0)", opacity: 1 }], { duration: 700, delay: L + 640, easing: "cubic-bezier(.22,1,.36,1)" });
    var last = anim($("lgSwoosh"), [{ strokeDashoffset: 1 }, { strokeDashoffset: 0 }], { duration: 650, delay: L + 820, easing: "cubic-bezier(.65,0,.35,1)" });

    last.finished.then(endIntro, endIntro);
    // scrolling during the intro jumps straight to the finished logo
    window.addEventListener("scroll", skipIntro, { passive: true, once: true });
  }

  function landDot() { brand.classList.add("dot-landed"); }
  function removeCover() { var c = $("introCover"); if (c) c.remove(); }
  function skipIntro() { removeCover(); landDot(); running.forEach(function (a) { try { a.finish(); } catch (e) {} }); }
  function endIntro() {
    removeCover();
    landDot();
    body.classList.remove("is-intro");
    body.classList.add("is-ready");
  }

  function startBrand() {
    measure();
    brand.classList.add("is-placed");
    var canAnimate = !reduceMotion && window.scrollY < 10 && typeof brand.animate === "function";
    if (canAnimate) playIntro();
    else { buildDrops(); endIntro(); }
  }

  // wait for the Misproject font so "DOT NUT" never swaps mid-animation
  var fontsReady = document.fonts && document.fonts.load
    ? Promise.race([document.fonts.load('110px "Misproject"'), new Promise(function (r) { setTimeout(r, 1500); })])
    : Promise.resolve();
  fontsReady.then(startBrand, startBrand);
  setTimeout(removeCover, 4000);

  /* -----------------------------------------------------------
     3. MENU
     ----------------------------------------------------------- */
  var menu = $("siteMenu");
  var toggle = $("menuToggle");
  var lastFocus = null;

  function openMenu() {
    lastFocus = document.activeElement;
    menu.hidden = false;
    void menu.offsetWidth;                         // commit the closed state before animating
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
  toggle.addEventListener("click", openMenu);
  menu.querySelectorAll("[data-menu-close]").forEach(function (el) { el.addEventListener("click", closeMenu); });
  document.addEventListener("keydown", function (e) {
    if (!menu.classList.contains("is-open")) return;
    if (e.key === "Escape") { closeMenu(); return; }
    if (e.key === "Tab") {                         // keep focus inside the menu
      var items = menu.querySelectorAll("a, button");
      var first = items[0], last = items[items.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  /* -----------------------------------------------------------
     4. REVEAL
     ----------------------------------------------------------- */
  var reveals = document.querySelectorAll(".reveal");
  if (reduceMotion || !("IntersectionObserver" in window)) {
    reveals.forEach(function (el) { el.classList.add("is-in"); });
  } else {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add("is-in"); io.unobserve(en.target); }
      });
    }, { threshold: 0.18 });
    reveals.forEach(function (el) { io.observe(el); });
  }

  var yearEl = $("footerYear");
  if (yearEl) yearEl.textContent = String(new Date().getFullYear());

  /* -----------------------------------------------------------
     4b. PROMISE — staggered entrance + seamless ribbons
     ----------------------------------------------------------- */
  var promiseItems = document.querySelectorAll(".promise-item, .friend");
  promiseItems.forEach(function (el) {                       // stagger within each list
    var i = Array.prototype.indexOf.call(el.parentNode.children, el);
    el.style.setProperty("--d", (i * 0.12) + "s");
  });
  if (reduceMotion || !("IntersectionObserver" in window)) {
    promiseItems.forEach(function (el) { el.classList.add("is-in"); });
  } else {
    var pio = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add("is-in"); pio.unobserve(en.target); }
      });
    }, { threshold: 0.25 });
    promiseItems.forEach(function (el) { pio.observe(el); });
  }
  // each ribbon track holds its phrase list twice; double it again so the
  // first half is always wider than the screen and the -50% loop is seamless
  document.querySelectorAll(".ribbon-track").forEach(function (t) { t.innerHTML += t.innerHTML; });

  /* -----------------------------------------------------------
     4c. RANGE SWITCH — retail / wholesale tabs
     ----------------------------------------------------------- */
  var switcher = document.querySelector(".products-switch");
  if (switcher) {
    var tabs = Array.prototype.slice.call(switcher.querySelectorAll(".ps-tab"));
    var panels = tabs.map(function (t) { return $(t.getAttribute("aria-controls")); });
    panels.forEach(function (panel) {
      panel.querySelectorAll(".product").forEach(function (el, i) { el.style.setProperty("--i", i); });
    });
    var moveIndicator = function () {
      var active = tabs.filter(function (t) { return t.getAttribute("aria-selected") === "true"; })[0];
      switcher.style.setProperty("--x", (active.offsetLeft) + "px");
      switcher.style.setProperty("--w", active.offsetWidth + "px");
    };
    var select = function (tab, focus) {
      tabs.forEach(function (t, i) {
        var on = t === tab;
        t.setAttribute("aria-selected", String(on));
        t.tabIndex = on ? 0 : -1;
        panels[i].hidden = !on;
        panels[i].classList.remove("is-in");
      });
      var panel = panels[tabs.indexOf(tab)];
      void panel.offsetWidth;                                   // restart the stagger
      panel.classList.add("is-in");
      moveIndicator();
      if (focus) tab.focus();
    };
    tabs.forEach(function (t, i) {
      t.addEventListener("click", function () { select(t); });
      t.addEventListener("keydown", function (e) {
        if (e.key === "ArrowRight" || e.key === "ArrowLeft") {
          e.preventDefault();
          select(tabs[(i + (e.key === "ArrowRight" ? 1 : tabs.length - 1)) % tabs.length], true);
        }
      });
    });
    moveIndicator();
    window.addEventListener("resize", moveIndicator);
    if (document.fonts && document.fonts.ready) document.fonts.ready.then(moveIndicator);
    // first reveal when the section scrolls into view
    if (reduceMotion || !("IntersectionObserver" in window)) panels[0].classList.add("is-in");
    else {
      var rio = new IntersectionObserver(function (entries) {
        if (entries[0].isIntersecting) {
          panels.forEach(function (p) { if (!p.hidden) p.classList.add("is-in"); });
          rio.disconnect();
        }
      }, { threshold: 0.15 });
      rio.observe(switcher.closest(".products"));
    }
  }

  /* -----------------------------------------------------------
     5. STORY — pinned horizontal scroll on wide screens
     ----------------------------------------------------------- */
  var story = $("story");
  var track = $("storyTrack");
  var fill = $("storyFill");
  var sDot = $("storyDot");
  var wide = window.matchMedia("(min-width: 900px)");
  var storyDist = 0;

  function setupStory() {
    var pin = !reduceMotion && wide.matches;
    story.classList.toggle("is-pinned", pin);
    if (!pin) {
      story.style.height = "";
      track.style.transform = "";
      storyDist = 0;
      fill.style.width = "0%"; sDot.style.left = "0%";
      return;
    }
    storyDist = Math.max(0, track.scrollWidth - window.innerWidth);
    story.style.height = (window.innerHeight + storyDist) + "px";
    scrollStory();
  }

  // mobile / reduced motion: the track is a native swipe slider — drive the
  // Kerman → Australia line from its horizontal scroll position
  track.addEventListener("scroll", function () {
    if (storyDist) return;
    var max = track.scrollWidth - track.clientWidth;
    var p = max > 0 ? track.scrollLeft / max : 0;
    fill.style.width = (p * 100) + "%";
    sDot.style.left = (p * 100) + "%";
  }, { passive: true });

  function scrollStory() {
    if (!storyDist) return;
    var p = clamp((window.scrollY - story.offsetTop) / storyDist, 0, 1);
    track.style.transform = "translate3d(" + (-p * storyDist).toFixed(1) + "px,0,0)";
    fill.style.width = (p * 100) + "%";
    sDot.style.left = (p * 100) + "%";
  }

  /* -----------------------------------------------------------
     scroll / resize wiring (one rAF per frame)
     ----------------------------------------------------------- */
  var ticking = false;
  window.addEventListener("scroll", function () {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(function () { dock(); scrollStory(); ticking = false; });
  }, { passive: true });

  var resizeTimer;
  window.addEventListener("resize", function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function () { setupStory(); measure(); }, 120);
  });

  setupStory();
  window.addEventListener("load", function () { setupStory(); measure(); });
})();
