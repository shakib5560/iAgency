<?php
/**
 * Meeting Scheduler Email Notifications
 *
 * Sends clean HTML notifications via WordPress's native wp_mail()
 * to visitors and administrators, with configurable templates and strict
 * header-injection protection.
 *
 * @package RajTech_BD
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class RajTechBD_Meeting_Emails {

    /**
     * Plain-text fallback queued for the active wp_mail() call.
     *
     * @var string
     */
    protected static $active_alt_body = '';

    /**
     * Domain-aligned Return-Path envelope sender queued for native PHP mail().
     *
     * @var string
     */
    protected static $active_sender = '';

    /**
     * Last wp_mail_failed WP_Error message caught during dispatch.
     *
     * @var string
     */
    protected static $last_mail_error = '';

    /**
     * Send visitor confirmation and admin notification on new booking.
     *
     * @param array<string, mixed>      $booking  Formatted booking row.
     * @param array<string, mixed>|null $settings Optional settings.
     * @return array<string, bool>
     */
    public static function send_new_booking_notifications( array $booking, $settings = null ) {
        if ( null === $settings ) {
            $settings = RajTechBD_Meeting_Settings::get_all();
        }

        $results = array(
            'visitor' => false,
            'admin'   => false,
        );

        if ( ! empty( $settings['notify_visitor'] ) ) {
            $results['visitor'] = self::send_visitor_confirmation( $booking, $settings );
        }

        if ( ! empty( $settings['notify_admin'] ) ) {
            $results['admin'] = self::send_admin_notification( $booking, $settings );
        }

        return $results;
    }

    /**
     * Send confirmation email to visitor.
     *
     * @param array<string, mixed>      $booking  Formatted booking.
     * @param array<string, mixed>|null $settings Settings.
     * @return bool
     */
    public static function send_visitor_confirmation( array $booking, $settings = null ) {
        if ( null === $settings ) {
            $settings = RajTechBD_Meeting_Settings::get_all();
        }

        $to = isset( $booking['visitor_email'] ) ? sanitize_email( $booking['visitor_email'] ) : '';
        if ( empty( $to ) || ! is_email( $to ) ) {
            return false;
        }

        $site_name = get_bloginfo( 'name' );
        $site_url  = home_url( '/' );
        $subject_tpl = isset( $settings['visitor_email_subject'] ) ? (string) $settings['visitor_email_subject'] : 'Meeting Confirmed: {date} at {time} — {site_name}';
        $subject     = self::sanitize_header_text( self::replace_placeholders( $subject_tpl, $booking, $site_name, $site_url ) );

        $status_label = ( 'pending' === $booking['status'] )
            ? __( 'Pending Confirmation', 'rajtechbd' )
            : __( 'Confirmed', 'rajtechbd' );

        $headline = ( 'pending' === $booking['status'] )
            ? __( 'Your Meeting Request Has Been Received', 'rajtechbd' )
            : __( 'Your Meeting Is Confirmed', 'rajtechbd' );

        $intro = ( 'pending' === $booking['status'] )
            ? __( 'Thank you for scheduling with us. Your meeting slot has been reserved and is awaiting team confirmation.', 'rajtechbd' )
            : __( 'Thank you for booking a meeting with us. Below are your confirmed meeting details:', 'rajtechbd' );

        $footer_note = ! empty( $settings['visitor_email_footer_note'] ) ? (string) $settings['visitor_email_footer_note'] : '';

        $rows = array(
            __( 'Reference', 'rajtechbd' )       => $booking['booking_ref'],
            __( 'Status', 'rajtechbd' )          => $status_label,
            __( 'Date', 'rajtechbd' )            => $booking['date_full_label'],
            __( 'Time', 'rajtechbd' )            => $booking['time_range_label'] . ' (' . $booking['timezone_label'] . ')',
            __( 'Duration', 'rajtechbd' )        => sprintf( __( '%d minutes', 'rajtechbd' ), (int) $booking['duration_minutes'] ),
            __( 'Meeting Subject', 'rajtechbd' ) => $booking['meeting_subject'],
        );
        if ( ! empty( $booking['visitor_phone'] ) ) {
            $rows[ __( 'Contact Number', 'rajtechbd' ) ] = $booking['visitor_phone'];
        }
        $cta = array(
            'label' => sprintf( __( 'Visit %s', 'rajtechbd' ), $site_name ),
            'url'   => $site_url,
        );

        $body      = self::render_email_shell( $headline, $intro, $rows, $footer_note, $cta, $site_name, $site_url, $settings );
        $text_body = self::render_plain_text( $headline, $intro, $rows, $footer_note, $cta, $site_name, $site_url, self::resolve_reply_to_email( $settings ) );
        $reply_to  = self::resolve_reply_to_email( $settings );
        $headers   = self::build_headers( $settings, $reply_to );
        $from_mail = RajTechBD_Meeting_Settings::resolve_sender_email( isset( $settings['from_email'] ) ? $settings['from_email'] : '' );

        return self::send_mail( $to, $subject, $body, $text_body, $headers, $from_mail );
    }

    /**
     * Send notification email to administrator(s).
     *
     * @param array<string, mixed>      $booking  Formatted booking.
     * @param array<string, mixed>|null $settings Settings.
     * @return bool
     */
    public static function send_admin_notification( array $booking, $settings = null ) {
        if ( null === $settings ) {
            $settings = RajTechBD_Meeting_Settings::get_all();
        }

        $admin_raw = isset( $settings['admin_email'] ) ? (string) $settings['admin_email'] : get_option( 'admin_email' );
        $recipients = array();
        foreach ( explode( ',', $admin_raw ) as $addr ) {
            $addr = sanitize_email( trim( $addr ) );
            if ( ! empty( $addr ) && is_email( $addr ) ) {
                $recipients[] = $addr;
            }
        }

        if ( empty( $recipients ) ) {
            return false;
        }

        $site_name   = get_bloginfo( 'name' );
        $site_url    = home_url( '/' );
        $subject_tpl = isset( $settings['admin_email_subject'] ) ? (string) $settings['admin_email_subject'] : 'New Meeting Booked ({ref}): {visitor_email} — {date} at {time}';
        $subject     = self::sanitize_header_text( self::replace_placeholders( $subject_tpl, $booking, $site_name, $site_url ) );

        $admin_link = admin_url( 'admin.php?page=rajtechbd-meetings&booking_id=' . (int) $booking['id'] );
        $headline   = __( 'New Meeting Scheduled', 'rajtechbd' );
        $intro      = __( 'A visitor has booked a new meeting through the website scheduler.', 'rajtechbd' );
        $note       = __( 'You can confirm, reschedule, mark completed, or cancel this booking directly in the Meeting Scheduler dashboard.', 'rajtechbd' );
        $rows       = array(
            __( 'Reference', 'rajtechbd' )       => $booking['booking_ref'],
            __( 'Status', 'rajtechbd' )          => ucfirst( $booking['status'] ),
            __( 'Visitor Email', 'rajtechbd' )   => $booking['visitor_email'],
            __( 'Contact Number', 'rajtechbd' )  => ! empty( $booking['visitor_phone'] ) ? $booking['visitor_phone'] : __( 'Not provided', 'rajtechbd' ),
            __( 'Date', 'rajtechbd' )            => $booking['date_full_label'],
            __( 'Time', 'rajtechbd' )            => $booking['time_range_label'] . ' (' . $booking['timezone_label'] . ')',
            __( 'Duration', 'rajtechbd' )        => sprintf( __( '%d minutes', 'rajtechbd' ), (int) $booking['duration_minutes'] ),
            __( 'Meeting Subject', 'rajtechbd' ) => $booking['meeting_subject'],
            __( 'Booked At', 'rajtechbd' )       => $booking['created_at_label'],
        );
        $cta = array(
            'label' => __( 'Manage in Meeting Scheduler', 'rajtechbd' ),
            'url'   => $admin_link,
        );

        $body      = self::render_email_shell( $headline, $intro, $rows, $note, $cta, $site_name, $site_url, $settings );
        $text_body = self::render_plain_text( $headline, $intro, $rows, $note, $cta, $site_name, $site_url, self::resolve_reply_to_email( $settings ) );
        $headers   = self::build_headers( $settings, $booking['visitor_email'] );
        $from_mail = RajTechBD_Meeting_Settings::resolve_sender_email( isset( $settings['from_email'] ) ? $settings['from_email'] : '' );

        return self::send_mail( $recipients, $subject, $body, $text_body, $headers, $from_mail );
    }

    /**
     * Send visitor update email when admin reschedules or cancels a meeting.
     *
     * @param array<string, mixed>      $booking    Updated booking.
     * @param string                    $event_type 'rescheduled' | 'cancelled' | 'confirmed'.
     * @param array<string, mixed>|null $settings   Optional settings.
     * @return bool
     */
    public static function send_visitor_status_update( array $booking, $event_type, $settings = null ) {
        if ( null === $settings ) {
            $settings = RajTechBD_Meeting_Settings::get_all();
        }

        if ( empty( $settings['notify_on_status_change'] ) ) {
            return false;
        }

        $to = isset( $booking['visitor_email'] ) ? sanitize_email( $booking['visitor_email'] ) : '';
        if ( empty( $to ) || ! is_email( $to ) ) {
            return false;
        }

        $site_name = get_bloginfo( 'name' );
        $site_url  = home_url( '/' );

        if ( 'rescheduled' === $event_type ) {
            $subject  = sprintf( __( 'Meeting Rescheduled (%s): %s at %s — %s', 'rajtechbd' ), $booking['booking_ref'], $booking['date_label'], $booking['time_label'], $site_name );
            $headline = __( 'Your Meeting Has Been Rescheduled', 'rajtechbd' );
            $intro    = __( 'Your meeting schedule has been updated. Please review your new date and time below:', 'rajtechbd' );
        } elseif ( 'cancelled' === $event_type ) {
            $subject  = sprintf( __( 'Meeting Cancelled (%s) — %s', 'rajtechbd' ), $booking['booking_ref'], $site_name );
            $headline = __( 'Meeting Cancelled', 'rajtechbd' );
            $intro    = __( 'Your scheduled meeting below has been cancelled. You are welcome to book a new slot anytime on our website.', 'rajtechbd' );
        } elseif ( 'confirmed' === $event_type ) {
            $subject  = sprintf( __( 'Meeting Confirmed (%s): %s at %s — %s', 'rajtechbd' ), $booking['booking_ref'], $booking['date_label'], $booking['time_label'], $site_name );
            $headline = __( 'Your Meeting Is Confirmed', 'rajtechbd' );
            $intro    = __( 'Your meeting request has been reviewed and confirmed. Details are below:', 'rajtechbd' );
        } else {
            return false;
        }

        $subject = self::sanitize_header_text( $subject );
        $rows    = array(
            __( 'Reference', 'rajtechbd' )       => $booking['booking_ref'],
            __( 'Status', 'rajtechbd' )          => ucfirst( $booking['status'] ),
            __( 'Date', 'rajtechbd' )            => $booking['date_full_label'],
            __( 'Time', 'rajtechbd' )            => $booking['time_range_label'] . ' (' . $booking['timezone_label'] . ')',
            __( 'Meeting Subject', 'rajtechbd' ) => $booking['meeting_subject'],
        );
        if ( ! empty( $booking['visitor_phone'] ) ) {
            $rows[ __( 'Contact Number', 'rajtechbd' ) ] = $booking['visitor_phone'];
        }
        $cta = array(
            'label' => sprintf( __( 'Visit %s', 'rajtechbd' ), $site_name ),
            'url'   => $site_url,
        );

        $body      = self::render_email_shell( $headline, $intro, $rows, '', $cta, $site_name, $site_url, $settings );
        $text_body = self::render_plain_text( $headline, $intro, $rows, '', $cta, $site_name, $site_url, self::resolve_reply_to_email( $settings ) );
        $reply_to  = self::resolve_reply_to_email( $settings );
        $headers   = self::build_headers( $settings, $reply_to );
        $from_mail = RajTechBD_Meeting_Settings::resolve_sender_email( isset( $settings['from_email'] ) ? $settings['from_email'] : '' );

        return self::send_mail( $to, $subject, $body, $text_body, $headers, $from_mail );
    }

    /**
     * Send a test notification email from Admin settings and return diagnostic details.
     *
     * @param string                    $to       Recipient email address.
     * @param array<string, mixed>|null $settings Optional settings.
     * @return array<string, mixed>
     */
    public static function send_test_email( $to, $settings = null ) {
        if ( null === $settings ) {
            $settings = RajTechBD_Meeting_Settings::get_all();
        }

        $to = sanitize_email( $to );
        if ( empty( $to ) || ! is_email( $to ) ) {
            return array(
                'sent'       => false,
                'to'         => '',
                'from_email' => '',
                'error'      => __( 'Invalid recipient email address.', 'rajtechbd' ),
            );
        }

        $site_name = get_bloginfo( 'name' );
        $site_url  = home_url( '/' );
        $from_mail = RajTechBD_Meeting_Settings::resolve_sender_email( isset( $settings['from_email'] ) ? $settings['from_email'] : '' );
        $reply_to  = self::resolve_reply_to_email( $settings );
        $subject   = self::sanitize_header_text( sprintf( __( 'Email Deliverability Test — %s', 'rajtechbd' ), $site_name ) );
        $headline  = __( 'Meeting Scheduler Email Test', 'rajtechbd' );
        $intro     = __( 'This test verifies domain-aligned From headers, Reply-To routing, and multipart plain-text + HTML email formatting.', 'rajtechbd' );
        $rows      = array(
            __( 'From Address', 'rajtechbd' )     => $from_mail,
            __( 'Reply-To Address', 'rajtechbd' ) => $reply_to ? $reply_to : $from_mail,
            __( 'Recipient', 'rajtechbd' )        => $to,
            __( 'MIME Format', 'rajtechbd' )      => 'multipart/alternative (text/plain + text/html)',
            __( 'Site Host', 'rajtechbd' )        => RajTechBD_Meeting_Settings::get_site_host(),
        );
        $note = __( 'If this arrives in Spam, configure authenticated SMTP (such as WP Mail SMTP or FluentSMTP) and verify SPF, DKIM, and DMARC DNS TXT records on your domain.', 'rajtechbd' );
        $cta  = array(
            'label' => __( 'Open Meeting Scheduler', 'rajtechbd' ),
            'url'   => admin_url( 'admin.php?page=rajtechbd-meetings-settings' ),
        );

        $body      = self::render_email_shell( $headline, $intro, $rows, $note, $cta, $site_name, $site_url, $settings );
        $text_body = self::render_plain_text( $headline, $intro, $rows, $note, $cta, $site_name, $site_url, $reply_to );
        $headers   = self::build_headers( $settings, $reply_to );

        $sent = self::send_mail( $to, $subject, $body, $text_body, $headers, $from_mail );

        return array(
            'sent'       => $sent,
            'to'         => $to,
            'from_email' => $from_mail,
            'error'      => self::$last_mail_error,
        );
    }

    /**
     * Dispatch multipart/alternative email via wp_mail() and capture any WP_Error failure.
     *
     * @param string|array<int, string> $to           Recipient(s).
     * @param string                    $subject      Email subject.
     * @param string                    $html_body    HTML body.
     * @param string                    $text_body    Plain-text AltBody.
     * @param array<int, string>        $headers      Headers.
     * @param string                    $sender_email Domain-aligned sender address.
     * @return bool
     */
    protected static function send_mail( $to, $subject, $html_body, $text_body, array $headers, $sender_email ) {
        self::$active_alt_body = (string) $text_body;
        self::$active_sender   = sanitize_email( (string) $sender_email );
        self::$last_mail_error = '';

        add_action( 'phpmailer_init', array( __CLASS__, 'configure_phpmailer' ), 99 );
        add_action( 'wp_mail_failed', array( __CLASS__, 'capture_mail_failed' ), 10 );

        try {
            $sent = (bool) wp_mail( $to, $subject, $html_body, $headers );
        } finally {
            remove_action( 'phpmailer_init', array( __CLASS__, 'configure_phpmailer' ), 99 );
            remove_action( 'wp_mail_failed', array( __CLASS__, 'capture_mail_failed' ), 10 );
            self::$active_alt_body = '';
            self::$active_sender   = '';
        }

        return $sent;
    }

    /**
     * Attach multipart plain-text AltBody and align Return-Path when using PHP native mail().
     *
     * @param object $phpmailer PHPMailer instance passed by phpmailer_init.
     * @return void
     */
    public static function configure_phpmailer( $phpmailer ) {
        if ( ! is_object( $phpmailer ) ) {
            return;
        }

        if ( '' !== self::$active_alt_body ) {
            $phpmailer->AltBody = self::$active_alt_body; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
        }

        if ( '' !== self::$active_sender && is_email( self::$active_sender ) ) {
            $mailer = isset( $phpmailer->Mailer ) ? (string) $phpmailer->Mailer : ''; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
            if ( 'mail' === $mailer ) {
                $phpmailer->Sender = self::$active_sender; // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase
            }
        }
    }

    /**
     * Record detailed PHPMailer/wp_mail failure message for admin test feedback.
     *
     * @param mixed $wp_error WP_Error passed by wp_mail_failed.
     * @return void
     */
    public static function capture_mail_failed( $wp_error ) {
        if ( is_object( $wp_error ) && method_exists( $wp_error, 'get_error_message' ) ) {
            self::$last_mail_error = (string) $wp_error->get_error_message();
        }
    }

    /**
     * Replace template placeholders cleanly.
     *
     * @param string               $template  Subject template.
     * @param array<string, mixed> $booking   Booking row.
     * @param string               $site_name Site title.
     * @param string               $site_url  Home URL.
     * @return string
     */
    protected static function replace_placeholders( $template, array $booking, $site_name, $site_url ) {
        $map = array(
            '{site_name}'     => $site_name,
            '{site_url}'      => $site_url,
            '{ref}'           => $booking['booking_ref'],
            '{date}'          => $booking['date_label'],
            '{time}'          => $booking['time_label'],
            '{timezone}'      => $booking['timezone_label'],
            '{duration}'      => (string) $booking['duration_minutes'] . ' min',
            '{subject}'       => $booking['meeting_subject'],
            '{visitor_email}' => $booking['visitor_email'],
            '{visitor_phone}' => isset( $booking['visitor_phone'] ) ? (string) $booking['visitor_phone'] : '',
            '{status}'        => ucfirst( $booking['status'] ),
        );
        return strtr( $template, $map );
    }

    /**
     * Resolve Reply-To address for outgoing visitor communications.
     *
     * @param array<string, mixed> $settings Settings.
     * @return string
     */
    protected static function resolve_reply_to_email( array $settings ) {
        $configured_from = isset( $settings['from_email'] ) ? sanitize_email( (string) $settings['from_email'] ) : '';
        if ( ! empty( $configured_from ) && is_email( $configured_from ) ) {
            return $configured_from;
        }

        $admin_raw = isset( $settings['admin_email'] ) ? (string) $settings['admin_email'] : '';
        foreach ( explode( ',', $admin_raw ) as $addr ) {
            $addr = sanitize_email( trim( $addr ) );
            if ( ! empty( $addr ) && is_email( $addr ) ) {
                return $addr;
            }
        }

        return RajTechBD_Meeting_Settings::get_default_from_email();
    }

    /**
     * Build safe, domain-aligned email headers.
     *
     * @param array<string, mixed> $settings Settings.
     * @param string               $reply_to Optional Reply-To email.
     * @return array<int, string>
     */
    protected static function build_headers( array $settings, $reply_to = '' ) {
        $headers   = array( 'Content-Type: text/html; charset=UTF-8' );
        $from_name = self::sanitize_header_text( isset( $settings['from_name'] ) ? $settings['from_name'] : get_bloginfo( 'name' ) );
        $from_mail = RajTechBD_Meeting_Settings::resolve_sender_email( isset( $settings['from_email'] ) ? $settings['from_email'] : '' );

        if ( ! empty( $from_mail ) && is_email( $from_mail ) ) {
            $headers[] = $from_name ? sprintf( 'From: %s <%s>', $from_name, $from_mail ) : sprintf( 'From: %s', $from_mail );
        }

        $reply_to = sanitize_email( $reply_to );
        if ( ! empty( $reply_to ) && is_email( $reply_to ) && strtolower( $reply_to ) !== strtolower( $from_mail ) ) {
            $headers[] = 'Reply-To: ' . self::sanitize_header_text( $reply_to );
        }

        return $headers;
    }

    /**
     * Strip CR/LF/NULL bytes to prevent email header injection.
     *
     * @param string $value Raw string.
     * @return string
     */
    protected static function sanitize_header_text( $value ) {
        return trim( str_replace( array( "\r", "\n", "\0" ), '', (string) $value ) );
    }

    /**
     * Render structured plain-text version (AltBody) so wp_mail sends multipart/alternative.
     *
     * @param string               $headline      Email headline.
     * @param string               $intro         Intro paragraph.
     * @param array<string,string> $rows          Key => value rows.
     * @param string               $footer_note   Optional note.
     * @param array<string,string> $cta           Optional CTA.
     * @param string               $site_name     Site name.
     * @param string               $site_url      Site URL.
     * @param string               $contact_email Contact/reply email.
     * @return string
     */
    protected static function render_plain_text( $headline, $intro, array $rows, $footer_note, array $cta, $site_name, $site_url, $contact_email ) {
        $lines   = array();
        $lines[] = (string) $site_name;
        $lines[] = (string) $headline;
        $lines[] = str_repeat( '-', min( 56, max( 20, strlen( (string) $headline ) ) ) );
        $lines[] = '';
        $lines[] = (string) $intro;
        $lines[] = '';

        foreach ( $rows as $label => $value ) {
            $lines[] = $label . ': ' . $value;
        }

        if ( '' !== trim( (string) $footer_note ) ) {
            $lines[] = '';
            $lines[] = trim( (string) $footer_note );
        }

        if ( ! empty( $cta['url'] ) && ! empty( $cta['label'] ) ) {
            $lines[] = '';
            $lines[] = $cta['label'] . ': ' . $cta['url'];
        }

        $lines[] = '';
        $lines[] = '--';
        $lines[] = $site_name . ' | ' . $site_url;
        if ( ! empty( $contact_email ) ) {
            $lines[] = __( 'Contact:', 'rajtechbd' ) . ' ' . $contact_email;
        }

        return implode( "\n", $lines );
    }

    /**
     * Render clean HTML email layout consistent with site identity.
     *
     * @param string               $headline    Email headline.
     * @param string               $intro       Intro paragraph.
     * @param array<string,string> $rows        Key => value table rows.
     * @param string               $footer_note Additional note.
     * @param array<string,string> $cta         CTA label & url.
     * @param string               $site_name   Website name.
     * @param string               $site_url    Website URL.
     * @param array<string, mixed> $settings    Settings.
     * @return string
     */
    protected static function render_email_shell( $headline, $intro, array $rows, $footer_note, array $cta, $site_name, $site_url, array $settings ) {
        $rows_html = '';
        foreach ( $rows as $label => $value ) {
            $rows_html .= '<tr>'
                . '<td style="padding:10px 14px;border-bottom:1px solid #E2E8F0;color:#64748B;font-size:13px;font-weight:600;width:155px;vertical-align:top;">' . esc_html( $label ) . '</td>'
                . '<td style="padding:10px 14px;border-bottom:1px solid #E2E8F0;color:#0F172A;font-size:14px;font-weight:600;vertical-align:top;">' . esc_html( $value ) . '</td>'
                . '</tr>';
        }

        $note_html = '';
        if ( '' !== trim( $footer_note ) ) {
            $note_html = '<p style="margin:20px 0 0;padding:14px 16px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;color:#475569;font-size:13px;line-height:1.6;">'
                . nl2br( esc_html( $footer_note ) )
                . '</p>';
        }

        $cta_html = '';
        if ( ! empty( $cta['url'] ) && ! empty( $cta['label'] ) ) {
            $cta_html = '<div style="margin-top:24px;">'
                . '<a href="' . esc_url( $cta['url'] ) . '" style="display:inline-block;padding:11px 20px;background:#0F172A;color:#FFFFFF;text-decoration:none;font-size:13px;font-weight:700;border-radius:6px;">'
                . esc_html( $cta['label'] )
                . '</a>'
                . '</div>';
        }

        $contact_email = self::resolve_reply_to_email( $settings );

        return '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"><title>' . esc_html( $headline ) . '</title></head><body style="margin:0;padding:24px 12px;background-color:#F8FAFC;font-family:-apple-system,BlinkMacSystemFont,\'Segoe UI\',Roboto,Helvetica,Arial,sans-serif;color:#0F172A;">'
            . '<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="max-width:600px;margin:0 auto;background:#FFFFFF;border:1px solid #E2E8F0;border-radius:10px;overflow:hidden;">'
            . '<tr><td style="background:#0B1528;padding:20px 28px;border-bottom:3px solid #0284C7;">'
            . '<div style="color:#94A3B8;font-size:11px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;margin-bottom:4px;">' . esc_html( $site_name ) . '</div>'
            . '<div style="color:#FFFFFF;font-size:19px;font-weight:700;">' . esc_html( $headline ) . '</div>'
            . '</td></tr>'
            . '<tr><td style="padding:26px 28px;">'
            . '<p style="margin:0 0 18px;color:#475569;font-size:14px;line-height:1.6;">' . esc_html( $intro ) . '</p>'
            . '<table role="presentation" cellpadding="0" cellspacing="0" width="100%" style="border-collapse:collapse;border:1px solid #E2E8F0;border-radius:8px;">'
            . $rows_html
            . '</table>'
            . $note_html
            . $cta_html
            . '</td></tr>'
            . '<tr><td style="padding:16px 28px;background:#F8FAFC;border-top:1px solid #E2E8F0;font-size:12px;color:#64748B;line-height:1.5;">'
            . '<strong>' . esc_html( $site_name ) . '</strong> &bull; <a href="' . esc_url( $site_url ) . '" style="color:#0284C7;text-decoration:none;">' . esc_html( $site_url ) . '</a><br>'
            . esc_html__( 'Contact:', 'rajtechbd' ) . ' <a href="mailto:' . esc_attr( $contact_email ) . '" style="color:#0284C7;text-decoration:none;">' . esc_html( $contact_email ) . '</a>'
            . '</td></tr>'
            . '</table></body></html>';
    }
}
