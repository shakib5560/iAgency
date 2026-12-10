<?php
/**
 * Template Name: Services - RajTech BD
 *
 * @package RajTech_BD
 */

get_header();

$theme_uri   = get_template_directory_uri();
$contact_url = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'contact' ) : esc_url( home_url( '/contact/' ) );

// Check if page is edited with or previewed in Elementor
if ( rajtechbd_is_elementor_active() ) :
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
          if ( ! empty( trim( $content ) ) && '<!-- Handled by page-services.php -->' !== trim( $content ) && '<!-- Services & ERP Page with Elementor support -->' !== trim( $content ) ) {
              echo '<div class="max-w-[1280px] mx-auto px-6 py-8 entry-content">';
              the_content();
              echo '</div>';
          }
      }
  }
  ?>

  <!-- ================= PURE WHITE EXECUTIVE SERVICES HERO + SERVICE INDEX DIRECTORY ================= -->
  <section class="bg-white py-16 lg:py-24 border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

        <!-- Left Column: Value Proposition (Instant Paint) -->
        <div class="lg:col-span-7">
          <nav class="flex items-center gap-2 text-xs font-mono-tag text-[#71717A] mb-6" aria-label="Breadcrumb">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#080707] transition-colors">Home</a>
            <span>/</span>
            <span class="text-[#C4112F] font-semibold">Services &amp; ERP</span>
          </nav>

          <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#323232] text-[11px] font-mono-tag font-bold tracking-[0.1em] uppercase mb-6">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            <span>END-TO-END CAPABILITIES &bull; ZERO BLOAT</span>
          </div>

          <h1 class="text-4xl sm:text-5xl lg:text-[52px] font-extrabold tracking-[-0.035em] leading-[1.08] mb-6 text-[#080707]">
            Engineering Services Built for Scale, Speed &amp; Clarity.
          </h1>

          <p class="text-base sm:text-lg text-[#323232] leading-relaxed mb-8 max-w-2xl">
            From custom SaaS and modular ERP platforms to AI workflow automation, cloud infrastructure, and cybersecurity &mdash; delivered by senior engineers in Dhaka for teams worldwide.
          </p>

          <div class="flex flex-wrap items-center gap-3.5">
            <a href="<?php echo $contact_url; ?>" data-open-meeting-modal class="btn-liquid inline-flex items-center gap-2 px-6 py-3.5 rounded-[2px] font-bold text-sm">
              <span>Book Free Discovery Call</span>
              <span aria-hidden="true">&rarr;</span>
            </a>
            <a href="#services" class="btn-liquid-outline inline-flex items-center gap-2 px-6 py-3.5 rounded-[2px] font-bold text-sm">
              <span>Browse All Services</span>
              <span aria-hidden="true">&darr;</span>
            </a>
          </div>

          <!-- Compact Trust Strip -->
          <div class="mt-10 swiss-grid grid-cols-3 rounded-[2px] max-w-lg">
            <div class="p-4 bg-[#FAFAFA]">
              <div class="text-xl sm:text-2xl font-extrabold text-[#080707] font-mono-tag">5 Practices</div>
              <div class="text-[11px] text-[#71717A] font-mono-tag mt-0.5 uppercase">Full-Stack Coverage</div>
            </div>
            <div class="p-4 bg-white">
              <div class="text-xl sm:text-2xl font-extrabold text-[#080707] font-mono-tag">2-Week</div>
              <div class="text-[11px] text-[#71717A] font-mono-tag mt-0.5 uppercase">Sprint Demos</div>
            </div>
            <div class="p-4 bg-white">
              <div class="text-xl sm:text-2xl font-extrabold text-[#C4112F] font-mono-tag">100% IP</div>
              <div class="text-[11px] text-[#71717A] font-mono-tag mt-0.5 uppercase">Client Ownership</div>
            </div>
          </div>
        </div>

        <!-- Right Column: Sharp-Edged Service Index Directory -->
        <div class="lg:col-span-5">
          <div class="bg-[#FAFAFA] border border-[#E4E4E7] border-t-2 border-t-[#C4112F] rounded-[2px] p-6 sm:p-7">
            <div class="flex items-center justify-between gap-3 mb-3 pb-3 border-b border-[#E4E4E7]">
              <span class="text-xs font-mono-tag font-bold uppercase tracking-wider text-[#C4112F]">Quick Service Finder</span>
              <span class="text-[11px] font-mono-tag text-[#71717A]">Jump to capability</span>
            </div>
            <p class="text-sm text-[#323232] mb-5">
              What are you looking to build or improve right now? Pick a goal to jump straight to the matching service:
            </p>

            <div class="flex flex-col divide-y divide-[#E4E4E7] border border-[#E4E4E7] rounded-[2px] bg-white">
              <a href="#ai-systems" data-jump-filter="ai" class="service-jump-link cell-liquid flex items-center justify-between gap-3 p-3.5 transition-colors group">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] flex items-center justify-center text-xs font-mono-tag font-bold shrink-0">01</span>
                  <div>
                    <div class="text-sm font-bold text-[#080707] group-hover:text-[#C4112F] transition-colors">Automate workflows with AI</div>
                    <div class="text-xs text-[#71717A]">AI agents, chatbots &amp; LLM pipelines</div>
                  </div>
                </div>
                <span class="text-[#71717A] group-hover:text-[#C4112F] group-hover:translate-x-1 transition-all" aria-hidden="true">&rarr;</span>
              </a>

              <a href="#software-saas" data-jump-filter="software" class="service-jump-link cell-liquid flex items-center justify-between gap-3 p-3.5 transition-colors group">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] flex items-center justify-center text-xs font-mono-tag font-bold shrink-0">02</span>
                  <div>
                    <div class="text-sm font-bold text-[#080707] group-hover:text-[#C4112F] transition-colors">Build custom software or SaaS</div>
                    <div class="text-xs text-[#71717A]">Web apps, CRM/ERP &amp; e-commerce</div>
                  </div>
                </div>
                <span class="text-[#71717A] group-hover:text-[#C4112F] group-hover:translate-x-1 transition-all" aria-hidden="true">&rarr;</span>
              </a>

              <a href="#cybersecurity" data-jump-filter="security" class="service-jump-link cell-liquid flex items-center justify-between gap-3 p-3.5 transition-colors group">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] flex items-center justify-center text-xs font-mono-tag font-bold shrink-0">03</span>
                  <div>
                    <div class="text-sm font-bold text-[#080707] group-hover:text-[#C4112F] transition-colors">Audit &amp; secure applications</div>
                    <div class="text-xs text-[#71717A]">Pen-testing, vulnerability &amp; cloud security</div>
                  </div>
                </div>
                <span class="text-[#71717A] group-hover:text-[#C4112F] group-hover:translate-x-1 transition-all" aria-hidden="true">&rarr;</span>
              </a>

              <a href="#optimization" data-jump-filter="cloud" class="service-jump-link cell-liquid flex items-center justify-between gap-3 p-3.5 transition-colors group">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] flex items-center justify-center text-xs font-mono-tag font-bold shrink-0">04</span>
                  <div>
                    <div class="text-sm font-bold text-[#080707] group-hover:text-[#C4112F] transition-colors">Scale cloud, DevOps &amp; speed</div>
                    <div class="text-xs text-[#71717A]">AWS, Docker/K8s, CI/CD &amp; Core Web Vitals</div>
                  </div>
                </div>
                <span class="text-[#71717A] group-hover:text-[#C4112F] group-hover:translate-x-1 transition-all" aria-hidden="true">&rarr;</span>
              </a>

              <a href="#data-bi" data-jump-filter="data" class="service-jump-link cell-liquid flex items-center justify-between gap-3 p-3.5 transition-colors group">
                <div class="flex items-center gap-3">
                  <span class="w-8 h-8 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] flex items-center justify-center text-xs font-mono-tag font-bold shrink-0">05</span>
                  <div>
                    <div class="text-sm font-bold text-[#080707] group-hover:text-[#C4112F] transition-colors">Unlock data &amp; BI dashboards</div>
                    <div class="text-xs text-[#71717A]">ETL pipelines, analytics &amp; forecasting</div>
                  </div>
                </div>
                <span class="text-[#71717A] group-hover:text-[#C4112F] group-hover:translate-x-1 transition-all" aria-hidden="true">&rarr;</span>
              </a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= INTERACTIVE SERVICE CATALOG ================= -->
  <section id="services" data-liquid-section class="py-20 lg:py-24 bg-white border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">

      <!-- Section Header + Sharp Architectural Filter Tabs -->
      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-8 pb-8 mb-6">
        <div class="max-w-2xl">
          <div class="inline-flex items-center gap-2 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em] mb-3">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            <span>CORE SERVICE CATALOG</span>
          </div>
          <h2 class="liquid-text text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
            Specialized Engineering <span class="liquid-accent">Practices</span>
          </h2>
          <p class="text-[#323232] text-base mt-3 leading-relaxed">
            Every engagement includes clear deliverables, transparent sprint milestones, and clean, maintainable code. Filter by practice or explore all five below.
          </p>
        </div>

        <!-- Interactive Category Filter Tabs (Sharp 2px Geometry) -->
        <div class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Filter services by category">
          <button type="button" data-filter="all" aria-selected="true" class="service-filter-btn px-3.5 py-2 rounded-[2px] text-xs font-mono-tag font-bold bg-[#080707] text-white border border-[#080707] transition-colors cursor-pointer">
            All (5)
          </button>
          <button type="button" data-filter="ai" aria-selected="false" class="service-filter-btn px-3.5 py-2 rounded-[2px] text-xs font-mono-tag font-bold bg-white text-[#323232] border border-[#E4E4E7] hover:border-[#080707] transition-colors cursor-pointer">
            AI &amp; Automation
          </button>
          <button type="button" data-filter="software" aria-selected="false" class="service-filter-btn px-3.5 py-2 rounded-[2px] text-xs font-mono-tag font-bold bg-white text-[#323232] border border-[#E4E4E7] hover:border-[#080707] transition-colors cursor-pointer">
            Software &amp; SaaS
          </button>
          <button type="button" data-filter="security" aria-selected="false" class="service-filter-btn px-3.5 py-2 rounded-[2px] text-xs font-mono-tag font-bold bg-white text-[#323232] border border-[#E4E4E7] hover:border-[#080707] transition-colors cursor-pointer">
            Cybersecurity
          </button>
          <button type="button" data-filter="cloud" aria-selected="false" class="service-filter-btn px-3.5 py-2 rounded-[2px] text-xs font-mono-tag font-bold bg-white text-[#323232] border border-[#E4E4E7] hover:border-[#080707] transition-colors cursor-pointer">
            Cloud &amp; DevOps
          </button>
          <button type="button" data-filter="data" aria-selected="false" class="service-filter-btn px-3.5 py-2 rounded-[2px] text-xs font-mono-tag font-bold bg-white text-[#323232] border border-[#E4E4E7] hover:border-[#080707] transition-colors cursor-pointer">
            Data &amp; BI
          </button>
        </div>
      </div>

      <!-- Liquid-Fill Horizontal Architectural Divider -->
      <div class="liquid-rail-x mb-12" aria-hidden="true"></div>

      <!-- Service Cards Shared-Border Hairline Matrix -->
      <div id="service-catalog-grid" class="swiss-grid grid-cols-1 lg:grid-cols-2 rounded-[2px]">

        <!-- Card 01: AI Development & Business Automation -->
        <article id="ai-systems" data-category="ai" class="service-catalog-card cell-liquid bg-white p-7 sm:p-9 flex flex-col justify-between reveal">
          <div>
            <div class="flex items-center justify-between gap-4 mb-5">
              <div class="inline-flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] flex items-center justify-center">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                  </svg>
                </span>
                <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider">01 &bull; AI &amp; Automation</span>
              </div>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag font-semibold text-[#323232]">
                3&ndash;6 Wks Pilot
              </span>
            </div>

            <h3 class="text-2xl font-extrabold text-[#080707] tracking-tight mb-3">
              AI Development &amp; Business Automation
            </h3>
            <p class="text-[#323232] text-sm sm:text-base leading-relaxed mb-6">
              Eliminate repetitive manual work with custom AI agents, RAG knowledge assistants, and automated workflow pipelines integrated directly into your CRM, ERP, or support desk.
            </p>

            <div class="mb-6">
              <div class="text-xs font-mono-tag font-bold text-[#080707] uppercase tracking-wider mb-3">Key Deliverables</div>
              <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm text-[#323232] list-none p-0 m-0">
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> Autonomous AI Agent Pipelines</li>
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> RAG Knowledge Chatbots</li>
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> Document &amp; Invoice Extraction</li>
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> Webhook &amp; API Orchestration</li>
              </ul>
            </div>

            <!-- Expandable Scope & Outcomes Drawer -->
            <div class="border-t border-[#E4E4E7] pt-4 mb-6">
              <button type="button" class="scope-toggle-btn w-full flex items-center justify-between text-xs font-mono-tag font-bold text-[#080707] hover:text-[#C4112F] transition-colors cursor-pointer" aria-expanded="false">
                <span>VIEW SAMPLE USE CASES &amp; OUTCOMES</span>
                <span class="scope-chevron text-base font-mono-tag">+</span>
              </button>
              <div class="scope-drawer hidden mt-3 pt-3 border-t border-dashed border-[#D4D4D8] text-xs text-[#323232] space-y-2 leading-relaxed">
                <p><strong class="text-[#080707]">Best For:</strong> Operations teams handling high ticket volume, lead qualification, or manual data entry.</p>
                <p><strong class="text-[#080707]">Typical Outcome:</strong> 40&ndash;65% reduction in manual triage time with human-in-the-loop approval guardrails.</p>
                <p><strong class="text-[#080707]">Stack:</strong> Python, LangGraph, OpenAI/Gemini APIs, PostgreSQL pgvector, n8n.</p>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-between gap-4 pt-4 border-t border-[#E4E4E7]">
            <span class="text-xs font-mono-tag text-[#71717A]">Dedicated or Fixed Scope</span>
            <a href="<?php echo $contact_url; ?>?service=ai-automation" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#C4112F] hover:text-[#9E0D25] group">
              <span>Scope AI Project</span>
              <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </article>

        <!-- Card 02: Custom Software & SaaS Development -->
        <article id="software-saas" data-category="software" class="service-catalog-card cell-liquid bg-white p-7 sm:p-9 flex flex-col justify-between reveal delay-100">
          <div>
            <div class="flex items-center justify-between gap-4 mb-5">
              <div class="inline-flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] flex items-center justify-center">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                  </svg>
                </span>
                <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider">02 &bull; Software &amp; SaaS</span>
              </div>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag font-semibold text-[#323232]">
                6&ndash;12 Wks MVP
              </span>
            </div>

            <h3 class="text-2xl font-extrabold text-[#080707] tracking-tight mb-3">
              Custom Software &amp; SaaS Development
            </h3>
            <p class="text-[#323232] text-sm sm:text-base leading-relaxed mb-6">
              Architect and ship multi-tenant SaaS products, custom internal portals, CRM/ERP systems, and high-converting e-commerce platforms tailored to your exact business logic.
            </p>

            <div class="mb-6">
              <div class="text-xs font-mono-tag font-bold text-[#080707] uppercase tracking-wider mb-3">Key Deliverables</div>
              <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm text-[#323232] list-none p-0 m-0">
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> Multi-Tenant SaaS Architecture</li>
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> Custom Web &amp; Mobile Apps</li>
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> Payment &amp; Subscription Billing</li>
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> REST / GraphQL API Ecosystems</li>
              </ul>
            </div>

            <div class="border-t border-[#E4E4E7] pt-4 mb-6">
              <button type="button" class="scope-toggle-btn w-full flex items-center justify-between text-xs font-mono-tag font-bold text-[#080707] hover:text-[#C4112F] transition-colors cursor-pointer" aria-expanded="false">
                <span>VIEW SAMPLE USE CASES &amp; OUTCOMES</span>
                <span class="scope-chevron text-base font-mono-tag">+</span>
              </button>
              <div class="scope-drawer hidden mt-3 pt-3 border-t border-dashed border-[#D4D4D8] text-xs text-[#323232] space-y-2 leading-relaxed">
                <p><strong class="text-[#080707]">Best For:</strong> Founders launching B2B SaaS MVPs or enterprises replacing brittle legacy spreadsheets.</p>
                <p><strong class="text-[#080707]">Typical Outcome:</strong> Production-ready v1 with automated tests, role-based access, and zero vendor lock-in.</p>
                <p><strong class="text-[#080707]">Stack:</strong> React, Next.js, Node.js, Python/Django, Flutter, PostgreSQL, WordPress/Shopify.</p>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-between gap-4 pt-4 border-t border-[#E4E4E7]">
            <span class="text-xs font-mono-tag text-[#71717A]">Full-Cycle Engineering</span>
            <a href="<?php echo $contact_url; ?>?service=custom-software" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#C4112F] hover:text-[#9E0D25] group">
              <span>Scope Software Build</span>
              <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </article>

        <!-- Card 03: Cybersecurity & Application Security -->
        <article id="cybersecurity" data-category="security" class="service-catalog-card cell-liquid bg-white p-7 sm:p-9 flex flex-col justify-between reveal">
          <div>
            <div class="flex items-center justify-between gap-4 mb-5">
              <div class="inline-flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-[2px] bg-[#C4112F]/[0.06] border border-[#C4112F]/20 text-[#C4112F] flex items-center justify-center">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                  </svg>
                </span>
                <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider">03 &bull; Cybersecurity</span>
              </div>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag font-semibold text-[#323232]">
                1&ndash;2 Wks Audit
              </span>
            </div>

            <h3 class="text-2xl font-extrabold text-[#080707] tracking-tight mb-3">
              Cybersecurity &amp; Application Security
            </h3>
            <p class="text-[#323232] text-sm sm:text-base leading-relaxed mb-6">
              Identify and remediate vulnerabilities before attackers do. We run thorough penetration tests, OWASP code reviews, and cloud posture hardening for web apps and APIs.
            </p>

            <div class="mb-6">
              <div class="text-xs font-mono-tag font-bold text-[#080707] uppercase tracking-wider mb-3">Key Deliverables</div>
              <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm text-[#323232] list-none p-0 m-0">
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> Web &amp; API Penetration Testing</li>
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> OWASP Top-10 Code Audits</li>
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> Cloud IAM &amp; Network Hardening</li>
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> Prioritized Remediation Report</li>
              </ul>
            </div>

            <div class="border-t border-[#E4E4E7] pt-4 mb-6">
              <button type="button" class="scope-toggle-btn w-full flex items-center justify-between text-xs font-mono-tag font-bold text-[#080707] hover:text-[#C4112F] transition-colors cursor-pointer" aria-expanded="false">
                <span>VIEW SAMPLE USE CASES &amp; OUTCOMES</span>
                <span class="scope-chevron text-base font-mono-tag">+</span>
              </button>
              <div class="scope-drawer hidden mt-3 pt-3 border-t border-dashed border-[#D4D4D8] text-xs text-[#323232] space-y-2 leading-relaxed">
                <p><strong class="text-[#080707]">Best For:</strong> FinTech, SaaS, and e-commerce platforms preparing for enterprise security reviews or compliance.</p>
                <p><strong class="text-[#080707]">Typical Outcome:</strong> Actionable risk matrix with reproducible PoCs and hands-on patch verification.</p>
                <p><strong class="text-[#080707]">Standards:</strong> OWASP ASVS, NIST guidelines, Zero-Trust IAM &amp; SSL/WAF hardening.</p>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-between gap-4 pt-4 border-t border-[#E4E4E7]">
            <span class="text-xs font-mono-tag text-[#71717A]">Audit + Patch Support</span>
            <a href="<?php echo $contact_url; ?>?service=cybersecurity" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#C4112F] hover:text-[#9E0D25] group">
              <span>Request Security Audit</span>
              <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </article>

        <!-- Card 04: Cloud Computing, DevOps & Speed Optimization -->
        <article id="optimization" data-category="cloud" class="service-catalog-card cell-liquid bg-white p-7 sm:p-9 flex flex-col justify-between reveal delay-100">
          <div>
            <div class="flex items-center justify-between gap-4 mb-5">
              <div class="inline-flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#080707] flex items-center justify-center">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path>
                  </svg>
                </span>
                <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider">04 &bull; Cloud &amp; DevOps</span>
              </div>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag font-semibold text-[#323232]">
                99.9% Uptime SLA
              </span>
            </div>

            <h3 class="text-2xl font-extrabold text-[#080707] tracking-tight mb-3">
              Cloud, DevOps &amp; Performance Engineering
            </h3>
            <p class="text-[#323232] text-sm sm:text-base leading-relaxed mb-6">
              Eliminate downtime and sluggish page loads. We design resilient AWS/cloud infrastructure, zero-downtime CI/CD pipelines, and Core Web Vitals speed optimization for WordPress, Shopify, and custom apps.
            </p>

            <div class="mb-6">
              <div class="text-xs font-mono-tag font-bold text-[#080707] uppercase tracking-wider mb-3">Key Deliverables</div>
              <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm text-[#323232] list-none p-0 m-0">
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> AWS / Cloud Migration &amp; IaC</li>
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> Docker &amp; Kubernetes Orchestration</li>
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> Automated CI/CD Pipelines</li>
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> WordPress / Shopify Speed Tuning</li>
              </ul>
            </div>

            <div class="border-t border-[#E4E4E7] pt-4 mb-6">
              <button type="button" class="scope-toggle-btn w-full flex items-center justify-between text-xs font-mono-tag font-bold text-[#080707] hover:text-[#C4112F] transition-colors cursor-pointer" aria-expanded="false">
                <span>VIEW SAMPLE USE CASES &amp; OUTCOMES</span>
                <span class="scope-chevron text-base font-mono-tag">+</span>
              </button>
              <div class="scope-drawer hidden mt-3 pt-3 border-t border-dashed border-[#D4D4D8] text-xs text-[#323232] space-y-2 leading-relaxed">
                <p><strong class="text-[#080707]">Best For:</strong> Growing teams facing slow deployments, high cloud bills, or poor mobile Core Web Vitals.</p>
                <p><strong class="text-[#080707]">Typical Outcome:</strong> Sub-second TTFB, 90+ Lighthouse scores, and 25&ndash;40% cloud cost optimization.</p>
                <p><strong class="text-[#080707]">Stack:</strong> AWS, Terraform, Docker, Kubernetes, GitHub Actions, Cloudflare, Redis.</p>
              </div>
            </div>
          </div>

          <div class="flex items-center justify-between gap-4 pt-4 border-t border-[#E4E4E7]">
            <span class="text-xs font-mono-tag text-[#71717A]">Infrastructure &amp; Speed</span>
            <a href="<?php echo $contact_url; ?>?service=cloud-devops" class="inline-flex items-center gap-1.5 text-sm font-bold text-[#C4112F] hover:text-[#9E0D25] group">
              <span>Optimize Infrastructure</span>
              <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </article>

        <!-- Card 05: Data Engineering & Business Intelligence -->
        <article id="data-bi" data-category="data" class="service-catalog-card cell-liquid lg:col-span-2 bg-[#FAFAFA] p-7 sm:p-9 reveal">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7">
              <div class="flex flex-wrap items-center gap-3 mb-4">
                <span class="w-9 h-9 rounded-[2px] bg-white border border-[#E4E4E7] text-[#C4112F] flex items-center justify-center">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                  </svg>
                </span>
                <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider">05 &bull; Data &amp; Business Intelligence</span>
                <span class="px-2.5 py-1 rounded-[2px] bg-white border border-[#E4E4E7] text-[11px] font-mono-tag font-semibold text-[#323232]">
                  Real-Time BI
                </span>
              </div>

              <h3 class="text-2xl font-extrabold text-[#080707] tracking-tight mb-3">
                Data Engineering &amp; Executive BI Dashboards
              </h3>
              <p class="text-[#323232] text-sm sm:text-base leading-relaxed mb-5">
                Unify fragmented databases, ERPs, and ad platforms into clean, reliable data warehouses with real-time executive dashboards and predictive forecasting.
              </p>

              <div class="border-t border-[#E4E4E7] pt-4">
                <button type="button" class="scope-toggle-btn w-full flex items-center justify-between text-xs font-mono-tag font-bold text-[#080707] hover:text-[#C4112F] transition-colors cursor-pointer" aria-expanded="false">
                  <span>VIEW SAMPLE USE CASES &amp; OUTCOMES</span>
                  <span class="scope-chevron text-base font-mono-tag">+</span>
                </button>
                <div class="scope-drawer hidden mt-3 pt-3 border-t border-dashed border-[#D4D4D8] text-xs text-[#323232] space-y-2 leading-relaxed">
                  <p><strong class="text-[#080707]">Best For:</strong> Leadership teams spending days manually stitching Excel reports from multiple branches or tools.</p>
                  <p><strong class="text-[#080707]">Typical Outcome:</strong> Automated daily/real-time KPI visibility across revenue, inventory, and customer cohorts.</p>
                </div>
              </div>
            </div>

            <div class="lg:col-span-5 bg-white border border-[#E4E4E7] rounded-[2px] p-6">
              <div class="text-xs font-mono-tag font-bold text-[#080707] uppercase tracking-wider mb-3">Key Deliverables</div>
              <ul class="space-y-2.5 text-sm text-[#323232] list-none p-0 m-0 mb-6">
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> Automated ETL / ELT Data Pipelines</li>
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> PostgreSQL &amp; Warehouse Optimization</li>
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> Interactive Executive BI Dashboards</li>
                <li class="flex items-start gap-2"><span class="text-[#C4112F] font-bold">&check;</span> Demand &amp; Revenue Forecasting</li>
              </ul>
              <a href="<?php echo $contact_url; ?>?service=data-bi" class="btn-liquid-dark w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded-[2px] font-bold text-sm">
                <span>Discuss Data Architecture</span>
                <span aria-hidden="true">&rarr;</span>
              </a>
            </div>
          </div>
        </article>

      </div>
    </div>
  </section>

  <!-- ================= ENTERPRISE DOMAIN SOLUTIONS (2x2 SHARED-BORDER MATRIX) ================= -->
  <section id="enterprise-solutions" data-liquid-section class="py-20 lg:py-24 bg-[#FAFAFA] border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      <div class="max-w-2xl mb-10">
        <div class="inline-flex items-center gap-2 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em] mb-3">
          <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
          <span>TURNKEY ENTERPRISE SYSTEMS</span>
        </div>
        <h2 class="liquid-text text-3xl sm:text-4xl font-extrabold tracking-tight mb-3">
          Industry-Proven Platform <span class="liquid-accent">Architectures</span>
        </h2>
        <p class="text-[#323232] text-base leading-relaxed">
          Pre-architected blueprints we customize to your exact workflows &mdash; cutting delivery timelines in half without sacrificing ownership.
        </p>
      </div>

      <div class="liquid-rail-x mb-12" aria-hidden="true"></div>

      <div class="swiss-grid grid-cols-1 md:grid-cols-2 rounded-[2px]">

        <!-- Solution 1: Custom Modular ERP -->
        <div id="solutions" class="cell-liquid bg-white flex flex-col reveal">
          <div class="px-6 py-3 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[11px] font-mono-tag font-bold uppercase tracking-wider">
            <span class="text-[#C4112F]">ENTERPRISE ARCHITECTURE</span>
            <span class="text-[#71717A]">MODULE 01</span>
          </div>
          <div class="raj-media-frame aspect-[16/9] bg-[#F4F4F5] overflow-hidden border-b border-[#E4E4E7]">
            <img src="<?php echo esc_url( $theme_uri . '/assets/images/rajtechbd-meeting.png' ); ?>"
                 alt="ERP Architecture and Strategy Session"
                 width="800"
                 height="450"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover">
          </div>
          <div class="p-7 sm:p-8 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-2xl font-extrabold text-[#080707] tracking-tight mb-3">
                Custom Modular ERP Systems
              </h3>
              <p class="text-[#323232] text-sm leading-relaxed mb-5">
                Replace fragmented spreadsheets with a unified, modular ERP tailored for procurement, HR records, multi-branch operations, and customer lifecycles.
              </p>
              <ul class="space-y-2 text-sm font-semibold text-[#323232] list-none p-0 mb-6">
                <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Multi-Branch Supply Chain &amp; Procurement</li>
                <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Granular Role-Based Access Control (RBAC)</li>
                <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> PostgreSQL with Row-Level Locking</li>
              </ul>
            </div>
            <a href="<?php echo $contact_url; ?>?service=custom-erp" class="text-sm font-bold text-[#C4112F] hover:text-[#9E0D25] inline-flex items-center gap-1 group">
              <span>Request Custom ERP Scope</span>
              <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </div>

        <!-- Solution 2: Multi-Warehouse Inventory -->
        <div id="inventory" class="cell-liquid bg-white flex flex-col reveal delay-100">
          <div class="px-6 py-3 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[11px] font-mono-tag font-bold uppercase tracking-wider">
            <span class="text-[#C4112F]">LOGISTICS AUTOMATION</span>
            <span class="text-[#71717A]">MODULE 02</span>
          </div>
          <div class="raj-media-frame aspect-[16/9] bg-[#F4F4F5] overflow-hidden border-b border-[#E4E4E7]">
            <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80"
                 alt="Automated Inventory Logistics and Distribution"
                 width="1200"
                 height="675"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover">
          </div>
          <div class="p-7 sm:p-8 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-2xl font-extrabold text-[#080707] tracking-tight mb-3">
                Multi-Warehouse Inventory &amp; Barcode Tracking
              </h3>
              <p class="text-[#323232] text-sm leading-relaxed mb-5">
                Real-time stock synchronization across retail outlets, fulfillment depots, and e-commerce storefronts with atomic concurrency that prevents overselling.
              </p>
              <ul class="space-y-2 text-sm font-semibold text-[#323232] list-none p-0 mb-6">
                <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Automated Barcode &amp; QR SKU Generation</li>
                <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Low-Stock Forecasting &amp; Auto-Reordering</li>
                <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Handheld Scanner &amp; Mobile App Sync</li>
              </ul>
            </div>
            <a href="<?php echo $contact_url; ?>?service=inventory" class="text-sm font-bold text-[#C4112F] hover:text-[#9E0D25] inline-flex items-center gap-1 group">
              <span>Consult on Warehouse Automation</span>
              <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </div>

        <!-- Solution 3: Corporate Finance -->
        <div id="finance" class="cell-liquid bg-white flex flex-col reveal">
          <div class="px-6 py-3 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[11px] font-mono-tag font-bold uppercase tracking-wider">
            <span class="text-[#C4112F]">FINTECH &amp; BILLING</span>
            <span class="text-[#71717A]">MODULE 03</span>
          </div>
          <div class="raj-media-frame aspect-[16/9] bg-[#F4F4F5] overflow-hidden border-b border-[#E4E4E7]">
            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80"
                 alt="FinTech Analytics and Realtime Reporting"
                 width="1200"
                 height="675"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover">
          </div>
          <div class="p-7 sm:p-8 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-2xl font-extrabold text-[#080707] tracking-tight mb-3">
                Corporate Finance &amp; Automated Billing Suite
              </h3>
              <p class="text-[#323232] text-sm leading-relaxed mb-5">
                Streamline voucher approvals, multi-currency invoicing, VAT compliance, and automated payroll with real-time executive balance sheet reporting.
              </p>
              <ul class="space-y-2 text-sm font-semibold text-[#323232] list-none p-0 mb-6">
                <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Automated Ledger &amp; Bank Reconciliation</li>
                <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Multi-Currency Invoicing &amp; VAT Rules</li>
                <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Instant Executive Cashflow Forecasting</li>
              </ul>
            </div>
            <a href="<?php echo $contact_url; ?>?service=finance" class="text-sm font-bold text-[#C4112F] hover:text-[#9E0D25] inline-flex items-center gap-1 group">
              <span>Request Financial Suite Demo</span>
              <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </div>

        <!-- Solution 4: High-Scale LMS -->
        <div id="lms" class="cell-liquid bg-white flex flex-col reveal delay-100">
          <div class="px-6 py-3 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[11px] font-mono-tag font-bold uppercase tracking-wider">
            <span class="text-[#C4112F]">EDTECH CONCURRENCY</span>
            <span class="text-[#71717A]">MODULE 04</span>
          </div>
          <div class="raj-media-frame aspect-[16/9] bg-[#F4F4F5] overflow-hidden border-b border-[#E4E4E7]">
            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80"
                 alt="EdTech Collaborative LMS Platform"
                 width="1200"
                 height="675"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover">
          </div>
          <div class="p-7 sm:p-8 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-2xl font-extrabold text-[#080707] tracking-tight mb-3">
                Learning Management Systems (LMS)
              </h3>
              <p class="text-[#323232] text-sm leading-relaxed mb-5">
                Interactive course delivery, live student assessments, automated certificate generation, and cohort portals engineered for 50,000+ simultaneous learners.
              </p>
              <ul class="space-y-2 text-sm font-semibold text-[#323232] list-none p-0 mb-6">
                <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> High-Concurrency DRM Video Streaming</li>
                <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Automated Real-Time Quiz Grading Engine</li>
                <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Cryptographically Verified PDF Certificates</li>
              </ul>
            </div>
            <a href="<?php echo $contact_url; ?>?service=lms" class="text-sm font-bold text-[#C4112F] hover:text-[#9E0D25] inline-flex items-center gap-1 group">
              <span>Consult on LMS Architecture</span>
              <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= ENGAGEMENT MODELS (HOW WE WORK) ================= -->
  <section id="engagement-models" class="py-20 bg-white border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      <div class="max-w-2xl mb-12">
        <div class="inline-flex items-center gap-2 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em] mb-3">
          <span>FLEXIBLE COLLABORATION</span>
        </div>
        <h2 class="liquid-text text-3xl sm:text-4xl font-extrabold tracking-tight">Choose How You Want to <span class="liquid-accent">Work With Us</span></h2>
        <p class="text-sm sm:text-base text-[#323232] mt-2">Whether you need a complete product build or a dedicated engineering squad, we adapt to your workflow.</p>
      </div>

      <div class="swiss-grid grid-cols-1 md:grid-cols-3 rounded-[2px]">
        <div class="cell-liquid p-8 bg-white reveal">
          <div class="text-xs font-mono-tag font-bold text-[#71717A] uppercase mb-2">Model 01</div>
          <h3 class="text-xl font-extrabold text-[#080707] mb-2">Fixed-Scope Product Build</h3>
          <p class="text-sm text-[#323232] leading-relaxed mb-5">
            Ideal when your requirements are well-defined and you want predictable budget and launch milestones.
          </p>
          <ul class="space-y-2 text-xs font-semibold text-[#323232] list-none p-0">
            <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Detailed Architecture &amp; Milestone Plan</li>
            <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Bi-Weekly Live Staging Demos</li>
            <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> 30-Day Post-Launch Warranty</li>
          </ul>
        </div>

        <div class="cell-liquid p-8 bg-[#FAFAFA] border-t-2 border-t-[#C4112F] reveal delay-100">
          <div class="flex items-center justify-between gap-2 mb-2">
            <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase">Model 02</span>
            <span class="px-2 py-0.5 rounded-[2px] bg-[#C4112F] text-white text-[10px] font-mono-tag font-bold uppercase">Most Popular</span>
          </div>
          <h3 class="text-xl font-extrabold text-[#080707] mb-2">Dedicated Engineering Pod</h3>
          <p class="text-sm text-[#323232] leading-relaxed mb-5">
            Your own cross-functional squad (Full-Stack, AI/DevOps, QA) integrated directly into your Slack, Jira, and GitHub.
          </p>
          <ul class="space-y-2 text-xs font-semibold text-[#323232] list-none p-0">
            <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Direct Daily Engineer Access</li>
            <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Flexible Monthly Scaling</li>
            <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Continuous Feature &amp; Ops Delivery</li>
          </ul>
        </div>

        <div class="cell-liquid p-8 bg-white reveal delay-200">
          <div class="text-xs font-mono-tag font-bold text-[#71717A] uppercase mb-2">Model 03</div>
          <h3 class="text-xl font-extrabold text-[#080707] mb-2">Technical Audit &amp; Advisory</h3>
          <p class="text-sm text-[#323232] leading-relaxed mb-5">
            Fast, high-impact 1&ndash;2 week engagements to diagnose performance bottlenecks, security gaps, or cloud costs.
          </p>
          <ul class="space-y-2 text-xs font-semibold text-[#323232] list-none p-0">
            <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Codebase &amp; Database Deep Dive</li>
            <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Security &amp; Core Web Vitals Report</li>
            <li class="flex items-center gap-2"><span class="text-[#C4112F]">&check;</span> Actionable Refactoring Roadmap</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= TECH STACK MATRIX ================= -->
  <section class="py-16 bg-[#FAFAFA] border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      <div class="max-w-2xl mb-10">
        <h2 class="text-2xl font-extrabold text-[#080707] tracking-tight">Core Technologies in Our Arsenal</h2>
        <p class="text-sm text-[#71717A] mt-2">Tested, benchmarked, and production-proven across millions of transactions.</p>
      </div>

      <div class="swiss-grid grid-cols-2 sm:grid-cols-4 rounded-[2px]">
        <div class="cell-liquid bg-white p-6">
          <div class="font-extrabold text-lg text-[#080707]">PostgreSQL &amp; Redis</div>
          <div class="text-xs text-[#71717A] mt-1 font-mono-tag">Atomic Databases</div>
        </div>
        <div class="cell-liquid bg-white p-6">
          <div class="font-extrabold text-lg text-[#080707]">Node.js &amp; Python</div>
          <div class="text-xs text-[#71717A] mt-1 font-mono-tag">Microservices &amp; AI</div>
        </div>
        <div class="cell-liquid bg-white p-6">
          <div class="font-extrabold text-lg text-[#080707]">WordPress &amp; Shopify</div>
          <div class="text-xs text-[#71717A] mt-1 font-mono-tag">Elementor &amp; Liquid</div>
        </div>
        <div class="cell-liquid bg-white p-6">
          <div class="font-extrabold text-lg text-[#080707]">Flutter &amp; React</div>
          <div class="text-xs text-[#71717A] mt-1 font-mono-tag">Cross-Platform UI</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= SERVICES FAQ ================= -->
  <section id="services-faq" class="py-20 bg-white border-b border-[#E4E4E7]">
    <div class="max-w-3xl mx-auto px-6">
      <div class="mb-12">
        <div class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em] mb-2">COMMON QUESTIONS</div>
        <h2 class="liquid-text text-3xl font-extrabold tracking-tight">Before We <span class="liquid-accent">Kick Off</span></h2>
      </div>

      <div class="space-y-3">
        <div class="service-faq-item rounded-[2px] border border-[#E4E4E7] bg-white overflow-hidden">
          <button type="button" class="service-faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-bold text-[#080707] hover:text-[#C4112F] text-base cursor-pointer transition-colors" aria-expanded="true">
            <span>How quickly can we start after our discovery call?</span>
            <span class="service-faq-icon text-[#C4112F] font-mono-tag text-lg shrink-0">&minus;</span>
          </button>
          <div class="service-faq-panel px-6 pb-5 text-sm text-[#323232] leading-relaxed">
            For audits and fixed-scope projects, we typically deliver a technical proposal within 48 hours and kick off engineering within 5&ndash;7 business days. Dedicated pods can be assembled in 1&ndash;2 weeks.
          </div>
        </div>

        <div class="service-faq-item rounded-[2px] border border-[#E4E4E7] bg-white overflow-hidden">
          <button type="button" class="service-faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-bold text-[#080707] hover:text-[#C4112F] text-base cursor-pointer transition-colors" aria-expanded="false">
            <span>Do we own 100% of the source code and intellectual property?</span>
            <span class="service-faq-icon text-[#C4112F] font-mono-tag text-lg shrink-0">+</span>
          </button>
          <div class="service-faq-panel hidden px-6 pb-5 text-sm text-[#323232] leading-relaxed">
            Yes, always. All repositories, cloud configurations, design assets, and documentation are created under your organization&apos;s ownership with zero proprietary lock-in.
          </div>
        </div>

        <div class="service-faq-item rounded-[2px] border border-[#E4E4E7] bg-white overflow-hidden">
          <button type="button" class="service-faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-bold text-[#080707] hover:text-[#C4112F] text-base cursor-pointer transition-colors" aria-expanded="false">
            <span>How do you handle time zones and sprint communication?</span>
            <span class="service-faq-icon text-[#C4112F] font-mono-tag text-lg shrink-0">+</span>
          </button>
          <div class="service-faq-panel hidden px-6 pb-5 text-sm text-[#323232] leading-relaxed">
            We overlap with UK, EU, Middle East, and North American hours for standups and demos, and keep async updates crystal clear in Slack, Linear/Jira, and Loom walkthroughs.
          </div>
        </div>

        <div class="service-faq-item rounded-[2px] border border-[#E4E4E7] bg-white overflow-hidden">
          <button type="button" class="service-faq-btn w-full px-6 py-5 text-left flex items-center justify-between gap-4 font-bold text-[#080707] hover:text-[#C4112F] text-base cursor-pointer transition-colors" aria-expanded="false">
            <span>Can you modernize or rescue an existing codebase?</span>
            <span class="service-faq-icon text-[#C4112F] font-mono-tag text-lg shrink-0">+</span>
          </button>
          <div class="service-faq-panel hidden px-6 pb-5 text-sm text-[#323232] leading-relaxed">
            Yes. We frequently start with a 1-week Technical Audit to stabilize performance, fix security gaps, and refactor bottlenecks before adding new features.
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= SERVICES CTA (WHITE-CANVAS ARCHITECTURAL CALLOUT) ================= -->
  <section class="py-20 bg-[#FAFAFA]">
    <div class="max-w-[1280px] mx-auto px-6">
      <div class="bg-white border border-[#E4E4E7] border-t-2 border-t-[#C4112F] rounded-[2px] p-10 sm:p-14 text-center">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] text-xs font-mono-tag font-bold uppercase mb-4">
          READY TO BUILD?
        </div>
        <h2 class="text-3xl sm:text-4xl font-extrabold text-[#080707] mb-4">Have an Enterprise Scope to Discuss?</h2>
        <p class="text-[#323232] text-base max-w-xl mx-auto mb-8">
          Share your goals with our engineering leads and receive a clear architectural roadmap and estimate.
        </p>
        <a href="<?php echo $contact_url; ?>" data-open-meeting-modal class="btn-liquid px-8 py-4 rounded-[2px] font-bold text-sm inline-flex items-center justify-center">
          <span>Schedule Technical Discovery &rarr;</span>
        </a>
      </div>
    </div>
  </section>

  <!-- ================= SERVICES PAGE INTERACTIVE SCRIPTS ================= -->
  <script>
    (function () {
      var filterBtns = document.querySelectorAll('.service-filter-btn');
      var cards = document.querySelectorAll('.service-catalog-card');
      var jumpLinks = document.querySelectorAll('.service-jump-link');

      function applyFilter(filter) {
        filterBtns.forEach(function (btn) {
          var isMatch = btn.getAttribute('data-filter') === filter;
          btn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
          if (isMatch) {
            btn.classList.remove('bg-white', 'text-[#323232]', 'border-[#E4E4E7]', 'hover:border-[#080707]');
            btn.classList.add('bg-[#080707]', 'text-white', 'border-[#080707]');
          } else {
            btn.classList.remove('bg-[#080707]', 'text-white', 'border-[#080707]');
            btn.classList.add('bg-white', 'text-[#323232]', 'border-[#E4E4E7]', 'hover:border-[#080707]');
          }
        });

        cards.forEach(function (card) {
          var cat = card.getAttribute('data-category');
          if (filter === 'all' || cat === filter) {
            card.classList.remove('hidden');
            if (filter !== 'all' && card.classList.contains('lg:col-span-2')) {
              card.setAttribute('data-was-wide', 'true');
            }
          } else {
            card.classList.add('hidden');
          }
        });
      }

      filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          applyFilter(btn.getAttribute('data-filter'));
        });
      });

      jumpLinks.forEach(function (link) {
        link.addEventListener('click', function () {
          applyFilter('all');
        });
      });

      var scopeBtns = document.querySelectorAll('.scope-toggle-btn');
      scopeBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var drawer = btn.nextElementSibling;
          var chevron = btn.querySelector('.scope-chevron');
          var isOpen = btn.getAttribute('aria-expanded') === 'true';

          btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
          if (drawer) {
            drawer.classList.toggle('hidden', isOpen);
          }
          if (chevron) {
            chevron.textContent = isOpen ? '+' : '−';
          }
        });
      });

      var faqBtns = document.querySelectorAll('.service-faq-btn');
      faqBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var panel = btn.nextElementSibling;
          var icon = btn.querySelector('.service-faq-icon');
          var isOpen = btn.getAttribute('aria-expanded') === 'true';

          btn.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
          if (panel) {
            panel.classList.toggle('hidden', isOpen);
          }
          if (icon) {
            icon.textContent = isOpen ? '+' : '−';
          }
        });
      });
    })();
  </script>

</main>

<?php
endif;
get_footer();
