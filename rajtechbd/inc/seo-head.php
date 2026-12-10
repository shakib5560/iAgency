<?php
/**
 * RajTech BD SEO Meta, Resource Hints & Structured Data (JSON-LD)
 *
 * Adds preconnect/dns-prefetch performance hints and Schema.org structured data
 * using dynamic home_url() and theme asset URIs across all templates.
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
 * Helper to detect normalized request path for custom fallback routes.
 *
 * @param array $slugs Candidate path slugs.
 * @return bool
 */
function rajtechbd_is_request_slug( $slugs ) {
    if ( empty( $_SERVER['REQUEST_URI'] ) ) {
        return false;
    }
    $req_uri   = trim( (string) wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ), '/' );
    $home_path = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
    if ( '' !== $home_path && 0 === strpos( $req_uri, $home_path ) ) {
        $req_uri = trim( substr( $req_uri, strlen( $home_path ) ), '/' );
    }
    return in_array( $req_uri, (array) $slugs, true );
}

/**
 * Output early performance resource hints and pure-white theme color in <head>.
 *
 * @return void
 */
function rajtechbd_output_resource_hints() {
    echo "<meta name=\"theme-color\" content=\"#FFFFFF\">\n";
    echo "<link rel=\"preconnect\" href=\"https://fonts.googleapis.com\">\n";
    echo "<link rel=\"preconnect\" href=\"https://fonts.gstatic.com\" crossorigin>\n";
    echo "<link rel=\"dns-prefetch\" href=\"//images.unsplash.com\">\n";
}
add_action( 'wp_head', 'rajtechbd_output_resource_hints', 1 );

/**
 * Compute clean current canonical URL & contextual description for SEO fallback.
 *
 * @return array{site_name:string,title:string,description:string,url:string,image:string,type:string}
 */
