<?php
/**
 * Template Name: Our Working Process - RajTech BD Limited
 *
 * Serves the full-screen RajTechBD Company Presentation deck.
 *
 * @package RajTech_BD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Allow explicit Elementor override if edited with Elementor.
if ( function_exists( 'rajtechbd_is_elementor_active' ) && rajtechbd_is_elementor_active() ) {
	get_header();
	while ( have_posts() ) :
		the_post();
		?>
		<main id="primary" class="site-main w-full">
			<?php the_content(); ?>
		</main>
		<?php
	endwhile;
	get_footer();
	return;
}

$presentation_paths = array(
	RAJTECHBD_DIR . '/rajtechbd-company-presentation.html',
	dirname( RAJTECHBD_DIR ) . '/rajtechbd-company-presentation.html',
);

foreach ( $presentation_paths as $presentation_file ) {
	if ( is_readable( $presentation_file ) ) {
		$html = file_get_contents( $presentation_file );
		if ( false !== $html ) {
			if ( ! headers_sent() ) {
				header( 'Content-Type: text/html; charset=UTF-8' );
			}

			// Ensure logo & back-to-site links point to the active WordPress landing page URL,
			// and resolve theme asset placeholders for fast external asset loading.
			$home_url  = esc_url( home_url( '/' ) );
			$theme_uri = esc_url( RAJTECHBD_URI );
			$html      = str_replace(
				array(
					'href="https://rajtechbd.com/" data-logo-home',
					'href="https://rajtechbd.com/" data-home-link',
					'{{THEME_URI}}',
				),
				array(
					'href="' . $home_url . '" data-logo-home',
					'href="' . $home_url . '" data-home-link',
					$theme_uri,
				),
				$html
			);

			// Inject the Schedule a Meeting popup modal & assets when enabled.
			if ( class_exists( 'RajTechBD_Meeting_Frontend' ) && class_exists( 'RajTechBD_Meeting_Settings' ) ) {
				$meeting_settings = RajTechBD_Meeting_Settings::get_all();
				if ( ! empty( $meeting_settings['modal_enabled'] ) ) {
					ob_start();
					RajTechBD_Meeting_Frontend::render_booking_modal();
					$modal_html = ob_get_clean();

					$css_url = esc_url( RAJTECHBD_URI . '/assets/css/meeting-booking.css?ver=' . rawurlencode( RAJTECHBD_VERSION ) );
					$js_url  = esc_url( RAJTECHBD_URI . '/assets/js/meeting-booking.js?ver=' . rawurlencode( RAJTECHBD_VERSION ) );
					$config  = wp_json_encode( RajTechBD_Meeting_Frontend::get_frontend_config( $meeting_settings ) );

					$injection  = "\n  <link rel=\"stylesheet\" href=\"{$css_url}\" />\n";
					$injection .= $modal_html . "\n";
					$injection .= "  <script>window.rajtechbdMeetingConfig = {$config};</script>\n";
					$injection .= "  <script src=\"{$js_url}\"></script>\n";

					if ( false !== stripos( $html, '</body>' ) ) {
						$html = preg_replace( '/<\/body>/i', $injection . '</body>', $html, 1 );
					} else {
						$html .= $injection;
					}
				}
			}

			echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			exit;
		}
	}
}

// Graceful fallback if the presentation HTML file is missing.
get_header();
?>
<main id="primary" class="site-main max-w-[1280px] mx-auto px-6 py-24 text-center">
	<h1 class="text-3xl font-extrabold text-[#080707] mb-4"><?php esc_html_e( 'Our Working Process', 'rajtechbd' ); ?></h1>
	<p class="text-[#323232] mb-8"><?php esc_html_e( 'The company presentation file could not be located.', 'rajtechbd' ); ?></p>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-liquid inline-flex items-center px-6 py-3 rounded-[2px] font-bold text-sm">
		<span><?php esc_html_e( 'Return to Homepage', 'rajtechbd' ); ?></span>
	</a>
</main>
<?php
get_footer();
