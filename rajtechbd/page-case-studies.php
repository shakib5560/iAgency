<?php
/**
 * Template Name: Case Studies - RajTech BD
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
          if ( ! empty( trim( $content ) ) && '<!-- Handled by page-case-studies.php -->' !== trim( $content ) && '<!-- Case Studies Page with Elementor support -->' !== trim( $content ) ) {
              echo '<div class="max-w-[1280px] mx-auto px-6 py-8 entry-content">';
              the_content();
              echo '</div>';
          }
      }
  }
  ?>

  <!-- ================= PURE WHITE EDITORIAL CASE STUDIES HERO ================= -->
  <section class="bg-white py-16 lg:py-24 border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      <nav class="flex items-center gap-2 text-xs font-mono-tag text-[#71717A] mb-6" aria-label="Breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#080707] transition-colors">Home</a>
        <span>/</span>
        <span class="text-[#C4112F] font-semibold">Case Studies</span>
      </nav>

      <div class="max-w-3xl">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] text-[11px] font-mono-tag font-bold tracking-[0.12em] uppercase mb-6">
          <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
          <span>PROVEN ENTERPRISE DELIVERIES</span>
        </div>
        <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-extrabold tracking-[-0.035em] leading-[1.08] mb-5 text-[#080707]">
          Engineered for Real-World Impact
        </h1>
        <p class="text-base sm:text-lg text-[#323232] leading-relaxed">
          Explore how our custom ERP systems, headless commerce architectures, and performance engineering create measurable business results.
        </p>
      </div>
    </div>
  </section>

  <!-- ================= CASE STUDIES EDITORIAL LEDGER ================= -->
  <section class="py-20 lg:py-24 bg-white border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6 space-y-10">

      <!-- Case 1: Multi-Warehouse ERP -->
      <article class="cell-liquid border border-[#E4E4E7] rounded-[2px] bg-white p-7 sm:p-10 lg:p-12 reveal">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          <div class="lg:col-span-6">
            <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.12em] block mb-2.5">
              01 / LOGISTICS &amp; SUPPLY CHAIN
            </span>
            <h2 class="liquid-text text-2xl sm:text-3xl font-extrabold tracking-tight mb-4">
              Multi-Warehouse ERP &amp; <span class="liquid-accent">Automated Inventory Engine</span>
            </h2>
            <p class="text-[#323232] text-base leading-relaxed mb-6">
              A major retail conglomerate with 15+ branches was struggling with stock discrepancies, manual phone-based order coordination, and frequent overselling. RajTech BD architected a centralized ERP with real-time barcode inventory syncing.
            </p>
            <div class="swiss-grid grid-cols-3 rounded-[2px] mb-6">
              <div class="p-4 bg-[#FAFAFA]">
                <div class="text-2xl font-extrabold text-[#C4112F] font-mono-tag count-up" data-target="99.9" data-suffix="%">99.9%</div>
                <div class="text-[11px] text-[#71717A] font-mono-tag mt-0.5">Inventory Accuracy</div>
              </div>
              <div class="p-4 bg-white">
                <div class="text-2xl font-extrabold text-[#080707] font-mono-tag count-up" data-target="15" data-suffix="+">15+</div>
                <div class="text-[11px] text-[#71717A] font-mono-tag mt-0.5">Synced Branches</div>
              </div>
              <div class="p-4 bg-white">
                <div class="text-2xl font-extrabold text-[#080707] font-mono-tag count-up" data-target="0" data-suffix=" Duplicate">0</div>
                <div class="text-[11px] text-[#71717A] font-mono-tag mt-0.5">Stockout Oversells</div>
              </div>
            </div>
            <div class="text-xs font-mono-tag font-semibold text-[#71717A]">
              PostgreSQL &bull; Node.js &bull; Redis Streams &bull; Docker
            </div>
          </div>
          <div class="lg:col-span-6">
            <div class="raj-media-frame rounded-[2px] overflow-hidden border border-[#E4E4E7] aspect-[16/10] bg-[#F4F4F5]">
              <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80" 
                   alt="Multi-Warehouse ERP Deployment" 
                   width="1200"
                   height="750"
                   loading="lazy"
                   decoding="async"
                   class="w-full h-full object-cover">
            </div>
          </div>
        </div>
      </article>

      <!-- Case 2: Corporate Finance -->
      <article class="cell-liquid border border-[#E4E4E7] rounded-[2px] bg-[#FAFAFA] p-7 sm:p-10 lg:p-12 reveal delay-100">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          <div class="lg:col-span-6 order-2 lg:order-1">
            <div class="raj-media-frame rounded-[2px] overflow-hidden border border-[#E4E4E7] aspect-[16/10] bg-[#F4F4F5]">
              <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1200&q=80" 
                   alt="FinTech &amp; Corporate Finance Automation" 
                   width="1200"
                   height="750"
                   loading="lazy"
                   decoding="async"
                   class="w-full h-full object-cover">
            </div>
          </div>
          <div class="lg:col-span-6 order-1 lg:order-2">
            <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.12em] block mb-2.5">
              02 / FINTECH &amp; AUDIT AUTOMATION
            </span>
            <h2 class="liquid-text text-2xl sm:text-3xl font-extrabold tracking-tight mb-4">
              Automated Corporate Finance &amp; <span class="liquid-accent">Multi-Currency Billing Suite</span>
            </h2>
            <p class="text-[#323232] text-base leading-relaxed mb-6">
              Replaced cumbersome multi-step spreadsheet reconciliation with automated voucher generation, bank feed reconciliations, VAT calculations, and instant monthly balance sheets.
            </p>
            <div class="swiss-grid grid-cols-3 rounded-[2px] mb-6">
              <div class="p-4 bg-white">
                <div class="text-2xl font-extrabold text-[#C4112F] font-mono-tag count-up" data-target="80" data-suffix="%">80%</div>
                <div class="text-[11px] text-[#71717A] font-mono-tag mt-0.5">Audit Time Reduced</div>
              </div>
              <div class="p-4 bg-white">
                <div class="text-2xl font-extrabold text-[#080707] font-mono-tag count-up" data-target="100" data-suffix="%">100%</div>
                <div class="text-[11px] text-[#71717A] font-mono-tag mt-0.5">VAT Compliance</div>
              </div>
              <div class="p-4 bg-white">
                <div class="text-2xl font-extrabold text-[#080707] font-mono-tag">Sub-Sec</div>
                <div class="text-[11px] text-[#71717A] font-mono-tag mt-0.5">Reporting Speed</div>
              </div>
            </div>
            <div class="text-xs font-mono-tag font-semibold text-[#71717A]">
              Python FastAPI &bull; PostgreSQL &bull; Automated Ledger &bull; SSLCommerz
            </div>
          </div>
        </div>
      </article>

      <!-- Case 3: LMS Platform -->
      <article class="cell-liquid border border-[#E4E4E7] rounded-[2px] bg-white p-7 sm:p-10 lg:p-12 reveal">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          <div class="lg:col-span-6">
            <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.12em] block mb-2.5">
              03 / EDTECH &amp; HIGH CONCURRENCY
            </span>
            <h2 class="liquid-text text-2xl sm:text-3xl font-extrabold tracking-tight mb-4">
              High-Scale Academy LMS &amp; <span class="liquid-accent">Interactive Certification Portal</span>
            </h2>
            <p class="text-[#323232] text-base leading-relaxed mb-6">
              Architected a high-concurrency learning management system capable of handling 50,000+ active students with DRM video streaming, timed quiz evaluations, and cryptographically verified PDF certificates.
            </p>
            <div class="swiss-grid grid-cols-3 rounded-[2px] mb-6">
              <div class="p-4 bg-[#FAFAFA]">
                <div class="text-2xl font-extrabold text-[#C4112F] font-mono-tag count-up" data-target="50000" data-suffix="+">50k+</div>
                <div class="text-[11px] text-[#71717A] font-mono-tag mt-0.5">Active Learners</div>
              </div>
              <div class="p-4 bg-white">
                <div class="text-2xl font-extrabold text-[#080707] font-mono-tag">99.98%</div>
                <div class="text-[11px] text-[#71717A] font-mono-tag mt-0.5">Exam Uptime</div>
              </div>
              <div class="p-4 bg-white">
                <div class="text-2xl font-extrabold text-[#080707] font-mono-tag">Instant</div>
                <div class="text-[11px] text-[#71717A] font-mono-tag mt-0.5">Certificate Issuance</div>
              </div>
            </div>
            <div class="text-xs font-mono-tag font-semibold text-[#71717A]">
              Next.js &bull; Node.js &bull; Cloudflare Stream &bull; Redis Cluster
            </div>
          </div>
          <div class="lg:col-span-6">
            <div class="raj-media-frame rounded-[2px] overflow-hidden border border-[#E4E4E7] aspect-[16/10] bg-[#F4F4F5]">
              <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1200&q=80" 
                   alt="EdTech Academy Platform" 
                   width="1200"
                   height="750"
                   loading="lazy"
                   decoding="async"
                   class="w-full h-full object-cover">
            </div>
          </div>
        </div>
      </article>

      <!-- Case 4: Headless Shopify & Mobile App -->
      <article class="cell-liquid border border-[#E4E4E7] rounded-[2px] bg-[#FAFAFA] p-7 sm:p-10 lg:p-12 reveal delay-100">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
          <div class="lg:col-span-6 order-2 lg:order-1">
            <div class="raj-media-frame rounded-[2px] overflow-hidden border border-[#E4E4E7] aspect-[16/10] bg-[#F4F4F5]">
              <img src="https://images.unsplash.com/photo-1556742049-0a67c5574f73?auto=format&fit=crop&w=1200&q=80" 
                   alt="Headless Store and Mobile App" 
                   width="1200"
                   height="750"
                   loading="lazy"
                   decoding="async"
                   class="w-full h-full object-cover">
            </div>
          </div>
          <div class="lg:col-span-6 order-1 lg:order-2">
            <span class="text-xs font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.12em] block mb-2.5">
              04 / OMNICHANNEL COMMERCE
            </span>
            <h2 class="liquid-text text-2xl sm:text-3xl font-extrabold tracking-tight mb-4">
              Headless Storefront &amp; <span class="liquid-accent">Cross-Platform Mobile Shopping App</span>
            </h2>
            <p class="text-[#323232] text-base leading-relaxed mb-6">
              Migrated a sluggish eCommerce store to a decoupled Hydrogen/Shopify architecture paired with a native Flutter mobile app, resulting in lightning-fast checkout velocity.
            </p>
            <div class="swiss-grid grid-cols-3 rounded-[2px] mb-6">
              <div class="p-4 bg-white">
                <div class="text-2xl font-extrabold text-[#C4112F] font-mono-tag count-up" data-prefix="+" data-target="34" data-suffix="%">+34%</div>
                <div class="text-[11px] text-[#71717A] font-mono-tag mt-0.5">Conversion Surge</div>
              </div>
              <div class="p-4 bg-white">
                <div class="text-2xl font-extrabold text-[#080707] font-mono-tag">0.8s</div>
                <div class="text-[11px] text-[#71717A] font-mono-tag mt-0.5">Avg Page Load</div>
              </div>
              <div class="p-4 bg-white">
                <div class="text-2xl font-extrabold text-[#080707] font-mono-tag">60 FPS</div>
                <div class="text-[11px] text-[#71717A] font-mono-tag mt-0.5">Fluid Mobile UI</div>
              </div>
            </div>
            <div class="text-xs font-mono-tag font-semibold text-[#71717A]">
              Shopify Plus &bull; Hydrogen &bull; Flutter &bull; SQLite Offline Sync
            </div>
          </div>
        </div>
      </article>

    </div>
  </section>

  <!-- ================= CASE STUDIES CTA ================= -->
  <section class="py-20 bg-[#FAFAFA]">
    <div class="max-w-[1280px] mx-auto px-6">
      <div class="bg-white border border-[#E4E4E7] border-t-2 border-t-[#C4112F] rounded-[2px] p-10 sm:p-14 text-center">
        <h2 class="text-3xl font-extrabold text-[#080707] mb-4">Ready to Achieve Similar Results?</h2>
        <p class="text-[#323232] text-base max-w-xl mx-auto mb-8">Discuss your technical targets and architectural challenges directly with our team.</p>
        <a href="<?php echo $contact_url; ?>" data-open-meeting-modal class="btn-liquid px-8 py-4 rounded-[2px] font-bold text-sm inline-block">
          <span>Request Consultation</span>
        </a>
      </div>
    </div>
  </section>

</main>

<?php
endif;
get_footer();
