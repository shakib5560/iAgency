<?php
/**
 * Template Name: NestAPI Framework - RajTech BD Limited
 *
 * Dedicated project showcase page for NestAPI v0.2.0 — Hybrid Architecture for FastAPI
 * (Django-inspired Apps + NestJS-inspired DI & AOP + Prisma ORM + CRUD CLI).
 *
 * @package RajTech_BD
 */

get_header();

$theme_uri          = get_template_directory_uri();
$contact_url        = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'contact' ) : esc_url( home_url( '/contact/' ) );
$about_url          = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'about' ) : esc_url( home_url( '/about/' ) );
$nestapi_site_url   = 'https://nestapi-org.github.io/';
$nestapi_docs_url   = 'https://nestapi-org.github.io/docs/getting-started';
$nestapi_github_url = 'https://github.com/shakib5560/NestAPI';
$nestapi_pypi_url   = 'https://pypi.org/project/nestapi-framework/';
$nestapi_logo_url   = 'https://rajtechbd.com/wp-content/uploads/2026/12/Teal-Arrow-and-Crimson-Beast-Emblem1.png';
$nestapi_logo_local = $theme_uri . '/assets/images/nestapi-logo.png';
$contributor_url    = 'https://shamiulshakib.me/';

// Check if page is edited with or previewed in Elementor
if ( function_exists( 'rajtechbd_is_elementor_active' ) && rajtechbd_is_elementor_active() ) :
    while ( have_posts() ) :
        the_post();
        ?>
        <main id="primary" class="site-main w-full">
            <?php the_content(); ?>
        </main>
        <?php
    endwhile;
else :
?>

