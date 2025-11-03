(function () {
  // Simple animation driver to mimic Framer Motion entrance and floating loops.
  // Uses data-animate and data-loop-float attributes added to theme template parts.

  // Mark page as JS-enabled for scoped CSS rules (prevents FOUC/white screen when no JS)
  try {
    document.documentElement.classList.add('skweela-js');
  } catch (e) {
    // ignore
  }

  function onReady(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  function applyEntrance(el, opts) {
    // opts: {delay, duration, y}
    const delay = (opts && opts.delay) || parseFloat(getComputedStyle(el).getPropertyValue('--delay')) || 0;
    const y = (opts && opts.y) || 30;

    // prefer CSS-driven animations: add base helper class if missing
    const name = el.getAttribute('data-animate') || '';
    // Map common presets to helper classes
    if (name === 'fade-up' || name === 'fade-up-lg') {
      el.classList.add('fade-up');
    } else if (name === 'fade-in') {
      el.classList.add('fade-in-0');
    } else {
      el.classList.add('animate-in');
    }

    // If the element already has inline transition-delay or --skw-delay, respect it; otherwise set via style
    if (!el.style.getPropertyValue('--skw-delay')) {
      el.style.setProperty('--skw-delay', delay + 's');
    }

    // when in view, toggle visibility classes
    const io = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          entry.target.classList.remove('is-hidden');
          observer.unobserve(entry.target);
        }
      });
    }, {threshold: 0.12});

    io.observe(el);
  }

  function initEntrances() {
    document.querySelectorAll('[data-animate]').forEach((el) => {
      const name = el.getAttribute('data-animate');
      // Support simple presets used in React: fade-up -> y:30; fade-in -> y:0
      const delayAttr = el.getAttribute('data-delay');
      const delay = delayAttr ? parseFloat(delayAttr) : (el.style.transitionDelay ? parseFloat(el.style.transitionDelay) : 0);
      const opts = { delay };
      if (name === 'fade-up' || name === 'fade-up-lg') opts.y = 30;
      if (name === 'fade-in') opts.y = 0;
      applyEntrance(el, opts);
    });
  }

  function initFloats() {
    const floats = document.querySelectorAll('[data-loop-float]');
    floats.forEach((el, i) => {
      // choose durations similar to the React app (3s and 4s) and stagger
      const dur = (i % 2 === 0) ? 4 : 3;
      el.style.animation = `skweela-float ${dur}s ease-in-out ${i * 0.2}s infinite`;
      el.style.willChange = 'transform';
      el.classList.add('loop-float');
    });

    // define keyframes if not present
    if (!document.getElementById('skweela-float-keyframes')) {
      const style = document.createElement('style');
      style.id = 'skweela-float-keyframes';
      style.textContent = `@keyframes skweela-float { 0% { transform: translateY(-8px); } 50% { transform: translateY(8px); } 100% { transform: translateY(-8px); } }`;
      document.head.appendChild(style);
    }
  }

  function initHoverScales() {
    document.querySelectorAll('.group .group-hover\\:scale-105, .group-hover\\:scale-105').forEach((el) => {
      // nothing to do; CSS handles hover transforms via existing classes
    });
  }

  onReady(function () {
    try {
      initEntrances();
      initFloats();
      initHoverScales();
      initMobileMenu();
      // start scroll indicator animation (if present)
      document.querySelectorAll('.scroll-dot-anim').forEach(el => { el.classList.add('scroll-dot-anim'); });
      // Expose for debugging
      window.skweelaAnimations = { initEntrances, initFloats };
    } catch (e) {
      console.error('Skweela animation init failed', e);
    }
  });

  // Mobile menu toggle: shows/hides #skweela-mobile-nav
  function initMobileMenu() {
    var toggle = document.getElementById('skweela-mobile-toggle');
    var menu = document.getElementById('skweela-mobile-nav');
    if (!toggle || !menu) return;

    function openMenu() {
      menu.classList.remove('hidden');
      toggle.setAttribute('aria-expanded', 'true');
      document.documentElement.style.overflow = 'hidden';
    }

    function closeMenu() {
      menu.classList.add('hidden');
      toggle.setAttribute('aria-expanded', 'false');
      document.documentElement.style.overflow = '';
    }

    toggle.addEventListener('click', function (e) {
      var expanded = toggle.getAttribute('aria-expanded') === 'true';
      if (expanded) closeMenu(); else openMenu();
    });

    // Close on click of any link inside the mobile menu
    menu.addEventListener('click', function (e) {
      if (e.target && e.target.closest('a')) {
        closeMenu();
      }
    });

    // Close on outside click
    document.addEventListener('click', function (e) {
      if (!menu.contains(e.target) && !toggle.contains(e.target)) {
        closeMenu();
      }
    });

    // Close on Escape key
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeMenu();
    });
  }
})();
