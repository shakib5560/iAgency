<?php
/**
 * The template for displaying all single blog posts (Blog Details)
 *
 * @package RajTech_BD
 */

get_header();

$theme_uri   = get_template_directory_uri();
$contact_url = function_exists( 'rajtechbd_get_page_url' ) ? rajtechbd_get_page_url( 'contact' ) : esc_url( home_url( '/contact/' ) );
$blog_url    = get_permalink( get_option( 'page_for_posts' ) );
if ( ! $blog_url ) {
    $blog_url = home_url( '/blog/' );
}
?>

<main id="primary" class="site-main">

  <?php while ( have_posts() ) : the_post(); ?>

    <!-- Pure White Google-Research-Style Editorial Article Header -->
    <section class="bg-white py-14 lg:py-20 border-b border-[#E4E4E7]">
      <div class="max-w-[820px] mx-auto px-6">
        
        <!-- Breadcrumbs -->
        <nav class="flex items-center gap-2 text-xs font-mono-tag text-[#71717A] mb-7" aria-label="Breadcrumb">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#080707] transition-colors">Home</a>
          <span>/</span>
          <a href="<?php echo esc_url( $blog_url ); ?>" class="hover:text-[#080707] transition-colors">Engineering Insights</a>
          <span>/</span>
          <span class="text-[#C4112F] font-semibold truncate max-w-[300px]"><?php the_title(); ?></span>
        </nav>

        <div class="flex flex-wrap items-center gap-3 mb-5">
          <span class="px-2.5 py-1 rounded-[2px] bg-[#C4112F]/[0.06] border border-[#C4112F]/20 text-[#C4112F] text-[11px] font-mono-tag font-bold uppercase tracking-wider">
            <?php
            $cats = get_the_category();
            echo ! empty( $cats ) ? esc_html( $cats[0]->name ) : 'Technical Architecture';
            ?>
          </span>
          <span class="text-xs font-mono-tag text-[#71717A]">
            <?php echo esc_html( rajtechbd_get_reading_time() ); ?>
          </span>
        </div>

        <h1 class="text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-[#080707] tracking-[-0.03em] leading-[1.12] mb-7">
          <?php the_title(); ?>
        </h1>

        <!-- Author & Date Meta -->
        <div class="flex flex-wrap items-center gap-4 pt-5 border-t border-[#E4E4E7] text-xs font-mono-tag text-[#71717A]">
          <div class="flex items-center gap-2.5">
            <span class="w-7 h-7 rounded-[2px] bg-[#080707] text-white flex items-center justify-center font-bold text-xs">R</span>
            <span class="text-[#080707] font-bold"><?php the_author(); ?></span>
          </div>
          <span class="text-[#D4D4D8]">/</span>
          <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'F j, Y' ) ); ?></time>
          <span class="text-[#D4D4D8]">/</span>
          <span>RajTech BD Ltd. Engineering Labs</span>
        </div>

      </div>
    </section>

    <!-- Main Article Body (Optimal 68ch Reading Measure) -->
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'py-14 lg:py-20 bg-white' ); ?>>
      <div class="max-w-[820px] mx-auto px-6">

        <!-- Featured Image -->
        <?php if ( has_post_thumbnail() ) : ?>
          <div class="mb-12 rounded-[2px] overflow-hidden border border-[#E4E4E7] max-h-[500px] bg-[#F4F4F5]">
            <?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover', 'decoding' => 'async', 'fetchpriority' => 'high' ) ); ?>
          </div>
        <?php endif; ?>

        <!-- Executive Summary Callout (2px Left Crimson Rule) -->
        <?php if ( has_excerpt() ) : ?>
          <div class="bg-[#FAFAFA] border border-[#E4E4E7] border-l-2 border-l-[#C4112F] p-6 rounded-r-[2px] mb-10">
            <span class="text-[11px] font-mono-tag font-bold text-[#C4112F] uppercase tracking-[0.12em] block mb-1.5">
              EXECUTIVE BRIEF &amp; ARCHITECTURAL SUMMARY
            </span>
            <p class="text-base text-[#080707] leading-relaxed m-0 font-medium">
              <?php echo get_the_excerpt(); ?>
            </p>
          </div>
        <?php endif; ?>

        <!-- Formatted Gutenberg Block Content (68ch Optimal Measure) -->
        <div class="entry-content max-w-[68ch] text-[17px] leading-[1.82] text-[#323232]">
          <?php
          the_content();

          wp_link_pages( array(
              'before' => '<div class="page-links mt-8 pt-4 border-t border-[#E4E4E7]"><span class="font-bold mr-2">' . esc_html__( 'Pages:', 'rajtechbd' ) . '</span>',
              'after'  => '</div>',
          ) );
          ?>
        </div>

        <!-- Post Tags & Publication Metadata -->
        <div class="mt-12 pt-6 border-t border-[#E4E4E7] flex flex-wrap justify-between items-center gap-4">
          <div class="text-xs font-mono-tag text-[#71717A]">
            <?php the_tags( '<span class="font-bold text-[#080707] uppercase mr-2">Architectural Tags:</span> ', ' / ' ); ?>
          </div>
          <div class="text-xs font-mono-tag text-[#C4112F] font-bold">
            Published by RajTech BD Ltd. &bull; Dhaka-1229
          </div>
        </div>

        <!-- Author Box -->
        <div class="mt-10 p-6 sm:p-8 rounded-[2px] bg-[#FAFAFA] border border-[#E4E4E7] flex flex-col sm:flex-row items-start gap-6">
          <div class="w-14 h-14 rounded-[2px] bg-[#080707] text-white flex items-center justify-center font-mono-tag font-bold text-xl flex-shrink-0">
            R
          </div>
          <div>
            <div class="flex flex-wrap items-center gap-2.5 mb-2">
              <h3 class="text-lg font-extrabold text-[#080707] m-0"><?php the_author(); ?></h3>
              <span class="text-[10.5px] font-mono-tag px-2 py-0.5 rounded-[2px] bg-white border border-[#E4E4E7] text-[#C4112F] font-bold uppercase">Principal Systems Team</span>
            </div>
            <p class="text-sm text-[#323232] leading-relaxed mb-3">
              Senior engineering, modern web, and AI systems architect at <strong class="text-[#080707]">RajTech BD Ltd.</strong> Operating in Kuril, Vatara, Dhaka-1229, specializing in high-concurrency ERP backends, headless commerce, and autonomous machine learning workflows.
            </p>
            <a href="<?php echo $contact_url; ?>" class="text-xs font-bold text-[#C4112F] hover:text-[#9E0D25] inline-flex items-center gap-1 font-mono-tag">
              Connect With Engineering Leads &rarr;
            </a>
          </div>
        </div>

        <!-- Previous / Next Navigation -->
        <div class="mt-12 swiss-grid grid-cols-1 sm:grid-cols-2 rounded-[2px]">
          <div class="p-5 bg-white hover:bg-[#FAFAFA] transition-colors">
            <span class="text-[11px] font-mono-tag text-[#71717A] uppercase block mb-1">&larr; Previous Article</span>
            <div class="font-bold text-sm text-[#080707]"><?php previous_post_link( '%link', '%title' ); ?></div>
          </div>
          <div class="p-5 bg-white hover:bg-[#FAFAFA] transition-colors sm:text-right">
            <span class="text-[11px] font-mono-tag text-[#71717A] uppercase block mb-1">Next Article &rarr;</span>
            <div class="font-bold text-sm text-[#080707]"><?php next_post_link( '%link', '%title' ); ?></div>
          </div>
        </div>

        <!-- Related Technical Publications -->
        <?php
        $orig_post  = $post;
        $categories = get_the_category( $post->ID );
        if ( $categories ) {
            $category_ids = array();
            foreach ( $categories as $individual_category ) {
                $category_ids[] = $individual_category->term_id;
            }
            $related_args  = array(
                'category__in'   => $category_ids,
                'post__not_in'   => array( $post->ID ),
                'posts_per_page' => 2,
                'no_found_rows'  => true,
            );
            $related_query = new WP_Query( $related_args );
            if ( $related_query->have_posts() ) :
                ?>
                <div class="mt-16 pt-12 border-t border-[#E4E4E7]">
                  <h3 class="text-2xl font-extrabold text-[#080707] mb-7">Related Technical Publications</h3>
                  <div class="swiss-grid grid-cols-1 sm:grid-cols-2 rounded-[2px]">
                    <?php
                    while ( $related_query->have_posts() ) :
                        $related_query->the_post();
                        ?>
                        <article class="cell-liquid bg-white p-6 flex flex-col justify-between">
                          <div>
                            <span class="text-[11px] font-mono-tag text-[#71717A] font-semibold block mb-2"><?php echo get_the_date(); ?></span>
                            <h4 class="text-base font-extrabold text-[#080707] mb-2 leading-snug">
                              <a href="<?php the_permalink(); ?>" class="hover:text-[#C4112F] transition-colors"><?php the_title(); ?></a>
                            </h4>
                            <p class="text-xs text-[#323232] leading-relaxed mb-4"><?php echo wp_trim_words( get_the_excerpt(), 18 ); ?></p>
                          </div>
                          <a href="<?php the_permalink(); ?>" class="text-xs font-bold text-[#C4112F] hover:text-[#9E0D25] inline-flex items-center gap-1 font-mono-tag">
                            Read Article &rarr;
                          </a>
                        </article>
                        <?php
                    endwhile;
                    wp_reset_postdata();
                    ?>
                  </div>
                </div>
                <?php
            endif;
        }
        $post = $orig_post;
        ?>

        <!-- Comments Area -->
        <?php
        if ( comments_open() || get_comments_number() ) :
            comments_template();
        endif;
        ?>

      </div>
    </article>

    <!-- Consultation CTA -->
    <section class="py-16 bg-[#FAFAFA] border-t border-[#E4E4E7]">
      <div class="max-w-[820px] mx-auto px-6">
        <div class="bg-white border border-[#E4E4E7] border-t-2 border-t-[#C4112F] rounded-[2px] p-10 text-center">
          <h3 class="text-2xl font-extrabold text-[#080707] mb-3">Need to Architect a Similar System?</h3>
          <p class="text-sm text-[#323232] max-w-lg mx-auto mb-6">Consult with our senior software and AI engineers in Kuril, Vatara, Dhaka.</p>
          <a href="<?php echo $contact_url; ?>" data-open-meeting-modal class="btn-liquid px-7 py-3.5 rounded-[2px] font-bold text-sm inline-block">
            <span>Schedule Technical Consultation</span>
          </a>
        </div>
      </div>
    </section>

  <?php endwhile; ?>

</main>

<?php
get_footer();
