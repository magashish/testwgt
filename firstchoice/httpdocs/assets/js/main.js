/* ==========================================================
   FIRST CHOICE PAINTING — main.js
   ========================================================== */

(function () {
  'use strict';

  const header  = document.getElementById('siteHeader');
  const mainNav = document.getElementById('mainNav');


  // ── Topbar hide + navbar scroll state + logo shrink ─────
  function onScroll() {
    if (!header || !mainNav) return;

    if (window.scrollY > 60) {
      mainNav.classList.add('scrolled');
      header.classList.add('scrolled');
    } else {
      mainNav.classList.remove('scrolled');
      header.classList.remove('scrolled');
    }
  }

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();


  // ── Back to top ─────────────────────────────────────────
  const btt = document.getElementById('backToTop');

  if (btt) {
    window.addEventListener('scroll', function () {
      btt.classList.toggle('visible', window.scrollY > 500);
    }, { passive: true });

    btt.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
      btt.blur();
    });
  }


  // ── Scroll animations (IntersectionObserver) ────────────
  const fadeEls = document.querySelectorAll('.fade-up');

  if ('IntersectionObserver' in window && fadeEls.length) {
    const io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('in-view');
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -40px 0px' }
    );

    fadeEls.forEach(function (el) { io.observe(el); });
  } else {
    fadeEls.forEach(function (el) { el.classList.add('in-view'); });
  }


  // ── Hero background pan-on-load ──────────────────────────
  const heroBg = document.querySelector('.hero-bg');
  if (heroBg) {
    var bgUrl = getComputedStyle(heroBg).backgroundImage.match(/url\(["']?([^"')]+)["']?\)/);
    if (bgUrl) {
      var img = new Image();
      img.onload = function () { heroBg.classList.add('loaded'); };
      img.src = bgUrl[1];
    }
  }


  // ── Before / After slider ───────────────────────────────
  document.querySelectorAll('.ba-container').forEach(function (container) {
    var range   = container.querySelector('.ba-range');
    var before  = container.querySelector('.ba-before-layer');
    var divider = container.querySelector('.ba-divider');
    var handle  = container.querySelector('.ba-handle');

    if (!range || !before || !divider) return;

    function updateSlider(val) {
      var pct = Math.max(0, Math.min(100, Number(val)));
      before.style.clipPath = 'inset(0 ' + (100 - pct) + '% 0 0)';
      divider.style.left    = pct + '%';
      if (handle) handle.style.left = pct + '%';
      range.setAttribute('aria-valuenow', Math.round(pct));
    }

    range.addEventListener('input', function (e) {
      updateSlider(e.target.value);
    });

    container.addEventListener('pointermove', function (e) {
      if (e.buttons !== 1 && e.pointerType !== 'touch') return;
      var rect = container.getBoundingClientRect();
      var pct  = ((e.clientX - rect.left) / rect.width) * 100;
      range.value = pct;
      updateSlider(pct);
    });

    container.addEventListener('keydown', function (e) {
      var val = Number(range.value);
      if (e.key === 'ArrowLeft')  val -= 2;
      if (e.key === 'ArrowRight') val += 2;
      if (e.key === 'Home')       val = 0;
      if (e.key === 'End')        val = 100;
      if (['ArrowLeft','ArrowRight','Home','End'].includes(e.key)) {
        e.preventDefault();
        range.value = val;
        updateSlider(val);
      }
    });

    updateSlider(range.value || 50);
  });


  // ── Gallery filter tabs ──────────────────────────────────
  document.querySelectorAll('.gallery-filter-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var filter = btn.dataset.filter;

      btn.closest('.gallery-filter').querySelectorAll('.gallery-filter-btn').forEach(function (b) {
        b.classList.remove('active');
        b.setAttribute('aria-pressed', 'false');
      });
      btn.classList.add('active');
      btn.setAttribute('aria-pressed', 'true');

      var grid = btn.closest('.section-gallery').querySelector('.gallery-grid');
      if (!grid) return;

      grid.querySelectorAll('.gallery-item').forEach(function (item) {
        var cat  = item.dataset.category || 'all';
        var show = filter === 'all' || cat === filter;
        item.style.display = show ? '' : 'none';
      });
    });
  });


  // ── Smooth scroll for anchor links ──────────────────────
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      var target = document.querySelector(anchor.getAttribute('href'));
      if (!target) return;
      e.preventDefault();
      var headerH = header ? header.offsetHeight : 0;
      var top = target.getBoundingClientRect().top + window.scrollY - headerH - 16;
      window.scrollTo({ top: top, behavior: 'smooth' });
    });
  });

})();
