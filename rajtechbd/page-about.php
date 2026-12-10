<?php
/**
 * Template Name: About Us - RajTech BD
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
          if ( ! empty( trim( $content ) ) && '<!-- Handled by page-about.php -->' !== trim( $content ) && '<!-- About Us Page with Elementor support -->' !== trim( $content ) ) {
              echo '<div class="max-w-[1280px] mx-auto px-6 py-8 entry-content">';
              the_content();
              echo '</div>';
          }
      }
  }
  ?>

  <!-- ================= 1. PURE WHITE EDITORIAL ABOUT HERO ================= -->
  <section class="bg-white py-16 sm:py-24 border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      <div class="max-w-4xl">
        <nav class="flex items-center gap-2 text-xs font-mono-tag text-[#71717A] mb-6" aria-label="Breadcrumb">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#080707] transition-colors">Home</a>
          <span>/</span>
          <span class="text-[#C4112F] font-semibold">About Us</span>
        </nav>

        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#323232] text-[11px] font-mono-tag font-bold tracking-[0.1em] uppercase mb-6">
          <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
          <span>ESTABLISHED 2018 &bull; KURIL, VATARA, DHAKA-1229</span>
        </div>

        <h1 class="text-3xl sm:text-5xl lg:text-[54px] font-extrabold text-[#080707] tracking-[-0.035em] leading-[1.08] mb-6">
          Architecting High-Scale Digital Systems for Ambitious Enterprises.
        </h1>

        <p class="text-base sm:text-lg text-[#323232] leading-relaxed mb-10 max-w-3xl">
          <strong class="text-[#080707]">RajTech BD Limited</strong> is an elite software engineering, enterprise ERP, and AI systems development limited company headquartered in Kuril, Vatara, Dhaka. We specialize in building reliable, custom enterprise platforms that replace cumbersome legacy workflows and eliminate technical debt.
        </p>

        <!-- Shared-Border Architectural Metrics Strip -->
        <div class="swiss-grid grid-cols-2 sm:grid-cols-4 rounded-[2px]">
          <div class="p-5 bg-[#FAFAFA]">
            <div class="text-2xl sm:text-3xl font-extrabold text-[#080707] font-mono-tag">8+ Years</div>
            <div class="text-[11px] text-[#71717A] font-mono-tag uppercase mt-1">Est. 2018 in Dhaka</div>
          </div>
          <div class="p-5 bg-white">
            <div class="text-2xl sm:text-3xl font-extrabold text-[#080707] font-mono-tag">40+</div>
            <div class="text-[11px] text-[#71717A] font-mono-tag uppercase mt-1">Enterprise Deployments</div>
          </div>
          <div class="p-5 bg-white">
            <div class="text-2xl sm:text-3xl font-extrabold text-[#C4112F] font-mono-tag">20+</div>
            <div class="text-[11px] text-[#71717A] font-mono-tag uppercase mt-1">Engineers &amp; Interns</div>
          </div>
          <div class="p-5 bg-white">
            <div class="text-2xl sm:text-3xl font-extrabold text-[#080707] font-mono-tag">99.98%</div>
            <div class="text-[11px] text-[#71717A] font-mono-tag uppercase mt-1">Operational SLA</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 2. MAGAZINE-GRADE FOUNDER & CEO SPREAD ================= -->
  <section class="py-20 sm:py-24 bg-white border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
        
        <!-- Left: Unobscured Architectural Portrait Frame + Clean Editorial Plate Below -->
        <div class="lg:col-span-5 reveal">
          <figure class="m-0 rounded-[2px] overflow-hidden border border-[#E4E4E7] bg-white">
            <div class="raj-portrait-frame aspect-[4/5] w-full overflow-hidden bg-[#F4F4F5] border-b border-[#E4E4E7]">
              <img src="https://rajtechbd.com/wp-content/uploads/2024/08/faisal.jpg" 
                   alt="Md. Faisal Amir Mostafa - Founder & CEO, RajTech BD Limited" 
                   width="640"
                   height="800"
                   decoding="async"
                   fetchpriority="high"
                   class="w-full h-full object-cover"
                   onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/rajtechbd-team.jpeg' ); ?>';">
            </div>
            <figcaption class="p-6 bg-[#FAFAFA] border-t-2 border-t-[#C4112F]">
              <span class="text-[11px] font-mono-tag text-[#C4112F] uppercase font-bold tracking-[0.14em] block mb-1.5">FOUNDER &amp; CHIEF EXECUTIVE OFFICER</span>
              <h3 class="text-2xl font-extrabold text-[#080707] tracking-tight mb-1">Md. Faisal Amir Mostafa</h3>
              <p class="text-xs text-[#71717A] font-mono-tag m-0">Executive Software Architect &amp; Managing Director</p>
            </figcaption>
          </figure>
        </div>

        <!-- Right: Executive Vision & Narrative -->
        <div class="lg:col-span-7 flex flex-col items-start lg:pt-4 reveal delay-100">
          <span class="text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase mb-3">EXECUTIVE LEADERSHIP</span>
          <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-[1.12] mb-6">
            Software Should Never Be a Source of <span class="liquid-accent">Technical Debt.</span>
          </h2>
          <p class="text-[#323232] text-base leading-relaxed mb-5">
            Under the executive direction of <strong class="text-[#080707]">Md. Faisal Amir Mostafa</strong>, RajTech BD Limited was founded in 2018 with a singular engineering philosophy: modern organizations deserve software tailored precisely to their operational mechanics, rather than generic software that enforces rigid limitations.
          </p>
          <blockquote class="border-l-2 border-[#C4112F] pl-6 py-4 my-4 bg-[#FAFAFA] rounded-r-[2px] text-[#080707] italic text-base leading-relaxed w-full">
            "Real digital transformation isn't about slapping generic themes together. It demands atomic accuracy in the database, sub-second latency on every device, and transparent human collaboration between architects and clients from sprint zero."
            <footer class="text-xs font-mono-tag font-bold not-italic text-[#C4112F] mt-3">&mdash; Md. Faisal Amir Mostafa, Founder &amp; CEO</footer>
          </blockquote>
          <p class="text-[#323232] text-base leading-relaxed mt-4 mb-7">
            With over a decade of systems architecture mastery, Faisal has led our engineering laboratory in Dhaka to architect mission-critical ERP engines, multi-warehouse automated logistics suites, and high-concurrency headless digital platforms for enterprises across Bangladesh and overseas.
          </p>
          
          <!-- Key Leadership Competencies -->
          <div class="flex flex-wrap gap-2 pt-4 border-t border-[#E4E4E7] w-full">
            <span class="px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#080707] text-xs font-mono-tag font-semibold">Enterprise Architecture</span>
            <span class="px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#080707] text-xs font-mono-tag font-semibold">Database Concurrency</span>
            <span class="px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#080707] text-xs font-mono-tag font-semibold">AI Integration Strategy</span>
            <span class="px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#080707] text-xs font-mono-tag font-semibold">Agile Engineering Governance</span>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= 3. INDIVIDUAL KEY EMPLOYEE SHOWCASE ================= -->
  <section data-liquid-section class="py-20 sm:py-24 bg-[#FAFAFA] border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <!-- Section Heading -->
      <div class="max-w-2xl mb-10">
        <span class="text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase block mb-2.5">KEY TALENT &amp; LEADERSHIP</span>
        <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-tight mb-4">
          The Specialists Leading <span class="liquid-accent">Every Sprint</span>
        </h2>
        <p class="text-sm sm:text-base text-[#323232]">
          Each key employee leads a critical division of our engineering practice—from senior backend infrastructure and AI models to agile project delivery and frontend craft.
        </p>
      </div>

      <div class="liquid-rail-x mb-14" aria-hidden="true"></div>

      <!-- Team Members Architectural Grid (Crisp 2px Frames, Uniform Centered Portraits) -->
      <div class="swiss-grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 rounded-[2px]">

        <!-- 1. Lead Software Engineer: Mohammad Abid -->
        <article class="cell-liquid bg-white flex flex-col reveal">
          <div class="px-5 py-2.5 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[10.5px] font-mono-tag font-bold uppercase tracking-wider">
            <span class="text-[#71717A]">ENGINEERING LEADERSHIP</span>
            <span class="text-[#C4112F]">Core Lead</span>
          </div>
          <div class="raj-team-photo-frame border-b border-[#E4E4E7]">
            <img src="https://rajtechbd.com/wp-content/uploads/2026/12/Casual-Developer-Workspace-Portrait1.png" 
                 alt="Mohammad Abid - Lead Software Engineer at RajTech BD Limited" 
                 width="600"
                 height="600"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover"
                 onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/avatar-default.svg' ); ?>';">
          </div>
          <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-xl font-extrabold text-[#080707] mb-1">Mohammad Abid</h3>
              <p class="text-xs font-bold text-[#C4112F] font-mono-tag uppercase tracking-wide mb-4">Lead Software Engineer</p>
              <p class="text-sm text-[#323232] leading-relaxed mb-5">
                Lead full-stack engineer specializing in scalable distributed systems, clean API architecture, database performance tuning, and mentoring engineering squads on production reliability.
              </p>
            </div>
            <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap gap-1.5">
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">System Architecture</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">API Design</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Database Tuning</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Code Review</span>
            </div>
          </div>
        </article>

        <!-- 2. Senior Software Engineer: Md. Showkot Hossain -->
        <article class="cell-liquid bg-white flex flex-col reveal delay-100">
          <div class="px-5 py-2.5 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[10.5px] font-mono-tag font-bold uppercase tracking-wider">
            <span class="text-[#71717A]">ENGINEERING LEADERSHIP</span>
            <span class="text-[#C4112F]">Core Lead</span>
          </div>
          <div class="raj-team-photo-frame border-b border-[#E4E4E7]">
            <img src="https://rajtechbd.com/wp-content/uploads/2024/09/IMG_20240920_090946-Copy-1.jpg" 
                 alt="Md. Showkot Hossain - Senior Software Engineer at RajTech BD Limited" 
                 width="600"
                 height="600"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover"
                 onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/avatar-default.svg' ); ?>';">
          </div>
          <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-xl font-extrabold text-[#080707] mb-1">Md. Showkot Hossain</h3>
              <p class="text-xs font-bold text-[#C4112F] font-mono-tag uppercase tracking-wide mb-4">Senior Software Engineer</p>
              <p class="text-sm text-[#323232] leading-relaxed mb-5">
                Principal systems engineer specializing in high-throughput enterprise backends, distributed PostgreSQL database architectures, row-level locking, and microservices orchestration with Docker and Kubernetes.
              </p>
            </div>
            <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap gap-1.5">
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">PostgreSQL</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">FastAPI / Node</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Docker &amp; K8s</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">System Design</span>
            </div>
          </div>
        </article>

        <!-- 3. Software Engineer L3 (TS, AWS): Khorshed Alom -->
        <article class="cell-liquid bg-white flex flex-col reveal delay-200">
          <div class="px-5 py-2.5 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[10.5px] font-mono-tag font-bold uppercase tracking-wider">
            <span class="text-[#71717A]">CLOUD &amp; TYPESCRIPT</span>
            <span class="text-[#080707]">Level 3</span>
          </div>
          <div class="raj-team-photo-frame border-b border-[#E4E4E7]">
            <img src="https://rajtechbd.com/wp-content/uploads/2026/12/Khorshed-Alom.png" 
                 alt="Khorshed Alom - Software Engineer L3 (TS, AWS) at RajTech BD Limited" 
                 width="600"
                 height="600"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover"
                 onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/avatar-default.svg' ); ?>';">
          </div>
          <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-xl font-extrabold text-[#080707] mb-1">Khorshed Alom</h3>
              <p class="text-xs font-bold text-[#C4112F] font-mono-tag uppercase tracking-wide mb-4">Software Engineer L3 (TS, AWS)</p>
              <p class="text-sm text-[#323232] leading-relaxed mb-5">
                Senior cloud and TypeScript engineer architecting resilient serverless &amp; containerized workloads on AWS, infrastructure-as-code pipelines, and type-safe backend services.
              </p>
            </div>
            <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap gap-1.5">
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">TypeScript</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">AWS Cloud</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">CI/CD Pipelines</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Node.js</span>
            </div>
          </div>
        </article>

        <!-- 4. Software Engineer L3 (Rust, PHP): Rayhan Uddin -->
        <article class="cell-liquid bg-white flex flex-col reveal">
          <div class="px-5 py-2.5 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[10.5px] font-mono-tag font-bold uppercase tracking-wider">
            <span class="text-[#71717A]">RUST &amp; PHP SYSTEMS</span>
            <span class="text-[#080707]">Level 3</span>
          </div>
          <div class="raj-team-photo-frame border-b border-[#E4E4E7]">
            <img src="https://rajtechbd.com/wp-content/uploads/2026/12/WhatsApp-Image-2026-12-10-at-10.25.18-AM.jpeg" 
                 alt="Rayhan Uddin - Software Engineer L3 (Rust, PHP) at RajTech BD Limited" 
                 width="600"
                 height="600"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover"
                 onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/avatar-default.svg' ); ?>';">
          </div>
          <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-xl font-extrabold text-[#080707] mb-1">Rayhan Uddin</h3>
              <p class="text-xs font-bold text-[#C4112F] font-mono-tag uppercase tracking-wide mb-4">Software Engineer L3 (Rust, PHP)</p>
              <p class="text-sm text-[#323232] leading-relaxed mb-5">
                Senior backend and systems engineer crafting memory-safe, ultra-low-latency services in Rust alongside scalable Laravel &amp; modern PHP enterprise platforms, high-throughput APIs, and resilient database architectures.
              </p>
            </div>
            <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap gap-1.5">
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Rust Systems</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">PHP / Laravel</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">High-Throughput APIs</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Backend Architecture</span>
            </div>
          </div>
        </article>

        <!-- 5. Software Engineer L2 (Full Stack & AI Systems): Shamiul Shakib -->
        <article class="cell-liquid bg-white flex flex-col reveal delay-100">
          <div class="px-5 py-2.5 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[10.5px] font-mono-tag font-bold uppercase tracking-wider">
            <span class="text-[#71717A]">FULL-STACK &amp; AI SYSTEMS</span>
            <span class="text-[#080707]">Level 2</span>
          </div>
          <div class="raj-team-photo-frame border-b border-[#E4E4E7]">
            <img src="https://rajtechbd.com/wp-content/uploads/2026/11/Professional-Indian-Headshot1.png" 
                 alt="Shamiul Shakib - Software Engineer L2 (Full Stack & AI Systems) at RajTech BD Limited" 
                 width="600"
                 height="600"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover"
                 onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/avatar-default.svg' ); ?>';">
          </div>
          <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-xl font-extrabold text-[#080707] mb-1">Shamiul Shakib</h3>
              <p class="text-xs font-bold text-[#C4112F] font-mono-tag uppercase tracking-wide mb-4">Software Engineer L2 (Full Stack &amp; AI Systems)</p>
              <p class="text-sm text-[#323232] leading-relaxed mb-5">
                Full-stack software engineer delivering robust web architectures, scalable RESTful &amp; GraphQL APIs, real-time WebSocket communication, and responsive modern applications with Next.js, React, Python, and AI systems.
              </p>
            </div>
            <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap gap-1.5">
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Next.js &amp; React</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Python &amp; AI Systems</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">GraphQL / REST</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Full-Stack CI/CD</span>
            </div>
          </div>
        </article>

        <!-- 6. Software Engineer L2 (CMS, WordPress): Shahin Alam -->
        <article class="cell-liquid bg-white flex flex-col reveal delay-200">
          <div class="px-5 py-2.5 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[10.5px] font-mono-tag font-bold uppercase tracking-wider">
            <span class="text-[#71717A]">CMS &amp; WORDPRESS</span>
            <span class="text-[#080707]">Level 2</span>
          </div>
          <div class="raj-team-photo-frame border-b border-[#E4E4E7]">
            <img src="https://rajtechbd.com/wp-content/uploads/2026/12/Shahin-Alam.png" 
                 alt="Shahin Alam - Software Engineer L2 (CMS, WordPress) at RajTech BD Limited" 
                 width="600"
                 height="600"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover"
                 onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/avatar-default.svg' ); ?>';">
          </div>
          <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-xl font-extrabold text-[#080707] mb-1">Shahin Alam</h3>
              <p class="text-xs font-bold text-[#C4112F] font-mono-tag uppercase tracking-wide mb-4">Software Engineer L2 (CMS, WordPress)</p>
              <p class="text-sm text-[#323232] leading-relaxed mb-5">
                WordPress and CMS engineering specialist building custom themes, modular plugins, WooCommerce integrations, and high-speed enterprise content platforms.
              </p>
            </div>
            <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap gap-1.5">
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">WordPress</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Custom Themes</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">WooCommerce</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">PHP &amp; JS</span>
            </div>
          </div>
        </article>

        <!-- 7. Data Science & AI Engineer: Inaya Binta Maysaa -->
        <article class="cell-liquid bg-white flex flex-col reveal">
          <div class="px-5 py-2.5 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[10.5px] font-mono-tag font-bold uppercase tracking-wider">
            <span class="text-[#71717A]">ARTIFICIAL INTELLIGENCE</span>
            <span class="text-[#C4112F]">AI &amp; Data</span>
          </div>
          <div class="raj-team-photo-frame border-b border-[#E4E4E7]">
            <img src="https://rajtechbd.com/wp-content/uploads/2026/11/image.jpg" 
                 alt="Inaya Binta Maysaa - Data Science & AI Engineer at RajTech BD Limited" 
                 width="600"
                 height="600"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover"
                 onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/avatar-default.svg' ); ?>';">
          </div>
          <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-xl font-extrabold text-[#080707] mb-1">Inaya Binta Maysaa</h3>
              <p class="text-xs font-bold text-[#C4112F] font-mono-tag uppercase tracking-wide mb-4">Data Science &amp; AI Engineer</p>
              <p class="text-sm text-[#323232] leading-relaxed mb-5">
                Machine learning researcher and data specialist architecting autonomous agent workflows, retrieval-augmented generation (RAG) knowledge pipelines, computer vision systems, and predictive demand analytics.
              </p>
            </div>
            <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap gap-1.5">
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">PyTorch &amp; Python</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">LLM &amp; RAG Systems</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Data Pipelines</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Predictive Models</span>
            </div>
          </div>
        </article>

        <!-- 8. UI Specialist & Frontend Developer: Somnath Sikder -->
        <article class="cell-liquid bg-white flex flex-col reveal delay-100">
          <div class="px-5 py-2.5 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[10.5px] font-mono-tag font-bold uppercase tracking-wider">
            <span class="text-[#71717A]">DESIGN &amp; INTERFACES</span>
            <span class="text-[#080707]">UI / UX</span>
          </div>
          <div class="raj-team-photo-frame border-b border-[#E4E4E7]">
            <img src="https://rajtechbd.com/wp-content/uploads/2025/01/Somnath-sikder.jpg" 
                 alt="Somnath Sikder - UI Specialist & Frontend Developer at RajTech BD Limited" 
                 width="600"
                 height="600"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover"
                 onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/avatar-somnath.svg' ); ?>';">
          </div>
          <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-xl font-extrabold text-[#080707] mb-1">Somnath Sikder</h3>
              <p class="text-xs font-bold text-[#C4112F] font-mono-tag uppercase tracking-wide mb-4">UI Specialist &amp; Frontend Developer</p>
              <p class="text-sm text-[#323232] leading-relaxed mb-5">
                Front-end craftsperson and design system architect. Translates complex enterprise workflows into intuitive, responsive UI components with clean Tailwind CSS, React, and strict Core Web Vitals optimization.
              </p>
            </div>
            <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap gap-1.5">
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Tailwind CSS</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">UI / UX Design</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Core Web Vitals</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Responsive Web</span>
            </div>
          </div>
        </article>

        <!-- 9. HR & Project Manager: Md. Araful Karim -->
        <article class="cell-liquid bg-white flex flex-col reveal delay-200">
          <div class="px-5 py-2.5 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[10.5px] font-mono-tag font-bold uppercase tracking-wider">
            <span class="text-[#71717A]">OPERATIONS &amp; PEOPLE</span>
            <span class="text-[#080707]">Management</span>
          </div>
          <div class="raj-team-photo-frame border-b border-[#E4E4E7]">
            <img src="https://rajtechbd.com/wp-content/uploads/2024/08/araf.jpg" 
                 alt="Md. Araful Karim - HR & Project Manager at RajTech BD Limited" 
                 width="600"
                 height="600"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover"
                 onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/avatar-default.svg' ); ?>';">
          </div>
          <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-xl font-extrabold text-[#080707] mb-1">Md. Araful Karim</h3>
              <p class="text-xs font-bold text-[#C4112F] font-mono-tag uppercase tracking-wide mb-4">HR &amp; Project Manager</p>
              <p class="text-sm text-[#323232] leading-relaxed mb-5">
                Agile scrum leader and human operations facilitator. Manages bi-weekly client sprint reviews, team velocity metrics, developer resource allocation, and continuous enterprise SLA adherence across all projects.
              </p>
            </div>
            <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap gap-1.5">
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Agile / Scrum</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">SLA Management</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Sprint Planning</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">People Ops</span>
            </div>
          </div>
        </article>

        <!-- 10. Head of Digital Marketing: Md Rashedujjaman -->
        <article class="cell-liquid bg-white flex flex-col reveal">
          <div class="px-5 py-2.5 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[10.5px] font-mono-tag font-bold uppercase tracking-wider">
            <span class="text-[#71717A]">MARKETING LEADERSHIP</span>
            <span class="text-[#080707]">Growth Lead</span>
          </div>
          <div class="raj-team-photo-frame border-b border-[#E4E4E7]">
            <img src="https://rajtechbd.com/wp-content/uploads/2026/12/Md-Rashedujjaman1.png" 
                 alt="Md Rashedujjaman - Head of Digital Marketing at RajTech BD Limited" 
                 width="600"
                 height="600"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover"
                 onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/avatar-default.svg' ); ?>';">
          </div>
          <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-xl font-extrabold text-[#080707] mb-1">Md Rashedujjaman</h3>
              <p class="text-xs font-bold text-[#C4112F] font-mono-tag uppercase tracking-wide mb-4">Head of Digital Marketing</p>
              <p class="text-sm text-[#323232] leading-relaxed mb-5">
                Leads omnichannel digital strategy, technical SEO governance, enterprise demand generation, and full-funnel revenue attribution across client and corporate initiatives.
              </p>
            </div>
            <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap gap-1.5">
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Omnichannel Strategy</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Technical SEO</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Demand Gen</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Brand Growth</span>
            </div>
          </div>
        </article>

        <!-- 11. Digital Marketing Specialist: Mortoja Hossain -->
        <article class="cell-liquid bg-white flex flex-col reveal delay-100">
          <div class="px-5 py-2.5 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[10.5px] font-mono-tag font-bold uppercase tracking-wider">
            <span class="text-[#71717A]">GROWTH &amp; DIGITAL</span>
            <span class="text-[#080707]">Marketing</span>
          </div>
          <div class="raj-team-photo-frame border-b border-[#E4E4E7]">
            <img src="https://rajtechbd.com/wp-content/uploads/2026/12/Mortoja-Hossain.png" 
                 alt="Mortoja Hossain - Digital Marketing Specialist at RajTech BD Limited" 
                 width="600"
                 height="600"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover"
                 onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/avatar-default.svg' ); ?>';">
          </div>
          <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
            <div>
              <h3 class="text-xl font-extrabold text-[#080707] mb-1">Mortoja Hossain</h3>
              <p class="text-xs font-bold text-[#C4112F] font-mono-tag uppercase tracking-wide mb-4">Digital Marketing Specialist</p>
              <p class="text-sm text-[#323232] leading-relaxed mb-5">
                Performance-focused digital marketer driving organic search visibility, paid acquisition campaigns, conversion rate optimization, and data-backed brand growth strategies.
              </p>
            </div>
            <div class="pt-4 border-t border-[#E4E4E7] flex flex-wrap gap-1.5">
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">SEO &amp; SEM</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Paid Ads</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Analytics</span>
              <span class="px-2.5 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[11px] font-mono-tag text-[#323232]">Growth Strategy</span>
            </div>
          </div>
        </article>

        <!-- 12. Company Summary Card / Culture Spotlight -->
        <article class="bg-[#080707] text-white flex flex-col justify-between p-8 sm:p-9 reveal delay-200">
          <div>
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-[2px] bg-[#141313] border border-[#27272A] text-white text-[11px] font-mono-tag font-bold uppercase mb-5">
              <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
              ENGINEERING INTEGRITY
            </div>
            <h3 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mb-4">Old-Fashioned Discipline Meets Modern AI</h3>
            <p class="text-sm sm:text-base text-[#A1A1AA] leading-relaxed mb-6">
              Our key engineers combine strict architectural rigor with cutting-edge tools. Every commit undergoes automated linting, security scanning, and senior code review before touching client production environments.
            </p>
          </div>
          <div class="pt-5 border-t border-[#27272A] flex flex-wrap items-center justify-between gap-4 text-xs text-[#A1A1AA] font-mono-tag">
            <span>DIRECT SLACK ACCESS</span>
            <span class="text-[#C4112F] font-bold">100% TRANSPARENT</span>
          </div>
        </article>

      </div>
    </div>
  </section>

  <!-- ================= 4. THE 20+ ENGINEER LEVEL ONE & INTERN TEAM SQUAD ================= -->
  <section class="py-20 sm:py-24 bg-white border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <!-- Unobscured Team Spread + Editorial Details Below -->
      <div class="rounded-[2px] overflow-hidden border border-[#E4E4E7] mb-10 bg-white reveal">
        <div class="raj-media-frame raj-media-frame--team-group h-[340px] sm:h-[460px] w-full overflow-hidden bg-[#F4F4F5] border-b border-[#E4E4E7]">
          <img src="https://rajtechbd.com/wp-content/uploads/2026/11/Gemini_Generated_Image_qvam3mqvam3mqvam12-1.jpeg" 
               alt="RajTech BD Limited Core Engineering Team, Engineer Level One, and Interns" 
               width="1280"
               height="500"
               loading="lazy"
               decoding="async"
               class="w-full h-full object-cover"
               onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/rajtechbd-team.jpeg' ); ?>';">
        </div>
        <div class="p-7 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
          <div class="lg:col-span-5">
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-[2px] bg-[#C4112F] text-white text-[10.5px] font-mono-tag font-bold tracking-wider uppercase mb-3">
              POWERHOUSE SPRINT SQUAD &bull; 20+ TALENTED ENGINEERS &amp; INTERNS
            </div>
            <h3 class="text-2xl sm:text-3xl font-extrabold text-[#080707] tracking-tight">
              The Engine Behind Fast, Zero-Defect Delivery.
            </h3>
          </div>
          <div class="lg:col-span-7">
            <p class="text-[#323232] text-sm sm:text-base leading-relaxed m-0">
              In addition to our core leadership, RajTech BD Limited proudly operates a structured <strong class="text-[#080707]">20+ member workforce</strong> comprising our <strong class="text-[#080707]">Engineer Level 1 (Associate Engineers)</strong> and <strong class="text-[#080707]">Engineering Intern Group</strong>. Together, they guarantee rapid feature turnaround, rigorous automated regression testing, and 24/7 SLA responsiveness.
            </p>
          </div>
        </div>
      </div>

      <!-- Two-Column Breakdown of Tier 2 & Tier 3 -->
      <div class="swiss-grid grid-cols-1 md:grid-cols-2 rounded-[2px] reveal">
        
        <!-- Tier 2: Engineer Level 1 Group -->
        <div class="cell-liquid p-8 bg-[#FAFAFA]">
          <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider">TIER 02 / SPRINT ENGINEERS</span>
            <span class="px-2.5 py-0.5 rounded-[2px] bg-[#080707] text-white text-[11px] font-mono-tag font-bold">10+ Full-Stack Devs</span>
          </div>
          <h4 class="text-xl font-extrabold text-[#080707] mb-2">Engineer Level 1 Team (Associate Full-Stack Engineers)</h4>
          <p class="text-sm text-[#323232] leading-relaxed mb-4">
            Our Associate Engineers handle day-to-day sprint tickets, write tested REST and GraphQL endpoints, craft responsive UI views, and maintain automated CI/CD build scripts. They work under direct daily mentorship of our senior architects.
          </p>
          <ul class="space-y-2 text-xs text-[#323232] font-medium list-none p-0 m-0">
            <li class="flex items-center gap-2"><strong class="text-[#C4112F]">&#10003;</strong> Bi-weekly agile sprint commitments &amp; code reviews</li>
            <li class="flex items-center gap-2"><strong class="text-[#C4112F]">&#10003;</strong> Modular feature engineering across React, Node, and Python</li>
            <li class="flex items-center gap-2"><strong class="text-[#C4112F]">&#10003;</strong> Responsive mobile app modules with Flutter</li>
          </ul>
        </div>

        <!-- Tier 3: Engineering Intern Group -->
        <div class="cell-liquid p-8 bg-white">
          <div class="flex items-center justify-between mb-4">
            <span class="text-xs font-mono-tag font-bold text-[#080707] uppercase tracking-wider">TIER 03 / QA &amp; APPRENTICESHIP</span>
            <span class="px-2.5 py-0.5 rounded-[2px] bg-[#C4112F] text-white text-[11px] font-mono-tag font-bold">10+ Interns &amp; QA</span>
          </div>
          <h4 class="text-xl font-extrabold text-[#080707] mb-2">Engineering Intern Group (Talent Pipeline)</h4>
          <p class="text-sm text-[#323232] leading-relaxed mb-4">
            Hand-selected top graduates and apprentices from prestigious Bangladeshi engineering universities (BUET, DU, IUT, etc.). They focus on automated end-to-end regression testing, unit testing suites, dataset curation for AI models, and performance benchmarks.
          </p>
          <ul class="space-y-2 text-xs text-[#323232] font-medium list-none p-0 m-0">
            <li class="flex items-center gap-2"><strong class="text-[#C4112F]">&#10003;</strong> Automated Playwright &amp; Cypress regression tests</li>
            <li class="flex items-center gap-2"><strong class="text-[#C4112F]">&#10003;</strong> AI model prompt evaluation &amp; dataset curation</li>
            <li class="flex items-center gap-2"><strong class="text-[#C4112F]">&#10003;</strong> Continuous mentorship &amp; professional code standards</li>
          </ul>
        </div>

      </div>

    </div>
  </section>

  <!-- ================= 5. CORE ENGINEERING VALUES (WHITE-CANVAS SWISS MATRIX) ================= -->
  <section data-liquid-section class="py-20 sm:py-24 bg-[#FAFAFA] border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <div class="max-w-2xl mb-10">
        <span class="text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase block mb-2.5">DISCIPLINE &amp; EXCELLENCE</span>
        <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-tight">The Principles That <span class="liquid-accent">Guide Us</span></h2>
      </div>

      <div class="liquid-rail-x mb-12" aria-hidden="true"></div>

      <div class="swiss-grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 rounded-[2px]">
        
        <div class="cell-liquid bg-white p-7 reveal">
          <div class="text-[#C4112F] text-2xl font-mono-tag font-bold mb-3">01</div>
          <h3 class="text-lg font-extrabold text-[#080707] mb-2">Zero-Bloat Architecture</h3>
          <p class="text-sm text-[#323232] leading-relaxed">
            Every line of code serves a measurable purpose. We eliminate third-party plugin bloat, excessive JS payloads, and optimize server response times to under 200ms.
          </p>
        </div>

        <div class="cell-liquid bg-white p-7 reveal delay-100">
          <div class="text-[#C4112F] text-2xl font-mono-tag font-bold mb-3">02</div>
          <h3 class="text-lg font-extrabold text-[#080707] mb-2">Atomic Concurrency</h3>
          <p class="text-sm text-[#323232] leading-relaxed">
            Our ERP and inventory engines prevent race conditions, stock discrepancies, and duplicate transactions through robust database locking and isolation.
          </p>
        </div>

        <div class="cell-liquid bg-white p-7 reveal delay-200">
          <div class="text-[#C4112F] text-2xl font-mono-tag font-bold mb-3">03</div>
          <h3 class="text-lg font-extrabold text-[#080707] mb-2">Direct Slack Access</h3>
          <p class="text-sm text-[#323232] leading-relaxed">
            No convoluted account manager games. You collaborate directly in real-time Slack channels with the senior architects writing your codebase.
          </p>
        </div>

        <div class="cell-liquid bg-white p-7 reveal delay-300">
          <div class="text-[#C4112F] text-2xl font-mono-tag font-bold mb-3">04</div>
          <h3 class="text-lg font-extrabold text-[#080707] mb-2">Revenue-First SEO</h3>
          <p class="text-sm text-[#323232] leading-relaxed">
            We don't optimize for vanity impressions. We engineer technical SEO architectures and sales qualification funnels that generate high-value client acquisitions.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= 6. HEADQUARTERS & INFRASTRUCTURE ================= -->
  <section class="py-20 sm:py-24 bg-white border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        
        <div class="reveal">
          <span class="text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase mb-3 block">CORPORATE HEADQUARTERS</span>
          <h2 class="liquid-text text-3xl sm:text-[38px] font-extrabold tracking-tight mb-5">
            Kuril <span class="liquid-accent">Technology Hub</span>
          </h2>
          <p class="text-[#323232] text-base leading-relaxed mb-4">
            Located in Kuril, Vatara, Dhaka-1229, our engineering facility is equipped with redundant high-speed fiber internet, generator backup power, private cloud servers, and collaborative war rooms designed for continuous sprint delivery.
          </p>
          <p class="text-sm text-[#323232] mb-6">
            <strong class="text-[#080707]">Registered Corporate Address:</strong> House Kha-92/1, Kuril, Vatara, Dhaka-1229, Bangladesh.
          </p>

          <div class="swiss-grid grid-cols-2 rounded-[2px]">
            <div class="p-4 bg-[#FAFAFA]">
              <div class="text-xl font-extrabold text-[#080707] font-mono-tag">Dhaka, BD</div>
              <div class="text-[11px] text-[#71717A] font-mono-tag uppercase mt-0.5">Kuril, Vatara, Dhaka-1229</div>
            </div>
            <div class="p-4 bg-white">
              <div class="text-xl font-extrabold text-[#C4112F] font-mono-tag">24/7 / 365</div>
              <div class="text-[11px] text-[#71717A] font-mono-tag uppercase mt-0.5">Dedicated SLA Coverage</div>
            </div>
          </div>
        </div>

        <div class="swiss-grid grid-cols-1 sm:grid-cols-2 rounded-[2px] reveal delay-100">
          <div class="raj-media-frame aspect-[4/3] overflow-hidden bg-[#F4F4F5]">
            <img src="<?php echo esc_url( $theme_uri . '/assets/images/rajtechbd-hub.jpeg' ); ?>" 
                 alt="RajTech BD Modern Innovation Hub in Dhaka" 
                 width="600"
                 height="450"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover">
          </div>
          <div class="raj-media-frame aspect-[4/3] overflow-hidden bg-[#F4F4F5]">
            <img src="<?php echo esc_url( $theme_uri . '/assets/images/rajtechbd-meeting.png' ); ?>" 
                 alt="Executive Strategy & Architecture Meeting" 
                 width="600"
                 height="450"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover">
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= 7. ABOUT CTA ================= -->
  <section class="py-20 bg-[#FAFAFA]">
    <div class="max-w-[1280px] mx-auto px-6">
      <div class="bg-white border border-[#E4E4E7] border-t-2 border-t-[#C4112F] rounded-[2px] p-10 sm:p-14 text-center reveal">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-[#080707] mb-4">Want to Build Something Exceptional With Us?</h2>
        <p class="text-[#323232] text-base max-w-xl mx-auto mb-8">Schedule an executive discovery session with our senior architects in Kuril, Vatara, Dhaka.</p>
        <div class="flex flex-wrap items-center justify-center gap-3.5">
          <a href="<?php echo $contact_url; ?>" data-open-meeting-modal class="btn-liquid px-8 py-4 rounded-[2px] font-bold text-sm inline-block">
            <span>Book Technical Consultation</span>
          </a>
          <a href="https://wa.me/8801758522846" target="_blank" rel="noopener" class="btn-liquid-outline px-6 py-4 rounded-[2px] font-bold text-sm inline-flex items-center gap-2">
            <span>Chat on WhatsApp</span>
          </a>
        </div>
      </div>
    </div>
  </section>

</main>

<?php
endif;
get_footer();
