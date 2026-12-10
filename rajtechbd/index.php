<?php
/**
 * The main template file (Blog Archive)
 *
 * @package RajTech_BD
 */

get_header();
?>

<main id="primary" class="site-main">

  <!-- Pure White Editorial Blog / Archive Header -->
  <section class="bg-white py-16 lg:py-20 border-b border-[#E4E4E7]">
    <div class="max-w-[1280px] mx-auto px-6">
      <nav class="flex items-center gap-2 text-xs font-mono-tag text-[#71717A] mb-6" aria-label="Breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#080707] transition-colors">Home</a>
        <span>/</span>
        <span class="text-[#C4112F] font-semibold">Engineering Blog</span>
      </nav>

      <div class="max-w-3xl">
        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] text-[#C4112F] text-[11px] font-mono-tag font-bold tracking-[0.12em] uppercase mb-5">
          <span class="w-1.5 h-1.5 rounded-[1px] bg-[#C4112F]" aria-hidden="true"></span>
          <span>TECHNICAL PUBLICATIONS &amp; INSIGHTS</span>
        </div>
        <h1 class="text-3xl sm:text-5xl font-extrabold text-[#080707] tracking-[-0.03em] leading-[1.1]">
          <?php
          if ( is_home() && ! is_front_page() ) {
              single_post_title();
          } elseif ( is_archive() ) {
              the_archive_title();
          } else {
              esc_html_e( 'Engineering Insights & Architecture Publications', 'rajtechbd' );
          }
          ?>
        </h1>
        <?php if ( is_archive() ) : ?>
          <div class="text-base text-[#323232] mt-4 max-w-2xl leading-relaxed"><?php the_archive_description(); ?></div>
        <?php else : ?>
          <p class="text-base text-[#323232] mt-4 max-w-2xl leading-relaxed">
            Deep-dives into enterprise ERP backends, high-concurrency database engineering, modern web speed, and production AI systems in Bangladesh.
          </p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Post Ledger Grid -->
  <section id="blog-grid" class="py-20 bg-white min-h-[60vh] scroll-mt-24">
    <div class="max-w-[1280px] mx-auto px-6">
      
      <?php if ( have_posts() ) : ?>
        <div class="swiss-grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 rounded-[2px]">
          <?php
          while ( have_posts() ) : the_post();
              $cats     = get_the_category();
              $cat_name = ! empty( $cats ) ? $cats[0]->name : 'Engineering';
              ?>
              <article id="post-<?php the_ID(); ?>" <?php post_class( 'cell-liquid bg-white flex flex-col justify-between' ); ?>>
                <div>
                  <?php if ( has_post_thumbnail() ) : ?>
                    <a href="<?php the_permalink(); ?>" class="raj-media-frame block aspect-[16/10] overflow-hidden bg-[#F4F4F5] border-b border-[#E4E4E7] group">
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

                    <h2 class="text-xl font-extrabold text-[#080707] mb-3 hover:text-[#C4112F] transition-colors leading-snug">
                      <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>

                    <p class="text-sm text-[#323232] leading-relaxed mb-4">
                      <?php echo wp_trim_words( get_the_excerpt(), 22 ); ?>
                    </p>
                  </div>
                </div>

                <div class="px-6 py-4 border-t border-[#E4E4E7] flex items-center justify-between">
                  <span class="text-xs text-[#71717A] font-mono-tag">
                    By <?php the_author(); ?>
                  </span>
                  <a href="<?php the_permalink(); ?>" class="text-xs font-mono-tag font-bold text-[#C4112F] hover:text-[#9E0D25] inline-flex items-center gap-1">
                    Read Article &rarr;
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
          <h2 class="text-2xl font-extrabold text-[#080707] mb-2">No Articles Found</h2>
          <p class="text-[#71717A] text-sm">Run the 1-click starter generator under Appearance &gt; RajTech BD Setup to create starter articles.</p>
        </div>
      <?php endif; ?>

    </div>
  </section>

</main>

<?php
get_footer();
