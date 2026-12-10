/**
 * RajTech BD Limited — Theme Scripts
 * Zero-dependency, 60/120fps vanilla JavaScript:
 * - Below-the-fold scroll reveals & metric counters
 * - Liquid-Filling Scroll Choreography engine (rAF damped lerp)
 * - Accessible mobile drawer, FAQ & Career accordions
 * - Scroll-responsive architectural navbar
 */

(function () {
  'use strict';

  function initRajTechTheme() {
    const prefersReducedMotion =
      window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // 1. Minimalist Scroll Reveal Observer (below-the-fold elements only)
    const revealElements = document.querySelectorAll('.reveal');
    if (!prefersReducedMotion && 'IntersectionObserver' in window && revealElements.length > 0) {
      const revealObserver = new IntersectionObserver(
        (entries, observer) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              entry.target.classList.add('active');
              observer.unobserve(entry.target);
            }
          });
        },
        {
          threshold: 0.08,
          rootMargin: '0px 0px -24px 0px'
        }
      );

      revealElements.forEach(el => revealObserver.observe(el));
    } else {
      revealElements.forEach(el => el.classList.add('active'));
    }

    // 2. Stat Counter Animation (rAF-driven for silky 60/120fps)
    const countElements = document.querySelectorAll('.count-up');
    if (!prefersReducedMotion && 'IntersectionObserver' in window && countElements.length > 0) {
      const countObserver = new IntersectionObserver(
        (entries, observer) => {
          entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const targetVal = parseFloat(el.getAttribute('data-target'));
            if (isNaN(targetVal)) return;

            const suffix = el.getAttribute('data-suffix') || '';
            const prefix = el.getAttribute('data-prefix') || '';
            const isFloat = targetVal % 1 !== 0;
            const duration = 950;
            const startTime = performance.now();

            const tick = now => {
              const elapsed = Math.min((now - startTime) / duration, 1);
              const eased = 1 - Math.pow(1 - elapsed, 3);
              const current = targetVal * eased;
              const formatted = isFloat ? current.toFixed(1) : Math.round(current).toString();
              el.textContent = prefix + formatted + suffix;
              if (elapsed < 1) {
                window.requestAnimationFrame(tick);
              } else {
                el.textContent = prefix + (isFloat ? targetVal.toFixed(1) : Math.round(targetVal)) + suffix;
              }
            };

            window.requestAnimationFrame(tick);
            observer.unobserve(el);
          });
        },
        { threshold: 0.35 }
      );

      countElements.forEach(el => countObserver.observe(el));
    }

    // 3. Liquid-Filling Scroll Choreography Engine (rAF + exponential lerp damping)
    const liquidTextEls = Array.from(document.querySelectorAll('.liquid-text, [data-liquid-text]'));
    const liquidRailEls = Array.from(document.querySelectorAll('.liquid-rail, .liquid-rail-x, [data-liquid-rail]'));

    if (!prefersReducedMotion && (liquidTextEls.length > 0 || liquidRailEls.length > 0)) {
      document.documentElement.classList.add('liquid-ready');

      const textItems = liquidTextEls.map(el => ({
        el,
        current: 0,
        target: 0
      }));

      const railItems = liquidRailEls.map(el => ({
        el,
        container: el.closest('[data-liquid-section]') || el.parentElement || el,
        current: 0,
        target: 0
      }));

      let liquidRafId = null;

      const computeTargets = () => {
        const vh = window.innerHeight || 800;

        textItems.forEach(item => {
          const rect = item.el.getBoundingClientRect();
          // Start filling as heading enters bottom 94% of viewport, reach 100% by 46%
          const startY = vh * 0.94;
          const endY = vh * 0.46;
          const raw = (startY - rect.top) / Math.max(1, startY - endY);
          item.target = Math.max(0.14, Math.min(1, raw));
        });

        railItems.forEach(item => {
          const rect = item.container.getBoundingClientRect();
          const startY = vh * 0.85;
          const endY = vh * 0.25;
          const totalTravel = Math.max(120, rect.height + (startY - endY) * 0.35);
          const raw = (startY - rect.top) / totalTravel;
          item.target = Math.max(0, Math.min(1, raw));
        });
      };

      const stepLiquid = () => {
        let needsNextFrame = false;

        textItems.forEach(item => {
          const diff = item.target - item.current;
          if (Math.abs(diff) > 0.002) {
            item.current += diff * 0.14;
            needsNextFrame = true;
          } else {
            item.current = item.target;
          }
          item.el.style.setProperty('--liquid-fill', (item.current * 100).toFixed(2) + '%');
        });

        railItems.forEach(item => {
          const diff = item.target - item.current;
          if (Math.abs(diff) > 0.002) {
            item.current += diff * 0.12;
            needsNextFrame = true;
          } else {
            item.current = item.target;
          }
          item.el.style.setProperty('--rail-fill', item.current.toFixed(4));
        });

        if (needsNextFrame) {
          liquidRafId = window.requestAnimationFrame(stepLiquid);
        } else {
          liquidRafId = null;
        }
      };

      const scheduleLiquid = () => {
        computeTargets();
        if (liquidRafId === null) {
          liquidRafId = window.requestAnimationFrame(stepLiquid);
        }
      };

      // Initialize immediately to avoid flash
      computeTargets();
      textItems.forEach(item => {
        item.current = item.target;
        item.el.style.setProperty('--liquid-fill', (item.current * 100).toFixed(2) + '%');
      });
      railItems.forEach(item => {
        item.current = item.target;
        item.el.style.setProperty('--rail-fill', item.current.toFixed(4));
      });

      window.addEventListener('scroll', scheduleLiquid, { passive: true });
      window.addEventListener('resize', scheduleLiquid, { passive: true });
    }

    // 4. Mobile Navigation Drawer Toggle (with ARIA & Escape key support)
    const mobileToggleBtn = document.getElementById('mobile-menu-toggle');
    const mobileMenuDrawer = document.getElementById('mobile-menu-drawer');
    const mobileMenuOverlay = document.getElementById('mobile-menu-overlay');
    const mobileCloseBtn = document.getElementById('mobile-menu-close');

    function setMobileMenuOpen(open) {
      if (!mobileMenuDrawer) return;
      mobileMenuDrawer.classList.toggle('hidden', !open);
      if (mobileMenuOverlay) mobileMenuOverlay.classList.toggle('hidden', !open);
      if (mobileToggleBtn) mobileToggleBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.style.overflow = open ? 'hidden' : '';
    }

    function toggleMobileMenu() {
      if (!mobileMenuDrawer) return;
      setMobileMenuOpen(mobileMenuDrawer.classList.contains('hidden'));
    }

    if (mobileToggleBtn) mobileToggleBtn.addEventListener('click', toggleMobileMenu);
    if (mobileMenuOverlay) mobileMenuOverlay.addEventListener('click', () => setMobileMenuOpen(false));
    if (mobileCloseBtn) mobileCloseBtn.addEventListener('click', () => setMobileMenuOpen(false));

    document.addEventListener('keydown', e => {
      if (e.key === 'Escape' && mobileMenuDrawer && !mobileMenuDrawer.classList.contains('hidden')) {
        setMobileMenuOpen(false);
        if (mobileToggleBtn) mobileToggleBtn.focus();
      }
    });

    const mobileNavLinks = document.querySelectorAll('#mobile-menu-drawer a');
    mobileNavLinks.forEach(link => {
      link.addEventListener('click', () => setMobileMenuOpen(false));
    });

    // 5. FAQ Accordion (Keyboard + ARIA accessible)
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
      const header = item.querySelector('.faq-header');
      const body = item.querySelector('.faq-body');
      if (!header) return;

      const syncAria = () => {
        const isActive = item.classList.contains('active');
        header.setAttribute('aria-expanded', isActive ? 'true' : 'false');
        if (body) body.setAttribute('aria-hidden', isActive ? 'false' : 'true');
      };
      syncAria();

      header.addEventListener('click', () => {
        const isActive = item.classList.contains('active');
        const parentContainer = item.closest('.faq-container');
        if (parentContainer) {
          parentContainer.querySelectorAll('.faq-item').forEach(other => {
            if (other !== item) {
              other.classList.remove('active');
              const oh = other.querySelector('.faq-header');
              const ob = other.querySelector('.faq-body');
              if (oh) oh.setAttribute('aria-expanded', 'false');
              if (ob) ob.setAttribute('aria-hidden', 'true');
            }
          });
        }
        item.classList.toggle('active', !isActive);
        syncAria();
      });
    });

    // 5b. Career Job Openings Accordion
    const jobFaqItems = document.querySelectorAll('.job-faq-item');
    jobFaqItems.forEach(item => {
      const header = item.querySelector('.job-faq-header');
      const body = item.querySelector('.job-faq-body');
      if (!header) return;

      const toggleJobItem = () => {
        const willOpen = !item.classList.contains('active');
        const container = item.closest('.job-faq-container');
        if (container) {
          container.querySelectorAll('.job-faq-item').forEach(other => {
            if (other !== item) {
              other.classList.remove('active');
              const otherHead = other.querySelector('.job-faq-header');
              const otherBody = other.querySelector('.job-faq-body');
              if (otherHead) otherHead.setAttribute('aria-expanded', 'false');
              if (otherBody) otherBody.setAttribute('aria-hidden', 'true');
            }
          });
        }

        item.classList.toggle('active', willOpen);
        header.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (body) {
          body.setAttribute('aria-hidden', willOpen ? 'false' : 'true');
        }
      };

      header.addEventListener('click', event => {
        if (event.target.closest('button, a')) return;
        toggleJobItem();
      });

      header.addEventListener('keydown', event => {
        if (event.key === 'Enter' || event.key === ' ') {
          if (event.target.closest('button, a')) return;
          event.preventDefault();
          toggleJobItem();
        }
      });
    });

    // 6. Scroll-Responsive Architectural Navbar (rAF-throttled + hysteresis)
    const mainHeader = document.getElementById('rajtech-main-navbar') || document.querySelector('header');
    const topBar = document.getElementById('rajtech-top-bar');

    if (mainHeader) {
      const ENTER_THRESHOLD = 48;
      const EXIT_THRESHOLD = 20;
      let isHeaderScrolled = null;
      let lastTopBarHeight = -1;
      let lastNavBarHeight = -1;
      let scrollTicking = false;
      let resizeTicking = false;

      const syncTopBarMetrics = () => {
        if (topBar) {
          const measuredTopBarHeight = topBar.offsetHeight;
          if (measuredTopBarHeight !== lastTopBarHeight) {
            lastTopBarHeight = measuredTopBarHeight;
            document.documentElement.style.setProperty('--rajtech-topbar-h', measuredTopBarHeight + 'px');
          }
        }
        const measuredNavHeight = mainHeader.offsetHeight;
        if (measuredNavHeight > 0 && measuredNavHeight !== lastNavBarHeight) {
          lastNavBarHeight = measuredNavHeight;
          document.documentElement.style.setProperty('--rajtech-navbar-h', measuredNavHeight + 'px');
        }
      };

      const updateNavbarState = () => {
        scrollTicking = false;
        const y = window.scrollY || window.pageYOffset || 0;

        let nextScrolled;
        if (isHeaderScrolled === null) {
          nextScrolled = y >= ENTER_THRESHOLD;
        } else if (isHeaderScrolled) {
          nextScrolled = y > EXIT_THRESHOLD;
        } else {
          nextScrolled = y >= ENTER_THRESHOLD;
        }

        if (nextScrolled === isHeaderScrolled) return;
        isHeaderScrolled = nextScrolled;

        mainHeader.classList.toggle('is-scrolled', nextScrolled);
        if (topBar) {
          topBar.classList.toggle('is-hidden', nextScrolled);
        }
      };

      const onScroll = () => {
        if (!scrollTicking) {
          scrollTicking = true;
          window.requestAnimationFrame(updateNavbarState);
        }
      };

      const onResize = () => {
        if (!resizeTicking) {
          resizeTicking = true;
          window.requestAnimationFrame(() => {
            resizeTicking = false;
            syncTopBarMetrics();
          });
        }
      };

      syncTopBarMetrics();
      updateNavbarState();

      window.addEventListener('scroll', onScroll, { passive: true });
      window.addEventListener('resize', onResize, { passive: true });
    }

    // 7. Navigation Progress Integration
    if (window.RajTechNavProgress && typeof window.RajTechNavProgress.finish === 'function') {
      window.RajTechNavProgress.finish();
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initRajTechTheme, { once: true });
  } else {
    initRajTechTheme();
  }
})();
