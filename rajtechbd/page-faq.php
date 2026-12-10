<?php
/**
 * Template Name: FAQ - RajTech BD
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
          if ( ! empty( trim( $content ) ) && '<!-- Handled by page-faq.php -->' !== trim( $content ) && '<!-- FAQ Page with Elementor support -->' !== trim( $content ) ) {
              echo '<div class="max-w-[1280px] mx-auto px-6 py-8 entry-content">';
              the_content();
              echo '</div>';
          }
      }
  }
  ?>

  <!-- ================= PURE WHITE FAQ HERO ================= -->
  <section class="bg-white py-16 lg:py-24 border-b border-[#E4E4E7]">
    <div class="max-w-[960px] mx-auto px-6">
      <nav class="flex items-center gap-2 text-xs font-mono-tag text-[#71717A] mb-6" aria-label="Breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#080707] transition-colors">Home</a>
        <span>/</span>
        <span class="text-[#C4112F] font-semibold">FAQ</span>
      </nav>

      <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] text-[11px] font-mono-tag font-bold tracking-[0.12em] uppercase mb-5">
        <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
        <span>TRANSPARENCY &amp; KNOWLEDGE BASE</span>
      </div>
      <h1 class="text-4xl sm:text-5xl font-extrabold text-[#080707] tracking-[-0.035em] leading-[1.08] mb-5">
        Frequently Asked Questions
      </h1>
      <p class="text-base sm:text-lg text-[#323232] max-w-2xl leading-relaxed">
        Detailed answers regarding our software engineering practices, WordPress performance optimization, CRM development, and ongoing SLA maintenance.
      </p>
    </div>
  </section>

  <!-- ================= PRECISION SVG +/- ACCORDION SECTIONS ================= -->
  <section class="py-20 bg-white">
    <div class="max-w-[960px] mx-auto px-6">
      
      <!-- Category 1: Enterprise ERP & Software -->
      <div class="mb-14">
        <div class="flex items-center gap-3 pb-4 mb-6 border-b border-[#E4E4E7]">
          <span class="w-8 h-8 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] flex items-center justify-center font-mono-tag font-bold text-xs">01</span>
          <h2 class="text-2xl font-extrabold text-[#080707] tracking-tight m-0">Enterprise ERP &amp; Software Engineering</h2>
        </div>

        <div class="faq-container space-y-3">
          
          <div class="faq-item active">
            <button type="button" class="faq-header" aria-expanded="true">
              <span>How does RajTech BD architect custom ERP systems compared to off-the-shelf tools?</span>
              <span class="faq-icon" aria-hidden="true">
                <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="3" y1="8" x2="13" y2="8"></line>
                  <line class="faq-plus-v" x1="8" y1="3" x2="8" y2="13"></line>
                </svg>
              </span>
            </button>
            <div class="faq-body">
              <div class="faq-body-inner">
                <p class="m-0">Unlike rigid off-the-shelf ERP systems (like SAP or standard Odoo) that charge exorbitant per-user recurring licenses and force your business to conform to rigid generic workflows, RajTech BD engineers 100% bespoke modular ERP architectures. You own the code completely, operate with unlimited team seats, and gain high-throughput database synchronization tailored precisely to your supply chain, procurement, and warehouse rules.</p>
              </div>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-header" aria-expanded="false">
              <span>How do you handle database concurrency and multi-warehouse inventory syncing?</span>
              <span class="faq-icon" aria-hidden="true">
                <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="3" y1="8" x2="13" y2="8"></line>
                  <line class="faq-plus-v" x1="8" y1="3" x2="8" y2="13"></line>
                </svg>
              </span>
            </button>
            <div class="faq-body">
              <div class="faq-body-inner">
                <p class="m-0">We implement atomic database transactions with row-level locking (PostgreSQL/Redis), preventing race conditions where two simultaneous orders deplete the same physical stock. Stock levels across 15+ physical outlets and digital web portals synchronize in milliseconds via distributed message queues (Kafka or RabbitMQ).</p>
              </div>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-header" aria-expanded="false">
              <span>Can RajTech BD integrate with our existing accounting/POS or legacy databases?</span>
              <span class="faq-icon" aria-hidden="true">
                <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="3" y1="8" x2="13" y2="8"></line>
                  <line class="faq-plus-v" x1="8" y1="3" x2="8" y2="13"></line>
                </svg>
              </span>
            </button>
            <div class="faq-body">
              <div class="faq-body-inner">
                <p class="m-0">Yes. Our senior architects specialize in data migration blueprints and building secure REST or GraphQL middleware adapters to bridge legacy SQL databases, third-party payment gateways (bKash, Nagad, Stripe, SSLCommerz), and existing POS barcode hardware seamlessly.</p>
              </div>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-header" aria-expanded="false">
              <span>What is the typical development timeline for a custom software project?</span>
              <span class="faq-icon" aria-hidden="true">
                <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="3" y1="8" x2="13" y2="8"></line>
                  <line class="faq-plus-v" x1="8" y1="3" x2="8" y2="13"></line>
                </svg>
              </span>
            </button>
            <div class="faq-body">
              <div class="faq-body-inner">
                <p class="m-0">Focused MVPs and single-purpose management modules typically launch within 4 to 8 weeks. Comprehensive enterprise ERP suites with multi-warehouse logistics, role-based permissions, and financial engines are delivered iteratively in 2-week agile sprints over 3 to 6 months.</p>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- Category 2: WordPress, Shopify & Performance -->
      <div class="mb-14">
        <div class="flex items-center gap-3 pb-4 mb-6 border-b border-[#E4E4E7]">
          <span class="w-8 h-8 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] flex items-center justify-center font-mono-tag font-bold text-xs">02</span>
          <h2 class="text-2xl font-extrabold text-[#080707] tracking-tight m-0">WordPress &amp; Shopify Performance Optimization</h2>
        </div>

        <div class="faq-container space-y-3">
          
          <div class="faq-item">
            <button type="button" class="faq-header" aria-expanded="false">
              <span>Why build a native WordPress theme rather than using heavy visual builders?</span>
              <span class="faq-icon" aria-hidden="true">
                <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="3" y1="8" x2="13" y2="8"></line>
                  <line class="faq-plus-v" x1="8" y1="3" x2="8" y2="13"></line>
                </svg>
              </span>
            </button>
            <div class="faq-body">
              <div class="faq-body-inner">
                <p class="m-0">Visual builders often inject dozens of nested div wrappers, redundant JavaScript frameworks, and massive CSS bundles that drag down mobile PageSpeed scores and crash during high-traffic sales events. Our custom native themes use clean PHP and native Gutenberg block support, giving your non-technical editors full visual block control while keeping the underlying HTML featherweight and blisteringly fast.</p>
              </div>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-header" aria-expanded="false">
              <span>How do you achieve 95+ Google PageSpeed and sub-200ms TTFB?</span>
              <span class="faq-icon" aria-hidden="true">
                <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="3" y1="8" x2="13" y2="8"></line>
                  <line class="faq-plus-v" x1="8" y1="3" x2="8" y2="13"></line>
                </svg>
              </span>
            </button>
            <div class="faq-body">
              <div class="faq-body-inner">
                <p class="m-0">We eliminate unnecessary database queries, configure Redis persistent object caching, optimize webfonts and AVIF/WebP responsive imagery, minify CSS, and leverage edge CDN caching (Cloudflare Enterprise). The result is instant page rendering and flawless Core Web Vitals scores that rank highly on Google.</p>
              </div>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-header" aria-expanded="false">
              <span>Can we still edit text, images, and add new pages easily with Elementor or Gutenberg?</span>
              <span class="faq-icon" aria-hidden="true">
                <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="3" y1="8" x2="13" y2="8"></line>
                  <line class="faq-plus-v" x1="8" y1="3" x2="8" y2="13"></line>
                </svg>
              </span>
            </button>
            <div class="faq-body">
              <div class="faq-body-inner">
                <p class="m-0">Absolutely. Every page is built with full Elementor visual drag-and-drop compatibility and native WordPress Gutenberg block patterns. You can open any page in Elementor to customize layout, typography, and styling visually without touching any code.</p>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- Category 3: Sales Development & SLA -->
      <div class="mb-14">
        <div class="flex items-center gap-3 pb-4 mb-6 border-b border-[#E4E4E7]">
          <span class="w-8 h-8 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] flex items-center justify-center font-mono-tag font-bold text-xs">03</span>
          <h2 class="text-2xl font-extrabold text-[#080707] tracking-tight m-0">Sales Funnels, SLAs &amp; Support Guarantees</h2>
        </div>

        <div class="faq-container space-y-3">
          
          <div class="faq-item">
            <button type="button" class="faq-header" aria-expanded="false">
              <span>What is included in your sales development and CRM automation services?</span>
              <span class="faq-icon" aria-hidden="true">
                <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="3" y1="8" x2="13" y2="8"></line>
                  <line class="faq-plus-v" x1="8" y1="3" x2="8" y2="13"></line>
                </svg>
              </span>
            </button>
            <div class="faq-body">
              <div class="faq-body-inner">
                <p class="m-0">We engineer end-to-end inbound customer acquisition pipelines: high-converting landing pages, lead qualification scoring, instant WhatsApp/SMS notification triggers for sales reps, automated email drip sequences, and multi-channel attribution reporting connected into HubSpot or your custom CRM.</p>
              </div>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-header" aria-expanded="false">
              <span>What 24/7 SLA maintenance coverage do you provide after deployment?</span>
              <span class="faq-icon" aria-hidden="true">
                <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="3" y1="8" x2="13" y2="8"></line>
                  <line class="faq-plus-v" x1="8" y1="3" x2="8" y2="13"></line>
                </svg>
              </span>
            </button>
            <div class="faq-body">
              <div class="faq-body-inner">
                <p class="m-0">We provide contractual Service Level Agreements (SLAs) with 24/7 server uptime monitoring, sub-15 minute response times for high-priority incidents, automated nightly off-site backups, and ongoing security vulnerability patching.</p>
              </div>
            </div>
          </div>

          <div class="faq-item">
            <button type="button" class="faq-header" aria-expanded="false">
              <span>Where are your offices located, and can we meet your engineering team in Dhaka?</span>
              <span class="faq-icon" aria-hidden="true">
                <svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
                  <line x1="3" y1="8" x2="13" y2="8"></line>
                  <line class="faq-plus-v" x1="8" y1="3" x2="8" y2="13"></line>
                </svg>
              </span>
            </button>
            <div class="faq-body">
              <div class="faq-body-inner">
                <p class="m-0">Our main engineering headquarters and laboratory is located at House Kha-92/1, Kuril, Vatara, Dhaka-1229, Bangladesh. We warmly welcome clients to visit our office for in-person sprint reviews, technical architecture whiteboard sessions, or to meet our principal software engineers.</p>
              </div>
            </div>
          </div>

        </div>
      </div>

      <!-- Still have questions callout -->
      <div class="bg-[#FAFAFA] border border-[#E4E4E7] border-t-2 border-t-[#C4112F] rounded-[2px] p-8 sm:p-10 text-center mt-12">
        <h3 class="text-xl font-extrabold text-[#080707] mb-2">Have a question not listed here?</h3>
        <p class="text-[#323232] text-sm mb-6 max-w-md mx-auto">
          Our senior software architects are available to discuss your technical scope, system requirements, or custom integrations.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3.5">
          <a href="<?php echo $contact_url; ?>" class="btn-liquid px-6 py-3 rounded-[2px] font-bold text-sm">
            <span>Contact Engineering Team</span>
          </a>
          <a href="https://wa.me/8801758522846" target="_blank" rel="noopener" class="btn-liquid-outline px-6 py-3 rounded-[2px] font-bold text-sm">
            <span>WhatsApp: +8801758522846</span>
          </a>
        </div>
      </div>

    </div>
  </section>

</main>

<?php
endif;
get_footer();
