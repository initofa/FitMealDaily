(function () {
  var nav = document.getElementById("lpNav");
  var burger = document.getElementById("lpBurger");
  var drawer = document.getElementById("lpDrawer");
  var hero = document.getElementById("beranda");
  var reduced = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  function syncScroll() {
    var y = window.scrollY || window.pageYOffset || 0;
    if (nav) {
      nav.classList.toggle("is-scrolled", y > 24);
    }
    if (hero && !reduced) {
      hero.style.setProperty("--sy", Math.min(y, 420) + "px");
    }
  }

  window.addEventListener("scroll", syncScroll, { passive: true });
  syncScroll();

  if (burger && drawer) {
    burger.addEventListener("click", function () {
      var open = drawer.hasAttribute("hidden");
      if (open) {
        drawer.removeAttribute("hidden");
      } else {
        drawer.setAttribute("hidden", "");
      }
      burger.setAttribute("aria-expanded", open ? "true" : "false");
    });

    drawer.querySelectorAll("a").forEach(function (a) {
      a.addEventListener("click", function () {
        drawer.setAttribute("hidden", "");
        burger.setAttribute("aria-expanded", "false");
      });
    });
  }

  if (hero && !reduced && window.matchMedia("(pointer: fine)").matches) {
    hero.addEventListener("pointermove", function (e) {
      var r = hero.getBoundingClientRect();
      var dx = ((e.clientX - r.left) / Math.max(1, r.width) - 0.5) * 2;
      var dy = ((e.clientY - r.top) / Math.max(1, r.height) - 0.5) * 2;
      hero.style.setProperty("--px", (dx * 14).toFixed(1) + "px");
      hero.style.setProperty("--py", (dy * 10).toFixed(1) + "px");
    });

    hero.addEventListener("pointerleave", function () {
      hero.style.setProperty("--px", "0px");
      hero.style.setProperty("--py", "0px");
    });
  }

  /* Hero carousel */
  if (hero) {
    var slides = [].slice.call(hero.querySelectorAll(".hs-slide"));
    var dots = [].slice.call(hero.querySelectorAll(".hs-dots button"));
    var bar = hero.querySelector(".hs-bar i");
    var DUR = 6000, idx = 0, paused = false, t0 = performance.now(), sisa = DUR;

    function showSlide(n) {
      if (!slides.length) return;
      idx = (n + slides.length) % slides.length;
      hero.setAttribute("data-s", String(idx));
      slides.forEach(function (s, k) { s.classList.toggle("on", k === idx); });
      dots.forEach(function (d, k) {
        d.classList.toggle("on", k === idx);
        d.setAttribute("aria-selected", k === idx ? "true" : "false");
      });
      sisa = DUR;
      t0 = performance.now();
    }

    function stepSlide(now) {
      if (!paused && !reduced && bar && slides.length > 1) {
        var el = now - t0;
        bar.style.transform = "scaleX(" + Math.min(el / DUR, 1) + ")";
        if (el >= DUR) {
          showSlide(idx + 1);
        }
      } else {
        t0 = now - (DUR - sisa);
      }
      sisa = DUR - (now - t0);
      requestAnimationFrame(stepSlide);
    }

    var prevBtn = hero.querySelector(".hs-nav.prev");
    var nextBtn = hero.querySelector(".hs-nav.next");
    if (prevBtn) prevBtn.addEventListener("click", function () { showSlide(idx - 1); });
    if (nextBtn) nextBtn.addEventListener("click", function () { showSlide(idx + 1); });
    dots.forEach(function (d, k) { d.addEventListener("click", function () { showSlide(k); }); });
    hero.addEventListener("mouseenter", function () { paused = true; });
    hero.addEventListener("mouseleave", function () { paused = false; });
    document.addEventListener("visibilitychange", function () { paused = document.hidden; });

    showSlide(0);
    if (slides.length > 1) requestAnimationFrame(stepSlide);
  }

  /* Parallax elements */
  var pEls = [].slice.call(document.querySelectorAll("[data-parallax]"));
  var ticking = false;
  function updateParallax() {
    ticking = false;
    var vh = window.innerHeight || 800;
    pEls.forEach(function (el) {
      var ref = el.closest("section") || el.parentElement;
      if (!ref) return;
      var r = ref.getBoundingClientRect();
      if (r.bottom < -220 || r.top > vh + 220) return;
      var factor = parseFloat(el.getAttribute("data-parallax")) || 0;
      var y = (r.top + r.height / 2 - vh / 2) * -factor;
      el.style.transform = "translate3d(0, " + y.toFixed(1) + "px, 0)";
    });
  }

  if (!reduced && pEls.length) {
    window.addEventListener("scroll", function () {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(updateParallax);
      }
    }, { passive: true });
    window.addEventListener("resize", updateParallax);
    updateParallax();
  }

  /* ============================================================
   * SCROLL REVEAL: PUDAR → NORMAL
   * - Mendukung .reveal + .is-in
   * - Delay bertahap otomatis (index * step) via CSS var --reveal-delay
   * - Re-reveal saat elemen kembali masuk viewport (opsional)
   * - Fallback untuk browser tanpa IntersectionObserver
   * - Hormati prefers-reduced-motion
   * ============================================================ */
  var revEls = [].slice.call(document.querySelectorAll(".reveal"));

  function applyAutoDelay() {
    // Beri delay bertahap untuk elemen yang tidak set --reveal-delay manual
    var groups = {};
    revEls.forEach(function (el) {
      var parent = el.parentElement;
      if (!parent) return;
      var key = parent;
      if (!groups[key]) groups[key] = 0;
      // Hanya beri delay otomatis bila belum ada delay manual
      if (!el.style.getPropertyValue("--reveal-delay")) {
        var step = parseInt(el.getAttribute("data-reveal-step") || "90", 10);
        el.style.setProperty("--reveal-delay", (groups[key] * step) + "ms");
      }
      groups[key] += 1;
    });
  }

  function revealNow(el) {
    if (!el || el.classList.contains("is-in")) return;
    el.classList.add("is-in");
  }

  if (revEls.length) {
    applyAutoDelay();

    if ("IntersectionObserver" in window && !reduced) {
      // Re-reveal: elemen bisa memudar lagi saat keluar viewport (halus)
      var reReveal = document.body.hasAttribute("data-reveal-repeat");

      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            revealNow(entry.target);
            if (!reReveal) io.unobserve(entry.target);
          } else if (reReveal && entry.target.classList.contains("is-in")) {
            entry.target.classList.remove("is-in");
          }
        });
      }, { threshold: 0.12, rootMargin: "0px 0px -40px 0px" });

      revEls.forEach(function (el) { io.observe(el); });
    } else {
      // Fallback: langsung tampil
      revEls.forEach(revealNow);
    }
  }

  /* Active nav link spy */
  var spyLinks = [].slice.call(document.querySelectorAll(".lp-float-links [data-spy]"));
  var spySecs = spyLinks.map(function (a) { return document.getElementById(a.getAttribute("data-spy")); });
  function updateSpy() {
    var y = (window.scrollY || 0) + 130;
    var cur = 0;
    spySecs.forEach(function (s, k) {
      if (s && s.offsetTop <= y) cur = k;
    });
    spyLinks.forEach(function (a, k) {
      a.classList.toggle("on", k === cur);
    });
  }
  if (spyLinks.length) {
    window.addEventListener("scroll", updateSpy, { passive: true });
    updateSpy();
  }
})();

/* Conveyor belt: jalan otomatis & berhenti saat di-hover */
document.querySelectorAll("[data-belt-auto]").forEach(function (box) {
  var statusEl = box.querySelector("[data-belt-status]");
  var track = box.querySelector("[data-belt-track]");
  if (!track) return;

  var itemCount = track.querySelectorAll(".fm-plate").length / 2;
  if (itemCount > 0) {
    var sec = Math.max(18, Math.min(48, itemCount * 4.5));
    track.style.setProperty("--belt-duration", sec + "s");
  }

  function setPausedState(paused) {
    box.classList.toggle("is-paused", paused);
    if (statusEl) {
      statusEl.textContent = paused
        ? "Dijeda saat di-hover · Klik paket untuk melihat detail"
        : "Berjalan otomatis · Arahkan kursor untuk berhenti";
    }
  }

  box.addEventListener("pointerenter", function () { setPausedState(true); });
  box.addEventListener("pointerleave", function () { setPausedState(false); });
  box.addEventListener("focusin", function () { setPausedState(true); });
  box.addEventListener("focusout", function () { setPausedState(false); });
});
