<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package RajTech_BD
 */

get_header();
?>

<main id="primary" class="site-main">

  <section class="py-28 bg-white min-h-[70vh] flex items-center justify-center border-b border-[#E4E4E7]">
    <div class="max-w-[680px] mx-auto px-6 text-center">
      <nav class="flex items-center justify-center gap-2 text-xs font-mono-tag text-[#71717A] mb-6" aria-label="Breadcrumb">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-[#080707] transition-colors">Home</a>
        <span>/</span>
        <span class="text-[#C4112F] font-semibold">404</span>
      </nav>

      <div class="text-7xl sm:text-8xl font-extrabold text-[#C4112F] font-mono-tag leading-none mb-4">404</div>
      <h1 class="text-3xl sm:text-4xl font-extrabold text-[#080707] tracking-tight mb-4">
        Page or Route Not Found
      </h1>
      <p class="text-[#323232] text-base leading-relaxed mb-9">
        The system path you requested does not exist or has been relocated in our latest deployment.
      </p>

      <div class="flex flex-wrap items-center justify-center gap-3.5">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-liquid px-6 py-3.5 rounded-[2px] font-bold text-sm">
          <span>Return to Homepage</span>
        </a>
        <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn-liquid-outline px-6 py-3.5 rounded-[2px] font-bold text-sm">
          <span>Contact Engineering Support</span>
        </a>
      </div>
    </div>
  </section>

</main>

<?php
get_footer();
