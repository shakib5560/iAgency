<?php
/**
 * The template for displaying all single portfolio case studies (Portfolio Details)
 *
 * @package RajTech_BD
 */

get_header();

$theme_uri     = get_template_directory_uri();
$contact_url   = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'contact' ) : esc_url( home_url( '/contact/' ) );
$portfolio_url = get_post_type_archive_link( 'portfolio' );
if ( ! $portfolio_url ) {
    $portfolio_url = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'portfolio' ) : esc_url( home_url( '/portfolio/' ) );
}
?>

<main id="primary" class="site-main">

  <?php while ( have_posts() ) : the_post();
      $client     = get_post_meta( get_the_ID(), '_portfolio_client', true );
      $year       = get_post_meta( get_the_ID(), '_portfolio_year', true );
      $metric_val = get_post_meta( get_the_ID(), '_portfolio_metric_val', true );
      $metric_lbl = get_post_meta( get_the_ID(), '_portfolio_metric_lbl', true );
      $tech_stack = get_post_meta( get_the_ID(), '_portfolio_stack', true );
  ?>

    <!-- Pure White Editorial Portfolio Details Header -->
    <section class="bg-white py-14 lg:py-20 border-b border-[#E4E4E7]">
      <div class="max-w-[1280px] mx-auto px-6">
        
        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 text-xs font-mono-tag text-[#71717A] mb-6" aria-label="Breadcrumb">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#080707] transition-colors">Home</a>
          <span>/</span>
          <a href="<?php echo esc_url( $portfolio_url ); ?>" class="hover:text-[#080707] transition-colors">Portfolio &amp; Case Studies</a>
          <span>/</span>
          <span class="text-[#C4112F] font-semibold truncate max-w-[280px]"><?php the_title(); ?></span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-end">
          <div class="lg:col-span-8">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] text-[11px] font-mono-tag font-bold uppercase tracking-wider mb-5">
              <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
              <?php
              $terms = get_the_terms( get_the_ID(), 'portfolio_category' );
              if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                  echo esc_html( $terms[0]->name );
              } else {
                  echo 'Enterprise Software &amp; AI Architecture';
              }
              ?>
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#080707] tracking-[-0.03em] leading-[1.1] mb-4">
              <?php the_title(); ?>
            </h1>
            <?php if ( has_excerpt() ) : ?>
              <p class="text-base sm:text-lg text-[#323232] leading-relaxed max-w-2xl mb-0">
                <?php echo get_the_excerpt(); ?>
              </p>
            <?php endif; ?>
          </div>

          <!-- Key Project Facts / Architectural Meta Ledger -->
          <div class="lg:col-span-4 bg-[#FAFAFA] border border-[#E4E4E7] border-t-2 border-t-[#C4112F] rounded-[2px] p-6">
            <div class="grid grid-cols-2 gap-4 text-xs font-mono-tag">
              <div>
                <span class="text-[#71717A] uppercase block mb-0.5">Client Entity</span>
                <span class="text-[#080707] font-bold text-sm"><?php echo esc_html( $client ? $client : 'Enterprise Client' ); ?></span>
              </div>
              <div>
                <span class="text-[#71717A] uppercase block mb-0.5">Delivery Year</span>
                <span class="text-[#080707] font-bold text-sm"><?php echo esc_html( $year ? $year : '2025 - 2026' ); ?></span>
              </div>
              <div class="col-span-2 pt-3 border-t border-[#E4E4E7]">
                <span class="text-[#71717A] uppercase block mb-1">Architecture Impact</span>
                <span class="text-3xl font-extrabold text-[#C4112F] block leading-none mb-1"><?php echo esc_html( $metric_val ? $metric_val : '99.9%' ); ?></span>
                <span class="text-[11px] text-[#323232]"><?php echo esc_html( $metric_lbl ? $metric_lbl : 'System Accuracy & Performance Benchmark' ); ?></span>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- Project Body & Architecture Showcase -->
    <article id="portfolio-<?php the_ID(); ?>" class="py-16 lg:py-20 bg-white">
      <div class="max-w-[1280px] mx-auto px-6">
        
        <!-- Large Sharp-Bordered Showcase Visual -->
        <?php if ( has_post_thumbnail() ) : ?>
          <div class="mb-14 rounded-[2px] overflow-hidden border border-[#E4E4E7] max-h-[600px] bg-[#F4F4F5]">
            <?php the_post_thumbnail( 'full', array( 'class' => 'w-full h-full object-cover', 'decoding' => 'async', 'fetchpriority' => 'high' ) ); ?>
          </div>
        <?php else : ?>
          <div class="mb-14 rounded-[2px] overflow-hidden border border-[#E4E4E7] h-72 bg-[#FAFAFA] flex items-center justify-center text-[#71717A] font-mono-tag text-sm">
            RajTech BD Ltd. Enterprise Architecture
          </div>
        <?php endif; ?>

        <!-- Two Column Architecture Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
          
          <!-- Main Narrative (8 cols) -->
          <div class="lg:col-span-8 entry-content text-[17px] leading-[1.8] text-[#323232]">
            <?php the_content(); ?>
          </div>

          <!-- Sticky Technical Specs Sidebar (4 cols) -->
          <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-6" aria-label="Technical Specifications">
            
            <!-- Tech Stack Ledger -->
            <div class="bg-[#FAFAFA] border border-[#E4E4E7] rounded-[2px] p-6">
              <h3 class="text-xs font-bold text-[#080707] uppercase font-mono-tag tracking-wider mb-3">
                Production Technology Stack
              </h3>
              <p class="text-xs text-[#71717A] mb-4">
                Native technologies, frameworks, and database engines implemented in this deployment:
              </p>
              <div class="flex flex-wrap gap-1.5">
                <?php
                $stack_items = $tech_stack ? explode( ',', $tech_stack ) : array( 'PostgreSQL', 'Node.js', 'Python', 'Redis', 'Docker', 'AI Pipelines' );
                foreach ( $stack_items as $item ) :
                ?>
                  <span class="px-2.5 py-1 rounded-[2px] bg-white border border-[#D4D4D8] text-[#080707] font-mono-tag text-xs font-semibold">
                    <?php echo esc_html( trim( $item ) ); ?>
                  </span>
                <?php endforeach; ?>
              </div>
            </div>

            <!-- Engineering Compliance & SLA Ledger -->
            <div class="bg-white border border-[#E4E4E7] border-l-2 border-l-[#080707] rounded-[2px] p-6">
              <span class="text-[11px] font-mono-tag text-[#C4112F] uppercase font-bold tracking-wider block mb-2">
                ENGINEERING STANDARDS
              </span>
              <h4 class="text-lg font-extrabold text-[#080707] mb-3">SLA &amp; Code Quality Guarantee</h4>
              <ul class="space-y-2.5 text-xs text-[#323232] font-mono-tag list-none p-0 m-0">
                <li class="flex items-center gap-2"><span class="text-[#C4112F] font-bold">&#10003;</span> 100% Client Source Code Ownership</li>
                <li class="flex items-center gap-2"><span class="text-[#C4112F] font-bold">&#10003;</span> Zero Vendor Lock-in or Seat Fees</li>
                <li class="flex items-center gap-2"><span class="text-[#C4112F] font-bold">&#10003;</span> Automated Unit &amp; Concurrency Tests</li>
                <li class="flex items-center gap-2"><span class="text-[#C4112F] font-bold">&#10003;</span> Contractual 24/7 SLA Coverage</li>
              </ul>
            </div>

            <!-- Request Similar Scope Callout -->
            <div class="bg-[#C4112F]/[0.05] border border-[#C4112F]/25 rounded-[2px] p-6">
              <h4 class="text-base font-extrabold text-[#080707] mb-2">Need a Similar Architecture?</h4>
              <p class="text-xs text-[#323232] leading-relaxed mb-4">
                Our principal software architects in Kuril, Vatara, Dhaka will analyze your workflow and propose a tailored engineering scope.
              </p>
              <a href="<?php echo $contact_url; ?>" data-open-meeting-modal class="btn-liquid w-full inline-flex items-center justify-center py-3 px-4 rounded-[2px] font-bold text-xs font-mono-tag uppercase tracking-wider">
                <span>Book Technical Scoping Call</span>
              </a>
            </div>

          </aside>

        </div>

        <!-- Project Pagination -->
        <div class="mt-16 pt-8 border-t border-[#E4E4E7] flex flex-wrap justify-between items-center gap-4">
          <div class="text-sm font-bold text-[#080707] hover:text-[#C4112F] transition-colors">
            <?php previous_post_link( '%link', '← %title' ); ?>
          </div>
          <div>
            <a href="<?php echo esc_url( $portfolio_url ); ?>" class="btn-liquid-outline px-5 py-2.5 rounded-[2px] text-xs font-mono-tag font-bold inline-block">
              <span>View All Portfolio Case Studies</span>
            </a>
          </div>
          <div class="text-sm font-bold text-[#080707] hover:text-[#C4112F] transition-colors">
            <?php next_post_link( '%link', '%title →' ); ?>
          </div>
        </div>

      </div>
    </article>

  <?php endwhile; ?>

</main>

<?php
get_footer();
