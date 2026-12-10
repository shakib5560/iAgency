<?php
/**
 * Header template for RajTech BD Limited theme
 *
 * @package RajTech_BD
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$theme_uri       = get_template_directory_uri();
$contact_url     = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'contact' ) : esc_url( home_url( '/contact/' ) );
$nestapi_url     = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'nestapi' ) : esc_url( home_url( '/nestapi/' ) );
$nestapi_logo    = 'https://rajtechbd.com/wp-content/uploads/2026/12/Teal-Arrow-and-Crimson-Beast-Emblem1.png';
$is_nestapi_page = is_page_template( 'page-nestapi.php' ) || is_page( 'nestapi' ) || ( function_exists( 'rajtechbd_is_request_slug' ) && rajtechbd_is_request_slug( array( 'nestapi', 'nestapi-framework' ) ) );
$is_main_landing = is_front_page() || is_home();
?><!DOCTYPE html>
<html <?php language_attributes(); ?> class="scroll-smooth">
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <!-- Instant Session Navigation Check to prevent preloader flash on revisits -->
  <script>
    try {
      if (sessionStorage.getItem('rajtech_main_loaded')) {
        document.documentElement.classList.add('rajtech-session-active');
      }
    } catch(e) {}
  </script>
  <?php wp_head(); ?>
</head>
<body <?php body_class( 'bg-white text-[#080707] antialiased selection:bg-[#C4112F] selection:text-white' ); ?>>
<?php wp_body_open(); ?>

  <!-- ================= GPU-COMPOSITED YOUTUBE-STYLE TOP NAVIGATION PROGRESS BAR ================= -->
  <div id="rajtech-top-progress" class="rajtech-top-nav-bar" role="progressbar" aria-label="Page navigation progress" aria-hidden="true">
    <div class="rajtech-top-nav-fill"></div>
    <div class="rajtech-top-nav-glow"></div>
  </div>

  <!-- Silky 60/120fps rAF Asymptotic Top Navigation Progress Controller -->
  <script>
  (function() {
    var progressBar = document.getElementById('rajtech-top-progress');
    var progress = 0;
    var rafId = null;
    var finishTimer = null;
    var resetTimer = null;
    var isNavigating = false;
    var phase = 'idle'; // idle | burst | trickle | completing
    var lastTs = 0;

    function applyProgress(val) {
      if (!progressBar) progressBar = document.getElementById('rajtech-top-progress');
      if (!progressBar) return;
      progress = Math.max(0, Math.min(1, val));
      progressBar.style.setProperty('--nav-progress', progress.toFixed(5));
    }

    function stopLoop() {
      if (rafId !== null) {
        cancelAnimationFrame(rafId);
        rafId = null;
      }
    }

    function stepLoop(ts) {
      if (!isNavigating || phase === 'completing') {
        rafId = null;
        return;
      }

      var dt = lastTs ? Math.min((ts - lastTs) / 16.6667, 2.5) : 1;
      lastTs = ts;

      if (phase === 'burst') {
        progress += (0.38 - progress) * Math.min(1, 0.22 * dt);
        if (progress >= 0.35) {
          phase = 'trickle';
        }
      } else if (phase === 'trickle') {
        // Asymptotic exponential damping toward 0.94 so it never stalls or jerks
        progress += (0.94 - progress) * Math.min(1, 0.035 * dt);
      }

      applyProgress(progress);

      if (progress < 0.9395) {
        rafId = requestAnimationFrame(stepLoop);
      } else {
        rafId = null;
      }
    }

    function startNavProgress(initialVal) {
      if (!progressBar) progressBar = document.getElementById('rajtech-top-progress');
      if (!progressBar) return;
      if (isNavigating && phase !== 'completing') return;

      clearTimeout(finishTimer);
      clearTimeout(resetTimer);
      stopLoop();

      isNavigating = true;
      phase = 'burst';
      lastTs = 0;

      progressBar.classList.remove('completing', 'fade-out');
      applyProgress(typeof initialVal === 'number' ? initialVal : 0.06);
      progressBar.classList.add('active');

      rafId = requestAnimationFrame(stepLoop);
    }

    function finishNavProgress() {
      if (!progressBar) progressBar = document.getElementById('rajtech-top-progress');
      if (!progressBar) return;
      if (!isNavigating && !progressBar.classList.contains('active')) return;

      clearTimeout(finishTimer);
      clearTimeout(resetTimer);
      stopLoop();

      phase = 'completing';
      progressBar.classList.add('active', 'completing');
      applyProgress(1);

      finishTimer = setTimeout(function() {
        progressBar.classList.add('fade-out');
        resetTimer = setTimeout(function() {
          progressBar.classList.remove('active', 'completing', 'fade-out');
          applyProgress(0);
          isNavigating = false;
          phase = 'idle';
        }, 230);
      }, 220);
    }

    window.RajTechNavProgress = {
      start: startNavProgress,
      finish: finishNavProgress
    };

    // On page arrival: smooth glide to scaleX(1) unless first-visit full preloader is active
    var isSessionActive = document.documentElement.classList.contains('rajtech-session-active');
    var isMainLanding = <?php echo $is_main_landing ? 'true' : 'false'; ?>;
    var isFullPreloaderActive = isMainLanding && !isSessionActive;

    if (!isFullPreloaderActive && progressBar) {
      startNavProgress(0.24);

      var completeArrival = function() {
        finishNavProgress();
      };

      if (document.readyState === 'complete') {
        requestAnimationFrame(completeArrival);
      } else {
        window.addEventListener('load', completeArrival, { once: true });
        setTimeout(completeArrival, 360);
      }
    }

    // Intercept internal link clicks for immediate GPU-composited progress feedback
    document.addEventListener('click', function(e) {
      var link = e.target.closest('a');
      if (!link || !link.href) return;

      if (e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      if (link.target && link.target !== '_self') return;
      if (link.hasAttribute('download')) return;
      if ((link.hasAttribute('data-open-meeting-modal') || link.hasAttribute('data-rajtechbd-booking-trigger') || link.classList.contains('rajtechbd-open-booking')) && document.getElementById('rajtechbd-booking-modal')) return;

      var href = link.getAttribute('href');
      if (!href || href.charAt(0) === '#' || href.indexOf('javascript:') === 0 || href.indexOf('tel:') === 0 || href.indexOf('mailto:') === 0) return;

      var targetUrl;
      try {
        targetUrl = new URL(link.href, window.location.href);
      } catch (err) {
        return;
      }

      if (targetUrl.origin !== window.location.origin) return;

      // Skip in-page anchor navigation (same page, just hash)
      if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search) {
        return;
      }

      // Skip WordPress Admin / Login URLs
      if (targetUrl.pathname.indexOf('/wp-admin') !== -1 || targetUrl.pathname.indexOf('/wp-login.php') !== -1) {
        return;
      }

      startNavProgress(0.08);
    }, true);

    // On page unload, accelerate smoothly toward 1
    window.addEventListener('beforeunload', function() {
      if (progressBar && isNavigating) {
        stopLoop();
        progressBar.classList.add('completing');
        applyProgress(1);
      }
    });

    // Handle browser bfcache navigation cleanly
    window.addEventListener('pageshow', function(e) {
      if (e.persisted && progressBar) {
        clearTimeout(finishTimer);
        clearTimeout(resetTimer);
        stopLoop();
        progressBar.classList.add('active', 'completing');
        applyProgress(1);
        finishTimer = setTimeout(function() {
          progressBar.classList.add('fade-out');
          resetTimer = setTimeout(function() {
            progressBar.classList.remove('active', 'completing', 'fade-out');
            applyProgress(0);
            isNavigating = false;
            phase = 'idle';
          }, 220);
        }, 160);
      }
    });
  })();
  </script>

<?php if ( $is_main_landing ) : ?>
  <!-- ================= MINIMALIST MAIN LANDING GLOSSY PRELOADER (ONE-TIME PER SESSION) ================= -->
  <div id="rajtech-preloader" class="fixed inset-0 z-[99999] flex flex-col items-center justify-center bg-white/95 backdrop-blur-2xl transition-all duration-500 ease-out" aria-label="Loading RajTech BD">
    <div class="preloader-glossy-card">
      <!-- Attached Brand Logo -->
      <img src="https://rajtechbd.com/wp-content/uploads/2024/09/black-logo-1.png" 
           alt="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?> - Loading" 
           width="240" 
           height="58" 
           loading="eager" 
           decoding="sync"
           class="h-9 sm:h-10 md:h-11 w-auto max-w-[185px] sm:max-w-[220px] object-contain transition-transform" 
           style="aspect-ratio: 300 / 72;"
           onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/black-logo-1.png' ); ?>';">

      <!-- Minimalist Loading Progress Bar on Bottom Side of Logo -->
      <div class="preloader-track" role="progressbar" aria-label="Page loading progress" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
        <div id="rajtech-progress-bar" class="preloader-bar"></div>
      </div>
    </div>
  </div>

  <!-- Immediate Main Preloader Initialization Script -->
  <script>
  (function() {
    var isSessionLoaded = false;
    try {
      isSessionLoaded = !!sessionStorage.getItem('rajtech_main_loaded');
    } catch(e) {}

    var preloader = document.getElementById('rajtech-preloader');

    // Skip if already loaded in this session or inside Elementor Editor
    if (isSessionLoaded || window.location.href.indexOf('elementor-preview') !== -1 || (document.body && document.body.classList.contains('elementor-editor-active'))) {
      if (preloader) {
        preloader.style.display = 'none';
        if (preloader.parentNode) preloader.parentNode.removeChild(preloader);
      }
      return;
    }

    // Set session flag immediately so subsequent navigations / revisits skip full preloader
    try {
      sessionStorage.setItem('rajtech_main_loaded', 'true');
    } catch(e) {}

    var bar = document.getElementById('rajtech-progress-bar');
    if (!preloader || !bar) return;

    var progress = 18;
    bar.style.width = progress + '%';
    bar.parentElement.setAttribute('aria-valuenow', progress);

    var timer = setInterval(function() {
      if (progress < 88) {
        var delta = (92 - progress) * 0.14;
        if (delta < 0.5) delta = 0.5;
        progress = Math.min(progress + delta, 88);
        bar.style.width = progress + '%';
        bar.parentElement.setAttribute('aria-valuenow', Math.round(progress));
      }
    }, 120);

    function completeLoading() {
      if (!preloader) return;
      clearInterval(timer);
      progress = 100;
      bar.style.width = '100%';
      bar.parentElement.setAttribute('aria-valuenow', 100);

      setTimeout(function() {
        preloader.classList.add('preloader-hidden');
        setTimeout(function() {
          if (preloader.parentNode) preloader.parentNode.removeChild(preloader);
          else preloader.style.display = 'none';
        }, 450);
      }, 200);
    }

    if (document.readyState === 'complete' || document.readyState === 'interactive') {
      setTimeout(completeLoading, 120);
    } else {
      document.addEventListener('DOMContentLoaded', function() {
        if (progress < 75) {
          progress = 75;
          bar.style.width = '75%';
          bar.parentElement.setAttribute('aria-valuenow', 75);
        }
        setTimeout(completeLoading, 120);
      }, { once: true });
      window.addEventListener('load', completeLoading, { once: true });
    }

    // Safety fallback: guaranteed to dismiss quickly within 900ms so first paint never stalls
    setTimeout(completeLoading, 900);
  })();
  </script>
<?php else : ?>
  <!-- Internal Page: Ensure session is marked active so returning to homepage uses the top progress bar -->
  <script>
    try {
      sessionStorage.setItem('rajtech_main_loaded', 'true');
    } catch(e) {}
  </script>
<?php endif; ?>

  <!-- ================= 0. ARCHITECTURAL WHITE TOP MICRO-HEADER BAR ================= -->
  <div id="rajtech-top-bar" class="rajtech-top-bar hidden lg:block bg-[#FAFAFA] text-[#323232] text-[11.5px] font-medium border-b border-[#E4E4E7] py-2">
    <div class="max-w-[1280px] mx-auto px-6 flex items-center justify-between">
      
      <!-- Left: Location & Realtime SLA indicator -->
      <div class="flex items-center gap-4">
        <span class="inline-flex items-center gap-2 text-[#323232]">
          <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
          <span class="font-mono-tag font-bold text-[#080707] uppercase text-[10.5px] tracking-wider">Dhaka HQ:</span>
          <span>Kuril, Vatara, Dhaka-1229</span>
        </span>
        <span class="text-[#D4D4D8]" aria-hidden="true">|</span>
        <span class="text-[#323232]">
          <span class="text-[#C4112F] font-bold font-mono-tag">SLA Response:</span> &lt; 15 min for critical incidents
        </span>
      </div>

      <!-- Right: Direct Telephone, WhatsApp, and Primary Email -->
      <div class="flex items-center gap-5">
        <a href="https://wa.me/8801758522846" target="_blank" rel="noopener" class="text-[#323232] hover:text-[#C4112F] flex items-center gap-1.5 transition-colors font-mono-tag text-[11px]">
          <span class="w-1.5 h-1.5 rounded-[1px] bg-[#080707]" aria-hidden="true"></span>
          <span>WhatsApp: +8801758522846</span>
        </a>
        <span class="text-[#D4D4D8]" aria-hidden="true">|</span>
        <a href="mailto:info@rajtechbd.com" class="text-[#323232] hover:text-[#080707] transition-colors font-mono-tag text-[11px]" title="Primary Email">
          info@rajtechbd.com
        </a>
        <span class="text-[#D4D4D8]" aria-hidden="true">|</span>
        <span class="text-[#080707] font-mono-tag text-[10.5px] font-bold tracking-wide">
          Systems: <span class="text-[#C4112F]">99.98%</span> Operational
        </span>
      </div>

    </div>
  </div>

  <!-- ================= 1. ARCHITECTURAL SCROLL-RESPONSIVE MAIN NAVBAR ================= -->
  <header id="rajtech-main-navbar" class="rajtech-main-navbar">
    <div class="rajtech-navbar-inner max-w-[1280px] mx-auto px-6 h-[76px] flex items-center justify-between">
      
      <!-- Brand Logo -->
      <div class="flex items-center">
        <?php if ( has_custom_logo() ) : ?>
          <div class="site-logo">
            <?php the_custom_logo(); ?>
          </div>
        <?php else : ?>
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center group py-2" aria-label="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>">
            <img src="https://rajtechbd.com/wp-content/uploads/2024/09/black-logo-1.png" 
                 alt="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?> - Software & ERP Systems" 
                 width="300" 
                 height="72" 
                 decoding="async"
                 fetchpriority="high"
                 class="h-8 sm:h-9 md:h-10 w-auto max-w-[165px] sm:max-w-[195px] object-contain"
                 style="aspect-ratio: 300 / 72;"
                 onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/black-logo-1.png' ); ?>';">
          </a>
        <?php endif; ?>
      </div>

      <!-- Desktop Primary Navigation with Dropdowns -->
      <nav class="hidden lg:flex items-center" aria-label="Primary Navigation">
        <?php
        wp_nav_menu( array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'nav-menu',
            'fallback_cb'    => 'rajtechbd_default_primary_menu',
        ) );
        ?>
      </nav>

      <!-- Right Action CTAs & Mobile Toggle -->
      <div class="flex items-center gap-2.5">
        <!-- NestAPI Open-Source Framework Dedicated Page CTA -->
        <a href="<?php echo $nestapi_url; ?>" class="hidden md:inline-flex items-center gap-2 px-3.5 py-2.5 rounded-[2px] text-xs font-bold font-mono-tag uppercase tracking-wider transition-colors <?php echo $is_nestapi_page ? 'bg-[#080707] border border-[#080707] text-white' : 'bg-[#FAFAFA] border border-[#E4E4E7] text-[#080707] hover:border-[#080707] hover:bg-white'; ?>"<?php echo $is_nestapi_page ? ' aria-current="page"' : ''; ?>>
          <img src="<?php echo esc_url( $nestapi_logo ); ?>"
               alt="NestAPI Logo"
               width="27"
               height="18"
               decoding="async"
               class="nestapi-nav-logo shrink-0 object-contain"
               style="aspect-ratio: 3 / 2;"
               onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/nestapi-logo.png' ); ?>';">
          <span>NestAPI</span>
        </a>

        <!-- Schedule Consultation CTA (Hidden on mobile navbar, visible on tablet & desktop) -->
        <a id="rajtechbd-navbar-schedule-btn" href="<?php echo $contact_url; ?>" data-open-meeting-modal class="btn-liquid hidden md:inline-flex items-center justify-center px-5 py-2.5 rounded-[2px] font-bold text-xs uppercase font-mono-tag tracking-wider">
          <span>Schedule Consultation</span>
        </a>

        <!-- Mobile Menu Hamburger Button -->
        <button id="mobile-menu-toggle" type="button" class="lg:hidden inline-flex items-center justify-center p-2 rounded-[2px] border border-[#E4E4E7] text-[#080707] hover:border-[#080707] hover:bg-[#FAFAFA] focus:outline-none" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="mobile-menu-drawer">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
          </svg>
        </button>
      </div>

    </div>
  </header>

  <!-- Document flow spacer to prevent layout shift with fixed header -->
  <div id="rajtech-header-spacer" class="rajtech-header-spacer" aria-hidden="true"></div>

  <!-- Mobile Menu Overlay -->
  <div id="mobile-menu-overlay" class="hidden fixed inset-0 bg-[#080707]/60 z-50 backdrop-blur-xs transition-opacity duration-300"></div>

  <!-- Mobile Slide-out Drawer -->
  <aside id="mobile-menu-drawer" class="hidden fixed top-0 right-0 w-84 max-w-[88vw] h-full bg-white z-50 border-l border-[#E4E4E7] shadow-2xl p-6 flex flex-col justify-between overflow-y-auto" aria-label="Mobile Navigation Drawer">
    <div>
      <div class="flex items-center justify-between pb-5 border-b border-[#E4E4E7] mb-5">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center" aria-label="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>">
          <img src="https://rajtechbd.com/wp-content/uploads/2024/09/black-logo-1.png" 
               alt="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?> Logo" 
               width="300" 
               height="72"
               loading="lazy"
               decoding="async"
               class="h-8 sm:h-9 w-auto max-w-[165px] object-contain"
               style="aspect-ratio: 300 / 72;"
               onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/black-logo-1.png' ); ?>';">
        </a>
        <button id="mobile-menu-close" type="button" class="p-2 rounded-[2px] border border-[#E4E4E7] text-[#323232] hover:text-[#080707] hover:border-[#080707]" aria-label="Close navigation menu">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>

      <!-- Mobile Navigation Links -->
      <nav class="mb-8" aria-label="Mobile Navigation">
        <?php
        wp_nav_menu( array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'mobile-nav-menu',
            'fallback_cb'    => 'rajtechbd_default_mobile_menu',
        ) );
        ?>
      </nav>
    </div>

    <!-- Mobile Drawer Footer CTA & Contact -->
    <div class="pt-5 border-t border-[#E4E4E7] space-y-2.5">
      <a href="<?php echo $nestapi_url; ?>" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-[2px] text-xs font-bold font-mono-tag uppercase tracking-wider transition-colors <?php echo $is_nestapi_page ? 'bg-[#080707] border border-[#080707] text-white' : 'bg-[#FAFAFA] border border-[#D4D4D8] text-[#080707] hover:border-[#080707]'; ?>"<?php echo $is_nestapi_page ? ' aria-current="page"' : ''; ?>>
        <img src="<?php echo esc_url( $nestapi_logo ); ?>"
             alt="NestAPI Logo"
             width="27"
             height="18"
             loading="lazy"
             decoding="async"
             class="nestapi-nav-logo shrink-0 object-contain"
             style="aspect-ratio: 3 / 2;"
             onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/nestapi-logo.png' ); ?>';">
        <span>NestAPI Framework</span>
      </a>
      <a id="rajtechbd-mobile-schedule-btn" href="<?php echo $contact_url; ?>" data-open-meeting-modal class="btn-liquid w-full inline-flex items-center justify-center px-5 py-3 rounded-[2px] font-bold text-xs font-mono-tag uppercase tracking-wider">
        <span>Schedule Consultation</span>
      </a>
      <div class="text-xs text-[#71717A] text-center pt-2 space-y-1 font-mono-tag">
        <div>Kuril, Vatara, Dhaka-1229</div>
        <div>Primary: <a href="mailto:info@rajtechbd.com" class="text-[#C4112F] font-semibold hover:underline">info@rajtechbd.com</a></div>
      </div>
    </div>
  </aside>
