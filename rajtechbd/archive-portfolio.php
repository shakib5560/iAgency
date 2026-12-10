<?php
/**
 * The template for displaying the Portfolio Archive
 *
 * @package RajTech_BD
 */

get_header();

$theme_uri   = get_template_directory_uri();
$contact_url = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'contact' ) : esc_url( home_url( '/contact/' ) );
?>

<main id="primary" class="site-main">

  <!-- Pure White Editorial Portfolio Archive Header -->
  <section class="bg-white py-16 lg:py-24 border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      <nav class="flex items-center gap-2 text-xs font-mono-tag text-[#71717A] mb-6" aria-label="Breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#080707] transition-colors">Home</a>
        <span>/</span>
        <span class="text-[#C4112F] font-semibold">Portfolio &amp; Case Studies</span>
      </nav>

      <div class="max-w-3xl">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] text-[11px] font-mono-tag font-bold tracking-[0.12em] uppercase mb-6">
          <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
          <span>PRODUCTION CASE STUDIES &bull; REAL-WORLD RESULTS</span>
        </div>
        <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-extrabold tracking-[-0.035em] leading-[1.08] mb-5 text-[#080707]">
          Enterprise Portfolio &amp; Engineering Case Studies
        </h1>
        <p class="text-base sm:text-lg text-[#323232] leading-relaxed">
          Explore enterprise platforms, custom ERP architectures, AI systems, and high-concurrency web ecosystems engineered by RajTech BD Ltd.
        </p>
      </div>
    </div>
  </section>

  <!-- Portfolio Grid -->
  <section id="portfolio-grid" class="py-20 bg-white min-h-[60vh] scroll-mt-24">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <?php if ( have_posts() ) : ?>
        <div class="swiss-grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 rounded-[2px]">
          <?php
          while ( have_posts() ) : the_post();
              $client     = get_post_meta( get_the_ID(), '_portfolio_client', true );
              $metric_val = get_post_meta( get_the_ID(), '_portfolio_metric_val', true );
              $metric_lbl = get_post_meta( get_the_ID(), '_portfolio_metric_lbl', true );
              $tech_stack = get_post_meta( get_the_ID(), '_portfolio_stack', true );
              ?>
              <article class="cell-liquid bg-white flex flex-col justify-between">
                <div>
                  <div class="px-6 py-3 border-b border-[#E4E4E7] bg-[#FAFAFA] flex items-center justify-between text-[11px] font-mono-tag">
                    <span class="font-bold text-[#080707] truncate max-w-[180px]"><?php echo esc_html( $client ? $client : 'Enterprise Deployment' ); ?></span>
                    <?php if ( $metric_val ) : ?>
                      <span class="text-[#C4112F] font-bold"><?php echo esc_html( $metric_val ); ?></span>
                    <?php endif; ?>
                  </div>

                  <?php if ( has_post_thumbnail() ) : ?>
                    <a href="<?php the_permalink(); ?>" class="raj-media-frame block aspect-[16/10] overflow-hidden bg-[#F4F4F5] border-b border-[#E4E4E7] group">
                      <?php the_post_thumbnail( 'medium_large', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500', 'loading' => 'lazy', 'decoding' => 'async' ) ); ?>
                    </a>
                  <?php else : ?>
                    <div class="aspect-[16/10] bg-[#FAFAFA] border-b border-[#E4E4E7] flex items-center justify-center text-[#71717A] font-mono-tag text-xs p-6 text-center">
                      RajTech BD Ltd. Enterprise Systems
                    </div>
                  <?php endif; ?>

                  <div class="p-6">
                    <?php if ( $metric_lbl ) : ?>
                      <div class="text-[11px] font-mono-tag text-[#71717A] uppercase mb-2"><?php echo esc_html( $metric_lbl ); ?></div>
                    <?php endif; ?>
                    <h2 class="text-xl font-extrabold text-[#080707] mb-3 leading-snug hover:text-[#C4112F] transition-colors">
                      <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <p class="text-sm text-[#323232] leading-relaxed mb-4">
                      <?php echo wp_trim_words( get_the_excerpt(), 22 ); ?>
                    </p>
                  </div>
                </div>

                <div class="px-6 py-4 border-t border-[#E4E4E7] flex items-center justify-between gap-3">
                  <span class="text-[11px] font-mono-tag text-[#71717A] truncate max-w-[180px]">
                    <?php echo esc_html( $tech_stack ? $tech_stack : 'PostgreSQL • AI • Cloud' ); ?>
                  </span>
                  <a href="<?php the_permalink(); ?>" class="text-xs font-mono-tag font-bold text-[#C4112F] hover:text-[#9E0D25] inline-flex items-center gap-1 shrink-0">
                    Explore Details &rarr;
                  </a>
                </div>
              </article>
              <?php
          endwhile;
          ?>
        </div>

        <div class="pagination">
          <?php
          the_posts_pagination( array(
              'mid_size'  => 2,
              'prev_text' => __( '← Prev', 'rajtechbd' ),
              'next_text' => __( 'Next →', 'rajtechbd' ),
          ) );
          ?>
        </div>

      <?php else : ?>
        <div class="text-center py-16 border border-[#E4E4E7] rounded-[2px] bg-[#FAFAFA]">
          <h2 class="text-2xl font-extrabold text-[#080707] mb-2">No Portfolio Projects Found</h2>
          <p class="text-[#71717A] text-sm">Run the 1-click starter generator under Appearance &gt; RajTech BD Setup to generate starter projects.</p>
        </div>
      <?php endif; ?>

    </div>
  </section>

  <!-- ================= PORTFOLIO CTA ================= -->
  <section class="py-16 bg-[#FAFAFA] border-t border-[#E4E4E7] text-center">
    <div class="max-w-[960px] mx-auto px-6">
      <div class="bg-white border border-[#E4E4E7] border-t-2 border-t-[#C4112F] rounded-[2px] p-10 sm:p-12">
        <h3 class="text-2xl sm:text-3xl font-extrabold text-[#080707] mb-3">Have a High-Scale System to Build?</h3>
        <p class="text-sm sm:text-base text-[#323232] max-w-lg mx-auto mb-6">Our senior software architects in Kuril, Vatara, Dhaka will analyze your requirements and propose a dedicated sprint roadmap.</p>
        <a href="<?php echo $contact_url; ?>" data-open-meeting-modal class="btn-liquid px-7 py-3.5 rounded-[2px] font-bold text-sm inline-block">
          <span>Book Technical Scoping Session</span>
        </a>
      </div>
    </div>
  </section>

</main>

<?php
get_footer();