<main id="primary" class="site-main">

  <!-- Optional Gutenberg Content if user entered any in block editor -->
  <?php
  if ( have_posts() ) {
      while ( have_posts() ) {
          the_post();
          $content = get_the_content();
          if ( ! empty( trim( $content ) ) && '<!-- Handled by page-nestapi.php -->' !== trim( $content ) ) {
              echo '<div class="max-w-[1280px] mx-auto px-6 py-8 entry-content">';
              the_content();
              echo '</div>';
          }
      }
  }
  ?>

  <!-- ================= 1. ARCHITECTURAL WHITE-CANVAS HERO & LIVE CODE SPEC ================= -->
  <section class="hero-ambient-section relative bg-white py-16 lg:py-24 border-b border-[#E4E4E7] overflow-hidden">
    <!-- Subtle Animated Ambient Mesh, Soft Light & Fine Grain Background -->
    <div class="hero-ambient-bg" aria-hidden="true">
      <div class="hero-mesh-orb hero-mesh-orb--blue"></div>
      <div class="hero-mesh-orb hero-mesh-orb--violet"></div>
      <div class="hero-mesh-orb hero-mesh-orb--cyan"></div>
      <div class="hero-ambient-light"></div>
      <div class="hero-grain-overlay"></div>
    </div>

    <div class="relative z-10 max-w-[1280px] mx-auto px-6">

      <!-- Breadcrumb Navigation -->
      <nav class="flex items-center gap-2 text-xs font-mono-tag text-[#71717A] mb-6" aria-label="Breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#080707] transition-colors">Home</a>
        <span>/</span>
        <span class="text-[#C4112F] font-semibold">NestAPI v0.2.0</span>
      </nav>

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

        <!-- Left Column: Framework Value Proposition -->
        <div class="lg:col-span-6 flex flex-col items-start">
          <!-- Official NestAPI Brand Emblem Lockup -->
          <div class="flex flex-wrap items-center gap-4 mb-6">
            <div class="nestapi-hero-logo-box">
              <img src="<?php echo esc_url( $nestapi_logo_url ); ?>"
                   alt="NestAPI Official Logo"
                   width="54"
                   height="40"
                   decoding="async"
                   fetchpriority="high"
                   class="nestapi-hero-logo object-contain"
                   style="aspect-ratio: 3 / 2;"
                   onerror="this.onerror=null;this.src='<?php echo esc_url( $nestapi_logo_local ); ?>';">
            </div>
            <div>
              <div class="flex items-center gap-2 mb-1">
                <span class="text-lg font-extrabold text-[#080707] tracking-tight leading-none">NestAPI</span>
                <span class="px-2 py-1 rounded-[2px] bg-[#080707] text-white text-[10px] font-mono-tag font-bold uppercase tracking-wider leading-none">v0.2.0</span>
              </div>
              <div class="text-[11px] font-mono-tag font-bold text-[#71717A] uppercase tracking-wider">
                RajTech BD Go-To Framework &bull; Django-Inspired Apps + NestJS Architecture &bull; PEP 561
              </div>
            </div>
          </div>

          <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag font-bold text-[#080707] uppercase tracking-wider mb-4">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            <span>RajTech BD Flagship Engineering Achievement</span>
          </div>

          <h1 class="text-4xl sm:text-5xl lg:text-[52px] font-extrabold text-[#080707] leading-[1.08] tracking-[-0.035em] mb-5">
            Hybrid Architecture for FastAPI.
          </h1>

          <p class="text-base sm:text-[17px] text-[#323232] leading-[1.7] mb-7 max-w-2xl">
            <strong class="text-[#080707]">RajTech BD Limited's go-to production framework</strong> and flagship open-source contribution. Built with Django-inspired domain apps, NestJS-inspired Dependency Injection and AOP layers, first-class Prisma ORM with <code class="nestapi-inline-code">@Transactional()</code>, and a full CRUD CLI &mdash; engineered on <strong class="text-[#080707]">FastAPI</strong> and published on PyPI as <code class="nestapi-inline-code">nestapi-framework</code>.
          </p>

          <!-- Primary External CTAs -->
          <div class="flex flex-wrap items-center gap-3 mb-7">
            <a href="<?php echo esc_url( $nestapi_docs_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn-liquid inline-flex items-center gap-2 px-6 py-3.5 rounded-[2px] font-bold text-sm tracking-wide">
              <span>Get Started</span>
              <span aria-hidden="true">&rarr;</span>
            </a>
            <a href="<?php echo esc_url( $nestapi_github_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn-liquid-outline inline-flex items-center gap-2 px-5 py-3.5 rounded-[2px] font-bold text-sm tracking-wide">
              <svg class="w-4 h-4 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z"/>
              </svg>
              <span>Explore GitHub</span>
            </a>
            <a href="<?php echo esc_url( $nestapi_site_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn-liquid-dark inline-flex items-center gap-2 px-5 py-3.5 rounded-[2px] font-bold text-xs font-mono-tag uppercase tracking-wider">
              <span>Official Site</span>
              <span aria-hidden="true">&#8599;</span>
            </a>
          </div>

          <!-- One-Click Copyable Install Command -->
          <div class="nestapi-install-bar w-full max-w-md mb-7">
            <div class="nestapi-install-cmd-wrap flex items-center gap-2.5">
              <span class="text-[#C4112F] font-mono-tag font-bold text-xs select-none">$</span>
              <code id="nestapi-install-cmd" class="font-mono-tag text-xs text-[#080707] font-semibold truncate">pip install nestapi-framework</code>
            </div>
            <button type="button" class="nestapi-copy-btn" data-copy-target="nestapi-install-cmd" aria-label="Copy pip install command">
              <span class="nestapi-copy-label">Copy</span>
            </button>
          </div>

          <!-- Main Contributor Quick Attribution Strip -->
          <div class="pt-5 border-t border-[#E4E4E7] w-full flex flex-wrap items-center gap-x-7 gap-y-2.5 text-xs font-mono-tag text-[#323232]">
            <span class="inline-flex items-center gap-2">
              <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
              <span>Main Contributor:</span>
              <a href="<?php echo esc_url( $contributor_url ); ?>" target="_blank" rel="noopener noreferrer" class="text-[#080707] font-bold hover:text-[#C4112F] transition-colors">Shamiul Shakib &#8599;</a>
            </span>
            <span class="text-[#D4D4D8]" aria-hidden="true">|</span>
            <span>MIT License &bull; Python 3.11+ &bull; PyPI</span>
          </div>
        </div>

        <!-- Right Column: Architectural Obsidian Code Window (src/app.py) -->
        <div class="lg:col-span-6 w-full">
          <div class="nestapi-code-window">
            <div class="nestapi-code-header">
              <div class="flex items-center gap-2.5">
                <img src="<?php echo esc_url( $nestapi_logo_url ); ?>"
                     alt="NestAPI"
                     width="19"
                     height="14"
                     decoding="async"
                     class="nestapi-inline-logo shrink-0 object-contain"
                     style="aspect-ratio: 3 / 2;"
                     onerror="this.onerror=null;this.src='<?php echo esc_url( $nestapi_logo_local ); ?>';">
                <span class="font-mono-tag text-xs font-bold text-white">src/app.py</span>
              </div>
              <div class="flex items-center gap-3">
                <span class="font-mono-tag text-[10px] font-bold text-[#A1A1AA] uppercase tracking-wider">PYTHON 3.11+ &bull; ASGI</span>
                <button type="button" class="nestapi-code-copy-btn" data-copy-target="nestapi-hero-code" aria-label="Copy src/app.py example">
                  <span class="nestapi-copy-label">Copy</span>
                </button>
              </div>
            </div>
            <pre class="nestapi-code-pre"><code id="nestapi-hero-code"><span class="nt-kw">from</span> nestapi_framework <span class="nt-kw">import</span> <span class="nt-cls">App</span>, <span class="nt-cls">Controller</span>, <span class="nt-cls">Get</span>, <span class="nt-cls">Injectable</span>, <span class="nt-cls">NestAPI</span>


<span class="nt-dec">@Injectable</span>()
<span class="nt-kw">class</span> <span class="nt-cls">UsersService</span>:
    <span class="nt-kw">async def</span> <span class="nt-fn">find_all</span>(<span class="nt-self">self</span>) -&gt; <span class="nt-cls">list</span>[<span class="nt-cls">dict</span>[<span class="nt-cls">str</span>, <span class="nt-cls">str</span>]]:
        <span class="nt-kw">return</span> [{<span class="nt-str">"name"</span>: <span class="nt-str">"Ada"</span>}]


<span class="nt-dec">@Controller</span>(<span class="nt-str">"/users"</span>, tags=[<span class="nt-str">"Users"</span>])
<span class="nt-kw">class</span> <span class="nt-cls">UsersController</span>:
    <span class="nt-kw">def</span> <span class="nt-fn">__init__</span>(<span class="nt-self">self</span>, service: <span class="nt-cls">UsersService</span>) -&gt; <span class="nt-kw">None</span>:
        <span class="nt-self">self</span>._service = service

    <span class="nt-dec">@Get</span>(<span class="nt-str">"/"</span>)
    <span class="nt-kw">async def</span> <span class="nt-fn">list_users</span>(<span class="nt-self">self</span>) -&gt; <span class="nt-cls">list</span>[<span class="nt-cls">dict</span>[<span class="nt-cls">str</span>, <span class="nt-cls">str</span>]]:
        <span class="nt-kw">return await</span> <span class="nt-self">self</span>._service.find_all()


<span class="nt-dec">@App</span>(name=<span class="nt-str">"users"</span>, controllers=[<span class="nt-cls">UsersController</span>], providers=[<span class="nt-cls">UsersService</span>])
<span class="nt-kw">class</span> <span class="nt-cls">UsersApp</span>:
    <span class="nt-kw">pass</span>


app = <span class="nt-cls">NestAPI</span>(title=<span class="nt-str">"NestAPI"</span>).register_apps([<span class="nt-cls">UsersApp</span>])</code></pre>
            <div class="nestapi-code-footer">
              <div class="flex flex-wrap items-center gap-3 text-[11px] font-mono-tag text-[#A1A1AA]">
                <span><strong class="text-white">Zero</strong> manual <code class="text-[#F4F4F5]">Depends()</code></span>
                <span class="text-[#27272A]">/</span>
                <span><strong class="text-white">100%</strong> FastAPI OpenAPI 3.1</span>
                <span class="text-[#27272A]">/</span>
                <span><strong class="text-[#C4112F]">py.typed</strong> Strict</span>
              </div>
              <a href="<?php echo esc_url( $nestapi_site_url . 'docs/apps' ); ?>" target="_blank" rel="noopener noreferrer" class="text-[11px] font-mono-tag font-bold text-[#C4112F] hover:text-white transition-colors">
                Apps Guide &rarr;
              </a>
            </div>
          </div>

          <!-- Quick Sub-Navigation Anchor Bar -->
          <div class="mt-4 flex flex-wrap items-center gap-2 text-[11px] font-mono-tag">
            <a href="#blueprint" class="px-2.5 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#323232] hover:border-[#080707] hover:text-[#080707] transition-colors">01 Blueprint</a>
            <a href="#capabilities" class="px-2.5 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#323232] hover:border-[#080707] hover:text-[#080707] transition-colors">02 Capabilities (13)</a>
            <a href="#benchmarks" class="px-2.5 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#323232] hover:border-[#080707] hover:text-[#080707] transition-colors">03 Benchmarks</a>
            <a href="#comparison" class="px-2.5 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#323232] hover:border-[#080707] hover:text-[#080707] transition-colors">04 Matrix</a>
            <a href="#contributor" class="px-2.5 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#C4112F]/30 text-[#C4112F] font-bold hover:border-[#C4112F] transition-colors">05 Main Contributor</a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= 2. MEASURED TELEMETRY & VERIFICATION METRICS ================= -->
  <section id="benchmarks" data-liquid-section class="py-16 lg:py-20 bg-[#FAFAFA] border-b border-[#E4E4E7] scroll-mt-24">
    <div class="max-w-[1280px] mx-auto px-6">

      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
        <div class="max-w-2xl">
          <div class="inline-flex items-center gap-2 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em] mb-2.5">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            <span>MEASURED TELEMETRY &bull; V0.2.0 TEST SUITE</span>
          </div>
          <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-tight">
            Engineered for Production. <span class="liquid-accent">Designed for Performance.</span>
          </h2>
        </div>
        <a href="<?php echo esc_url( $nestapi_site_url . '#benchmarks' ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-mono-tag font-bold uppercase tracking-wider text-[#080707] hover:text-[#C4112F] transition-colors">
          <span>Full Benchmark Telemetry</span>
          <span aria-hidden="true">&#8599;</span>
        </a>
      </div>

      <div class="liquid-rail-x mb-10" aria-hidden="true"></div>

      <!-- 4-Column Shared-Border Telemetry Matrix -->
      <div class="swiss-grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 rounded-[2px] reveal">
        <div class="cell-liquid p-7 bg-white">
          <span class="text-[11px] font-mono-tag font-bold uppercase tracking-wider text-[#71717A] block mb-3">DI + CONTEXT OVERHEAD</span>
          <div class="text-3xl sm:text-4xl font-extrabold text-[#C4112F] font-mono-tag tracking-tight mb-2">0.14 ms</div>
          <p class="text-xs text-[#323232] font-mono-tag leading-relaxed m-0">
            0.5900 ms vs 0.4502 ms raw FastAPI
          </p>
        </div>

        <div class="cell-liquid p-7 bg-white">
          <span class="text-[11px] font-mono-tag font-bold uppercase tracking-wider text-[#71717A] block mb-3">IN-PROCESS THROUGHPUT</span>
          <div class="text-3xl sm:text-4xl font-extrabold text-[#080707] font-mono-tag tracking-tight mb-2">1,694.8 <span class="text-base font-bold text-[#71717A]">req/s</span></div>
          <p class="text-xs text-[#323232] font-mono-tag leading-relaxed m-0">
            httpx.ASGITransport &bull; 2,000 requests
          </p>
        </div>

        <div class="cell-liquid p-7 bg-white">
          <span class="text-[11px] font-mono-tag font-bold uppercase tracking-wider text-[#71717A] block mb-3">PASSING SUITE TESTS</span>
          <div class="text-3xl sm:text-4xl font-extrabold text-[#080707] font-mono-tag tracking-tight mb-2">114 / 114</div>
          <p class="text-xs text-[#323232] font-mono-tag leading-relaxed m-0">
            DI, AOP, Prisma, CLI, Config &amp; JWT
          </p>
        </div>

        <div class="cell-liquid p-7 bg-white">
          <span class="text-[11px] font-mono-tag font-bold uppercase tracking-wider text-[#71717A] block mb-3">MYPY STRICT VERIFIED</span>
          <div class="text-3xl sm:text-4xl font-extrabold text-[#080707] font-mono-tag tracking-tight mb-2">39 files</div>
          <p class="text-xs text-[#323232] font-mono-tag leading-relaxed m-0">
            PEP 561 py.typed &bull; Python 3.11+
          </p>
        </div>
      </div>

      <p class="mt-4 text-xs font-mono-tag text-[#71717A] leading-relaxed">
        <strong class="text-[#080707]">Benchmark methodology:</strong> 2,000 sequential requests after 50 warmup requests via <code class="nestapi-inline-code">httpx.ASGITransport</code> on Python 3.12.3 (NestAPI: 1,694.8 req/s vs Raw FastAPI: 2,221.5 req/s).
      </p>

    </div>
  </section>

  <!-- ================= 3. ARCHITECTURAL BLUEPRINT (4 LAYERED SYSTEM PANELS) ================= -->
  <section id="blueprint" data-liquid-section class="py-20 lg:py-24 bg-white border-b border-[#E4E4E7] scroll-mt-24">
    <div class="max-w-[1280px] mx-auto px-6">

      <div class="max-w-3xl mb-10">
        <div class="inline-flex items-center gap-2 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em] mb-2.5">
          <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
          <span>ARCHITECTURAL BLUEPRINT</span>
        </div>
        <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-tight mb-4">
          Engineered as a <span class="liquid-accent">Layered System.</span>
        </h2>
        <p class="text-base text-[#323232] leading-relaxed">
          Every request, dependency, and database transaction follows an explicit, inspectable boundary &mdash; combining Django's domain app clarity with NestJS's enterprise IoC and AOP execution pipeline.
        </p>
      </div>

      <div class="liquid-rail-x mb-12" aria-hidden="true"></div>

      <!-- 2x2 Architectural Blueprint Shared-Border Matrix -->
      <div class="swiss-grid grid-cols-1 lg:grid-cols-2 rounded-[2px]">

        <!-- 01 · Architecture Overview (IoC & Layers) -->
        <article class="cell-liquid bg-white p-7 sm:p-8 flex flex-col justify-between reveal">
          <div>
            <div class="flex items-center justify-between gap-3 pb-4 mb-5 border-b border-[#E4E4E7]">
              <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider">01 &bull; ARCHITECTURE OVERVIEW</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag font-semibold text-[#080707]">IoC &amp; Layers</span>
            </div>

            <div class="nestapi-layer-stack">
              <div class="nestapi-layer-node">
                <span class="font-mono-tag text-xs font-bold text-[#080707]">NestAPI.register_apps([...])</span>
                <span class="font-mono-tag text-[11px] text-[#71717A]">FastAPI + Lifespan</span>
              </div>
              <div class="nestapi-layer-arrow" aria-hidden="true">&darr;</div>
              <div class="nestapi-layer-node">
                <span class="font-mono-tag text-xs font-bold text-[#080707]">@App &amp; @Module Graph</span>
                <span class="font-mono-tag text-[11px] text-[#71717A]">apps/ Domains &bull; imports / exports</span>
              </div>
              <div class="nestapi-layer-arrow" aria-hidden="true">&darr;</div>
              <div class="nestapi-layer-node">
                <span class="font-mono-tag text-xs font-bold text-[#080707]">@Controller + DIContainer</span>
                <span class="font-mono-tag text-[11px] text-[#71717A]">SINGLETON &bull; REQUEST &bull; TRANSIENT</span>
              </div>
              <div class="nestapi-layer-arrow" aria-hidden="true">&darr;</div>
              <div class="nestapi-layer-node nestapi-layer-node--accent">
                <span class="font-mono-tag text-xs font-bold text-[#080707]">DatabaseService + BaseRepository</span>
                <span class="font-mono-tag text-[11px] text-[#C4112F] font-semibold">Prisma ORM &bull; @Transactional()</span>
              </div>
            </div>
          </div>
        </article>

        <!-- 02 · Request Lifecycle (AOP Pipeline) -->
        <article class="cell-liquid bg-white p-7 sm:p-8 flex flex-col justify-between reveal delay-100">
          <div>
            <div class="flex items-center justify-between gap-3 pb-4 mb-5 border-b border-[#E4E4E7]">
              <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider">02 &bull; REQUEST LIFECYCLE</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag font-semibold text-[#080707]">AOP Pipeline</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">
              <div class="nestapi-pipeline-step">
                <span class="text-[10px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider block mb-1">STEP 01</span>
                <div class="text-sm font-extrabold text-[#080707] mb-1">ASGI Context</div>
                <div class="text-xs font-mono-tag text-[#71717A]">RequestContext + Middlewares</div>
              </div>
              <div class="nestapi-pipeline-step">
                <span class="text-[10px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider block mb-1">STEP 02</span>
                <div class="text-sm font-extrabold text-[#080707] mb-1">Guards</div>
                <div class="text-xs font-mono-tag text-[#71717A]">@UseGuards &bull; CanActivate</div>
              </div>
              <div class="nestapi-pipeline-step">
                <span class="text-[10px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider block mb-1">STEP 03</span>
                <div class="text-sm font-extrabold text-[#080707] mb-1">Interceptors &amp; Pipes</div>
                <div class="text-xs font-mono-tag text-[#71717A]">Pre/Post &bull; PipeTransform</div>
              </div>
              <div class="nestapi-pipeline-step">
                <span class="text-[10px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider block mb-1">STEP 04</span>
                <div class="text-sm font-extrabold text-[#080707] mb-1">Filters</div>
                <div class="text-xs font-mono-tag text-[#71717A]">@Catch Error Mapping</div>
              </div>
            </div>
          </div>

          <div class="p-4 rounded-[2px] bg-[#080707] text-white border border-[#27272A]">
            <div class="text-[10px] font-mono-tag font-bold uppercase tracking-wider text-[#C4112F] mb-1">ISOLATED PER-REQUEST CONTEXTVAR</div>
            <div class="text-xs font-mono-tag text-[#E4E4E7]">request_id &bull; user &bull; db_transaction &bull; query_metrics</div>
          </div>
        </article>

        <!-- 03 · Modular Encapsulation (Strict Visibility) -->
        <article class="cell-liquid bg-white p-7 sm:p-8 flex flex-col justify-between reveal">
          <div>
            <div class="flex items-center justify-between gap-3 pb-4 mb-5 border-b border-[#E4E4E7]">
              <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider">03 &bull; MODULAR ENCAPSULATION</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag font-semibold text-[#080707]">Strict Visibility</span>
            </div>

            <div class="space-y-3">
              <div class="nestapi-tree-row nestapi-tree-row--root">
                <div class="text-xs font-mono-tag font-bold text-[#080707] mb-1">NestAPI(imports=[config_module, database_module]).register_apps([...])</div>
                <div class="text-xs text-[#71717A]">Root composition &amp; global <code class="nestapi-inline-code">common/</code> layer</div>
              </div>
              <div class="nestapi-tree-row">
                <div class="flex items-center justify-between gap-2 mb-1">
                  <span class="text-xs font-mono-tag font-bold text-[#080707]">src/apps/users &bull; products</span>
                  <span class="text-[10px] font-mono-tag font-bold text-[#C4112F] uppercase">@App Domain Units</span>
                </div>
                <div class="text-xs text-[#323232]">Self-contained vertical slices with explicit provider imports, exports, and circular dependency guards.</div>
              </div>
              <div class="nestapi-tree-row">
                <div class="flex items-center justify-between gap-2 mb-1">
                  <span class="text-xs font-mono-tag font-bold text-[#080707]">src/common/</span>
                  <span class="text-[10px] font-mono-tag font-bold text-[#71717A] uppercase">Shared Cross-Cutting</span>
                </div>
                <div class="text-xs text-[#323232]">Centralized Guards, Pipes, Interceptors, Exception Filters, and Strict DTO contracts.</div>
              </div>
            </div>
          </div>
        </article>

        <!-- 04 · Developer Workflow (CLI to Production) -->
        <article class="cell-liquid bg-white p-7 sm:p-8 flex flex-col justify-between reveal delay-100">
          <div>
            <div class="flex items-center justify-between gap-3 pb-4 mb-5 border-b border-[#E4E4E7]">
              <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider">04 &bull; DEVELOPER WORKFLOW</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag font-semibold text-[#080707]">CLI to Production</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div class="nestapi-cli-step">
                <span class="text-[10px] font-mono-tag font-bold text-[#C4112F] uppercase">01 INIT</span>
                <code class="block font-mono-tag text-xs font-bold text-[#080707] mt-1 mb-1">nestapi new</code>
                <span class="text-xs text-[#71717A]">src/ hybrid scaffold</span>
              </div>
              <div class="nestapi-cli-step">
                <span class="text-[10px] font-mono-tag font-bold text-[#C4112F] uppercase">02 GEN</span>
                <code class="block font-mono-tag text-xs font-bold text-[#080707] mt-1 mb-1">nestapi g resource --crud</code>
                <span class="text-xs text-[#71717A]">App + Controller + DTOs</span>
              </div>
              <div class="nestapi-cli-step">
                <span class="text-[10px] font-mono-tag font-bold text-[#C4112F] uppercase">03 DEV</span>
                <code class="block font-mono-tag text-xs font-bold text-[#080707] mt-1 mb-1">nestapi dev</code>
                <span class="text-xs text-[#71717A]">Uvicorn + hot reload</span>
              </div>
              <div class="nestapi-cli-step">
                <span class="text-[10px] font-mono-tag font-bold text-[#C4112F] uppercase">04 SHIP</span>
                <code class="block font-mono-tag text-xs font-bold text-[#080707] mt-1 mb-1">nestapi build</code>
                <span class="text-xs text-[#71717A]">Wheel distribution</span>
              </div>
            </div>
          </div>

          <div class="pt-4 mt-4 border-t border-[#E4E4E7] flex items-center justify-between text-xs font-mono-tag">
            <span class="text-[#71717A]">Powered by Typer + Rich</span>
            <a href="<?php echo esc_url( $nestapi_site_url . 'docs/cli' ); ?>" target="_blank" rel="noopener noreferrer" class="text-[#C4112F] font-bold hover:text-[#9E0D25] transition-colors">
              CLI Reference &rarr;
            </a>
          </div>
        </article>

      </div>
    </div>
  </section>

  <!-- ================= 4. CORE CAPABILITIES (ALL 13 PRODUCTION MODULES) ================= -->
  <section id="capabilities" data-liquid-section class="py-20 lg:py-24 bg-[#FAFAFA] border-b border-[#E4E4E7] scroll-mt-24">
    <div class="max-w-[1280px] mx-auto px-6">

      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
        <div class="max-w-2xl">
          <div class="inline-flex items-center gap-2 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em] mb-2.5">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            <span>CORE CAPABILITIES &bull; 13 COHESIVE ABSTRACTIONS</span>
          </div>
          <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-tight mb-3">
            Everything You Need to Build <span class="liquid-accent">Production APIs.</span>
          </h2>
          <p class="text-sm sm:text-base text-[#323232] leading-relaxed m-0">
            Designed around cohesive abstractions that scale cleanly from a single microservice to a multi-module enterprise platform.
          </p>
        </div>

        <!-- Interactive Capability Filter Tabs -->
        <div class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Filter NestAPI capabilities">
          <button type="button" data-cap-filter="all" aria-selected="true" class="nestapi-cap-tab is-active">All (13)</button>
          <button type="button" data-cap-filter="architecture" aria-selected="false" class="nestapi-cap-tab">Architecture &amp; IoC</button>
          <button type="button" data-cap-filter="data" aria-selected="false" class="nestapi-cap-tab">Data &amp; Types</button>
          <button type="button" data-cap-filter="platform" aria-selected="false" class="nestapi-cap-tab">Infra, Auth &amp; Scale</button>
        </div>
      </div>

      <div class="liquid-rail-x mb-12" aria-hidden="true"></div>

      <?php
      $capabilities = array(
          array(
              'num'      => '01',
              'tag'      => 'Architecture',
              'title'    => 'Modular Architecture',
              'desc'     => 'Enforce domain boundaries with @Module imports, exports, re-exports, and automatic circular module dependency detection.',
              'category' => 'architecture',
          ),
          array(
              'num'      => '02',
              'tag'      => 'IoC Container',
              'title'    => 'Dependency Injection',
              'desc'     => 'Automatic constructor injection driven by Python type hints across SINGLETON, REQUEST, and TRANSIENT scopes.',
              'category' => 'architecture',
          ),
          array(
              'num'      => '03',
              'tag'      => 'Execution',
              'title'    => 'Request Lifecycle Management',
              'desc'     => 'Formal OnModuleInit, OnApplicationBootstrap, OnModuleDestroy, and OnApplicationShutdown hooks.',
              'category' => 'architecture',
          ),
          array(
              'num'      => '04',
              'tag'      => 'AOP',
              'title'    => 'Guards, Interceptors & Filters',
              'desc'     => 'Compose CanActivate guards, pre/post Interceptors, @Catch exception filters, and class-based middlewares.',
              'category' => 'architecture',
          ),
          array(
              'num'      => '05',
              'tag'      => 'Data Layer',
              'title'    => 'ORM Integration',
              'desc'     => 'First-class PrismaModule.for_root(), lifecycle-managed PrismaService, and generic BaseRepository[T].',
              'category' => 'data',
          ),
          array(
              'num'      => '06',
              'tag'      => 'Consistency',
              'title'    => 'Transaction Management',
              'desc'     => '@Transactional() propagates interactive Prisma transactions across nested services via contextvars with automatic rollback.',
              'category' => 'data',
          ),
          array(
              'num'      => '07',
              'tag'      => 'Optimization',
              'title'    => 'Zero N+1 Query Protection',
              'desc'     => 'Request-scoped BaseDataLoader coalesces single-tick queries while QueryProfilerInterceptor detects duplicate query patterns.',
              'category' => 'data',
          ),
          array(
              'num'      => '08',
              'tag'      => 'Type Safety',
              'title'    => 'Strict DTO Validation',
              'desc'     => 'BaseDTO and ImmutableDTO enforce strict=True, extra="forbid", and automatic camelCase JSON aliases.',
              'category' => 'data',
          ),
          array(
              'num'      => '09',
              'tag'      => 'Concurrency',
              'title'    => 'Task Groups & Resilience',
              'desc'     => 'AsyncTaskRunner (asyncio.TaskGroup), @Timeout, @Retry, and @RunInThreadPool built for fault-tolerant workloads.',
              'category' => 'platform',
          ),
          array(
              'num'      => '10',
              'tag'      => 'OpenAPI',
              'title'    => 'API Documentation',
              'desc'     => 'Preserves exact Python signatures so FastAPI\'s Swagger UI, ReDoc, and /openapi.json schemas remain 100% accurate.',
              'category' => 'platform',
          ),
          array(
              'num'      => '11',
              'tag'      => 'Modularity',
              'title'    => 'Global Modules (@Global())',
              'desc'     => 'Mark a module\'s exports as application-wide. Import ConfigModule or PrismaModule once in AppModule — every other module receives providers automatically.',
              'category' => 'architecture',
          ),
          array(
              'num'      => '12',
              'tag'      => 'Infrastructure',
              'title'    => 'Built-in Configuration',
              'desc'     => 'ConfigService reads .env files and environment variables with no extra dependencies. get, get_int, get_bool, get_required, and environment checks built in.',
              'category' => 'platform',
          ),
          array(
              'num'      => '13',
              'tag'      => 'Auth',
              'title'    => 'JWT Authentication',
              'desc'     => 'Optional JwtModule.for_root() provides JwtService and JwtAuthGuard. Plug-in Bearer token auth with decoded payload stored in request.state.user.',
              'category' => 'platform',
          ),
      );
      ?>

      <div id="nestapi-capabilities-grid" class="swiss-grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 rounded-[2px]">
        <?php foreach ( $capabilities as $idx => $cap ) : ?>
          <article class="nestapi-cap-card cell-liquid bg-white p-7 flex flex-col justify-between reveal<?php echo ( $idx % 3 === 1 ) ? ' delay-100' : ( ( $idx % 3 === 2 ) ? ' delay-200' : '' ); ?>" data-cap-category="<?php echo esc_attr( $cap['category'] ); ?>">
            <div>
              <div class="flex items-center justify-between gap-2 mb-4">
                <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider"><?php echo esc_html( $cap['num'] ); ?> &bull; <?php echo esc_html( $cap['tag'] ); ?></span>
              </div>
              <h3 class="text-lg font-extrabold text-[#080707] tracking-tight mb-2.5"><?php echo esc_html( $cap['title'] ); ?></h3>
              <p class="text-sm text-[#323232] leading-relaxed m-0"><?php echo esc_html( $cap['desc'] ); ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

    </div>
  </section>

  <!-- ================= 5. DEVELOPER EXPERIENCE (TASKS CONTROLLER SPREAD) ================= -->
  <section data-liquid-section class="py-20 lg:py-24 bg-white border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

        <!-- Left Narrative -->
        <div class="lg:col-span-5 reveal">
          <div class="inline-flex items-center gap-2 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em] mb-2.5">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            <span>DEVELOPER EXPERIENCE</span>
          </div>
          <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-tight mb-5">
            APIs That Feel <span class="liquid-accent">Natural.</span>
          </h2>
          <p class="text-base text-[#323232] leading-relaxed mb-7">
            Keep FastAPI's native parameter injection and Pydantic v2 validation inside clean, testable, object-oriented controllers without sacrificing IDE autocompletion or OpenAPI fidelity.
          </p>

          <ul class="space-y-3 text-sm text-[#323232] list-none p-0 m-0 mb-8">
            <li class="flex items-start gap-3">
              <span class="text-[#C4112F] font-bold font-mono-tag shrink-0">&#10003;</span>
              <span>Constructor injection resolves services automatically from Python type hints</span>
            </li>
            <li class="flex items-start gap-3">
              <span class="text-[#C4112F] font-bold font-mono-tag shrink-0">&#10003;</span>
              <span>Native FastAPI <code class="nestapi-inline-code">Query</code>, <code class="nestapi-inline-code">Header</code>, <code class="nestapi-inline-code">Request</code>, and <code class="nestapi-inline-code">Response</code></span>
            </li>
            <li class="flex items-start gap-3">
              <span class="text-[#C4112F] font-bold font-mono-tag shrink-0">&#10003;</span>
              <span>Strict output validation via <code class="nestapi-inline-code">ApiResponse[T]</code> and <code class="nestapi-inline-code">BaseDTO</code></span>
            </li>
            <li class="flex items-start gap-3">
              <span class="text-[#C4112F] font-bold font-mono-tag shrink-0">&#10003;</span>
              <span>Declarative <code class="nestapi-inline-code">@UseGuards</code>, <code class="nestapi-inline-code">@UseInterceptors</code>, and <code class="nestapi-inline-code">@UseFilters</code></span>
            </li>
          </ul>

          <a href="<?php echo esc_url( $nestapi_site_url . 'docs/aop-lifecycle' ); ?>" target="_blank" rel="noopener noreferrer" class="btn-liquid-outline inline-flex items-center gap-2 px-5 py-3 rounded-[2px] font-bold text-xs font-mono-tag uppercase tracking-wider">
            <span>Explore AOP Lifecycle</span>
            <span aria-hidden="true">&rarr;</span>
          </a>
        </div>

        <!-- Right Obsidian Code Window (tasks_controller.py) -->
        <div class="lg:col-span-7 reveal delay-100">
          <div class="nestapi-code-window">
            <div class="nestapi-code-header">
              <div class="flex items-center gap-2.5">
                <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
                <span class="font-mono-tag text-xs font-bold text-white">tasks_controller.py</span>
              </div>
              <div class="flex items-center gap-3">
                <span class="font-mono-tag text-[10px] font-bold text-[#A1A1AA] uppercase tracking-wider">PYTHON &bull; STRICT TYPED</span>
                <button type="button" class="nestapi-code-copy-btn" data-copy-target="nestapi-controller-code" aria-label="Copy tasks_controller.py example">
                  <span class="nestapi-copy-label">Copy</span>
                </button>
              </div>
            </div>
            <pre class="nestapi-code-pre"><code id="nestapi-controller-code"><span class="nt-dec">@Controller</span>(<span class="nt-str">"/tasks"</span>, tags=[<span class="nt-str">"Tasks"</span>])
<span class="nt-dec">@UseInterceptors</span>(<span class="nt-cls">TimingInterceptor</span>)
<span class="nt-dec">@UseFilters</span>(<span class="nt-cls">ValueErrorFilter</span>)
<span class="nt-kw">class</span> <span class="nt-cls">TasksController</span>:
    <span class="nt-kw">def</span> <span class="nt-fn">__init__</span>(<span class="nt-self">self</span>, tasks_service: <span class="nt-cls">TasksService</span>) -&gt; <span class="nt-kw">None</span>:
        <span class="nt-self">self</span>._tasks_service = tasks_service

    <span class="nt-dec">@Get</span>(<span class="nt-str">"/"</span>)
    <span class="nt-kw">async def</span> <span class="nt-fn">list_tasks</span>(
        <span class="nt-self">self</span>, completed: <span class="nt-cls">bool</span> | <span class="nt-kw">None</span> = <span class="nt-cls">Query</span>(default=<span class="nt-kw">None</span>)
    ) -&gt; <span class="nt-cls">list</span>[<span class="nt-cls">TaskOut</span>]:
        <span class="nt-kw">return</span> <span class="nt-self">self</span>._tasks_service.list_tasks(completed=completed)

    <span class="nt-dec">@Post</span>(<span class="nt-str">"/"</span>, status_code=<span class="nt-num">201</span>)
    <span class="nt-dec">@UseGuards</span>(<span class="nt-cls">ApiKeyGuard</span>)
    <span class="nt-kw">async def</span> <span class="nt-fn">create_task</span>(<span class="nt-self">self</span>, body: <span class="nt-cls">CreateTaskDto</span>) -&gt; <span class="nt-cls">TaskOut</span>:
        <span class="nt-kw">return</span> <span class="nt-self">self</span>._tasks_service.create_task(body)</code></pre>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= 5.5 RAJTECH BD GO-TO FRAMEWORK & CLIENT VALUE ================= -->
  <section id="rajtech-framework" data-liquid-section class="py-20 lg:py-24 bg-white border-b border-[#E4E4E7] scroll-mt-24">
    <div class="max-w-[1280px] mx-auto px-6">

      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
        <div class="max-w-3xl">
          <div class="inline-flex items-center gap-2 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em] mb-2.5">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            <span>RAJTECH BD GO-TO FRAMEWORK &amp; ACHIEVEMENT</span>
          </div>
          <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-tight mb-3">
            Built to Power <span class="liquid-accent">Our Products &amp; Client Systems.</span>
          </h2>
          <p class="text-base text-[#323232] leading-relaxed m-0">
            NestAPI is RajTech BD Limited's proudest open-source engineering contribution &mdash; and our primary go-to backend framework for delivering fast, reliable, and endlessly flexible software.
          </p>
        </div>
        <div class="shrink-0">
          <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-[2px] bg-[#080707] text-white font-mono-tag text-xs font-bold uppercase tracking-wider">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            <span>Production Standard at RajTech BD</span>
          </span>
        </div>
      </div>

      <div class="liquid-rail-x mb-12" aria-hidden="true"></div>

      <!-- 4-Pillar Swiss Grid: Achievement, Company Products, Client Solutions, Flexibility -->
      <div class="swiss-grid grid-cols-1 md:grid-cols-2 rounded-[2px] mb-10 reveal">
        <article class="cell-liquid bg-white p-7 sm:p-8 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between gap-3 mb-4">
              <span class="text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em]">01 / ENGINEERING ACHIEVEMENT</span>
              <span class="px-2 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[10px] font-mono-tag font-bold text-[#080707] uppercase">PyPI &bull; MIT</span>
            </div>
            <h3 class="text-xl font-extrabold text-[#080707] tracking-tight mb-3">
              A Landmark Contribution to Python Engineering
            </h3>
            <p class="text-sm text-[#323232] leading-relaxed mb-5">
              Created and maintained inside RajTech BD Limited, NestAPI (<code class="nestapi-inline-code">nestapi-framework</code>) bridges the gap between raw FastAPI scripts and enterprise architecture. Published on PyPI with full PEP 561 strict typing, it reflects our team's deep systems engineering standard.
            </p>
          </div>
          <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap gap-2 text-[11px] font-mono-tag text-[#71717A]">
            <span class="text-[#080707] font-semibold">Open-Source Flagship</span>
            <span>&bull;</span>
            <span>PEP 561 Typed</span>
            <span>&bull;</span>
            <span>Battle-Tested Core</span>
          </div>
        </article>

        <article class="cell-liquid bg-white p-7 sm:p-8 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between gap-3 mb-4">
              <span class="text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em]">02 / PRODUCT VELOCITY</span>
              <span class="px-2 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[10px] font-mono-tag font-bold text-[#080707] uppercase">In-House Stack</span>
            </div>
            <h3 class="text-xl font-extrabold text-[#080707] tracking-tight mb-3">
              How It Accelerates RajTech BD Products
            </h3>
            <p class="text-sm text-[#323232] leading-relaxed mb-5">
              Every internal SaaS, ERP, and AI platform we build starts with <code class="nestapi-inline-code">nestapi g</code> scaffolding, pre-wired <code class="nestapi-inline-code">JwtModule</code>, <code class="nestapi-inline-code">ConfigModule</code>, and isolated <code class="nestapi-inline-code">@App</code> domain modules. Multiple squads ship features in parallel without architectural drift or setup overhead.
            </p>
          </div>
          <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap gap-2 text-[11px] font-mono-tag text-[#71717A]">
            <span class="text-[#080707] font-semibold">Zero Boilerplate</span>
            <span>&bull;</span>
            <span>Parallel Squads</span>
            <span>&bull;</span>
            <span>Consistent Codebase</span>
          </div>
        </article>

        <article class="cell-liquid bg-white p-7 sm:p-8 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between gap-3 mb-4">
              <span class="text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em]">03 / CLIENT PROBLEM SOLVING</span>
              <span class="px-2 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[10px] font-mono-tag font-bold text-[#080707] uppercase">Enterprise SLA</span>
            </div>
            <h3 class="text-xl font-extrabold text-[#080707] tracking-tight mb-3">
              Solving Client Challenges Faster &amp; Safer
            </h3>
            <p class="text-sm text-[#323232] leading-relaxed mb-5">
              Clients need rapid delivery without sacrificing data integrity. NestAPI's <code class="nestapi-inline-code">@Transactional()</code> Unit of Work, request-scoped DataLoader (eliminating N+1 queries), and automatic OpenAPI 3.1 Swagger docs mean fewer production bugs, faster QA sign-off, and effortless client team handover.
            </p>
          </div>
          <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap gap-2 text-[11px] font-mono-tag text-[#71717A]">
            <span class="text-[#080707] font-semibold">ACID Transactions</span>
            <span>&bull;</span>
            <span>Zero N+1 Queries</span>
            <span>&bull;</span>
            <span>Clean Handover</span>
          </div>
        </article>

        <article class="cell-liquid bg-white p-7 sm:p-8 flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between gap-3 mb-4">
              <span class="text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em]">04 / FLEXIBLE ARCHITECTURE</span>
              <span class="px-2 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[10px] font-mono-tag font-bold text-[#080707] uppercase">MVP to Scale</span>
            </div>
            <h3 class="text-xl font-extrabold text-[#080707] tracking-tight mb-3">
              One Flexible Project for Any Workload
            </h3>
            <p class="text-sm text-[#323232] leading-relaxed mb-5">
              Whether a client needs a lean 3-endpoint MVP, a multi-tenant SaaS, a high-concurrency fintech gateway, or an AI/LLM agentic pipeline, NestAPI adapts without lock-in. It stays 100% compatible with native FastAPI, Starlette, Pydantic v2, and the entire Python AI ecosystem.
            </p>
          </div>
          <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap gap-2 text-[11px] font-mono-tag text-[#71717A]">
            <span class="text-[#080707] font-semibold">AI &amp; LLM Ready</span>
            <span>&bull;</span>
            <span>Microservices &amp; Monoliths</span>
            <span>&bull;</span>
            <span>Zero Lock-In</span>
          </div>
        </article>
      </div>

    </div>
  </section>

  <!-- ================= 6. FRAMEWORK COMPARISON MATRIX ================= -->
  <section id="comparison" data-liquid-section class="py-20 lg:py-24 bg-[#FAFAFA] border-b border-[#E4E4E7] scroll-mt-24">
    <div class="max-w-[1280px] mx-auto px-6">

      <div class="max-w-3xl mb-10">
        <div class="inline-flex items-center gap-2 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em] mb-2.5">
          <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
          <span>SPEED, RELIABILITY &amp; FRAMEWORK MATRIX</span>
        </div>
        <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-tight mb-3">
          How NestAPI Compares to <span class="liquid-accent">Django, Laravel &amp; .NET.</span>
        </h2>
        <p class="text-base text-[#323232] leading-relaxed m-0">
          Built on async ASGI (<strong class="text-[#080707]">Uvicorn + Starlette + AnyIO</strong>) and Rust-backed <strong class="text-[#080707]">Pydantic v2</strong>, NestAPI delivers higher I/O concurrency than traditional Django or Laravel, rivals compiled .NET Minimal APIs on async workloads, and keeps 100% native Python &amp; AI velocity.
        </p>
      </div>

      <div class="liquid-rail-x mb-10" aria-hidden="true"></div>

      <!-- Speed & Reliability Advantage Strip -->
      <div class="swiss-grid grid-cols-1 md:grid-cols-3 rounded-[2px] mb-10 reveal">
        <div class="cell-liquid bg-white p-6">
          <span class="text-[10px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider block mb-2">ASYNC THROUGHPUT</span>
          <h3 class="text-base font-extrabold text-[#080707] mb-1.5">Faster I/O Than Django &amp; Laravel</h3>
          <p class="text-xs text-[#323232] leading-relaxed m-0">Non-blocking ASGI event loop with Rust-compiled Pydantic v2 validation handles high-concurrency APIs and LLM streaming without WSGI/PHP-FPM worker bottlenecks.</p>
        </div>
        <div class="cell-liquid bg-white p-6">
          <span class="text-[10px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider block mb-2">ENTERPRISE RELIABILITY</span>
          <h3 class="text-base font-extrabold text-[#080707] mb-1.5">Built-In @Transactional() &amp; N+1 Guard</h3>
          <p class="text-xs text-[#323232] leading-relaxed m-0">Unlike Django, Laravel, or .NET where N+1 protection requires manual tuning, NestAPI ships request-scoped DataLoader, N+1 profiling, and <code class="nestapi-inline-code">contextvars</code> UoW out of the box.</p>
        </div>
        <div class="cell-liquid bg-white p-6">
          <span class="text-[10px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider block mb-2">AI-NATIVE FLEXIBILITY</span>
          <h3 class="text-base font-extrabold text-[#080707] mb-1.5">.NET Structure Without Leaving Python</h3>
          <p class="text-xs text-[#323232] leading-relaxed m-0">Brings .NET-grade constructor DI and AOP Guards/Interceptors directly into Python &mdash; avoiding the cross-service serialization bridge required by PHP or C# for AI/ML.</p>
        </div>
      </div>

      <?php
      $matrix_rows = array(
          array( 'Execution Model & Async Speed', '✓ Native ASGI + AnyIO (Non-blocking)', 'WSGI first (ASGI partial)', 'PHP-FPM / Octane', '✓ Kestrel Async (Compiled)' ),
          array( 'Validation & Serialization Engine', '✓ Rust-backed Pydantic v2', 'Python DRF Serializers', 'PHP FormRequest', 'System.Text.Json / Fluent' ),
          array( 'Native AI / ML & Python Ecosystem', '✓ 100% Native (Zero Bridge)', '✓ 100% Native', 'External Bridge / API', 'External Bridge / ML.NET' ),
          array( 'Modular Domain Apps (@App / @Module)', '✓ Built-in (@App + @Module)', 'Django Apps (No DI)', 'Service Providers', 'Clean Arch / Assemblies' ),
          array( 'Zero-Boilerplate Constructor DI', '✓ Type-hint driven', '— (Manual wiring)', 'Service Container', '✓ Built-in DI Container' ),
          array( 'AOP Lifecycle (Guards, Interceptors, Filters)', '✓ Full AOP Pipeline', 'Middleware only', 'Middleware only', 'Filters & Middleware' ),
          array( 'Transactions & N+1 Query Protection', '✓ @Transactional() + DataLoader', 'atomic() (Manual N+1)', 'DB::transaction() (Manual N+1)', 'EF Core (Manual N+1)' ),
          array( 'Resource Scaffolding CLI', '✓ nestapi g (Full CRUD)', 'startapp (Basic)', '✓ artisan make:', 'dotnet new / scaffold' ),
          array( 'Native OpenAPI 3.1 / Swagger UI', '✓ 100% Built-in', 'Plugin (drf-spectacular)', 'Plugin (L5-Swagger)', 'Plugin (Swashbuckle)' ),
          array( 'Strict End-to-End Type Safety', '✓ PEP 561 + MyPy Strict', 'Optional (django-stubs)', 'Dynamic PHP / PHPStan', '✓ Static C# Typing' ),
          array( 'Memory Footprint & Flexibility', '✓ Lightweight (MVP to Enterprise)', 'Heavyweight monolith', 'Full-stack monolith', 'Heavier CLR runtime' ),
      );
      ?>

      <div class="overflow-x-auto border border-[#E4E4E7] rounded-[2px] bg-white reveal">
        <table class="nestapi-matrix-table">
          <thead>
            <tr>
              <th scope="col">Capability &amp; Architecture</th>
              <th scope="col" class="nestapi-col-highlight">
                <span class="inline-flex items-center gap-2">
                  <img src="<?php echo esc_url( $nestapi_logo_url ); ?>"
                       alt="NestAPI"
                       width="19"
                       height="14"
                       loading="lazy"
                       decoding="async"
                       class="nestapi-inline-logo shrink-0 object-contain"
                       style="aspect-ratio: 3 / 2;"
                       onerror="this.onerror=null;this.src='<?php echo esc_url( $nestapi_logo_local ); ?>';">
                  <span>NestAPI (RajTech Go-To)</span>
                </span>
              </th>
              <th scope="col">Django (DRF)</th>
              <th scope="col">Laravel (PHP)</th>
              <th scope="col">.NET (ASP.NET Core)</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ( $matrix_rows as $row ) : ?>
              <tr>
                <td class="font-semibold text-[#080707]"><?php echo esc_html( $row[0] ); ?></td>
                <td class="nestapi-col-highlight font-mono-tag font-bold text-[#080707]">
                  <span class="text-[#C4112F] mr-2">&#10003;</span><?php echo esc_html( ltrim( $row[1], "✓ " ) ); ?>
                </td>
                <td class="font-mono-tag text-xs <?php echo ( false !== strpos( $row[2], '—' ) ) ? 'text-[#A1A1AA]' : 'text-[#323232]'; ?>"><?php echo esc_html( $row[2] ); ?></td>
                <td class="font-mono-tag text-xs <?php echo ( false !== strpos( $row[3], '—' ) ) ? 'text-[#A1A1AA]' : 'text-[#323232]'; ?>"><?php echo esc_html( $row[3] ); ?></td>
                <td class="font-mono-tag text-xs <?php echo ( false !== strpos( $row[4], '—' ) ) ? 'text-[#A1A1AA]' : 'text-[#323232]'; ?>"><?php echo esc_html( $row[4] ); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </section>

  <!-- ================= 7. TECHNOLOGY FOUNDATION ================= -->
  <section data-liquid-section class="py-20 lg:py-24 bg-white border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">

      <div class="max-w-2xl mb-10">
        <div class="inline-flex items-center gap-2 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em] mb-2.5">
          <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
          <span>TECHNOLOGY FOUNDATION</span>
        </div>
        <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-tight mb-3">
          Built on a <span class="liquid-accent">Proven Stack.</span>
        </h2>
        <p class="text-base text-[#323232] leading-relaxed m-0">
          Industry-standard Python tooling unified under a cohesive object-oriented core.
        </p>
      </div>

      <div class="liquid-rail-x mb-12" aria-hidden="true"></div>

      <?php
      $tech_stack = array(
          array( 'FastAPI', 'ASGI routing & OpenAPI 3.1' ),
          array( 'Pydantic v2', 'Strict Rust-backed validation' ),
          array( 'Starlette & Uvicorn', 'High-throughput async server' ),
          array( 'Prisma ORM', 'Type-safe client & transactions' ),
          array( 'Typer + Rich', 'Full-featured developer CLI' ),
          array( 'AnyIO & TaskGroup', 'Structured async concurrency' ),
          array( 'Ruff', 'Fast linting & formatting' ),
          array( 'MyPy Strict', 'PEP 561 end-to-end typing' ),
      );
      ?>

      <div class="swiss-grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 rounded-[2px] reveal">
        <?php foreach ( $tech_stack as $idx => $tech ) : ?>
          <div class="cell-liquid bg-white p-6">
            <span class="text-[10px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider block mb-2">0<?php echo esc_html( (string) ( $idx + 1 ) ); ?></span>
            <h3 class="text-base font-extrabold text-[#080707] mb-1"><?php echo esc_html( $tech[0] ); ?></h3>
            <p class="text-xs text-[#71717A] font-mono-tag m-0"><?php echo esc_html( $tech[1] ); ?></p>
          </div>
        <?php endforeach; ?>
      </div>

    </div>
  </section>

  <!-- ================= 8. STRUCTURED DOCUMENTATION HUB (10 GUIDES) ================= -->
  <section data-liquid-section class="py-20 lg:py-24 bg-[#FAFAFA] border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">

      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-10">
        <div class="max-w-2xl">
          <div class="inline-flex items-center gap-2 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em] mb-2.5">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            <span>DOCUMENTATION</span>
          </div>
          <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-tight mb-3">
            Choose Your <span class="liquid-accent">Starting Point.</span>
          </h2>
          <p class="text-base text-[#323232] leading-relaxed m-0">
            Structured guides covering every layer of the framework at <a href="<?php echo esc_url( $nestapi_site_url ); ?>" target="_blank" rel="noopener noreferrer" class="text-[#C4112F] font-semibold hover:underline">nestapi-org.github.io</a>.
          </p>
        </div>
        <a href="<?php echo esc_url( $nestapi_docs_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn-liquid-outline inline-flex items-center gap-2 px-5 py-3 rounded-[2px] font-bold text-xs font-mono-tag uppercase tracking-wider">
          <span>Read All Docs</span>
          <span aria-hidden="true">&#8599;</span>
        </a>
      </div>

      <div class="liquid-rail-x mb-12" aria-hidden="true"></div>

      <?php
      $docs_guides = array(
          array( '01 · START', 'Getting Started', 'Install nestapi-framework and boot your first app.', 'https://nestapi-org.github.io/docs/getting-started' ),
          array( '02 · CLI', 'CLI Scaffolding', 'Generate projects, modules, controllers, and services.', 'https://nestapi-org.github.io/docs/cli' ),
          array( '03 · CORE', 'Modules & Encapsulation', 'Build clean module graphs with explicit exports.', 'https://nestapi-org.github.io/docs/modules' ),
          array( '04 · IOC', 'Dependency Injection', 'Master scopes, ClassProvider, and FactoryProvider.', 'https://nestapi-org.github.io/docs/dependency-injection' ),
          array( '05 · DATA', 'Database Integration', 'PrismaModule, BaseRepository, and @Transactional().', 'https://nestapi-org.github.io/docs/prisma-orm' ),
          array( '06 · AOP', 'Request Lifecycle', 'Guards, Interceptors, Exception Filters, and Hooks.', 'https://nestapi-org.github.io/docs/aop-lifecycle' ),
          array( '07 · REF', 'API Reference', 'Complete symbol index across all subpackages.', 'https://nestapi-org.github.io/docs/api-reference' ),
          array( '08 · SCALE', 'Advanced Guides', 'DataLoaders, N+1 Profiler, Concurrency & Strict DTOs.', 'https://nestapi-org.github.io/docs/n-plus-one-and-pagination' ),
          array( '09 · CONFIG', 'Configuration', 'ConfigModule, ConfigService, and .env variable management.', 'https://nestapi-org.github.io/docs/configuration' ),
          array( '10 · AUTH', 'Authentication & JWT', 'JwtModule, JwtService, and JwtAuthGuard for Bearer token auth.', 'https://nestapi-org.github.io/docs/authentication' ),
      );
      ?>

      <div class="swiss-grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 rounded-[2px] reveal">
        <?php foreach ( $docs_guides as $guide ) : ?>
          <a href="<?php echo esc_url( $guide[3] ); ?>" target="_blank" rel="noopener noreferrer" class="cell-liquid bg-white p-6 flex flex-col justify-between group">
            <div>
              <div class="flex items-center justify-between gap-2 mb-3">
                <span class="text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider"><?php echo esc_html( $guide[0] ); ?></span>
                <span class="text-xs font-mono-tag text-[#71717A] group-hover:text-[#C4112F] group-hover:translate-x-1 transition-all" aria-hidden="true">&rarr;</span>
              </div>
              <h3 class="text-base font-extrabold text-[#080707] group-hover:text-[#C4112F] transition-colors mb-1.5"><?php echo esc_html( $guide[1] ); ?></h3>
              <p class="text-xs text-[#323232] leading-relaxed m-0"><?php echo esc_html( $guide[2] ); ?></p>
            </div>
          </a>
        <?php endforeach; ?>
      </div>

    </div>
  </section>

  <!-- ================= 9. MAIN CONTRIBUTOR & CREATOR SPOTLIGHT ================= -->
  <section id="contributor" data-liquid-section class="py-20 lg:py-24 bg-white border-b border-[#E4E4E7] scroll-mt-24">
    <div class="max-w-[1280px] mx-auto px-6">

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">

        <!-- Left: Unobscured Architectural Portrait Frame -->
        <div class="lg:col-span-5 reveal">
          <figure class="m-0 rounded-[2px] overflow-hidden border border-[#E4E4E7] bg-white">
            <div class="raj-portrait-frame aspect-[4/5] w-full overflow-hidden bg-[#F4F4F5] border-b border-[#E4E4E7]">
              <img src="https://rajtechbd.com/wp-content/uploads/2026/11/Professional-Indian-Headshot1.png"
                   alt="Shamiul Shakib - Creator and Main Contributor of NestAPI, Software Engineer L2 (Full Stack &amp; AI Systems) at RajTech BD Limited"
                   width="600"
                   height="750"
                   loading="lazy"
                   decoding="async"
                   class="w-full h-full object-cover"
                   onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/avatar-default.svg' ); ?>';">
            </div>
            <figcaption class="p-6 bg-[#FAFAFA] border-t-2 border-t-[#C4112F]">
              <span class="text-[11px] font-mono-tag text-[#C4112F] uppercase font-bold tracking-[0.14em] block mb-1.5">CREATOR &amp; MAIN CONTRIBUTOR</span>
              <h3 class="text-2xl font-extrabold text-[#080707] tracking-tight mb-1">Shamiul Shakib</h3>
              <p class="text-xs text-[#71717A] font-mono-tag m-0">Software Engineer L2 (Full Stack &amp; AI Systems) &bull; RajTech BD Limited</p>
            </figcaption>
          </figure>
        </div>

        <!-- Right: Main Contributor Bio, Links & Architectural Philosophy -->
        <div class="lg:col-span-7 flex flex-col items-start lg:pt-4 reveal delay-100">
          <div class="inline-flex items-center gap-2 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em] mb-3">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            <span>OPEN-SOURCE AUTHORSHIP</span>
          </div>

          <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-[1.12] mb-5">
            Architected &amp; Maintained by <span class="liquid-accent">Shamiul Shakib.</span>
          </h2>

          <p class="text-[#323232] text-base leading-relaxed mb-5">
            <strong class="text-[#080707]">Shamiul Shakib</strong> is the creator and main contributor of <strong class="text-[#080707]">NestAPI</strong> (<code class="nestapi-inline-code">nestapi-framework</code>) and a <strong class="text-[#080707]">Software Engineer L2 (Full Stack &amp; AI Systems)</strong> at RajTech BD Limited. He designed NestAPI to bridge the gap between FastAPI's raw async velocity and the structural discipline required by large-scale enterprise Python backends.
          </p>

          <blockquote class="border-l-2 border-[#C4112F] pl-6 py-4 my-4 bg-[#FAFAFA] rounded-r-[2px] text-[#080707] italic text-base leading-relaxed w-full">
            "FastAPI gives Python engineers world-class async speed and OpenAPI precision. NestAPI adds the explicit module boundaries, constructor-driven DI, interactive transactions, and AOP lifecycle that production teams need as systems grow."
            <footer class="text-xs font-mono-tag font-bold not-italic text-[#C4112F] mt-3">&mdash; Shamiul Shakib, Creator &amp; Main Contributor</footer>
          </blockquote>

          <!-- Primary Contributor & Project Links -->
          <div class="flex flex-wrap items-center gap-3 mt-4 mb-7 w-full">
            <a href="<?php echo esc_url( $contributor_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn-liquid inline-flex items-center gap-2 px-6 py-3.5 rounded-[2px] font-bold text-sm tracking-wide">
              <span>Visit Portfolio &mdash; shamiulshakib.me</span>
              <span aria-hidden="true">&#8599;</span>
            </a>
            <a href="<?php echo esc_url( $nestapi_site_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn-liquid-outline inline-flex items-center gap-2 px-5 py-3.5 rounded-[2px] font-bold text-sm tracking-wide">
              <span>nestapi-org.github.io</span>
              <span aria-hidden="true">&#8599;</span>
            </a>
            <a href="<?php echo esc_url( $nestapi_github_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn-liquid-dark inline-flex items-center gap-2 px-5 py-3.5 rounded-[2px] font-bold text-xs font-mono-tag uppercase tracking-wider">
              <span>GitHub</span>
              <span aria-hidden="true">&#8599;</span>
            </a>
          </div>

          <!-- Contributor Links & Core Focus Ledger -->
          <div class="swiss-grid grid-cols-1 sm:grid-cols-3 rounded-[2px] w-full">
            <a href="<?php echo esc_url( $contributor_url ); ?>" target="_blank" rel="noopener noreferrer" class="cell-liquid p-4 bg-[#FAFAFA] group">
              <span class="text-[10px] font-mono-tag font-bold text-[#71717A] uppercase block mb-1">PORTFOLIO WEBSITE</span>
              <span class="text-xs font-mono-tag font-bold text-[#080707] group-hover:text-[#C4112F] transition-colors">shamiulshakib.me &#8599;</span>
            </a>
            <a href="<?php echo esc_url( $nestapi_site_url ); ?>" target="_blank" rel="noopener noreferrer" class="cell-liquid p-4 bg-white group">
              <span class="text-[10px] font-mono-tag font-bold text-[#71717A] uppercase block mb-1">PROJECT HOMEPAGE</span>
              <span class="text-xs font-mono-tag font-bold text-[#080707] group-hover:text-[#C4112F] transition-colors">nestapi-org.github.io &#8599;</span>
            </a>
            <a href="<?php echo esc_url( $nestapi_pypi_url ); ?>" target="_blank" rel="noopener noreferrer" class="cell-liquid p-4 bg-white group">
              <span class="text-[10px] font-mono-tag font-bold text-[#71717A] uppercase block mb-1">PYPI DISTRIBUTION</span>
              <span class="text-xs font-mono-tag font-bold text-[#080707] group-hover:text-[#C4112F] transition-colors">nestapi-framework &#8599;</span>
            </a>
          </div>

          <div class="mt-4 pt-5 border-t border-[#E4E4E7] flex flex-wrap items-center justify-between gap-4 w-full text-xs font-mono-tag text-[#71717A]">
            <span>Python 3.11+ &bull; FastAPI &bull; Pydantic v2 &bull; AI Systems</span>
            <a href="<?php echo esc_url( $about_url ); ?>" class="text-[#080707] font-bold hover:text-[#C4112F] transition-colors">Meet the RajTech BD Team &rarr;</a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= 10. OBSIDIAN FINAL CTA & COMMUNITY RESOURCES ================= -->
  <section class="py-20 lg:py-24 bg-[#080707] text-white">
    <div class="max-w-[1280px] mx-auto px-6">

      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start pb-12 border-b border-[#27272A]">
        <div class="lg:col-span-7">
          <div class="inline-flex items-center gap-3 px-3.5 py-2 rounded-[2px] bg-[#141313] border border-[#27272A] text-white text-[11px] font-mono-tag font-bold uppercase tracking-wider mb-5">
            <img src="<?php echo esc_url( $nestapi_logo_url ); ?>"
                 alt="NestAPI Logo"
                 width="24"
                 height="18"
                 loading="lazy"
                 decoding="async"
                 class="nestapi-cta-logo shrink-0 object-contain"
                 style="aspect-ratio: 3 / 2;"
                 onerror="this.onerror=null;this.src='<?php echo esc_url( $nestapi_logo_local ); ?>';">
            <span>NESTAPI V0.2.0 &bull; MIT LICENSE</span>
          </div>
          <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-white tracking-[-0.03em] leading-[1.1] mb-4">
            Build Faster with RajTech BD's Go-To Framework.
          </h2>
          <p class="text-base text-[#A1A1AA] leading-relaxed max-w-2xl mb-8">
            From internal SaaS products to mission-critical client platforms, NestAPI powers <strong class="text-white">RajTech BD Limited's</strong> fastest, most reliable Python &amp; AI backends. Explore the open-source framework or partner with our engineering team to build yours.
          </p>
          <div class="flex flex-wrap items-center gap-3">
            <a href="<?php echo esc_url( $nestapi_docs_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn-liquid inline-flex items-center gap-2 px-6 py-3.5 rounded-[2px] font-bold text-sm">
              <span>Read the Documentation</span>
              <span aria-hidden="true">&rarr;</span>
            </a>
            <a href="<?php echo esc_url( $nestapi_github_url ); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-[2px] bg-[#141313] border border-[#27272A] text-white font-bold text-sm hover:border-[#C4112F] transition-colors">
              <span>Explore GitHub</span>
              <span aria-hidden="true">&#8599;</span>
            </a>
            <a href="<?php echo esc_url( $contact_url ); ?>" data-open-meeting-modal class="inline-flex items-center gap-2 px-5 py-3.5 rounded-[2px] bg-transparent border border-[#27272A] text-[#D4D4D8] font-mono-tag font-bold text-xs uppercase tracking-wider hover:border-[#C4112F] hover:text-white transition-colors">
              <span>Schedule Consultation</span>
            </a>
          </div>
        </div>

        <!-- Ecosystem & Community Links Directory -->
        <div class="lg:col-span-5 grid grid-cols-2 gap-6 lg:border-l lg:border-[#27272A] lg:pl-8">
          <div>
            <h3 class="text-xs font-mono-tag font-bold uppercase tracking-[0.14em] text-white mb-4 flex items-center gap-2">
              <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
              Resources
            </h3>
            <ul class="space-y-2.5 text-xs font-mono-tag text-[#A1A1AA] list-none p-0 m-0">
              <li><a href="https://nestapi-org.github.io/docs/project-structure" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Project Structure</a></li>
              <li><a href="https://nestapi-org.github.io/docs/apps" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Apps &amp; Hybrid Architecture</a></li>
              <li><a href="https://nestapi-org.github.io/docs/aop-lifecycle" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Request Lifecycle</a></li>
              <li><a href="https://nestapi-org.github.io/docs/type-safety" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Strict DTOs</a></li>
              <li><a href="https://nestapi-org.github.io/docs/concurrency" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Async Concurrency</a></li>
            </ul>
          </div>
          <div>
            <h3 class="text-xs font-mono-tag font-bold uppercase tracking-[0.14em] text-white mb-4 flex items-center gap-2">
              <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
              Community
            </h3>
            <ul class="space-y-2.5 text-xs font-mono-tag text-[#A1A1AA] list-none p-0 m-0">
              <li><a href="<?php echo esc_url( $nestapi_github_url ); ?>" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">GitHub Repository</a></li>
              <li><a href="<?php echo esc_url( $nestapi_pypi_url ); ?>" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">PyPI Package</a></li>
              <li><a href="https://github.com/shakib5560/NestAPI/issues" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">GitHub Issues</a></li>
              <li><a href="https://github.com/shakib5560/NestAPI/blob/main/CONTRIBUTING.md" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">Contributing Guide</a></li>
              <li><a href="https://github.com/shakib5560/NestAPI/blob/main/LICENSE" target="_blank" rel="noopener noreferrer" class="hover:text-white transition-colors">MIT License</a></li>
              <li><a href="<?php echo esc_url( $contributor_url ); ?>" target="_blank" rel="noopener noreferrer" class="text-[#C4112F] font-semibold hover:text-white transition-colors">Shamiul Shakib &#8599;</a></li>
            </ul>
          </div>
        </div>
      </div>

      <div class="pt-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-[11px] font-mono-tag text-[#71717A]">
        <span>&copy; 2026 NestAPI Contributors &bull; Released under the MIT License.</span>
        <span>Python 3.11+ &bull; FastAPI &bull; Pydantic v2 &bull; PEP 561</span>
      </div>

    </div>
  </section>

</main>

<!-- Zero-Dependency Interactive Scripts: Copy Command/Code & Capability Filter Tabs -->
<script>
(function() {
  'use strict';

  // 1. Copy-to-Clipboard for Install Bar & Code Blocks
  var copyButtons = document.querySelectorAll('[data-copy-target]');
  copyButtons.forEach(function(btn) {
    btn.addEventListener('click', function() {
      var targetId = btn.getAttribute('data-copy-target');
      var targetEl = targetId ? document.getElementById(targetId) : null;
      if (!targetEl) return;

      var textToCopy = (targetEl.textContent || '').trim();
      var labelEl = btn.querySelector('.nestapi-copy-label');

      function showCopied() {
        btn.classList.add('is-copied');
        if (labelEl) labelEl.textContent = 'Copied';
        setTimeout(function() {
          btn.classList.remove('is-copied');
          if (labelEl) labelEl.textContent = 'Copy';
        }, 1800);
      }

      if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(textToCopy).then(showCopied).catch(function() {
          fallbackCopy(textToCopy, showCopied);
        });
      } else {
        fallbackCopy(textToCopy, showCopied);
      }
    });
  });

  function fallbackCopy(text, onDone) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.setAttribute('readonly', '');
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try {
      document.execCommand('copy');
      onDone();
    } catch (e) {}
    document.body.removeChild(ta);
  }

  // 2. Interactive Capability Category Tabs
  var filterTabs = document.querySelectorAll('.nestapi-cap-tab');
  var capCards = document.querySelectorAll('.nestapi-cap-card');

  filterTabs.forEach(function(tab) {
    tab.addEventListener('click', function() {
      var selected = tab.getAttribute('data-cap-filter') || 'all';

      filterTabs.forEach(function(t) {
        var active = t === tab;
        t.classList.toggle('is-active', active);
        t.setAttribute('aria-selected', active ? 'true' : 'false');
      });

      capCards.forEach(function(card) {
        var cat = card.getAttribute('data-cap-category');
        var visible = selected === 'all' || cat === selected;
        card.classList.toggle('hidden', !visible);
        if (visible) {
          card.classList.add('active');
        }
      });
    });
  });
})();
</script>

<?php
endif;

get_footer();
