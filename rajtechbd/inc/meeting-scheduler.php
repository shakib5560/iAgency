<?php
/**
 * Dynamic Meeting Booking System Bootstrap
 *
 * Integrates database persistence, availability calculations, server-side
 * concurrency conflict prevention, REST/AJAX endpoints, WordPress Admin
 * Meeting Scheduler dashboard, wp_mail() notifications, and the frontend popup.
 *
 * @package RajTech_BD
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$rajtechbd_meeting_dir = __DIR__ . '/meeting-scheduler';

require_once $rajtechbd_meeting_dir . '/class-meeting-settings.php';
require_once $rajtechbd_meeting_dir . '/class-meeting-availability.php';
require_once $rajtechbd_meeting_dir . '/class-meeting-db.php';
require_once $rajtechbd_meeting_dir . '/class-meeting-emails.php';
require_once $rajtechbd_meeting_dir . '/class-meeting-rest.php';
require_once $rajtechbd_meeting_dir . '/class-meeting-admin.php';
require_once $rajtechbd_meeting_dir . '/class-meeting-frontend.php';

// Ensure database table exists on theme activation or first run.
add_action( 'after_switch_theme', array( 'RajTechBD_Meeting_DB', 'install_table' ) );
add_action( 'init', array( 'RajTechBD_Meeting_DB', 'maybe_install' ), 5 );

// Register REST API, AJAX, Admin Dashboard, and Frontend Popup hooks.
RajTechBD_Meeting_REST::register_hooks();
RajTechBD_Meeting_Admin::register_hooks();
RajTechBD_Meeting_Frontend::register_hooks();

/**
 * Template helper to output a reusable "Book a Meeting" button anywhere in the theme.
 *
 * @param array<string, string> $args Optional label, class, variant.
 * @return string
 */
function rajtechbd_book_meeting_button( $args = array() ) {
    return RajTechBD_Meeting_Frontend::render_trigger_button( $args );
}
