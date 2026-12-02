<?php
/**
 * RajTech BD SEO Meta, Resource Hints & Structured Data (JSON-LD)
 *
 * Adds preconnect/dns-prefetch performance hints and Schema.org structured data.
 * Outputs canonical/meta description/Open Graph/Twitter tags automatically when
 * no dedicated SEO plugin (Yoast, RankMath, AIOSEO, SEOPress) is active.
 *
 * @package RajTech_BD
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Detect whether a dedicated third-party SEO plugin manages head tags.
 *
 * @return bool
 */
function rajtechbd_has_seo_plugin() {
    return (
        defined( 'WPSEO_VERSION' ) ||
        defined( 'RANK_MATH_VERSION' ) ||
        defined( 'AIOSEO_VERSION' ) ||
        defined( 'SEOPRESS_VERSION' )
    );
}

/**
 * Output early performance resource hints and theme color in <head>.
 *
 * @return void
 */
function rajtechbd_output_resource_hints() {
    echo "<meta name=\"theme-color\" content=\"#0B1528\">\n";
    echo "<link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">\n";
    echo "<link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>\n";
    echo "<link rel=\"dns-prefetch\" href=\"//images.unsplash.com\">\n";
}
add_action( 'wp_head', 'rajtechbd_output_resource_hints', 1 );

/**
 * Compute clean current canonical URL & contextual description for SEO fallback.
 *
 * @return array{title:string,description:string,url:string,image:string,type:string}
 */
function rajtechbd_get_seo_context() {
    $site_name = get_bloginfo( 'name' );
    $default_desc = __( 'RajTech BD Limited — Premier software engineering, custom modular ERP systems, modern web speed optimization, and AI agent development in Dhaka, Bangladesh.', 'rajtechbd' );
    $default_img  = RAJTECHBD_URI . '/screenshot.png';

    $title = wp_get_document_title();
    $desc  = $default_desc;
    $url   = home_url( '/' );
    $image = $default_img;
    $type  = 'website';

    if ( is_front_page() || is_home() ) {
        $url = home_url( '/' );
        if ( get_bloginfo( 'description' ) ) {
            $desc = get_bloginfo( 'description' ) . ' — ' . $default_desc;
        }
    } elseif ( is_singular() ) {
        $post_id = get_queried_object_id();
        $url     = $post_id ? get_permalink( $post_id ) : home_url( '/' );
        $type    = is_singular( 'post' ) ? 'article' : 'website';

        $excerpt = $post_id ? get_post_field( 'post_excerpt', $post_id ) : '';
        if ( ! empty( trim( $excerpt ) ) ) {
            $desc = wp_strip_all_tags( $excerpt );
        } else {
            $raw_content = $post_id ? get_post_field( 'post_content', $post_id ) : '';
            $stripped    = trim( wp_strip_all_tags( strip_shortcodes( $raw_content ) ) );
            if ( '' !== $stripped ) {
                $desc = wp_trim_words( $stripped, 28, '...' );
            }
        }

        if ( $post_id && has_post_thumbnail( $post_id ) ) {
            $thumb_url = get_the_post_thumbnail_url( $post_id, 'large' );
            if ( $thumb_url ) {
                $image = $thumb_url;
            }
        }
    } elseif ( is_post_type_archive( 'portfolio' ) ) {
        $url  = get_post_type_archive_link( 'portfolio' ) ?: home_url( '/portfolio/' );
        $desc = __( 'Enterprise portfolio case studies covering multi-warehouse ERPs, autonomous AI pipelines, and high-concurrency web & LMS deployments by RajTech BD Limited.', 'rajtechbd' );
    } elseif ( is_archive() ) {
        $term = get_queried_object();
        if ( $term && ! is_wp_error( $term ) ) {
            $term_link = get_term_link( $term );
            if ( ! is_wp_error( $term_link ) ) {
                $url = $term_link;
            }
        }
        $archive_desc = trim( wp_strip_all_tags( get_the_archive_description() ) );
        if ( '' !== $archive_desc ) {
            $desc = wp_trim_words( $archive_desc, 28, '...' );
        }
    }

    return array(
        'site_name'   => $site_name ? $site_name : 'RajTech BD Limited',
        'title'       => $title,
        'description' => trim( preg_replace( '/\s+/', ' ', $desc ) ),
        'url'         => $url,
        'image'       => $image,
        'type'        => $type,
    );
}

