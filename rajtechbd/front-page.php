<?php
/**
 * The template for displaying the Front Page
 *
 * @package RajTech_BD
 */

get_header();

$theme_uri           = get_template_directory_uri();
$contact_url         = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'contact' ) : esc_url( home_url( '/contact/' ) );
$services_url        = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'services' ) : esc_url( home_url( '/services/' ) );
$portfolio_url       = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'portfolio' ) : esc_url( home_url( '/portfolio/' ) );
$blog_url            = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'blog' ) : esc_url( home_url( '/blog/' ) );
$about_url           = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'about' ) : esc_url( home_url( '/about/' ) );
$working_process_url = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'our-working-process' ) : esc_url( home_url( '/our-working-process/' ) );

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
          if ( ! empty( trim( $content ) ) && '<!-- Front page template is handled automatically by front-page.php -->' !== trim( $content ) && '<!-- Front page template with Elementor & Gutenberg integration -->' !== trim( $content ) ) {
              echo '<div class="max-w-[1280px] mx-auto px-6 py-8 entry-content">';
              the_content();
              echo '</div>';
          }
      }
  }
  ?>

  <!-- ================= SECTION 1: ASYMMETRIC WHITE-CANVAS HERO & ARCHITECTURAL METRICS MATRIX ================= -->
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
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center">
        
        <!-- Left Column (Instant Paint — Zero opacity delay above the fold) -->
        <div class="lg:col-span-7 flex flex-col items-start">
          <!-- Precision Architectural Eyebrow -->
          <div class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#323232] text-[11px] font-mono-tag font-bold tracking-[0.08em] uppercase mb-7">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            <span>ESTABLISHED 2018 &bull; SOFTWARE ENGINEERING &bull; MODERN WEB &bull; AI SYSTEMS &bull; DHAKA, BD</span>
          </div>
          
          <h1 class="text-4xl sm:text-5xl lg:text-[56px] font-extrabold text-[#080707] leading-[1.08] tracking-[-0.035em] mb-6">
            Experienced Software Engineering, Modern Web &amp; AI Systems in Bangladesh.
          </h1>
          
          <p class="text-base sm:text-[17px] text-[#323232] leading-[1.7] mb-9 max-w-2xl font-normal">
            <strong class="text-[#080707] font-bold">RajTech BD Limited</strong> combines battle-tested, old-fashioned software discipline with cutting-edge AI systems and modern web development. We architect custom ERP platforms, multi-agent AI pipelines, high-speed WordPress &amp; Shopify systems, and robust mobile apps that eliminate operational technical debt.
          </p>
          
          <div class="flex flex-wrap items-center gap-3.5">
            <a href="<?php echo $portfolio_url; ?>" class="btn-liquid inline-flex items-center justify-center px-7 py-3.5 rounded-[2px] font-bold text-sm tracking-wide">
              <span>Explore Top 3 Latest Portfolios</span>
            </a>
            <a href="<?php echo $working_process_url; ?>" class="btn-liquid-outline group inline-flex items-center gap-2 px-7 py-3.5 rounded-[2px] font-bold text-sm tracking-wide">
              <span>Our Working Process</span>
              <span class="transition-transform group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
            </a>
          </div>

          <!-- Architectural Trust Ledger -->
          <div class="mt-10 pt-6 border-t border-[#E4E4E7] w-full flex flex-wrap items-center gap-x-7 gap-y-2.5 text-xs text-[#323232] font-medium font-mono-tag">
            <span class="flex items-center gap-2"><strong class="text-[#C4112F]">&#10003;</strong> 100% Client Source Code Ownership</span>
            <span class="flex items-center gap-2"><strong class="text-[#C4112F]">&#10003;</strong> Sub-200ms TTFB Speed Tuning</span>
            <span class="flex items-center gap-2"><strong class="text-[#C4112F]">&#10003;</strong> Contractual 24/7 SLA Guarantees</span>
          </div>
        </div>

        <!-- Right Column: Swiss Shared-Border Hairline Bento Matrix -->
        <div class="lg:col-span-5">
          <div class="swiss-grid grid-cols-2 rounded-[2px]">
            <!-- Cell 1: Enterprise Software Lab & Code -->
            <figure class="m-0 flex flex-col justify-between bg-white group overflow-hidden">
              <div class="raj-media-frame aspect-[4/3] w-full overflow-hidden bg-[#F4F4F5]">
                <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80" 
                     alt="RajTech BD Enterprise Software Engineering Lab" 
                     width="800"
                     height="600"
                     decoding="async"
                     fetchpriority="high"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
              </div>
              <figcaption class="px-3.5 py-2.5 border-t border-[#E4E4E7] bg-white flex items-center gap-2 text-[11px] font-mono-tag font-semibold text-[#080707]">
                <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F] shrink-0" aria-hidden="true"></span>
                <span class="truncate">Software &amp; AI Engineering Lab</span>
              </figcaption>
            </figure>

            <!-- Cell 2: Stat Card 99.9% -->
            <div class="cell-liquid bg-white p-6 flex flex-col justify-center">
              <div class="text-4xl font-extrabold text-[#080707] tracking-tight mb-1.5 font-mono-tag count-up" data-target="99.9" data-suffix="%">99.9%</div>
              <div class="text-[11px] font-bold text-[#C4112F] uppercase font-mono-tag tracking-wider mb-1">Atomic Concurrency</div>
              <div class="text-xs font-medium text-[#323232] leading-snug">ERP System Uptime &amp; Multi-Warehouse Sync</div>
            </div>

            <!-- Cell 3: Stat Card 40+ -->
            <div class="cell-liquid bg-white p-6 flex flex-col justify-center">
              <div class="text-4xl font-extrabold text-[#080707] tracking-tight mb-1.5 font-mono-tag count-up" data-target="40" data-suffix="+">40+</div>
              <div class="text-[11px] font-bold text-[#C4112F] uppercase font-mono-tag tracking-wider mb-1">Enterprise Deployments</div>
              <div class="text-xs font-medium text-[#323232] leading-snug">ERP, AI Pipelines &amp; Headless Commerce</div>
            </div>

            <!-- Cell 4: Office Environment Image -->
            <figure class="m-0 flex flex-col justify-between bg-white group overflow-hidden">
              <div class="raj-media-frame aspect-[4/3] w-full overflow-hidden bg-[#F4F4F5]">
                <img src="<?php echo esc_url( $theme_uri . '/assets/images/rajtechbd-hub.jpeg' ); ?>" 
                     alt="RajTech BD Modern Innovation Hub in Dhaka" 
                     width="800"
                     height="600"
                     decoding="async"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
              </div>
              <figcaption class="px-3.5 py-2.5 border-t border-[#E4E4E7] bg-white flex items-center justify-between text-[11px] font-mono-tag font-semibold text-[#080707]">
                <span>Kuril Technology Hub</span>
                <span class="text-[#71717A]">DAC</span>
              </figcaption>
            </figure>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= SECTION 2: TRUST & TECHNOLOGY ARSENAL ================= -->
  <section class="bg-[#FAFAFA] py-12 border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      <p class="text-center text-[11px] font-mono-tag font-bold tracking-[0.16em] text-[#71717A] uppercase mb-7">
        8+ YEARS OF BATTLE-TESTED STACKS &bull; RELATIONAL ENGINES &bull; AI FRAMEWORKS
      </p>
      <div class="swiss-grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 rounded-[2px] text-center">
        <div class="cell-liquid py-4 px-3 bg-white text-xs font-bold text-[#080707] font-mono-tag">PostgreSQL &amp; Redis</div>
        <div class="cell-liquid py-4 px-3 bg-white text-xs font-bold text-[#080707] font-mono-tag">Python &amp; PyTorch AI</div>
        <div class="cell-liquid py-4 px-3 bg-white text-xs font-bold text-[#080707] font-mono-tag">Node.js &amp; FastAPI</div>
        <div class="cell-liquid py-4 px-3 bg-white text-xs font-bold text-[#080707] font-mono-tag">WordPress VIP &amp; Blocks</div>
        <div class="cell-liquid py-4 px-3 bg-white text-xs font-bold text-[#080707] font-mono-tag">Shopify Plus &amp; Liquid</div>
        <div class="cell-liquid py-4 px-3 bg-white text-xs font-bold text-[#080707] font-mono-tag">Flutter &amp; Docker K8s</div>
      </div>
    </div>
  </section>

  <!-- ================= SECTION 3: FLAGSHIP ENTERPRISE & AI PLATFORMS ================= -->
  <section id="solutions" class="bg-white py-24 border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <!-- Section Header with Liquid-Fill Headline -->
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-14 gap-4 pb-8 border-b border-[#E4E4E7]">
        <div>
          <span class="text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase block mb-2.5">FLAGSHIP ARCHITECTURES</span>
          <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-[1.12]">
            Core Enterprise Platforms &amp; <span class="liquid-accent">AI Systems</span> We Architect
          </h2>
        </div>
        <a href="<?php echo $services_url; ?>" class="text-xs font-mono-tag font-bold uppercase tracking-wider text-[#080707] hover:text-[#C4112F] border-b border-[#080707] hover:border-[#C4112F] pb-1 inline-flex items-center gap-1.5 group transition-colors shrink-0">
          <span>View All Technical Modules</span>
          <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
        </a>
      </div>

      <!-- Shared-Border 3x3 Swiss Architectural Matrix -->
      <div class="swiss-grid grid-cols-1 md:grid-cols-3 rounded-[2px]">

        <!-- ROW 1, Col 1: Text Card 01 -->
        <div class="cell-liquid bg-white p-8 lg:p-9 flex flex-col justify-center">
          <span class="text-[11px] font-mono-tag font-bold text-[#C4112F] tracking-wider uppercase mb-3">01 / MODULAR ARCHITECTURE</span>
          <h3 class="text-xl font-extrabold text-[#080707] tracking-tight mb-3">Custom ERP Systems</h3>
          <p class="text-[15px] text-[#323232] leading-relaxed">
            Unified enterprise resource planning tailored to automate workflows, HR, supply chain, procurement, and multi-branch operations with real-time analytics.
          </p>
        </div>

        <!-- ROW 1, Col 2: Meeting Room Image -->
        <figure class="m-0 bg-[#FAFAFA] flex flex-col justify-between group overflow-hidden">
          <div class="raj-media-frame flex-1 h-60 md:h-full min-h-[240px] w-full overflow-hidden">
            <img src="<?php echo esc_url( $theme_uri . '/assets/images/rajtechbd-meeting.png' ); ?>" 
                 alt="RajTech BD Executive Strategy & Architecture Meeting" 
                 width="800"
                 height="560"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
          </div>
          <figcaption class="px-5 py-3 border-t border-[#E4E4E7] bg-white text-[11px] font-mono-tag font-semibold text-[#323232] flex items-center justify-between">
            <span>Executive Architecture &amp; Strategy Room</span>
            <span class="text-[#C4112F]">01</span>
          </figcaption>
        </figure>

        <!-- ROW 1, Col 3: Text Card 02 -->
        <div class="cell-liquid bg-white p-8 lg:p-9 flex flex-col justify-center">
          <span class="text-[11px] font-mono-tag font-bold text-[#C4112F] tracking-wider uppercase mb-3">02 / LOGISTICS AUTOMATION</span>
          <h3 class="text-xl font-extrabold text-[#080707] tracking-tight mb-3">Inventory Management Systems</h3>
          <p class="text-[15px] text-[#323232] leading-relaxed">
            Real-time multi-warehouse stock tracking, barcode/SKU automation, low-stock forecasting, and atomic order syncing across physical stores and web portals.
          </p>
        </div>

        <!-- ROW 2, Col 1: AI Systems Visual -->
        <figure class="m-0 bg-[#FAFAFA] flex flex-col justify-between group overflow-hidden">
          <div class="raj-media-frame flex-1 h-60 md:h-full min-h-[240px] w-full overflow-hidden">
            <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&w=1200&q=80" 
                 alt="Autonomous AI Systems & Neural Pipelines" 
                 width="1200"
                 height="800"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
          </div>
          <figcaption class="px-5 py-3 border-t border-[#E4E4E7] bg-white text-[11px] font-mono-tag font-semibold text-[#323232] flex items-center justify-between">
            <span>Autonomous AI Systems &amp; Neural Pipelines</span>
            <span class="text-[#C4112F]">02</span>
          </figcaption>
        </figure>

        <!-- ROW 2, Col 2: Text Card 03 -->
        <div class="cell-liquid bg-[#FAFAFA] p-8 lg:p-9 flex flex-col justify-center">
          <span class="text-[11px] font-mono-tag font-bold text-[#C4112F] tracking-wider uppercase mb-3">03 / MODERN AI INTEGRATION</span>
          <h3 class="text-xl font-extrabold text-[#080707] tracking-tight mb-3">AI System Development &amp; Agents</h3>
          <p class="text-[15px] text-[#323232] leading-relaxed">
            Autonomous conversational agents, WhatsApp lead qualification bots, document intelligence OCR, and predictive demand forecasting models built on private VPCs.
          </p>
        </div>

        <!-- ROW 2, Col 3: FinTech Visual -->
        <figure class="m-0 bg-[#FAFAFA] flex flex-col justify-between group overflow-hidden">
          <div class="raj-media-frame flex-1 h-60 md:h-full min-h-[240px] w-full overflow-hidden">
            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80" 
                 alt="FinTech Analytics & Realtime Reporting" 
                 width="1200"
                 height="800"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
          </div>
          <figcaption class="px-5 py-3 border-t border-[#E4E4E7] bg-white text-[11px] font-mono-tag font-semibold text-[#323232] flex items-center justify-between">
            <span>FinTech &amp; Real-Time Analytics Engine</span>
            <span class="text-[#C4112F]">03</span>
          </figcaption>
        </figure>

        <!-- ROW 3, Col 1: Text Card 04 -->
        <div class="cell-liquid bg-white p-8 lg:p-9 flex flex-col justify-center">
          <span class="text-[11px] font-mono-tag font-bold text-[#C4112F] tracking-wider uppercase mb-3">04 / EDTECH SCALE</span>
          <h3 class="text-xl font-extrabold text-[#080707] tracking-tight mb-3">Learning Management Systems (LMS)</h3>
          <p class="text-[15px] text-[#323232] leading-relaxed">
            Interactive course delivery, live student assessments, automated certificate generation, and cohort management engineered for 50,000+ simultaneous students.
          </p>
        </div>

        <!-- ROW 3, Col 2: LMS Visual -->
        <figure class="m-0 bg-[#FAFAFA] flex flex-col justify-between group overflow-hidden">
          <div class="raj-media-frame flex-1 h-60 md:h-full min-h-[240px] w-full overflow-hidden">
            <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80" 
                 alt="Collaborative EdTech Learning Platform" 
                 width="1200"
                 height="800"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
          </div>
          <figcaption class="px-5 py-3 border-t border-[#E4E4E7] bg-white text-[11px] font-mono-tag font-semibold text-[#323232] flex items-center justify-between">
            <span>EdTech &amp; Continuous Learning Systems</span>
            <span class="text-[#C4112F]">04</span>
          </figcaption>
        </figure>

        <!-- ROW 3, Col 3: Text Card 05 -->
        <div class="cell-liquid bg-white p-8 lg:p-9 flex flex-col justify-center">
          <span class="text-[11px] font-mono-tag font-bold text-[#C4112F] tracking-wider uppercase mb-3">05 / MOBILE &amp; CLOUD</span>
          <h3 class="text-xl font-extrabold text-[#080707] tracking-tight mb-3">Custom Web &amp; Mobile Ecosystems</h3>
          <p class="text-[15px] text-[#323232] leading-relaxed">
            High-throughput web applications and native iOS/Android mobile apps engineered for speed, biometric security, and uninterrupted offline synchronization.
          </p>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= OUR CORE IT SERVICES (SWISS EDITORIAL ASYMMETRIC SHOWCASE) ================= -->
  <section id="our-services" class="relative bg-white py-24 lg:py-28 border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">

      <!-- Asymmetric Editorial Header -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-end pb-12 mb-14 border-b border-[#E4E4E7]">
        <div class="lg:col-span-7">
          <div class="inline-flex items-center gap-2.5 text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase mb-4">
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
            <span>OUR SERVICES // GLOBAL IT &amp; AI</span>
          </div>
          <h2 class="liquid-text text-4xl sm:text-5xl font-extrabold tracking-[-0.03em] leading-[1.08]">
            Core Engineering &amp; <span class="liquid-accent">Digital Transformation</span>
          </h2>
        </div>
        <div class="lg:col-span-5 lg:pb-1">
          <p class="text-[#323232] text-base sm:text-lg leading-relaxed">
            We partner with organizations across the USA, UK, Canada, Europe, and Australia to architect custom software, AI automation, cybersecurity, cloud infrastructure, and data intelligence.
          </p>
        </div>
      </div>

      <!-- Asymmetric Editorial Split: Sticky Left Visual + Right Interactive Numbered Ledger -->
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

        <!-- Left Zone: Sticky Visual Identity (Clean Architectural Frame, Zero Circles) -->
        <div class="lg:col-span-5 lg:sticky lg:top-28">
          <figure class="relative m-0 border border-[#E4E4E7] rounded-[2px] bg-white">
            <div class="px-4 py-2.5 border-b border-[#E4E4E7] flex items-center justify-between text-[10.5px] font-mono-tag uppercase tracking-widest text-[#71717A]">
              <span>SYS.01&mdash;05</span>
              <span class="text-[#C4112F] font-bold">GLOBAL DELIVERY</span>
            </div>

            <div class="raj-media-frame overflow-hidden bg-[#F4F4F5] aspect-[4/4] sm:aspect-[5/4] lg:aspect-[4/4]">
              <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=80"
                   alt="Minimalist software engineering and cloud architecture workspace"
                   width="1200"
                   height="1200"
                   loading="lazy"
                   decoding="async"
                   class="w-full h-full object-cover"
                   onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80';">
            </div>

            <figcaption class="px-4 py-3 border-t border-[#E4E4E7] flex items-center justify-between text-[11px] font-mono-tag text-[#71717A] tracking-wider uppercase">
              <span>FIG. 01 &mdash; ENGINEERING WORKSPACE</span>
              <span class="text-[#080707] font-semibold">Dhaka HQ: Kuril, Vatara, Dhaka-1229</span>
            </figcaption>
          </figure>
        </div>

        <!-- Right Zone: Swiss Editorial Numbered Capability Carousel -->
        <div class="lg:col-span-7 flex flex-col justify-between">
          <div id="rajtech-services-carousel"
               class="flex flex-col"
               role="region"
               aria-roledescription="carousel"
               aria-label="Core IT Services Showcase">

            <!-- Integrated Minimalist Navigation Bar -->
            <div class="flex items-center justify-between gap-4 pb-4 border-b border-[#E4E4E7]">
              <nav class="flex items-center gap-4 sm:gap-7" role="tablist" aria-label="Select a service">
                <button type="button" role="tab" aria-selected="true" data-service-tab="0" class="service-tab-btn text-xs sm:text-sm font-mono-tag font-bold text-[#C4112F] transition-colors cursor-pointer">01</button>
                <button type="button" role="tab" aria-selected="false" data-service-tab="1" class="service-tab-btn text-xs sm:text-sm font-mono-tag font-bold text-[#71717A] hover:text-[#080707] transition-colors cursor-pointer">02</button>
                <button type="button" role="tab" aria-selected="false" data-service-tab="2" class="service-tab-btn text-xs sm:text-sm font-mono-tag font-bold text-[#71717A] hover:text-[#080707] transition-colors cursor-pointer">03</button>
                <button type="button" role="tab" aria-selected="false" data-service-tab="3" class="service-tab-btn text-xs sm:text-sm font-mono-tag font-bold text-[#71717A] hover:text-[#080707] transition-colors cursor-pointer">04</button>
                <button type="button" role="tab" aria-selected="false" data-service-tab="4" class="service-tab-btn text-xs sm:text-sm font-mono-tag font-bold text-[#71717A] hover:text-[#080707] transition-colors cursor-pointer">05</button>
              </nav>

              <div class="flex items-center gap-4 text-xs font-mono-tag">
                <button type="button" id="service-prev-btn" aria-label="Previous service" class="text-[#71717A] hover:text-[#C4112F] transition-colors cursor-pointer uppercase tracking-wider font-semibold">&larr; Prev</button>
                <span class="text-[#D4D4D8]" aria-hidden="true">/</span>
                <button type="button" id="service-next-btn" aria-label="Next service" class="text-[#71717A] hover:text-[#C4112F] transition-colors cursor-pointer uppercase tracking-wider font-semibold">Next &rarr;</button>
              </div>
            </div>

            <!-- Slim Animated Crimson Progress Indicator -->
            <div class="w-full h-[2px] bg-[#E4E4E7] overflow-hidden mb-10">
              <div id="service-progress-bar" class="h-full bg-[#C4112F] w-0"></div>
            </div>

            <!-- Overlapping Slides Grid -->
            <div class="grid items-start min-h-[340px]" aria-live="polite">

              <!-- Slide 01 -->
              <article class="service-slide col-start-1 row-start-1 transition-opacity duration-500 ease-out opacity-100 relative z-10" data-slide-index="0" aria-hidden="false">
                <div class="flex items-baseline justify-between gap-4 mb-5">
                  <div class="inline-flex items-center gap-2.5 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em]">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span>AI &amp; Business Automation</span>
                  </div>
                  <span class="service-num text-6xl sm:text-7xl font-extrabold font-mono-tag text-[#F4F4F5] select-none leading-none transition-all duration-500 ease-out translate-x-0 opacity-100">01</span>
                </div>
                <h3 class="service-heading text-3xl sm:text-4xl font-extrabold text-[#080707] tracking-[-0.025em] mb-5 leading-[1.15] transition-all duration-500 delay-75 ease-out translate-x-0 opacity-100">
                  AI Development &amp; Business Automation
                </h3>
                <p class="text-[#323232] text-base sm:text-[17px] leading-relaxed mb-7 max-w-2xl">
                  Transform your business operations with intelligent AI solutions and workflow automation. As a specialized AI development company, we build custom AI solutions, AI agent development pipelines, conversational AI chatbot development, and generative AI integration that reduce manual tasks, improve productivity, and accelerate growth.
                </p>
                <p class="text-xs font-mono-tag text-[#71717A] tracking-wide mb-8 leading-relaxed">
                  AI Automation Services <span class="text-[#D4D4D8] mx-1.5">/</span> AI Agent Development <span class="text-[#D4D4D8] mx-1.5">/</span> Generative AI Integration <span class="text-[#D4D4D8] mx-1.5">/</span> Workflow Automation
                </p>
                <a href="<?php echo $services_url; ?>#ai-systems" class="inline-flex items-center gap-2 text-sm sm:text-base font-bold text-[#080707] hover:text-[#C4112F] border-b-2 border-[#C4112F] pb-1 transition-colors group">
                  <span>Explore Service</span>
                  <span class="text-[#C4112F] group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
                </a>
              </article>

              <!-- Slide 02 -->
              <article class="service-slide col-start-1 row-start-1 transition-opacity duration-500 ease-out opacity-0 pointer-events-none" data-slide-index="1" aria-hidden="true">
                <div class="flex items-baseline justify-between gap-4 mb-5">
                  <div class="inline-flex items-center gap-2.5 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em]">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                    </svg>
                    <span>Software &amp; SaaS Engineering</span>
                  </div>
                  <span class="service-num text-6xl sm:text-7xl font-extrabold font-mono-tag text-[#F4F4F5] select-none leading-none transition-all duration-500 ease-out translate-x-6 opacity-0">02</span>
                </div>
                <h3 class="service-heading text-3xl sm:text-4xl font-extrabold text-[#080707] tracking-[-0.025em] mb-5 leading-[1.15] transition-all duration-500 delay-75 ease-out translate-x-6 opacity-0">
                  Custom Software &amp; SaaS Development
                </h3>
                <p class="text-[#323232] text-base sm:text-[17px] leading-relaxed mb-7 max-w-2xl">
                  Build powerful, scalable software solutions tailored to your business requirements. From enterprise software development and SaaS development services to web application development, custom CRM development, ERP software development, and e-commerce development, we turn complex requirements into reliable digital products.
                </p>
                <p class="text-xs font-mono-tag text-[#71717A] tracking-wide mb-8 leading-relaxed">
                  SaaS Development Services <span class="text-[#D4D4D8] mx-1.5">/</span> Enterprise Software <span class="text-[#D4D4D8] mx-1.5">/</span> Custom CRM &amp; ERP <span class="text-[#D4D4D8] mx-1.5">/</span> E-Commerce Development
                </p>
                <a href="<?php echo $services_url; ?>#solutions" class="inline-flex items-center gap-2 text-sm sm:text-base font-bold text-[#080707] hover:text-[#C4112F] border-b-2 border-[#C4112F] pb-1 transition-colors group">
                  <span>Explore Service</span>
                  <span class="text-[#C4112F] group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
                </a>
              </article>

              <!-- Slide 03 -->
              <article class="service-slide col-start-1 row-start-1 transition-opacity duration-500 ease-out opacity-0 pointer-events-none" data-slide-index="2" aria-hidden="true">
                <div class="flex items-baseline justify-between gap-4 mb-5">
                  <div class="inline-flex items-center gap-2.5 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em]">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <span>Cybersecurity &amp; Risk</span>
                  </div>
                  <span class="service-num text-6xl sm:text-7xl font-extrabold font-mono-tag text-[#F4F4F5] select-none leading-none transition-all duration-500 ease-out translate-x-6 opacity-0">03</span>
                </div>
                <h3 class="service-heading text-3xl sm:text-4xl font-extrabold text-[#080707] tracking-[-0.025em] mb-5 leading-[1.15] transition-all duration-500 delay-75 ease-out translate-x-6 opacity-0">
                  Cybersecurity &amp; Application Security
                </h3>
                <p class="text-[#323232] text-base sm:text-[17px] leading-relaxed mb-7 max-w-2xl">
                  Protect your digital infrastructure, applications, and sensitive business information with comprehensive cybersecurity services. Through website security audits, vulnerability assessment, penetration testing, cloud security solutions, and secure software development, we strengthen your digital environments.
                </p>
                <p class="text-xs font-mono-tag text-[#71717A] tracking-wide mb-8 leading-relaxed">
                  Application Security <span class="text-[#D4D4D8] mx-1.5">/</span> Penetration Testing <span class="text-[#D4D4D8] mx-1.5">/</span> Vulnerability Assessment <span class="text-[#D4D4D8] mx-1.5">/</span> Cloud Security
                </p>
                <a href="<?php echo $contact_url; ?>" class="inline-flex items-center gap-2 text-sm sm:text-base font-bold text-[#080707] hover:text-[#C4112F] border-b-2 border-[#C4112F] pb-1 transition-colors group">
                  <span>Explore Service</span>
                  <span class="text-[#C4112F] group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
                </a>
              </article>

              <!-- Slide 04 -->
              <article class="service-slide col-start-1 row-start-1 transition-opacity duration-500 ease-out opacity-0 pointer-events-none" data-slide-index="3" aria-hidden="true">
                <div class="flex items-baseline justify-between gap-4 mb-5">
                  <div class="inline-flex items-center gap-2.5 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em]">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"></path>
                    </svg>
                    <span>Cloud &amp; DevOps</span>
                  </div>
                  <span class="service-num text-6xl sm:text-7xl font-extrabold font-mono-tag text-[#F4F4F5] select-none leading-none transition-all duration-500 ease-out translate-x-6 opacity-0">04</span>
                </div>
                <h3 class="service-heading text-3xl sm:text-4xl font-extrabold text-[#080707] tracking-[-0.025em] mb-5 leading-[1.15] transition-all duration-500 delay-75 ease-out translate-x-6 opacity-0">
                  Cloud Computing &amp; DevOps Engineering
                </h3>
                <p class="text-[#323232] text-base sm:text-[17px] leading-relaxed mb-7 max-w-2xl">
                  Build, deploy, and manage reliable cloud infrastructure designed for performance and scalability. Our DevOps consulting services encompass AWS cloud solutions, cloud migration services, Docker and Kubernetes services, CI/CD pipeline automation, and server optimization services.
                </p>
                <p class="text-xs font-mono-tag text-[#71717A] tracking-wide mb-8 leading-relaxed">
                  AWS Cloud Solutions <span class="text-[#D4D4D8] mx-1.5">/</span> Docker &amp; Kubernetes <span class="text-[#D4D4D8] mx-1.5">/</span> CI/CD Pipeline Automation <span class="text-[#D4D4D8] mx-1.5">/</span> Cloud Migration
                </p>
                <a href="<?php echo $services_url; ?>#optimization" class="inline-flex items-center gap-2 text-sm sm:text-base font-bold text-[#080707] hover:text-[#C4112F] border-b-2 border-[#C4112F] pb-1 transition-colors group">
                  <span>Explore Service</span>
                  <span class="text-[#C4112F] group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
                </a>
              </article>

              <!-- Slide 05 -->
              <article class="service-slide col-start-1 row-start-1 transition-opacity duration-500 ease-out opacity-0 pointer-events-none" data-slide-index="4" aria-hidden="true">
                <div class="flex items-baseline justify-between gap-4 mb-5">
                  <div class="inline-flex items-center gap-2.5 text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.14em]">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span>Data &amp; Intelligence</span>
                  </div>
                  <span class="service-num text-6xl sm:text-7xl font-extrabold font-mono-tag text-[#F4F4F5] select-none leading-none transition-all duration-500 ease-out translate-x-6 opacity-0">05</span>
                </div>
                <h3 class="service-heading text-3xl sm:text-4xl font-extrabold text-[#080707] tracking-[-0.025em] mb-5 leading-[1.15] transition-all duration-500 delay-75 ease-out translate-x-6 opacity-0">
                  Data Engineering &amp; Business Intelligence
                </h3>
                <p class="text-[#323232] text-base sm:text-[17px] leading-relaxed mb-7 max-w-2xl">
                  Turn complex business data into meaningful insights and smarter decisions. Our data engineering services deliver data pipeline development, real-time data processing, database optimization, business intelligence dashboards, and predictive analytics solutions for data-driven organizations.
                </p>
                <p class="text-xs font-mono-tag text-[#71717A] tracking-wide mb-8 leading-relaxed">
                  Data Pipeline Development <span class="text-[#D4D4D8] mx-1.5">/</span> BI Dashboards <span class="text-[#D4D4D8] mx-1.5">/</span> Real-Time Processing <span class="text-[#D4D4D8] mx-1.5">/</span> Predictive Analytics
                </p>
                <a href="<?php echo $services_url; ?>#finance" class="inline-flex items-center gap-2 text-sm sm:text-base font-bold text-[#080707] hover:text-[#C4112F] border-b-2 border-[#C4112F] pb-1 transition-colors group">
                  <span>Explore Service</span>
                  <span class="text-[#C4112F] group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
                </a>
              </article>

            </div>

          </div>

          <!-- Integrated Horizontal Closing Call-To-Action -->
          <div class="mt-12 pt-8 border-t border-[#E4E4E7] flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div>
              <h3 class="text-xl font-extrabold text-[#080707] tracking-tight mb-1">
                Have a Business Challenge? Let&apos;s Build the Right Solution.
              </h3>
              <p class="text-sm text-[#323232]">
                Discuss your software, AI, cloud, or security roadmap with our senior engineering team.
              </p>
            </div>
            <a href="<?php echo $contact_url; ?>" data-open-meeting-modal class="btn-liquid-dark shrink-0 inline-flex items-center justify-center px-6 py-3.5 rounded-[2px] font-bold text-xs font-mono-tag uppercase tracking-wider">
              <span>Discuss Your Project &rarr;</span>
            </a>
          </div>
        </div>

      </div>
    </div>

    <script>
      (function () {
        var carousel = document.getElementById('rajtech-services-carousel');
        if (!carousel) return;

        var slides = carousel.querySelectorAll('.service-slide');
        var tabs = carousel.querySelectorAll('.service-tab-btn');
        var prevBtn = document.getElementById('service-prev-btn');
        var nextBtn = document.getElementById('service-next-btn');
        var progressBar = document.getElementById('service-progress-bar');

        var current = 0;
        var total = slides.length;
        var intervalMs = 5500;
        var autoTimer = null;
        var isPaused = false;
        var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function resetProgress() {
          if (!progressBar) return;
          progressBar.style.transition = 'none';
          progressBar.style.width = '0%';
          if (prefersReducedMotion || isPaused) return;
          void progressBar.offsetWidth;
          progressBar.style.transition = 'width ' + intervalMs + 'ms linear';
          progressBar.style.width = '100%';
        }

        function goToSlide(index, userTriggered) {
          current = (index + total) % total;

          slides.forEach(function (slide, idx) {
            var numEl = slide.querySelector('.service-num');
            var headingEl = slide.querySelector('.service-heading');
            if (idx === current) {
              slide.classList.remove('opacity-0', 'pointer-events-none');
              slide.classList.add('opacity-100', 'relative', 'z-10');
              slide.setAttribute('aria-hidden', 'false');
              if (numEl) {
                numEl.classList.remove('translate-x-6', 'opacity-0');
                numEl.classList.add('translate-x-0', 'opacity-100');
              }
              if (headingEl) {
                headingEl.classList.remove('translate-x-6', 'opacity-0');
                headingEl.classList.add('translate-x-0', 'opacity-100');
              }
            } else {
              slide.classList.remove('opacity-100', 'relative', 'z-10');
              slide.classList.add('opacity-0', 'pointer-events-none');
              slide.setAttribute('aria-hidden', 'true');
              if (numEl) {
                numEl.classList.remove('translate-x-0', 'opacity-100');
                numEl.classList.add('translate-x-6', 'opacity-0');
              }
              if (headingEl) {
                headingEl.classList.remove('translate-x-0', 'opacity-100');
                headingEl.classList.add('translate-x-6', 'opacity-0');
              }
            }
          });

          tabs.forEach(function (tab, idx) {
            if (idx === current) {
              tab.classList.remove('text-[#71717A]', 'hover:text-[#080707]');
              tab.classList.add('text-[#C4112F]');
              tab.setAttribute('aria-selected', 'true');
            } else {
              tab.classList.remove('text-[#C4112F]');
              tab.classList.add('text-[#71717A]', 'hover:text-[#080707]');
              tab.setAttribute('aria-selected', 'false');
            }
          });

          if (userTriggered) {
            restartAutoplay();
          } else {
            resetProgress();
          }
        }

        function startAutoplay() {
          if (prefersReducedMotion || isPaused) return;
          clearInterval(autoTimer);
          resetProgress();
          autoTimer = setInterval(function () {
            goToSlide(current + 1, false);
          }, intervalMs);
        }

        function stopAutoplay() {
          clearInterval(autoTimer);
          if (progressBar) {
            progressBar.style.transition = 'none';
          }
        }

        function restartAutoplay() {
          stopAutoplay();
          if (!isPaused) {
            startAutoplay();
          } else {
            resetProgress();
          }
        }

        tabs.forEach(function (tab) {
          tab.addEventListener('click', function () {
            var idx = parseInt(tab.getAttribute('data-service-tab'), 10);
            goToSlide(idx, true);
          });
        });

        if (prevBtn) {
          prevBtn.addEventListener('click', function () {
            goToSlide(current - 1, true);
          });
        }

        if (nextBtn) {
          nextBtn.addEventListener('click', function () {
            goToSlide(current + 1, true);
          });
        }

        carousel.addEventListener('mouseenter', function () {
          isPaused = true;
          stopAutoplay();
        });

        carousel.addEventListener('mouseleave', function () {
          isPaused = false;
          startAutoplay();
        });

        carousel.addEventListener('keydown', function (e) {
          if (e.key === 'ArrowRight') {
            goToSlide(current + 1, true);
          } else if (e.key === 'ArrowLeft') {
            goToSlide(current - 1, true);
          }
        });

        startAutoplay();
      })();
    </script>
  </section>

  <!-- ================= SECTION 4: ARCHITECTURE COMPARISON MATRIX TABLE ================= -->
  <section class="py-24 bg-[#FAFAFA] border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <div class="max-w-3xl mb-14">
        <span class="text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase block mb-2.5">EXPERIENCED ENGINEERING ADVANTAGE</span>
        <h2 class="liquid-text text-3xl sm:text-[38px] font-extrabold tracking-[-0.025em] leading-tight">
          Generic SaaS Platforms vs. <span class="liquid-accent">RajTech BD Ltd.</span> Bespoke Architecture
        </h2>
        <p class="text-sm sm:text-base text-[#323232] mt-3">Old-fashioned craftsmanship meets zero vendor lock-in and atomic concurrency.</p>
      </div>

      <div class="bg-white rounded-[2px] border border-[#E4E4E7] overflow-hidden reveal">
        <div class="overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <thead>
              <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA]">
                <th class="p-5 text-xs font-bold text-[#080707] font-mono-tag uppercase tracking-wider border-r border-[#E4E4E7]">Architectural Benchmark</th>
                <th class="p-5 text-xs font-bold text-[#71717A] font-mono-tag uppercase tracking-wider border-r border-[#E4E4E7]">Off-The-Shelf Generic ERP</th>
                <th class="p-5 text-xs font-bold text-[#C4112F] font-mono-tag uppercase tracking-wider bg-[#C4112F]/[0.05]">RajTech BD Ltd. Custom Architecture</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-[#E4E4E7] text-sm">
              <tr>
                <td class="p-5 font-bold text-[#080707] border-r border-[#E4E4E7]">Per-User Recurring License</td>
                <td class="p-5 text-[#71717A] border-r border-[#E4E4E7]">$75 - $250 / user / month indefinitely</td>
                <td class="p-5 text-[#080707] font-bold bg-[#C4112F]/[0.03]">$0 recurring seat fees &bull; Unlimited team seats</td>
              </tr>
              <tr>
                <td class="p-5 font-bold text-[#080707] border-r border-[#E4E4E7]">Source Code Ownership</td>
                <td class="p-5 text-[#71717A] border-r border-[#E4E4E7]">Vendor-locked proprietary cloud</td>
                <td class="p-5 text-[#080707] font-bold bg-[#C4112F]/[0.03]">100% Owned by Client &bull; Deploy anywhere</td>
              </tr>
              <tr>
                <td class="p-5 font-bold text-[#080707] border-r border-[#E4E4E7]">AI &amp; Automation Integration</td>
                <td class="p-5 text-[#71717A] border-r border-[#E4E4E7]">Generic third-party add-ons with hallucinations</td>
                <td class="p-5 text-[#080707] font-bold bg-[#C4112F]/[0.03]">Private VPC models with deterministic guardrails</td>
              </tr>
              <tr>
                <td class="p-5 font-bold text-[#080707] border-r border-[#E4E4E7]">Stock Sync &amp; Race Conditions</td>
                <td class="p-5 text-[#71717A] border-r border-[#E4E4E7]">Batch jobs with 5-15 min delays</td>
                <td class="p-5 text-[#080707] font-bold bg-[#C4112F]/[0.03]">Atomic row locking &bull; Millisecond sync</td>
              </tr>
              <tr>
                <td class="p-5 font-bold text-[#080707] border-r border-[#E4E4E7]">Senior Engineering Access</td>
                <td class="p-5 text-[#71717A] border-r border-[#E4E4E7]">Automated bots &amp; tiered ticket queues</td>
                <td class="p-5 text-[#080707] font-bold bg-[#C4112F]/[0.03]">Direct Slack channel with senior architects in Dhaka</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>

  <!-- ================= SECTION 5: TOP 3 LATEST PORTFOLIO PROJECTS (DYNAMIC) ================= -->
  <section id="portfolio-showcase" class="bg-white py-24 border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <!-- Section Header -->
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-14 gap-4 pb-8 border-b border-[#E4E4E7]">
        <div>
          <span class="text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase block mb-2.5">PROVEN REAL-WORLD DELIVERIES</span>
          <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-tight">
            Top 3 Latest Enterprise <span class="liquid-accent">Portfolio Projects</span>
          </h2>
        </div>
        <a href="<?php echo $portfolio_url; ?>" class="text-xs font-mono-tag font-bold uppercase tracking-wider text-[#080707] hover:text-[#C4112F] border-b border-[#080707] hover:border-[#C4112F] pb-1 inline-flex items-center gap-1.5 group transition-colors shrink-0">
          <span>Explore All Portfolio Case Studies</span>
          <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
        </a>
      </div>

      <!-- Dynamic Portfolio Query -->
      <?php
      $top_portfolio_query = new WP_Query( array(
          'post_type'              => 'portfolio',
          'posts_per_page'         => 3,
          'post_status'            => 'publish',
          'no_found_rows'          => true,
          'update_post_term_cache' => false,
      ) );

      if ( $top_portfolio_query->have_posts() ) :
          ?>
          <div class="swiss-grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 rounded-[2px]">
            <?php
            $p_count = 0;
            while ( $top_portfolio_query->have_posts() ) :
                $top_portfolio_query->the_post();
                $p_count++;
                $client     = get_post_meta( get_the_ID(), '_portfolio_client', true );
                $year       = get_post_meta( get_the_ID(), '_portfolio_year', true );
                $metric_val = get_post_meta( get_the_ID(), '_portfolio_metric_val', true );
                $metric_lbl = get_post_meta( get_the_ID(), '_portfolio_metric_lbl', true );
                $tech_stack = get_post_meta( get_the_ID(), '_portfolio_stack', true );
                ?>
                <article class="cell-liquid bg-white flex flex-col justify-between reveal delay-<?php echo esc_attr( $p_count * 100 ); ?>">
                  <div>
                    <div class="px-6 py-3 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[11px] font-mono-tag">
                      <span class="font-bold text-[#080707] truncate max-w-[180px]"><?php echo esc_html( $client ? $client : 'Enterprise Client' ); ?></span>
                      <span class="text-[#71717A]"><?php echo esc_html( $year ? $year : '2025' ); ?></span>
                    </div>

                    <?php if ( has_post_thumbnail() ) : ?>
                      <a href="<?php the_permalink(); ?>" class="raj-media-frame block aspect-[16/10] overflow-hidden bg-[#F4F4F5] group border-b border-[#E4E4E7]">
                        <?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                      </a>
                    <?php else : ?>
                      <div class="aspect-[16/10] bg-[#FAFAFA] border-b border-[#E4E4E7] flex items-center justify-center text-[#71717A] font-mono-tag text-xs p-4 text-center">
                        <span class="text-xs text-[#080707] font-bold font-mono-tag"><?php echo esc_html( $client ? $client : 'RajTech BD Ltd.' ); ?></span>
                      </div>
                    <?php endif; ?>

                    <div class="p-6">
                      <?php if ( $metric_val ) : ?>
                        <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-[2px] bg-[#C4112F]/[0.05] border border-[#C4112F]/20 text-[#C4112F] text-xs font-mono-tag font-bold mb-3">
                          <span><?php echo esc_html( $metric_val ); ?></span>
                          <?php if ( $metric_lbl ) : ?>
                            <span class="text-[#323232] font-medium">&bull; <?php echo esc_html( $metric_lbl ); ?></span>
                          <?php endif; ?>
                        </div>
                      <?php endif; ?>

                      <h3 class="text-xl font-extrabold text-[#080707] mb-3 leading-snug hover:text-[#C4112F] transition-colors">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                      </h3>

                      <p class="text-sm text-[#323232] leading-relaxed mb-4">
                        <?php echo wp_trim_words( get_the_excerpt(), 20 ); ?>
                      </p>
                    </div>
                  </div>

                  <div class="px-6 py-4 border-t border-[#E4E4E7] flex items-center justify-between gap-3">
                    <span class="text-[11px] font-mono-tag text-[#71717A] truncate max-w-[175px]">
                      <?php echo esc_html( $tech_stack ? $tech_stack : 'PostgreSQL • AI • Cloud' ); ?>
                    </span>
                    <a href="<?php the_permalink(); ?>" class="text-xs font-mono-tag font-bold text-[#C4112F] hover:text-[#9E0D25] inline-flex items-center gap-1 shrink-0">
                      View Architecture &rarr;
                    </a>
                  </div>
                </article>
                <?php
            endwhile;
            wp_reset_postdata();
            ?>
          </div>
          <?php
      else :
          ?>
          <div class="swiss-grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 rounded-[2px]">
            
            <article class="cell-liquid bg-white flex flex-col justify-between">
              <div>
                <div class="px-6 py-3 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[11px] font-mono-tag">
                  <span class="font-bold text-[#080707]">Apex Retail Group</span>
                  <span class="text-[#71717A]">2025</span>
                </div>
                <div class="raj-media-frame aspect-[16/10] bg-[#F4F4F5] overflow-hidden border-b border-[#E4E4E7]">
                  <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=800&q=80" alt="ERP & Inventory" width="800" height="500" loading="lazy" decoding="async" class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                  <span class="inline-block px-2.5 py-0.5 rounded-[2px] bg-[#C4112F]/[0.05] border border-[#C4112F]/20 text-[#C4112F] text-xs font-mono-tag font-bold mb-3">99.9% Uptime</span>
                  <h3 class="text-xl font-extrabold text-[#080707] mb-3 leading-snug">Multi-Warehouse ERP &amp; Automated Inventory Engine</h3>
                  <p class="text-sm text-[#323232] leading-relaxed mb-4">Stock sync across 15+ branches with zero duplicate oversells.</p>
                </div>
              </div>
              <div class="px-6 py-4 border-t border-[#E4E4E7] flex items-center justify-between">
                <span class="text-[11px] font-mono-tag text-[#71717A]">PostgreSQL &bull; Node.js &bull; Redis</span>
                <a href="<?php echo $services_url; ?>" class="text-xs font-mono-tag font-bold text-[#C4112F] hover:text-[#9E0D25]">Explore Architecture &rarr;</a>
              </div>
            </article>

            <article class="cell-liquid bg-white flex flex-col justify-between">
              <div>
                <div class="px-6 py-3 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[11px] font-mono-tag">
                  <span class="font-bold text-[#080707]">FinScale Global</span>
                  <span class="text-[#71717A]">2026</span>
                </div>
                <div class="raj-media-frame aspect-[16/10] bg-[#F4F4F5] overflow-hidden border-b border-[#E4E4E7]">
                  <img src="https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&w=800&q=80" alt="AI Agent Pipeline" width="800" height="500" loading="lazy" decoding="async" class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                  <span class="inline-block px-2.5 py-0.5 rounded-[2px] bg-[#C4112F]/[0.05] border border-[#C4112F]/20 text-[#C4112F] text-xs font-mono-tag font-bold mb-3">3.8x Speed</span>
                  <h3 class="text-xl font-extrabold text-[#080707] mb-3 leading-snug">Autonomous AI Agent System for Sales &amp; Qualification</h3>
                  <p class="text-sm text-[#323232] leading-relaxed mb-4">Multi-agent LLM pipeline with WhatsApp integration and zero hallucinations.</p>
                </div>
              </div>
              <div class="px-6 py-4 border-t border-[#E4E4E7] flex items-center justify-between">
                <span class="text-[11px] font-mono-tag text-[#71717A]">Python FastAPI &bull; LangChain &bull; VPC</span>
                <a href="<?php echo $services_url; ?>" class="text-xs font-mono-tag font-bold text-[#C4112F] hover:text-[#9E0D25]">Explore Architecture &rarr;</a>
              </div>
            </article>

            <article class="cell-liquid bg-white flex flex-col justify-between">
              <div>
                <div class="px-6 py-3 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[11px] font-mono-tag">
                  <span class="font-bold text-[#080707]">FutureTech Institute</span>
                  <span class="text-[#71717A]">2025</span>
                </div>
                <div class="raj-media-frame aspect-[16/10] bg-[#F4F4F5] overflow-hidden border-b border-[#E4E4E7]">
                  <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80" alt="Academy LMS" width="800" height="500" loading="lazy" decoding="async" class="w-full h-full object-cover">
                </div>
                <div class="p-6">
                  <span class="inline-block px-2.5 py-0.5 rounded-[2px] bg-[#C4112F]/[0.05] border border-[#C4112F]/20 text-[#C4112F] text-xs font-mono-tag font-bold mb-3">50k+ Students</span>
                  <h3 class="text-xl font-extrabold text-[#080707] mb-3 leading-snug">High-Scale Academy LMS &amp; Certification Portal</h3>
                  <p class="text-sm text-[#323232] leading-relaxed mb-4">Handling 50,000+ active learners with live exams and DRM video streaming.</p>
                </div>
              </div>
              <div class="px-6 py-4 border-t border-[#E4E4E7] flex items-center justify-between">
                <span class="text-[11px] font-mono-tag text-[#71717A]">Next.js &bull; Node.js &bull; Cloudflare</span>
                <a href="<?php echo $services_url; ?>" class="text-xs font-mono-tag font-bold text-[#C4112F] hover:text-[#9E0D25]">Explore Architecture &rarr;</a>
              </div>
            </article>

          </div>
          <?php
      endif;
      ?>

    </div>
  </section>

  <!-- ================= SECTION 6: THE MINDS BEHIND THE ARCHITECTURE (TEAM & CULTURE) ================= -->
  <section id="team" class="bg-white py-24 border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-14 gap-4 pb-8 border-b border-[#E4E4E7]">
        <div>
          <span class="text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase block mb-2.5">EXPERIENCED LEADERSHIP IN DHAKA</span>
          <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-tight">
            The Minds Behind the <span class="liquid-accent">Architecture</span>
          </h2>
        </div>
        <p class="text-[#323232] text-sm sm:text-base max-w-md">
          Senior software architects, AI pipeline engineers, and performance specialists collaborating under one roof in Kuril, Vatara, Dhaka.
        </p>
      </div>

      <!-- Editorial Team Spread (Clean Unobscured Portrait + Editorial Panel Below) -->
      <div class="border border-[#E4E4E7] rounded-[2px] overflow-hidden mb-10 bg-white reveal">
        <div class="raj-media-frame raj-media-frame--team-group h-[360px] sm:h-[460px] lg:h-[540px] w-full overflow-hidden bg-[#F4F4F5] border-b border-[#E4E4E7]">
          <img src="https://rajtechbd.com/wp-content/uploads/2026/11/Gemini_Generated_Image_qvam3mqvam3mqvam12-1.jpeg" 
               alt="RajTech BD Limited Core Leadership & Principal Engineering Team" 
               width="1280"
               height="620"
               loading="lazy"
               decoding="async"
               class="w-full h-full object-cover"
               onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/rajtechbd-team.jpeg' ); ?>';">
        </div>
        <div class="p-7 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center bg-white">
          <div class="lg:col-span-5">
            <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-[2px] bg-[#C4112F] text-white text-[10.5px] font-mono-tag font-bold tracking-wider uppercase mb-3">
              CORE LEADERSHIP &amp; SENIOR ARCHITECTS &bull; DHAKA, BANGLADESH
            </div>
            <h3 class="text-2xl sm:text-3xl font-extrabold text-[#080707] tracking-tight leading-tight">
              The Core Team Behind the Architecture.
            </h3>
          </div>
          <div class="lg:col-span-7">
            <p class="text-[#323232] text-sm sm:text-base leading-relaxed m-0">
              Our core team of veteran software architects and AI researchers guides all mission-critical system designs. Supporting our principal leads, RajTech BD Limited operates structured <strong class="text-[#080707]">20+ member Engineer Level 1 (Associate Engineers)</strong> and <strong class="text-[#080707]">Engineering Intern</strong> groups for continuous test-driven sprint execution and 24/7 SLA assurance.
            </p>
          </div>
        </div>
      </div>

      <!-- Engineering Hierarchy: Shared-Border Hairline Strip -->
      <div class="swiss-grid grid-cols-1 md:grid-cols-3 rounded-[2px] mb-10">
        <div class="cell-liquid p-6 bg-[#FAFAFA]">
          <div class="flex items-center justify-between mb-2.5">
            <span class="text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider">TIER 01 / SENIOR LEADERSHIP</span>
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
          </div>
          <h4 class="text-base font-extrabold text-[#080707] mb-1.5">Core Architecture Team</h4>
          <p class="text-xs text-[#323232] leading-relaxed">
            Principal systems architects with 8+ years experience. Direct Slack access for enterprise clients, system blueprints, and atomic concurrency locking.
          </p>
        </div>

        <div class="cell-liquid p-6 bg-white">
          <div class="flex items-center justify-between mb-2.5">
            <span class="text-[11px] font-mono-tag font-bold text-[#080707] uppercase tracking-wider">TIER 02 / SPRINT DEVELOPERS</span>
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#080707]" aria-hidden="true"></span>
          </div>
          <h4 class="text-base font-extrabold text-[#080707] mb-1.5">Engineer Level 1 Group</h4>
          <p class="text-xs text-[#323232] leading-relaxed">
            Associate full-stack, mobile, and backend engineers delivering bi-weekly sprint deliverables, clean REST/GraphQL APIs, and pixel-perfect UIs.
          </p>
        </div>

        <div class="cell-liquid p-6 bg-white">
          <div class="flex items-center justify-between mb-2.5">
            <span class="text-[11px] font-mono-tag font-bold text-[#71717A] uppercase tracking-wider">TIER 03 / QA &amp; RESEARCH</span>
            <span class="w-1.5 h-1.5 rounded-[1px] bg-[#71717A]" aria-hidden="true"></span>
          </div>
          <h4 class="text-base font-extrabold text-[#080707] mb-1.5">Engineering Intern Group</h4>
          <p class="text-xs text-[#323232] leading-relaxed">
            Competitive university graduates undergoing senior mentorship. Handling automated regression testing, load testing, and emerging AI model benchmarks.
          </p>
        </div>
      </div>

      <!-- 3-Column Team Leadership & Culture Spread -->
      <div class="swiss-grid grid-cols-1 md:grid-cols-3 rounded-[2px]">
        
        <!-- Team Card 1 -->
        <div class="cell-liquid bg-white reveal">
          <div class="px-5 py-2.5 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[11px] font-mono-tag font-bold text-[#080707] uppercase">
            <span>Architecture &amp; Strategy</span>
            <span class="text-[#C4112F]">01</span>
          </div>
          <div class="raj-media-frame aspect-[16/10] overflow-hidden border-b border-[#E4E4E7] bg-[#F4F4F5]">
            <img src="https://rajtechbd.com/wp-content/uploads/2026/11/Modern-Office-Selfie-with-Coding-Workspace1.png" 
                 alt="System Architecture & Strategy - Modern Office Coding Workspace" 
                 width="800"
                 height="500"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover"
                 onerror="this.onerror=null;this.src='<?php echo esc_url( $theme_uri . '/assets/images/rajtechbd-meeting.png' ); ?>';">
          </div>
          <div class="p-6">
            <h4 class="text-lg font-extrabold text-[#080707] mb-1">Executive Systems Architecture</h4>
            <p class="text-[11px] font-bold text-[#C4112F] uppercase font-mono-tag mb-3">Enterprise ERP &amp; Core Infrastructure</p>
            <p class="text-sm text-[#323232] leading-relaxed">
              Headed by veteran systems architects with deep expertise in relational database scaling, atomic concurrency, and multi-tenant cloud platforms.
            </p>
          </div>
        </div>

        <!-- Team Card 2 -->
        <div class="cell-liquid bg-white reveal delay-100">
          <div class="px-5 py-2.5 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[11px] font-mono-tag font-bold text-[#080707] uppercase">
            <span>Full-Stack &amp; AI</span>
            <span class="text-[#C4112F]">02</span>
          </div>
          <div class="raj-media-frame aspect-[16/10] overflow-hidden border-b border-[#E4E4E7] bg-[#F4F4F5]">
            <img src="https://rajtechbd.com/wp-content/uploads/2026/11/WhatsApp-Image-2026-11-09-at-5.15.31-AM.jpeg" 
                 alt="Full-Stack & AI Engineering Team" 
                 width="800"
                 height="500"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover"
                 onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80';">
          </div>
          <div class="p-6">
            <h4 class="text-lg font-extrabold text-[#080707] mb-1">Full-Stack &amp; AI Engineers</h4>
            <p class="text-[11px] font-bold text-[#C4112F] uppercase font-mono-tag mb-3">Python, Node, Flutter &amp; Neural Models</p>
            <p class="text-sm text-[#323232] leading-relaxed">
              Dedicated front-end craftspeople, mobile engineers, and machine learning specialists ensuring sub-second visual responsiveness and clean code.
            </p>
          </div>
        </div>

        <!-- Team Card 3 -->
        <div class="cell-liquid bg-white reveal delay-200">
          <div class="px-5 py-2.5 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[11px] font-mono-tag font-bold text-[#080707] uppercase">
            <span>Growth &amp; SEO</span>
            <span class="text-[#C4112F]">03</span>
          </div>
          <div class="raj-media-frame aspect-[16/10] overflow-hidden border-b border-[#E4E4E7] bg-[#F4F4F5]">
            <img src="https://rajtechbd.com/wp-content/uploads/2026/11/office-scaled.jpeg" 
                 alt="Sales Development & SEO Strategists" 
                 width="800"
                 height="500"
                 loading="lazy"
                 decoding="async"
                 class="w-full h-full object-cover"
                 onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=800&q=80';">
          </div>
          <div class="p-6">
            <h4 class="text-lg font-extrabold text-[#080707] mb-1">Sales Dev &amp; SEO Strategists</h4>
            <p class="text-[11px] font-bold text-[#C4112F] uppercase font-mono-tag mb-3">CRO, CRM &amp; SERP Optimization</p>
            <p class="text-sm text-[#323232] leading-relaxed">
              Performance marketers and data analysts dedicated to optimizing customer acquisition pipelines, Google search rankings, and inbound sales pipelines.
            </p>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ================= SECTION 7: TOP 3 LATEST TECHNICAL BLOG POSTS (DYNAMIC) ================= -->
  <section id="engineering-insights" class="bg-[#FAFAFA] py-24 border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <!-- Section Header -->
      <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-14 gap-4 pb-8 border-b border-[#E4E4E7]">
        <div>
          <span class="text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase block mb-2.5">TECHNICAL KNOWLEDGE BASE</span>
          <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-tight">
            Latest Engineering Publications &amp; <span class="liquid-accent">Insights</span>
          </h2>
        </div>
        <a href="<?php echo $blog_url; ?>" class="text-xs font-mono-tag font-bold uppercase tracking-wider text-[#080707] hover:text-[#C4112F] border-b border-[#080707] hover:border-[#C4112F] pb-1 inline-flex items-center gap-1.5 group transition-colors shrink-0">
          <span>Read All Publications</span>
          <span class="group-hover:translate-x-1 transition-transform" aria-hidden="true">&rarr;</span>
        </a>
      </div>

      <!-- Dynamic Blog Query -->
      <?php
      $top_blog_query = new WP_Query( array(
          'post_type'           => 'post',
          'posts_per_page'      => 3,
          'post_status'         => 'publish',
          'ignore_sticky_posts' => true,
          'no_found_rows'       => true,
      ) );

      if ( $top_blog_query->have_posts() ) :
          ?>
          <div class="swiss-grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 rounded-[2px]">
            <?php
            $b_count = 0;
            while ( $top_blog_query->have_posts() ) :
                $top_blog_query->the_post();
                $b_count++;
                $cats     = get_the_category();
                $cat_name = ! empty( $cats ) ? $cats[0]->name : 'Engineering';
                ?>
                <article class="cell-liquid bg-white flex flex-col justify-between reveal delay-<?php echo esc_attr( $b_count * 100 ); ?>">
                  <div>
                    <?php if ( has_post_thumbnail() ) : ?>
                      <a href="<?php the_permalink(); ?>" class="raj-media-frame block aspect-[16/10] overflow-hidden bg-[#F4F4F5] group border-b border-[#E4E4E7]">
                        <?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                      </a>
                    <?php else : ?>
                      <div class="aspect-[16/10] bg-[#FAFAFA] border-b border-[#E4E4E7] flex items-center justify-center text-[#71717A] font-mono-tag text-xs p-6 text-center">
                        RajTech BD Ltd. Engineering Publication
                      </div>
                    <?php endif; ?>

                    <div class="p-6">
                      <div class="flex items-center justify-between text-[11px] font-mono-tag text-[#71717A] mb-3">
                        <span class="text-[#C4112F] font-bold uppercase"><?php echo esc_html( $cat_name ); ?></span>
                        <span><?php echo esc_html( rajtechbd_get_reading_time() ); ?></span>
                      </div>

                      <h3 class="text-lg font-extrabold text-[#080707] mb-3 leading-snug hover:text-[#C4112F] transition-colors">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                      </h3>

                      <p class="text-sm text-[#323232] leading-relaxed mb-4">
                        <?php echo wp_trim_words( get_the_excerpt(), 18 ); ?>
                      </p>
                    </div>
                  </div>

                  <div class="px-6 py-4 border-t border-[#E4E4E7] flex items-center justify-between">
                    <span class="text-xs text-[#71717A] font-mono-tag">
                      By <?php the_author(); ?>
                    </span>
                    <a href="<?php the_permalink(); ?>" class="text-xs font-mono-tag font-bold text-[#C4112F] hover:text-[#9E0D25] inline-flex items-center gap-1">
                      Read Details &rarr;
                    </a>
                  </div>
                </article>
                <?php
            endwhile;
            wp_reset_postdata();
            ?>
          </div>
          <?php
      else :
          ?>
          <div class="swiss-grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 rounded-[2px]">
            <article class="cell-liquid bg-white p-7 flex flex-col justify-between">
              <div>
                <span class="text-[11px] font-mono-tag text-[#C4112F] font-bold uppercase block mb-2.5">ERP Architecture</span>
                <h3 class="text-lg font-extrabold text-[#080707] mb-2.5">Architecting Custom ERPs for Bangladeshi Multi-Branch Scale</h3>
                <p class="text-sm text-[#323232] leading-relaxed mb-5">Why off-the-shelf software fails growing retail chains and how atomic row locking solves it.</p>
              </div>
              <a href="<?php echo $blog_url; ?>" class="text-xs font-mono-tag font-bold text-[#C4112F] hover:text-[#9E0D25]">Read Article &rarr;</a>
            </article>
            <article class="cell-liquid bg-white p-7 flex flex-col justify-between">
              <div>
                <span class="text-[11px] font-mono-tag text-[#C4112F] font-bold uppercase block mb-2.5">AI Systems</span>
                <h3 class="text-lg font-extrabold text-[#080707] mb-2.5">Building Production AI Systems in 2026: Beyond the Hype</h3>
                <p class="text-sm text-[#323232] leading-relaxed mb-5">How we architect deterministic multi-agent LLM pipelines for WhatsApp and enterprise CRMs.</p>
              </div>
              <a href="<?php echo $blog_url; ?>" class="text-xs font-mono-tag font-bold text-[#C4112F] hover:text-[#9E0D25]">Read Article &rarr;</a>
            </article>
            <article class="cell-liquid bg-white p-7 flex flex-col justify-between">
              <div>
                <span class="text-[11px] font-mono-tag text-[#C4112F] font-bold uppercase block mb-2.5">Web Speed</span>
                <h3 class="text-lg font-extrabold text-[#080707] mb-2.5">Achieving Sub-200ms TTFB and 98+ PageSpeed on WordPress</h3>
                <p class="text-sm text-[#323232] leading-relaxed mb-5">Eliminating bulky page builder overhead and implementing Redis persistent caching.</p>
              </div>
              <a href="<?php echo $blog_url; ?>" class="text-xs font-mono-tag font-bold text-[#C4112F] hover:text-[#9E0D25]">Read Article &rarr;</a>
            </article>
          </div>
          <?php
      endif;
      ?>

    </div>
  </section>

  <!-- ================= SECTION 8: LIQUID-FILL ENGINEERING & DELIVERY BLUEPRINT ================= -->
  <section id="process" data-liquid-section class="bg-white py-24 border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
        
        <!-- Left Column (Sticky Editorial Anchor) -->
        <div class="lg:col-span-5 lg:sticky lg:top-28 flex flex-col">
          <span class="text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase mb-3">OUR METHODOLOGY</span>
          <h2 class="liquid-text text-3xl sm:text-[40px] font-extrabold tracking-[-0.03em] leading-[1.12] mb-5">
            Our Engineering &amp; <span class="liquid-accent">Delivery Blueprint</span>
          </h2>
          <p class="text-[#323232] text-base leading-relaxed mb-7">
            A transparent, milestone-driven workflow built for mission-critical software. Every sprint is paired with automated CI/CD pipelines, direct Slack channels with principal architects, and rigorous quality assurance.
          </p>
          <figure class="m-0 rounded-[2px] overflow-hidden border border-[#E4E4E7] bg-white">
            <div class="raj-media-frame aspect-[16/10] w-full overflow-hidden bg-[#F4F4F5]">
              <img src="<?php echo esc_url( $theme_uri . '/assets/images/rajtechbd-meeting.png' ); ?>" 
                   alt="RajTech BD Agile Review" 
                   width="800"
                   height="500"
                   loading="lazy"
                   decoding="async"
                   class="w-full h-full object-cover">
            </div>
            <figcaption class="px-4 py-2.5 border-t border-[#E4E4E7] text-[11px] font-mono-tag font-semibold text-[#323232] flex items-center justify-between">
              <span>Live Sprint Architecture Review</span>
              <span class="text-[#C4112F]">SPRINT ZERO &rarr; LAUNCH</span>
            </figcaption>
          </figure>
        </div>

        <!-- Right Column: 4 Numbered Phases with Vertical Liquid-Fill Architecture Rail -->
        <div class="lg:col-span-7 relative pl-8 sm:pl-10">
          <!-- Vertical Liquid-Fill Rail -->
          <div class="liquid-rail absolute left-0 top-2 bottom-2" aria-hidden="true"></div>

          <div class="flex flex-col divide-y divide-[#E4E4E7]">
            <div class="pb-8 pt-1 reveal">
              <div class="text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider mb-1.5">PHASE 01 / AUDIT &amp; ROADMAP</div>
              <h3 class="text-xl sm:text-2xl font-extrabold text-[#080707] mb-2.5 tracking-tight">01 / System Audit &amp; Architecture Blueprint</h3>
              <p class="text-[#323232] text-[15px] leading-relaxed">
                Deep-dive into your existing business workflows, legacy databases, data models, and ERP/commerce integration points to architect an unyielding foundation.
              </p>
            </div>

            <div class="py-8 reveal delay-100">
              <div class="text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider mb-1.5">PHASE 02 / DESIGN &amp; PROTOTYPE</div>
              <h3 class="text-xl sm:text-2xl font-extrabold text-[#080707] mb-2.5 tracking-tight">02 / Minimalist UI/UX &amp; Prototype Design</h3>
              <p class="text-[#323232] text-[15px] leading-relaxed">
                High-clarity dashboards and user interfaces designed for zero cognitive friction, rapid operator data entry, and seamless mobile ergonomics.
              </p>
            </div>

            <div class="py-8 reveal delay-200">
              <div class="text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider mb-1.5">PHASE 03 / SPRINT ENGINEERING</div>
              <h3 class="text-xl sm:text-2xl font-extrabold text-[#080707] mb-2.5 tracking-tight">03 / Agile Sprint Engineering &amp; QA</h3>
              <p class="text-[#323232] text-[15px] leading-relaxed">
                Iterative development of backend modules, APIs, mobile apps, and storefronts with automated unit testing, load testing, and security hardening.
              </p>
            </div>

            <div class="pt-8 reveal delay-300">
              <div class="text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-wider mb-1.5">PHASE 04 / LAUNCH &amp; SLA</div>
              <h3 class="text-xl sm:text-2xl font-extrabold text-[#080707] mb-2.5 tracking-tight">04 / Deployment, Training &amp; Scale</h3>
              <p class="text-[#323232] text-[15px] leading-relaxed">
                Zero-downtime cloud deployment, hands-on staff onboarding for ERP/LMS tools, and ongoing SLA maintenance to ensure smooth business growth.
              </p>
            </div>
          </div>

        </div>

      </div>
    </div>
  </section>

  <!-- ================= SECTION 9: ARCHITECTURAL WHITE-CANVAS CONVERSION CALLOUT ================= -->
  <section class="bg-[#FAFAFA] py-20">
    <div class="max-w-[1280px] mx-auto px-6">
      <div class="bg-white rounded-[2px] border border-[#E4E4E7] border-t-2 border-t-[#C4112F] p-10 sm:p-14 reveal">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
          <div class="lg:col-span-8">
            <span class="text-xs font-mono-tag font-bold text-[#C4112F] tracking-[0.14em] uppercase block mb-3">SCHEDULE TECHNICAL DISCOVERY</span>
            <h2 class="liquid-text text-3xl sm:text-4xl font-extrabold tracking-tight mb-4">
              Ready to Architect an <span class="liquid-accent">Unyielding System?</span>
            </h2>
            <p class="text-[#323232] text-base sm:text-lg leading-relaxed max-w-2xl m-0">
              Consult with our systems architects in Dhaka. We'll examine your data workflows, speed bottlenecks, and outline a tailored roadmap.
            </p>
          </div>
          <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3">
            <a href="<?php echo $contact_url; ?>" data-open-meeting-modal class="btn-liquid inline-flex items-center justify-center px-7 py-4 rounded-[2px] font-bold text-sm tracking-wide text-center">
              <span>Book Technical Consultation</span>
            </a>
            <a href="https://wa.me/8801758522846" target="_blank" rel="noopener" class="btn-liquid-outline inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-[2px] font-bold text-xs font-mono-tag uppercase tracking-wider text-center">
              <span>Direct WhatsApp: +8801758522846</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>

<?php
endif;
get_footer();
