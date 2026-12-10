<?php
/**
 * The template for displaying all pages
 *
 * @package RajTech_BD
 */

get_header();
?>

<main id="primary" class="site-main">

  <?php while ( have_posts() ) : the_post(); ?>

    <!-- Pure White Page Header Banner -->
    <section class="bg-white py-14 border-b border-[#E4E4E7]">
      <div class="max-w-[1280px] mx-auto px-6">
        <nav class="flex items-center gap-2 text-xs font-mono-tag text-[#71717A] mb-4" aria-label="Breadcrumb">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#080707] transition-colors">Home</a>
          <span>/</span>
          <span class="text-[#C4112F] font-semibold"><?php the_title(); ?></span>
        </nav>
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#080707] tracking-[-0.03em]">
          <?php the_title(); ?>
        </h1>
      </div>
    </section>

    <!-- Page Content Container with Gutenberg Block Support -->
    <article id="post-<?php the_ID(); ?>" <?php post_class( 'py-16 bg-white min-h-[60vh]' ); ?>>
      <div class="max-w-[1280px] mx-auto px-6">
        
        <?php if ( has_post_thumbnail() ) : ?>
          <div class="mb-10 rounded-[2px] overflow-hidden border border-[#E4E4E7] max-h-[500px]">
            <?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover', 'decoding' => 'async' ) ); ?>
          </div>
        <?php endif; ?>

        <div class="entry-content max-w-[960px] mx-auto">
          <?php
          the_content();

          wp_link_pages( array(
              'before' => '<div class="page-links mt-8 pt-4 border-t border-[#E4E4E7]"><span class="font-bold mr-2">' . esc_html__( 'Pages:', 'rajtechbd' ) . '</span>',
              'after'  => '</div>',
          ) );
          ?>
        </div>

        <?php
        if ( comments_open() || get_comments_number() ) :
            comments_template();
        endif;
        ?>

      </div>
    </article>

  <?php endwhile; ?>

</main>

<?php
get_footer();
