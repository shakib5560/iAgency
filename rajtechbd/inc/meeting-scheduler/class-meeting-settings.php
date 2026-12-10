<?php
/**
 * Meeting Scheduler Settings Management
 *
 * Handles scheduling rules, working hours, timezone resolution,
 * popup behavior, and email notification configuration.
 *
 * @package RajTech_BD
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class RajTechBD_Meeting_Settings {

    const OPTION_KEY = 'rajtechbd_meeting_settings';

    /**
     * Weekday definitions (ISO/PHP 'w': 0 = Sunday .. 6 = Saturday).
     *
     * @return array<int, array<string, string>>
     */
    public static function get_weekday_definitions() {
        return array(
            0 => array( 'short' => 'Sun', 'full' => __( 'Sunday', 'rajtechbd' ) ),
            1 => array( 'short' => 'Mon', 'full' => __( 'Monday', 'rajtechbd' ) ),
            2 => array( 'short' => 'Tue', 'full' => __( 'Tuesday', 'rajtechbd' ) ),
            3 => array( 'short' => 'Wed', 'full' => __( 'Wednesday', 'rajtechbd' ) ),
            4 => array( 'short' => 'Thu', 'full' => __( 'Thursday', 'rajtechbd' ) ),
            5 => array( 'short' => 'Fri', 'full' => __( 'Friday', 'rajtechbd' ) ),
            6 => array( 'short' => 'Sat', 'full' => __( 'Saturday', 'rajtechbd' ) ),
        );
    }

    /**
     * Default scheduler settings.
     *
     * @return array<string, mixed>
     */
    public static function get_defaults() {
        $site_admin_email = get_option( 'admin_email' );
        if ( empty( $site_admin_email ) || ! is_email( $site_admin_email ) ) {
            $site_admin_email = self::get_default_from_email();
        }

        $default_from_email = self::get_default_from_email();

        $site_name = get_bloginfo( 'name' );
        if ( empty( $site_name ) ) {
            $site_name = 'RajTech BD Limited';
        }

        // Default schedule: Sunday - Friday enabled, 10:00 - 21:00.
        $schedule = array();
        for ( $day = 0; $day <= 6; $day++ ) {
            $schedule[ $day ] = array(
                'enabled' => ( 6 !== $day ), // Saturday off by default.
                'start'   => '10:00',
                'end'     => '21:00',
            );
        }

        return array(
            // Popup configuration
            'modal_enabled'            => true,
            'popup_enabled'            => false,
            'popup_scope'              => 'disabled', // 'all_pages' | 'landing_page' | 'disabled'
            'popup_delay_seconds'      => 3,
            'popup_title'              => __( 'Schedule a Meeting', 'rajtechbd' ),
            'popup_subtitle'           => __( 'Select an available day and time slot to connect with our team.', 'rajtechbd' ),
            'contact_phone'            => '+8801758522846',

            // Booking defaults & limits
            'default_status'           => 'confirmed',
            'timezone'                 => 'site',
            'work_start_time'          => '10:00',
            'work_end_time'            => '21:00',
            'schedule'                 => $schedule,
            'duration_minutes'         => 30,
            'buffer_minutes'           => 15,
            'max_bookings_per_day'     => 0, // 0 = unlimited
            'min_notice_minutes'       => 60,
            'booking_window_days'      => 30,

            // Email notifications
            'notify_visitor'           => true,
            'notify_admin'             => true,
            'notify_on_status_change'  => true,
            'admin_email'              => $site_admin_email,
            'from_name'                => $site_name,
            'from_email'               => $default_from_email,
            'visitor_email_subject'    => 'Meeting Confirmed: {date} at {time} — {site_name}',
            'admin_email_subject'      => 'New Meeting Booked ({ref}): {visitor_email} — {date} at {time}',
            'visitor_email_footer_note'=> __( 'We\'ll send your Google Meet or Microsoft Teams link via email 15 minutes before your meeting starts. Need to adjust your schedule? Simply reply to this email.', 'rajtechbd' ),
        );
    }

    /**
     * Retrieve merged settings.
     *
     * @return array<string, mixed>
     */
    public static function get_all() {
        $defaults = self::get_defaults();
        $saved    = get_option( self::OPTION_KEY, array() );

        if ( ! is_array( $saved ) ) {
            $saved = array();
        }

        // One-time migration: disable automatic page-load popup so it opens only on button click unless re-enabled in Admin.
        if ( ! get_option( 'rajtechbd_meeting_autopopup_disabled_v1' ) ) {
            if ( ! empty( $saved ) && ( ! isset( $saved['popup_scope'] ) || 'disabled' !== $saved['popup_scope'] || ! empty( $saved['popup_enabled'] ) ) ) {
                $saved['popup_scope']   = 'disabled';
                $saved['popup_enabled'] = false;
                update_option( self::OPTION_KEY, $saved );
            }
            update_option( 'rajtechbd_meeting_autopopup_disabled_v1', 1, false );
        }

        $merged = array_merge( $defaults, $saved );

        $legacy_default_note = 'A calendar invitation or meeting link will be shared prior to your scheduled time. Need to adjust your schedule? Simply reply to this email.';
        if ( isset( $merged['visitor_email_footer_note'] ) && trim( (string) $merged['visitor_email_footer_note'] ) === $legacy_default_note ) {
            $merged['visitor_email_footer_note'] = $defaults['visitor_email_footer_note'];
        }

        // Ensure schedule covers all 7 weekdays cleanly.
        $schedule = array();
        $saved_schedule = isset( $saved['schedule'] ) && is_array( $saved['schedule'] ) ? $saved['schedule'] : array();
        for ( $day = 0; $day <= 6; $day++ ) {
            $def_day = $defaults['schedule'][ $day ];
            $raw_day = isset( $saved_schedule[ $day ] ) && is_array( $saved_schedule[ $day ] ) ? $saved_schedule[ $day ] : array();

            $start = isset( $raw_day['start'] ) && self::is_valid_time_hi( $raw_day['start'] )
                ? $raw_day['start']
                : ( isset( $merged['work_start_time'] ) && self::is_valid_time_hi( $merged['work_start_time'] ) ? $merged['work_start_time'] : $def_day['start'] );

            $end = isset( $raw_day['end'] ) && self::is_valid_time_hi( $raw_day['end'] )
                ? $raw_day['end']
                : ( isset( $merged['work_end_time'] ) && self::is_valid_time_hi( $merged['work_end_time'] ) ? $merged['work_end_time'] : $def_day['end'] );

            if ( self::time_to_minutes( $end ) <= self::time_to_minutes( $start ) ) {
                $start = $def_day['start'];
                $end   = $def_day['end'];
            }

            $schedule[ $day ] = array(
                'enabled' => isset( $raw_day['enabled'] ) ? (bool) $raw_day['enabled'] : (bool) $def_day['enabled'],
                'start'   => $start,
                'end'     => $end,
            );
        }
        $merged['schedule'] = $schedule;

        return $merged;
    }

    /**
     * Update settings after sanitization.
     *
     * @param array<string, mixed> $raw Raw input array.
     * @return array<string, mixed> Sanitized saved settings.
     */
    public static function save( $raw ) {
        $clean = self::sanitize( $raw );
        update_option( self::OPTION_KEY, $clean );
        return $clean;
    }

    /**
     * Sanitize settings payload.
     *
     * @param array<string, mixed> $raw Raw input.
     * @return array<string, mixed>
     */
    public static function sanitize( $raw ) {
        $defaults = self::get_defaults();
        $raw      = is_array( $raw ) ? $raw : array();

        $modal_enabled = array_key_exists( 'modal_enabled', $raw ) ? ! empty( $raw['modal_enabled'] ) : true;
        $popup_scope   = isset( $raw['popup_scope'] ) ? sanitize_key( wp_unslash( $raw['popup_scope'] ) ) : '';
        if ( '' === $popup_scope ) {
            if ( array_key_exists( 'popup_enabled', $raw ) && ! empty( $raw['popup_enabled'] ) ) {
                $popup_scope = 'all_pages';
            } else {
                $popup_scope = 'disabled';
            }
        }
        if ( ! in_array( $popup_scope, array( 'landing_page', 'all_pages', 'disabled' ), true ) ) {
            $popup_scope = 'disabled';
        }
        $popup_enabled       = ( 'disabled' !== $popup_scope );
        $popup_delay_seconds = isset( $raw['popup_delay_seconds'] ) ? max( 0, min( 60, (int) $raw['popup_delay_seconds'] ) ) : $defaults['popup_delay_seconds'];

        $popup_title = isset( $raw['popup_title'] ) ? sanitize_text_field( wp_unslash( $raw['popup_title'] ) ) : $defaults['popup_title'];
        if ( '' === trim( $popup_title ) ) {
            $popup_title = $defaults['popup_title'];
        }

        $popup_subtitle = isset( $raw['popup_subtitle'] ) ? sanitize_text_field( wp_unslash( $raw['popup_subtitle'] ) ) : $defaults['popup_subtitle'];
        $contact_phone  = array_key_exists( 'contact_phone', $raw )
            ? trim( preg_replace( '/[^0-9+\-\s()]/', '', sanitize_text_field( wp_unslash( (string) $raw['contact_phone'] ) ) ) )
            : $defaults['contact_phone'];
        $contact_phone  = substr( (string) preg_replace( '/\s+/', ' ', $contact_phone ), 0, 40 );

        $default_status = isset( $raw['default_status'] ) ? sanitize_key( wp_unslash( $raw['default_status'] ) ) : $defaults['default_status'];
        if ( ! in_array( $default_status, array( 'confirmed', 'pending' ), true ) ) {
            $default_status = 'confirmed';
        }

        $timezone = isset( $raw['timezone'] ) ? sanitize_text_field( wp_unslash( $raw['timezone'] ) ) : 'site';
        if ( 'site' !== $timezone && ! self::is_valid_timezone_id( $timezone ) ) {
            $timezone = 'site';
        }

        $work_start_time = isset( $raw['work_start_time'] ) && self::is_valid_time_hi( $raw['work_start_time'] )
            ? $raw['work_start_time']
            : $defaults['work_start_time'];
        $work_end_time = isset( $raw['work_end_time'] ) && self::is_valid_time_hi( $raw['work_end_time'] )
            ? $raw['work_end_time']
            : $defaults['work_end_time'];

        if ( self::time_to_minutes( $work_end_time ) <= self::time_to_minutes( $work_start_time ) ) {
            $work_start_time = $defaults['work_start_time'];
            $work_end_time   = $defaults['work_end_time'];
        }

        // Weekday schedule parsing.
        $schedule     = array();
        $raw_schedule = isset( $raw['schedule'] ) && is_array( $raw['schedule'] ) ? $raw['schedule'] : array();
        $enabled_days = isset( $raw['enabled_weekdays'] ) && is_array( $raw['enabled_weekdays'] )
            ? array_map( 'intval', $raw['enabled_weekdays'] )
            : null;

        for ( $day = 0; $day <= 6; $day++ ) {
            $raw_day = isset( $raw_schedule[ $day ] ) && is_array( $raw_schedule[ $day ] ) ? $raw_schedule[ $day ] : array();

            if ( null !== $enabled_days ) {
                $is_enabled = in_array( $day, $enabled_days, true );
            } else {
                $is_enabled = ! empty( $raw_day['enabled'] );
            }

            $day_start = isset( $raw_day['start'] ) && self::is_valid_time_hi( $raw_day['start'] ) ? $raw_day['start'] : $work_start_time;
            $day_end   = isset( $raw_day['end'] ) && self::is_valid_time_hi( $raw_day['end'] ) ? $raw_day['end'] : $work_end_time;

            if ( self::time_to_minutes( $day_end ) <= self::time_to_minutes( $day_start ) ) {
                $day_start = $work_start_time;
                $day_end   = $work_end_time;
            }

            $schedule[ $day ] = array(
                'enabled' => $is_enabled,
                'start'   => $day_start,
                'end'     => $day_end,
            );
        }

        $duration_minutes = isset( $raw['duration_minutes'] ) ? (int) $raw['duration_minutes'] : $defaults['duration_minutes'];
        if ( $duration_minutes < 10 || $duration_minutes > 240 ) {
            $duration_minutes = $defaults['duration_minutes'];
        }

        $buffer_minutes = isset( $raw['buffer_minutes'] ) ? max( 0, min( 120, (int) $raw['buffer_minutes'] ) ) : $defaults['buffer_minutes'];
        $max_per_day    = isset( $raw['max_bookings_per_day'] ) ? max( 0, min( 100, (int) $raw['max_bookings_per_day'] ) ) : $defaults['max_bookings_per_day'];
        $min_notice     = isset( $raw['min_notice_minutes'] ) ? max( 0, min( 10080, (int) $raw['min_notice_minutes'] ) ) : $defaults['min_notice_minutes'];
        $booking_window = isset( $raw['booking_window_days'] ) ? max( 1, min( 90, (int) $raw['booking_window_days'] ) ) : $defaults['booking_window_days'];

        // Emails
        $notify_visitor          = ! empty( $raw['notify_visitor'] );
        $notify_admin            = ! empty( $raw['notify_admin'] );
        $notify_on_status_change = ! empty( $raw['notify_on_status_change'] );

        $admin_emails_raw = isset( $raw['admin_email'] ) ? sanitize_text_field( wp_unslash( $raw['admin_email'] ) ) : $defaults['admin_email'];
        $valid_emails     = array();
        foreach ( explode( ',', $admin_emails_raw ) as $candidate ) {
            $candidate = sanitize_email( trim( $candidate ) );
            if ( ! empty( $candidate ) && is_email( $candidate ) ) {
                $valid_emails[] = $candidate;
            }
        }
        $admin_email = ! empty( $valid_emails ) ? implode( ', ', array_unique( $valid_emails ) ) : $defaults['admin_email'];

        $from_name = isset( $raw['from_name'] ) ? sanitize_text_field( wp_unslash( $raw['from_name'] ) ) : $defaults['from_name'];
        $from_name = str_replace( array( "\r", "\n" ), '', $from_name );
        if ( '' === trim( $from_name ) ) {
            $from_name = $defaults['from_name'];
        }

        $from_email = isset( $raw['from_email'] ) ? sanitize_email( wp_unslash( $raw['from_email'] ) ) : $defaults['from_email'];
        if ( empty( $from_email ) || ! is_email( $from_email ) ) {
            $from_email = $defaults['from_email'];
        }

        $visitor_subject = isset( $raw['visitor_email_subject'] ) ? sanitize_text_field( wp_unslash( $raw['visitor_email_subject'] ) ) : $defaults['visitor_email_subject'];
        $visitor_subject = str_replace( array( "\r", "\n" ), '', $visitor_subject );
        if ( '' === trim( $visitor_subject ) ) {
            $visitor_subject = $defaults['visitor_email_subject'];
        }

        $admin_subject = isset( $raw['admin_email_subject'] ) ? sanitize_text_field( wp_unslash( $raw['admin_email_subject'] ) ) : $defaults['admin_email_subject'];
        $admin_subject = str_replace( array( "\r", "\n" ), '', $admin_subject );
        if ( '' === trim( $admin_subject ) ) {
            $admin_subject = $defaults['admin_email_subject'];
        }

        $visitor_footer_note = isset( $raw['visitor_email_footer_note'] )
            ? sanitize_textarea_field( wp_unslash( $raw['visitor_email_footer_note'] ) )
            : $defaults['visitor_email_footer_note'];

        return array(
            'modal_enabled'             => $modal_enabled,
            'popup_enabled'             => $popup_enabled,
            'popup_scope'               => $popup_scope,
            'popup_delay_seconds'       => $popup_delay_seconds,
            'popup_title'               => $popup_title,
            'popup_subtitle'            => $popup_subtitle,
            'contact_phone'             => $contact_phone,
            'default_status'            => $default_status,
            'timezone'                  => $timezone,
            'work_start_time'           => $work_start_time,
            'work_end_time'             => $work_end_time,
            'schedule'                  => $schedule,
            'duration_minutes'          => $duration_minutes,
            'buffer_minutes'            => $buffer_minutes,
            'max_bookings_per_day'      => $max_per_day,
            'min_notice_minutes'        => $min_notice,
            'booking_window_days'       => $booking_window,
            'notify_visitor'            => $notify_visitor,
            'notify_admin'              => $notify_admin,
            'notify_on_status_change'   => $notify_on_status_change,
            'admin_email'               => $admin_email,
            'from_name'                 => $from_name,
            'from_email'                => $from_email,
            'visitor_email_subject'     => $visitor_subject,
            'admin_email_subject'       => $admin_subject,
            'visitor_email_footer_note' => $visitor_footer_note,
        );
    }

    /**
     * Resolve configured DateTimeZone, falling back safely to WordPress site timezone.
     *
     * @param array<string, mixed>|null $settings Optional settings array.
     * @return DateTimeZone
     */
    public static function resolve_timezone( $settings = null ) {
        if ( null === $settings ) {
            $settings = self::get_all();
        }

        $tz_setting = isset( $settings['timezone'] ) ? (string) $settings['timezone'] : 'site';

        if ( '' !== $tz_setting && 'site' !== $tz_setting ) {
            try {
                return new DateTimeZone( $tz_setting );
            } catch ( Exception $e ) {
                // Fall back to WP site timezone.
            }
        }

        if ( function_exists( 'wp_timezone' ) ) {
            $wp_tz = wp_timezone();
            if ( $wp_tz instanceof DateTimeZone ) {
                return $wp_tz;
            }
        }

        $wp_tz_str = function_exists( 'wp_timezone_string' ) ? wp_timezone_string() : 'UTC';
        try {
            return new DateTimeZone( $wp_tz_str ? $wp_tz_str : 'UTC' );
        } catch ( Exception $e ) {
            return new DateTimeZone( 'UTC' );
        }
    }

    /**
     * Human-readable timezone label e.g. "Asia/Dhaka (UTC+06:00)".
     *
     * @param DateTimeZone $tz Timezone object.
     * @return string
     */
    public static function get_timezone_label( DateTimeZone $tz ) {
        $now    = new DateTimeImmutable( 'now', $tz );
        $offset = $now->format( 'P' );
        $name   = $tz->getName();

        if ( preg_match( '/^[+-]\d{2}:\d{2}$/', $name ) ) {
            return 'UTC' . $name;
        }

        return sprintf( '%s (UTC%s)', $name, $offset );
    }

    /**
     * Validate HH:MM 24-hour string.
     *
     * @param string $time Time string.
     * @return bool
     */
    public static function is_valid_time_hi( $time ) {
        if ( ! is_string( $time ) || ! preg_match( '/^([01]\d|2[0-3]):([0-5]\d)$/', $time ) ) {
            return false;
        }
        return true;
    }

    /**
     * Convert HH:MM to minutes since midnight.
     *
     * @param string $time Time string.
     * @return int
     */
    public static function time_to_minutes( $time ) {
        if ( ! self::is_valid_time_hi( $time ) ) {
            return 0;
        }
        $parts = explode( ':', $time );
        return ( (int) $parts[0] * 60 ) + (int) $parts[1];
    }

    /**
     * Extract clean website domain hostname (without www. prefix or port).
     *
     * @return string
     */
    public static function get_site_host() {
        $url  = function_exists( 'home_url' ) ? home_url( '/' ) : '';
        $host = $url ? (string) wp_parse_url( $url, PHP_URL_HOST ) : '';
        if ( '' === $host && ! empty( $_SERVER['SERVER_NAME'] ) ) { // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
            $host = (string) $_SERVER['SERVER_NAME'];
        }
        $host = strtolower( trim( $host ) );
        $host = preg_replace( '/^www\./', '', $host );
        $host = preg_replace( '/[^a-z0-9.\-]/', '', $host );

        if ( '' === $host || false === strpos( $host, '.' ) || filter_var( $host, FILTER_VALIDATE_IP ) ) {
            return 'rajtechbd.com';
        }

        return $host;
    }

    /**
     * Check whether an email uses a free webmail provider whose DMARC policy blocks spoofing.
     *
     * @param string $email Email address.
     * @return bool
     */
    public static function is_free_webmail_domain( $email ) {
        $email = strtolower( trim( (string) $email ) );
        $at    = strrpos( $email, '@' );
        if ( false === $at ) {
            return false;
        }
        $domain = substr( $email, $at + 1 );

        static $free_domains = array(
            'gmail.com',
            'googlemail.com',
            'yahoo.com',
            'yahoo.co.uk',
            'yahoo.in',
            'ymail.com',
            'rocketmail.com',
            'outlook.com',
            'hotmail.com',
            'live.com',
            'msn.com',
            'icloud.com',
            'me.com',
            'mac.com',
            'aol.com',
            'proton.me',
            'protonmail.com',
            'gmx.com',
            'mail.com',
        );

        return in_array( $domain, $free_domains, true );
    }

    /**
     * Default domain-aligned sender address for outgoing transactional mail.
     *
     * @return string
     */
    public static function get_default_from_email() {
        $host      = self::get_site_host();
        $admin_raw = sanitize_email( (string) get_option( 'admin_email' ) );

        if ( ! empty( $admin_raw ) && is_email( $admin_raw ) && ! self::is_free_webmail_domain( $admin_raw ) ) {
            $admin_domain = strtolower( substr( strrchr( $admin_raw, '@' ), 1 ) );
            $suffix       = '.' . $host;
            if ( $admin_domain === $host || substr( $admin_domain, -strlen( $suffix ) ) === $suffix ) {
                return $admin_raw;
            }
        }

        $candidate = 'no-reply@' . $host;
        return is_email( $candidate ) ? $candidate : 'no-reply@rajtechbd.com';
    }

    /**
     * Resolve effective DMARC/SPF-aligned From email for wp_mail().
     * Prevents sending From @gmail.com / @yahoo.com etc. via the web server, which causes Spam classification.
     *
     * @param string $configured_from_email Configured from_email setting.
     * @return string
     */
    public static function resolve_sender_email( $configured_from_email = '' ) {
        $candidate = sanitize_email( (string) $configured_from_email );
        if ( empty( $candidate ) || ! is_email( $candidate ) || self::is_free_webmail_domain( $candidate ) ) {
            $candidate = self::get_default_from_email();
        }

        return (string) apply_filters( 'rajtechbd_meeting_resolved_from_email', $candidate, $configured_from_email );
    }

    /**
     * Validate IANA timezone string.
     *
     * @param string $tz Timezone identifier.
     * @return bool
     */
    public static function is_valid_timezone_id( $tz ) {
        static $identifiers = null;
        if ( null === $identifiers ) {
            $identifiers = array_flip( timezone_identifiers_list() );
        }
        return isset( $identifiers[ $tz ] );
    }
}