function rajtechbd_get_seo_context() {
    $site_name    = get_bloginfo( 'name' );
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
    } elseif ( rajtechbd_is_request_slug( array( 'payment-system', 'payment' ) ) ) {
        $url  = home_url( '/payment-system/' );
        $desc = __( 'Official corporate payment channels for RajTech BD Limited. We securely accept bKash, Nagad, SSLCommerz, Rocket, Bank Transfer, Visa/Mastercard/Amex Cards, and Bank Cheque.', 'rajtechbd' );
    } elseif ( is_page_template( 'page-nestapi.php' ) || is_page( 'nestapi' ) || rajtechbd_is_request_slug( array( 'nestapi', 'nestapi-framework' ) ) ) {
        $url  = home_url( '/nestapi/' );
        $desc = __( 'NestAPI v0.2.0 — Hybrid architecture for FastAPI combining Django-inspired domain apps, NestJS-inspired DI and AOP layers, Prisma ORM, and CRUD CLI. Created by Shamiul Shakib.', 'rajtechbd' );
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
 * Output unified Schema.org JSON-LD structured data in <head>.
 * Uses dynamic home_url() everywhere and supports ProfessionalService, WebSite,
 * BreadcrumbList, FAQPage, FinancialService, TechArticle, and CreativeWork.
 *
 * @return void
 */
function rajtechbd_output_structured_data() {
    if ( is_admin() || is_feed() ) {
        return;
    }

    $graph      = array();
    $home_url   = trailingslashit( home_url( '/' ) );
    $logo_url   = RAJTECHBD_URI . '/assets/images/black-logo-1.png';
    $ctx        = rajtechbd_get_seo_context();
    $has_plugin = rajtechbd_has_seo_plugin();

    $is_payment_page = is_page_template( 'page-payment-system.php' ) || is_page( 'payment-system' ) || rajtechbd_is_request_slug( array( 'payment-system', 'payment' ) );
    $is_faq_page     = is_page_template( 'page-faq.php' ) || is_page( 'faq' );
    $is_nestapi_page = is_page_template( 'page-nestapi.php' ) || is_page( 'nestapi' ) || rajtechbd_is_request_slug( array( 'nestapi', 'nestapi-framework' ) );

    if ( ! $has_plugin && ( is_front_page() || is_home() ) ) {
        $graph[] = array(
            '@type'        => 'ProfessionalService',
            '@id'          => $home_url . '#organization',
            'name'         => 'RajTech BD Limited',
            'url'          => $home_url,
            'logo'         => $logo_url,
            'email'        => 'info@rajtechbd.com',
            'telephone'    => '+8801758522846',
            'foundingDate' => '2018',
            'address'      => array(
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'House Kha-92/1, Kuril, Vatara',
                'addressLocality' => 'Dhaka',
                'postalCode'      => '1229',
                'addressCountry'  => 'BD',
            ),
            'sameAs'       => array(
                'https://www.linkedin.com/company/rajtechbd/',
                'https://www.facebook.com/rajtechbd/',
            ),
        );

        $graph[] = array(
            '@type' => 'WebSite',
            '@id'   => $home_url . '#website',
            'url'   => $home_url,
            'name'  => $ctx['site_name'],
        );
    }

    // Dynamic BreadcrumbList for inner pages (when no SEO plugin manages breadcrumbs)
    if ( ! $has_plugin && ! is_front_page() ) {
        $crumbs = array(
            array(
                '@type'    => 'ListItem',
                'position' => 1,
                'name'     => 'Home',
                'item'     => $home_url,
            ),
        );

        if ( is_singular( 'post' ) ) {
            $blog_url = get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/blog/' );
            $crumbs[] = array(
                '@type'    => 'ListItem',
                'position' => 2,
                'name'     => 'Engineering Blog',
                'item'     => $blog_url,
            );
            $crumbs[] = array(
                '@type'    => 'ListItem',
                'position' => 3,
                'name'     => get_the_title(),
                'item'     => $ctx['url'],
            );
        } elseif ( is_singular( 'portfolio' ) ) {
            $portfolio_url = get_post_type_archive_link( 'portfolio' ) ?: home_url( '/portfolio/' );
            $crumbs[]      = array(
                '@type'    => 'ListItem',
                'position' => 2,
                'name'     => 'Portfolio & Case Studies',
                'item'     => $portfolio_url,
            );
            $crumbs[]      = array(
                '@type'    => 'ListItem',
                'position' => 3,
                'name'     => get_the_title(),
                'item'     => $ctx['url'],
            );
        } elseif ( is_post_type_archive( 'portfolio' ) ) {
            $crumbs[] = array(
                '@type'    => 'ListItem',
                'position' => 2,
                'name'     => 'Portfolio & Case Studies',
                'item'     => $ctx['url'],
            );
        } elseif ( $is_payment_page ) {
            $crumbs[] = array(
                '@type'    => 'ListItem',
                'position' => 2,
                'name'     => 'Payment System',
                'item'     => home_url( '/payment-system/' ),
            );
        } elseif ( $is_nestapi_page ) {
            $crumbs[] = array(
                '@type'    => 'ListItem',
                'position' => 2,
                'name'     => 'NestAPI v0.2.0',
                'item'     => home_url( '/nestapi/' ),
            );
        } elseif ( is_page() ) {
            $crumbs[] = array(
                '@type'    => 'ListItem',
                'position' => 2,
                'name'     => get_the_title(),
                'item'     => $ctx['url'],
            );
        }

        if ( count( $crumbs ) > 1 ) {
            $graph[] = array(
                '@type'           => 'BreadcrumbList',
                '@id'             => trailingslashit( $ctx['url'] ) . '#breadcrumb',
                'itemListElement' => $crumbs,
            );
        }
    }

    // Payment System Structured Data (FinancialService + FAQPage)
    if ( $is_payment_page ) {
        $payment_url = trailingslashit( home_url( '/payment-system/' ) );
        $graph[]     = array(
            '@type'              => 'FinancialService',
            '@id'                => $home_url . '#financialService',
            'name'               => 'RajTech BD Limited Corporate Billing',
            'url'                => $payment_url,
            'logo'               => $logo_url,
            'telephone'          => '+8801758522846',
            'email'              => 'info@rajtechbd.com',
            'address'            => array(
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'House Kha-92/1, Kuril, Vatara',
                'addressLocality' => 'Dhaka',
                'postalCode'      => '1229',
                'addressCountry'  => 'BD',
            ),
            'paymentAccepted'    => array(
                'bKash',
                'Nagad',
                'SSLCommerz',
                'Rocket',
                'Corporate Bank Transfer (EFTN, NPSB, RTGS, SWIFT)',
                'Credit Card (Visa, Mastercard, American Express)',
                'Debit Card',
                'Account Payee Bank Cheque',
            ),
            'currenciesAccepted' => 'BDT, USD, EUR, GBP',
        );

        $graph[] = array(
            '@type'      => 'FAQPage',
            '@id'        => $payment_url . '#faq',
            'mainEntity' => array(
                array(
                    '@type'          => 'Question',
                    'name'           => 'Which payment methods are accepted by RajTech BD Limited?',
                    'acceptedAnswer' => array(
                        '@type' => 'Answer',
                        'text'  => 'RajTech BD Limited accepts 7 verified corporate channels: bKash (Merchant & Personal), Nagad (Merchant & Personal), SSLCommerz Instant Online Checkout Gateway, Rocket (DBBL MFS), Corporate Bank Transfer (EFTN, NPSB, RTGS, SWIFT to Dutch-Bangla Bank Ltd), International & Local Cards (Visa, Mastercard, Amex), and Account Payee Bank Cheques / Pay Orders.',
                    ),
                ),
                array(
                    '@type'          => 'Question',
                    'name'           => 'Are payments protected by SSL encryption and NBR tax compliance?',
                    'acceptedAnswer' => array(
                        '@type' => 'Answer',
                        'text'  => 'Yes. All digital and gateway payments are encrypted via 256-bit TLS/SSL certificates and 3D Secure 2.0 authentication. Every transaction generates an official NBR-compliant Mushak-6.3 Tax Invoice and signed money receipt.',
                    ),
                ),
                array(
                    '@type'          => 'Question',
                    'name'           => 'How quickly are payments reconciled?',
                    'acceptedAnswer' => array(
                        '@type' => 'Answer',
                        'text'  => 'Instant gateway and MFS payments (bKash, Nagad, SSLCommerz, Rocket) are typically reconciled within 5 to 15 minutes. Bank transfers via NPSB are real-time, while BEFTN and Cheque clearing follow standard Bangladesh Bank clearing windows.',
                    ),
                ),
            ),
        );
    }

    // FAQ Page Structured Data (FAQPage)
    if ( $is_faq_page ) {
        $faq_url = trailingslashit( $ctx['url'] );
        $graph[] = array(
            '@type'      => 'FAQPage',
            '@id'        => $faq_url . '#faq',
            'mainEntity' => array(
                array(
                    '@type'          => 'Question',
                    'name'           => 'How does RajTech BD architect custom ERP systems compared to off-the-shelf tools?',
                    'acceptedAnswer' => array(
                        '@type' => 'Answer',
                        'text'  => 'Unlike rigid third-party ERPs with high recurring licensing fees and unnecessary bloat, RajTech BD engineers 100% bespoke modular ERP platforms tailored specifically to your internal workflows, inventory synchronization rules, and accounting frameworks. You retain full source code ownership, zero license limits per seat, and sub-second transaction performance.',
                    ),
                ),
                array(
                    '@type'          => 'Question',
                    'name'           => 'How do you achieve 95+ Google PageSpeed and sub-200ms TTFB on WordPress?',
                    'acceptedAnswer' => array(
                        '@type' => 'Answer',
                        'text'  => 'We eliminate heavy third-party page builder overhead by building native Gutenberg block-compatible architectures in clean PHP. We implement server-level Redis object caching, database index optimization, Brotli compression, lazy loading, and critical CSS inlining to guarantee lightning-fast Core Web Vitals scores.',
                    ),
                ),
                array(
                    '@type'          => 'Question',
                    'name'           => 'How does sprint communication work during development?',
                    'acceptedAnswer' => array(
                        '@type' => 'Answer',
                        'text'  => 'We operate with complete agile transparency. Enterprise clients receive a direct shared Slack or Teams channel connected directly to the principal architects, full-stack engineers, and QA leads working on their build, alongside weekly demo sprint releases.',
                    ),
                ),
                array(
                    '@type'          => 'Question',
                    'name'           => 'What 24/7 SLA guarantees and post-launch maintenance do you offer?',
                    'acceptedAnswer' => array(
                        '@type' => 'Answer',
                        'text'  => 'We back every enterprise deployment with contractual SLA options including 24/7 server monitoring, guaranteed sub-15 minute critical response times, proactive database backup verifications, and regular security hardening patches.',
                    ),
                ),
            ),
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
                'logo'  => array(
                    '@type' => 'ImageObject',
                    'url'   => $logo_url,
                ),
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
                'url'   => $home_url,
            ),
        );
    }

    if ( $is_nestapi_page ) {
        $nestapi_url = trailingslashit( home_url( '/nestapi/' ) );
        $graph[]     = array(
            '@type'               => 'SoftwareSourceCode',
            '@id'                 => $nestapi_url . '#software',
            'name'                => 'NestAPI',
            'alternateName'       => 'nestapi-framework',
            'version'             => '0.2.0',
            'description'         => 'Django-inspired domain apps, NestJS-inspired DI and common AOP layers, Prisma ORM, and a full CRUD CLI — built on FastAPI.',
            'url'                 => 'https://nestapi-org.github.io/',
            'image'               => 'https://rajtechbd.com/wp-content/uploads/2026/12/Teal-Arrow-and-Crimson-Beast-Emblem1.png',
            'codeRepository'      => 'https://github.com/shakib5560/NestAPI',
            'programmingLanguage' => 'Python 3.11+',
            'license'             => 'https://github.com/shakib5560/NestAPI/blob/main/LICENSE',
            'author'              => array(
                '@type'    => 'Person',
                'name'     => 'Shamiul Shakib',
                'url'      => 'https://shamiulshakib.me/',
                'jobTitle' => 'Software Engineer L2 (Full Stack & AI Systems)',
                'worksFor' => array(
                    '@type' => 'Organization',
                    'name'  => 'RajTech BD Limited',
                    'url'   => $home_url,
                ),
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

/**
 * Ensure every ListItem in a BreadcrumbList schema includes an "item" URL.
 *
 * @param array       $data         BreadcrumbList schema array.
 * @param string|null $fallback_url Optional canonical URL fallback for the current page.
 * @return array
 */
function rajtechbd_normalize_breadcrumb_schema( $data, $fallback_url = null ) {
    if ( ! is_array( $data ) || empty( $data['itemListElement'] ) || ! is_array( $data['itemListElement'] ) ) {
        return $data;
    }

    $current_url = '';
    if ( is_string( $fallback_url ) && '' !== $fallback_url ) {
        $current_url = $fallback_url;
    } elseif ( ! empty( $data['@id'] ) && is_string( $data['@id'] ) ) {
        $current_url = preg_replace( '/#breadcrumb$/', '', $data['@id'] );
    }

    if ( '' === $current_url ) {
        $ctx         = rajtechbd_get_seo_context();
        $current_url = $ctx['url'];
    }

    $home_url    = home_url( '/' );
    $total_items = count( $data['itemListElement'] );

    foreach ( $data['itemListElement'] as $index => &$item ) {
        if ( ! is_array( $item ) || ! empty( $item['item'] ) ) {
            continue;
        }

        if ( 0 === (int) $index && $total_items > 1 ) {
            $item['item'] = $home_url;
        } else {
            $item['item'] = $current_url;
        }
    }
    unset( $item );

    return $data;
}

/**
 * Fix Yoast SEO BreadcrumbList schema missing "item" on the final ListItem.
 *
 * @param array       $data    BreadcrumbList schema data.
 * @param object|null $context Yoast WPSEO_Schema_Context instance, if provided.
 * @return array
 */
function rajtechbd_fix_yoast_breadcrumb_schema( $data, $context = null ) {
    $fallback_url = ( is_object( $context ) && ! empty( $context->canonical ) ) ? $context->canonical : null;
    return rajtechbd_normalize_breadcrumb_schema( $data, $fallback_url );
}
add_filter( 'wpseo_schema_breadcrumb', 'rajtechbd_fix_yoast_breadcrumb_schema', 20, 2 );

/**
 * Safety-net filter for Yoast SEO full @graph and Rank Math JSON-LD arrays
 * to guarantee no BreadcrumbList itemListElement entry is missing "item".
 *
 * @param array       $graph   Schema graph array.
 * @param object|null $context Optional schema context.
 * @return array
 */
function rajtechbd_fix_graph_breadcrumbs( $graph, $context = null ) {
    if ( ! is_array( $graph ) ) {
        return $graph;
    }

    $fallback_url = ( is_object( $context ) && ! empty( $context->canonical ) ) ? $context->canonical : null;

    foreach ( $graph as $key => $piece ) {
        if ( is_array( $piece ) && isset( $piece['@type'] ) && 'BreadcrumbList' === $piece['@type'] ) {
            $graph[ $key ] = rajtechbd_normalize_breadcrumb_schema( $piece, $fallback_url );
        }
    }

    return $graph;
}
add_filter( 'wpseo_schema_graph', 'rajtechbd_fix_graph_breadcrumbs', 20, 2 );
add_filter( 'rank_math/json_ld', 'rajtechbd_fix_graph_breadcrumbs', 20, 2 );