/**
 * Output meta description, canonical, Open Graph, and Twitter tags if no SEO plugin is active.
 *
 * @return void
 */
function rajtechbd_output_meta_tags() {
    if ( is_admin() || is_feed() || rajtechbd_has_seo_plugin() ) {
        return;
    }

    $ctx = rajtechbd_get_seo_context();
    ?>
    <meta name="description" content="<?php echo esc_attr( $ctx['description'] ); ?>">
    <link rel="canonical" href="<?php echo esc_url( $ctx['url'] ); ?>">
    <meta property="og:locale" content="<?php echo esc_attr( str_replace( '-', '_', get_bloginfo( 'language' ) ) ); ?>">
    <meta property="og:type" content="<?php echo esc_attr( $ctx['type'] ); ?>">
    <meta property="og:title" content="<?php echo esc_attr( $ctx['title'] ); ?>">
    <meta property="og:description" content="<?php echo esc_attr( $ctx['description'] ); ?>">
    <meta property="og:url" content="<?php echo esc_url( $ctx['url'] ); ?>">
    <meta property="og:site_name" content="<?php echo esc_attr( $ctx['site_name'] ); ?>">
    <meta property="og:image" content="<?php echo esc_url( $ctx['image'] ); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo esc_attr( $ctx['title'] ); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr( $ctx['description'] ); ?>">
    <meta name="twitter:image" content="<?php echo esc_url( $ctx['image'] ); ?>">
    <?php
}
add_action( 'wp_head', 'rajtechbd_output_meta_tags', 2 );

/**
 * Output concise Schema.org JSON-LD structured data for search visibility.
 * Avoids duplicating Yoast/RankMath global Organization graphs or page-specific schemas.
 *
 * @return void
 */
function rajtechbd_output_structured_data() {
    if ( is_admin() || is_feed() ) {
        return;
    }

    $graph      = array();
    $home_url   = home_url( '/' );
    $ctx        = rajtechbd_get_seo_context();
    $has_plugin = rajtechbd_has_seo_plugin();

    if ( ! $has_plugin && ( is_front_page() || is_home() ) ) {
        $graph[] = array(
            '@type'       => 'ProfessionalService',
            '@id'         => $home_url . '#organization',
            'name'        => 'RajTech BD Limited',
            'url'         => $home_url,
            'logo'        => RAJTECHBD_URI . '/assets/images/black-logo-1.png',
            'email'       => 'info@rajtechbd.com',
            'telephone'   => '+8801758522846',
            'foundingDate'=> '2018',
            'address'     => array(
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'House Kha-92/1, Kuril, Vatara',
                'addressLocality' => 'Dhaka',
                'postalCode'      => '1229',
                'addressCountry'  => 'BD',
            ),
            'sameAs'      => array( 'https://rajtechbd.com' ),
        );

        $graph[] = array(
            '@type' => 'WebSite',
            '@id'   => $home_url . '#website',
            'url'   => $home_url,
            'name'  => $ctx['site_name'],
        );
    }

    if ( ! $has_plugin && is_singular( 'post' ) ) {
        $post_id = get_queried_object_id();
        $graph[] = array(
            '@type'            => 'TechArticle',
            'headline'         => get_the_title( $post_id ),
            'description'      => $ctx['description'],
            'datePublished'    => get_the_date( 'c', $post_id ),
            'dateModified'     => get_the_modified_date( 'c', $post_id ),
            'mainEntityOfPage' => $ctx['url'],
            'image'            => $ctx['image'],
            'author'           => array(
                '@type' => 'Person',
                'name'  => get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) ),
            ),
            'publisher'        => array(
                '@type' => 'Organization',
                'name'  => 'RajTech BD Limited',
                'url'   => $home_url,
            ),
        );
    }

    if ( is_singular( 'portfolio' ) ) {
        $post_id = get_queried_object_id();
        $graph[] = array(
            '@type'         => 'CreativeWork',
            'name'          => get_the_title( $post_id ),
            'description'   => $ctx['description'],
            'url'           => $ctx['url'],
            'image'         => $ctx['image'],
            'datePublished' => get_the_date( 'c', $post_id ),
            'creator'       => array(
                '@type' => 'Organization',
                'name'  => 'RajTech BD Limited',
            ),
        );
    }

    if ( empty( $graph ) ) {
        return;
    }

    $schema = array(
        '@context' => 'https://schema.org',
        '@graph'   => $graph,
    );
    echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
}
add_action( 'wp_head', 'rajtechbd_output_structured_data', 3 );
