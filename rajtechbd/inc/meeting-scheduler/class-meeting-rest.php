<?php
/**
 * Meeting Scheduler REST API & AJAX / Form Fallback Endpoints
 *
 * Provides public availability & booking endpoints (REST + admin-ajax + admin-post fallback)
 * and capability-gated administrative endpoints for calendar views, filtering,
 * rescheduling, status updates, and deletion.
 *
 * @package RajTech_BD
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class RajTechBD_Meeting_REST {

    const NAMESPACE_V1 = 'rajtechbd/v1';

    /**
     * Hook REST routes, AJAX actions, and non-JS POST fallback handlers.
     *
     * @return void
     */
    public static function register_hooks() {
        add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );

        // Public AJAX fallbacks (when REST API is disabled by security plugins).
        add_action( 'wp_ajax_rajtechbd_meeting_availability', array( __CLASS__, 'ajax_public_availability' ) );
        add_action( 'wp_ajax_nopriv_rajtechbd_meeting_availability', array( __CLASS__, 'ajax_public_availability' ) );
        add_action( 'wp_ajax_rajtechbd_book_meeting', array( __CLASS__, 'ajax_public_book' ) );
        add_action( 'wp_ajax_nopriv_rajtechbd_book_meeting', array( __CLASS__, 'ajax_public_book' ) );

        // Non-JS progressive enhancement fallback via admin-post.php.
        add_action( 'admin_post_rajtechbd_book_meeting_fallback', array( __CLASS__, 'handle_non_js_booking_post' ) );
        add_action( 'admin_post_nopriv_rajtechbd_book_meeting_fallback', array( __CLASS__, 'handle_non_js_booking_post' ) );

        // Admin AJAX fallback.
        add_action( 'wp_ajax_rajtechbd_admin_meeting_dispatch', array( __CLASS__, 'ajax_admin_dispatch' ) );
    }

    /**
     * Register all REST API routes.
     *
     * @return void
     */
    public static function register_routes() {
        // Public: 7-day availability.
        register_rest_route(
            self::NAMESPACE_V1,
            '/meetings/availability',
            array(
                'methods'             => 'GET',
                'callback'            => array( __CLASS__, 'rest_public_availability' ),
                'permission_callback' => '__return_true',
            )
        );

        // Public: Submit meeting booking.
        register_rest_route(
            self::NAMESPACE_V1,
            '/meetings/book',
            array(
                'methods'             => 'POST',
                'callback'            => array( __CLASS__, 'rest_public_book' ),
                'permission_callback' => '__return_true',
            )
        );

        // Admin: Dynamic calendar views (upcoming, day, week, month).
        register_rest_route(
            self::NAMESPACE_V1,
            '/admin/meetings/calendar',
            array(
                'methods'             => 'GET',
                'callback'            => array( __CLASS__, 'rest_admin_calendar' ),
                'permission_callback' => array( __CLASS__, 'check_admin_permission' ),
            )
        );

        // Admin: Paginated & filtered bookings list.
        register_rest_route(
            self::NAMESPACE_V1,
            '/admin/meetings',
            array(
                'methods'             => 'GET',
                'callback'            => array( __CLASS__, 'rest_admin_list' ),
                'permission_callback' => array( __CLASS__, 'check_admin_permission' ),
            )
        );

        // Admin: Day timeline / reschedule slot picker.
        register_rest_route(
            self::NAMESPACE_V1,
            '/admin/meetings/slots',
            array(
                'methods'             => 'GET',
                'callback'            => array( __CLASS__, 'rest_admin_slots' ),
                'permission_callback' => array( __CLASS__, 'check_admin_permission' ),
            )
        );

        // Admin: Update status.
        register_rest_route(
            self::NAMESPACE_V1,
            '/admin/meetings/(?P<id>\d+)/status',
            array(
                'methods'             => 'POST',
                'callback'            => array( __CLASS__, 'rest_admin_update_status' ),
                'permission_callback' => array( __CLASS__, 'check_admin_permission' ),
            )
        );

        // Admin: Reschedule booking.
        register_rest_route(
            self::NAMESPACE_V1,
            '/admin/meetings/(?P<id>\d+)/reschedule',
            array(
                'methods'             => 'POST',
                'callback'            => array( __CLASS__, 'rest_admin_reschedule' ),
                'permission_callback' => array( __CLASS__, 'check_admin_permission' ),
            )
        );

        // Admin: Save internal notes.
        register_rest_route(
            self::NAMESPACE_V1,
            '/admin/meetings/(?P<id>\d+)/notes',
            array(
                'methods'             => 'POST',
                'callback'            => array( __CLASS__, 'rest_admin_update_notes' ),
                'permission_callback' => array( __CLASS__, 'check_admin_permission' ),
            )
        );

        // Admin: Delete booking.
        register_rest_route(
            self::NAMESPACE_V1,
            '/admin/meetings/(?P<id>\d+)',
            array(
                'methods'             => 'DELETE',
                'callback'            => array( __CLASS__, 'rest_admin_delete' ),
                'permission_callback' => array( __CLASS__, 'check_admin_permission' ),
            )
        );

        // Admin: POST alias for delete (for hosts blocking HTTP DELETE).
        register_rest_route(
            self::NAMESPACE_V1,
            '/admin/meetings/(?P<id>\d+)/delete',
            array(
                'methods'             => 'POST',
                'callback'            => array( __CLASS__, 'rest_admin_delete' ),
                'permission_callback' => array( __CLASS__, 'check_admin_permission' ),
            )
        );

        // Admin: Bulk cancel meetings (selected IDs or all active upcoming).
        register_rest_route(
            self::NAMESPACE_V1,
            '/admin/meetings/bulk-cancel',
            array(
                'methods'             => 'POST',
                'callback'            => array( __CLASS__, 'rest_admin_bulk_cancel' ),
                'permission_callback' => array( __CLASS__, 'check_admin_permission' ),
            )
        );

        // Admin: Bulk delete meetings.
        register_rest_route(
            self::NAMESPACE_V1,
            '/admin/meetings/bulk-delete',
            array(
                'methods'             => 'POST',
                'callback'            => array( __CLASS__, 'rest_admin_bulk_delete' ),
                'permission_callback' => array( __CLASS__, 'check_admin_permission' ),
            )
        );
    }

    /**
     * Capability check for admin endpoints.
     *
     * @return bool
     */
    public static function check_admin_permission() {
        return current_user_can( 'manage_options' );
    }

    /**
     * Public GET availability REST callback.
     *
     * @return WP_REST_Response
     */
    public static function rest_public_availability() {
        $data     = RajTechBD_Meeting_Availability::get_7_day_availability();
        $response = new WP_REST_Response(
            array(
                'success'      => true,
                'availability' => $data,
            ),
            200
        );
        $response->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
        $response->header( 'Pragma', 'no-cache' );
        return $response;
    }

    /**
     * Public POST booking REST callback.
     *
     * @param WP_REST_Request $request Request.
     * @return WP_REST_Response
     */
    public static function rest_public_book( WP_REST_Request $request ) {
        $params = $request->get_json_params();
        if ( ! is_array( $params ) || empty( $params ) ) {
            $params = $request->get_params();
        }

        $result   = self::process_public_booking_request( is_array( $params ) ? $params : array() );
        $response = new WP_REST_Response( $result['body'], $result['status'] );
        $response->header( 'Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0' );
        return $response;
    }

    /**
     * Public AJAX availability callback.
     *
     * @return void
     */
    public static function ajax_public_availability() {
        nocache_headers();
        wp_send_json(
            array(
                'success'      => true,
                'availability' => RajTechBD_Meeting_Availability::get_7_day_availability(),
            ),
            200
        );
    }

    /**
     * Public AJAX booking callback.
     *
     * @return void
     */
    public static function ajax_public_book() {
        nocache_headers();
        $raw_input = file_get_contents( 'php://input' );
        $params    = array();
        if ( is_string( $raw_input ) && '' !== trim( $raw_input ) ) {
            $decoded = json_decode( $raw_input, true );
            if ( is_array( $decoded ) ) {
                $params = $decoded;
            }
        }
        if ( empty( $params ) ) {
            $params = $_POST; // phpcs:ignore WordPress.Security.NonceVerification.Missing
        }

        $result = self::process_public_booking_request( is_array( $params ) ? $params : array() );
        wp_send_json( $result['body'], $result['status'] );
    }

    /**
     * Core shared public booking processor (nonce, anti-spam, rate-limit, atomic DB insert, email dispatch).
     *
     * @param array<string, mixed> $params Submitted fields.
     * @return array{status:int, body:array<string, mixed>}
     */
    public static function process_public_booking_request( array $params ) {
        // 1. Nonce verification.
        $nonce = isset( $params['nonce'] ) ? sanitize_text_field( wp_unslash( (string) $params['nonce'] ) ) : '';
        if ( empty( $nonce ) || ! wp_verify_nonce( $nonce, 'rajtechbd_meeting_booking' ) ) {
            return array(
                'status' => 403,
                'body'   => array(
                    'success' => false,
                    'code'    => 'invalid_nonce',
                    'message' => __( 'Your security token expired. Please refresh the page and try again.', 'rajtechbd' ),
                ),
            );
        }

        // 2. Same-origin verification if Origin header is present.
        if ( ! empty( $_SERVER['HTTP_ORIGIN'] ) ) {
            $origin_host = wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['HTTP_ORIGIN'] ) ), PHP_URL_HOST );
            $site_host   = wp_parse_url( home_url( '/' ), PHP_URL_HOST );
            if ( $origin_host && $site_host && strtolower( $origin_host ) !== strtolower( $site_host ) ) {
                return array(
                    'status' => 403,
                    'body'   => array(
                        'success' => false,
                        'code'    => 'origin_mismatch',
                        'message' => __( 'Cross-origin booking requests are not permitted.', 'rajtechbd' ),
                    ),
                );
            }
        }

        // 3. Honeypot anti-spam check.
        $honeypot = isset( $params['company_website'] ) ? trim( (string) $params['company_website'] ) : '';
        if ( '' !== $honeypot ) {
            return array(
                'status' => 400,
                'body'   => array(
                    'success' => false,
                    'code'    => 'spam_detected',
                    'message' => __( 'Submission could not be verified.', 'rajtechbd' ),
                ),
            );
        }

        // 4. Lightweight hashed-IP rate limiting (without storing raw IP in DB).
        $ip_raw   = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) wp_unslash( $_SERVER['REMOTE_ADDR'] ) : 'unknown';
        $rate_key = 'rajtechbd_mtg_rl_' . md5( $ip_raw . wp_salt( 'nonce' ) );
        $attempts = (int) get_transient( $rate_key );
        if ( $attempts >= 15 ) {
            return array(
                'status' => 429,
                'body'   => array(
                    'success' => false,
                    'code'    => 'rate_limited',
                    'message' => __( 'Too many booking attempts. Please wait a few minutes before trying again.', 'rajtechbd' ),
                ),
            );
        }
        set_transient( $rate_key, $attempts + 1, 10 * MINUTE_IN_SECONDS );

        // 5. Attempt atomic booking creation.
        $created = RajTechBD_Meeting_DB::create_booking( $params, false );

        if ( is_wp_error( $created ) ) {
            $err_data   = $created->get_error_data();
            $status     = is_array( $err_data ) && isset( $err_data['status'] ) ? (int) $err_data['status'] : 400;
            $field      = is_array( $err_data ) && isset( $err_data['field'] ) ? (string) $err_data['field'] : '';
            $error_code = $created->get_error_code();

            $body = array(
                'success' => false,
                'code'    => $error_code,
                'field'   => $field,
                'message' => $created->get_error_message(),
            );

            // Always return refreshed availability on slot/conflict/window errors.
            if ( in_array( $error_code, array( 'slot_conflict', 'day_full', 'duplicate_booking', 'insufficient_notice', 'invalid_slot', 'past_date', 'outside_window' ), true ) ) {
                $body['availability'] = RajTechBD_Meeting_Availability::get_7_day_availability();
            }

            return array(
                'status' => $status,
                'body'   => $body,
            );
        }

        // 6. Send emails asynchronously after DB commit (never roll back booking if mail fails).
        RajTechBD_Meeting_Emails::send_new_booking_notifications( $created );

        return array(
            'status' => 201,
            'body'   => array(
                'success'      => true,
                'message'      => __( 'Your meeting has been scheduled successfully.', 'rajtechbd' ),
                'booking'      => $created,
                'availability' => RajTechBD_Meeting_Availability::get_7_day_availability(),
            ),
        );
    }

    /**
     * Non-JS form POST fallback handler via admin-post.php.
     *
     * @return void
     */
    public static function handle_non_js_booking_post() {
        $redirect = wp_get_referer();
        if ( ! $redirect ) {
            $redirect = home_url( '/' );
        }
        $redirect = remove_query_arg( array( 'meeting_booking', 'meeting_msg', 'meeting_ref' ), $redirect );

        $nonce = isset( $_POST['rajtechbd_meeting_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['rajtechbd_meeting_nonce'] ) ) : '';
        if ( ! wp_verify_nonce( $nonce, 'rajtechbd_meeting_booking' ) ) {
            wp_safe_redirect( add_query_arg( array(
                'meeting_booking' => 'error',
                'meeting_msg'     => rawurlencode( __( 'Security check failed. Please refresh and try again.', 'rajtechbd' ) ),
            ), $redirect ) );
            exit;
        }

        $payload = array(
            'nonce'           => $nonce,
            'visitor_email'   => isset( $_POST['visitor_email'] ) ? wp_unslash( $_POST['visitor_email'] ) : '',
            'visitor_phone'   => isset( $_POST['visitor_phone'] ) ? wp_unslash( $_POST['visitor_phone'] ) : '',
            'meeting_date'    => isset( $_POST['meeting_date'] ) ? wp_unslash( $_POST['meeting_date'] ) : '',
            'start_time'      => isset( $_POST['start_time'] ) ? wp_unslash( $_POST['start_time'] ) : '',
            'meeting_subject' => isset( $_POST['meeting_subject'] ) ? wp_unslash( $_POST['meeting_subject'] ) : '',
            'company_website' => isset( $_POST['company_website'] ) ? wp_unslash( $_POST['company_website'] ) : '',
        );

        $result = self::process_public_booking_request( $payload );

        if ( ! empty( $result['body']['success'] ) && ! empty( $result['body']['booking'] ) ) {
            $booking = $result['body']['booking'];
            wp_safe_redirect( add_query_arg( array(
                'meeting_booking' => 'success',
                'meeting_ref'     => rawurlencode( $booking['booking_ref'] ),
                'meeting_msg'     => rawurlencode(
                    sprintf(
                        __( 'Meeting scheduled for %1$s at %2$s (%3$s). Confirmation sent to %4$s.', 'rajtechbd' ),
                        $booking['date_label'],
                        $booking['time_label'],
                        $booking['timezone_label'],
                        $booking['visitor_email']
                    )
                ),
            ), $redirect ) );
            exit;
        }

        $msg = ! empty( $result['body']['message'] ) ? $result['body']['message'] : __( 'Could not complete booking.', 'rajtechbd' );
        wp_safe_redirect( add_query_arg( array(
            'meeting_booking' => 'error',
            'meeting_msg'     => rawurlencode( $msg ),
        ), $redirect ) );
        exit;
    }

    /**
     * Admin REST: Calendar data for upcoming, day, week, and month views.
     *
     * @param WP_REST_Request $request Request.
     * @return WP_REST_Response
     */
    public static function rest_admin_calendar( WP_REST_Request $request ) {
        $view   = sanitize_key( (string) $request->get_param( 'view' ) );
        $date   = sanitize_text_field( (string) $request->get_param( 'date' ) );
        $status = sanitize_key( (string) $request->get_param( 'status' ) );

        $data = self::build_admin_calendar_payload( $view, $date, $status );
        return new WP_REST_Response( array( 'success' => true, 'calendar' => $data ), 200 );
    }

    /**
     * Build calendar payload (used by both REST and initial admin page bootstrap).
     *
     * @param string $view   upcoming | day | week | month.
     * @param string $date   Anchor Y-m-d date.
     * @param string $status Filter: all | active | pending | confirmed | completed | cancelled.
     * @return array<string, mixed>
     */
    public static function build_admin_calendar_payload( $view = 'upcoming', $date = '', $status = 'active' ) {
        if ( ! in_array( $view, array( 'upcoming', 'day', 'week', 'month' ), true ) ) {
            $view = 'upcoming';
        }
        if ( ! in_array( $status, array( 'all', 'active', 'pending', 'confirmed', 'completed', 'cancelled' ), true ) ) {
            $status = 'active';
        }

        $settings  = RajTechBD_Meeting_Settings::get_all();
        $tz        = RajTechBD_Meeting_Settings::resolve_timezone( $settings );
        $utc_tz    = new DateTimeZone( 'UTC' );
        $now_utc   = new DateTimeImmutable( 'now', $utc_tz );
        $now_local = $now_utc->setTimezone( $tz );
        $today_ymd = $now_local->format( 'Y-m-d' );

        $anchor_dt = RajTechBD_Meeting_Availability::parse_local_date( $date, $tz );
        if ( ! $anchor_dt ) {
            $anchor_dt = DateTimeImmutable::createFromFormat( '!Y-m-d H:i:s', $today_ymd . ' 00:00:00', $tz );
        }
        $anchor_ymd = $anchor_dt->format( 'Y-m-d' );

        $include_cancelled = in_array( $status, array( 'all', 'cancelled' ), true );
        $counts            = RajTechBD_Meeting_DB::get_status_counts( $tz );

        $payload = array(
            'view'             => $view,
            'anchor_date'      => $anchor_ymd,
            'today_date'       => $today_ymd,
            'status_filter'    => $status,
            'timezone_label'   => RajTechBD_Meeting_Settings::get_timezone_label( $tz ),
            'duration_minutes' => (int) $settings['duration_minutes'],
            'buffer_minutes'   => (int) $settings['buffer_minutes'],
            'counts'           => $counts,
            'period_label'     => '',
            'prev_date'        => $anchor_ymd,
            'next_date'        => $anchor_ymd,
        );

        if ( 'upcoming' === $view ) {
            $start_utc = $now_utc->modify( '-30 minutes' )->format( 'Y-m-d H:i:s' );
            $end_utc   = $now_utc->modify( '+90 days' )->format( 'Y-m-d H:i:s' );
            $raw       = RajTechBD_Meeting_DB::get_active_bookings_in_utc_range( $start_utc, $end_utc, $include_cancelled );
            $items     = self::filter_and_format_rows( $raw, $status, $tz );

            $tomorrow_ymd  = $now_local->modify( '+1 day' )->format( 'Y-m-d' );
            $week_end_ymd  = $now_local->modify( '+7 days' )->format( 'Y-m-d' );

            $groups = array(
                'today'      => array( 'label' => __( 'Today', 'rajtechbd' ), 'items' => array() ),
                'tomorrow'   => array( 'label' => __( 'Tomorrow', 'rajtechbd' ), 'items' => array() ),
                'this_week'  => array( 'label' => __( 'Next 7 Days', 'rajtechbd' ), 'items' => array() ),
                'later'      => array( 'label' => __( 'Later Upcoming', 'rajtechbd' ), 'items' => array() ),
            );

            foreach ( $items as $item ) {
                $d = $item['meeting_date'];
                if ( $d === $today_ymd ) {
                    $groups['today']['items'][] = $item;
                } elseif ( $d === $tomorrow_ymd ) {
                    $groups['tomorrow']['items'][] = $item;
                } elseif ( $d <= $week_end_ymd ) {
                    $groups['this_week']['items'][] = $item;
                } else {
                    $groups['later']['items'][] = $item;
                }
            }

            $payload['period_label'] = __( 'Upcoming Schedule', 'rajtechbd' );
            $payload['groups']       = array_values( $groups );
            $payload['items']        = $items;
        } elseif ( 'day' === $view ) {
            $timeline = RajTechBD_Meeting_Availability::get_admin_day_timeline( $anchor_ymd, 0, $settings );

            // Also include cancelled rows for day if filter asks for all/cancelled.
            if ( $include_cancelled ) {
                $d_start_utc = $anchor_dt->setTimezone( $utc_tz )->format( 'Y-m-d H:i:s' );
                $d_end_utc   = $anchor_dt->modify( '+1 day' )->setTimezone( $utc_tz )->format( 'Y-m-d H:i:s' );
                $all_day     = RajTechBD_Meeting_DB::get_active_bookings_in_utc_range( $d_start_utc, $d_end_utc, true );
                $timeline['all_day_bookings'] = self::filter_and_format_rows( $all_day, $status, $tz );
            } else {
                $timeline['all_day_bookings'] = self::filter_and_format_rows_already_formatted( $timeline['day_bookings'], $status );
            }

            $payload['period_label'] = $anchor_dt->format( 'l, F j, Y' );
            $payload['prev_date']    = $anchor_dt->modify( '-1 day' )->format( 'Y-m-d' );
            $payload['next_date']    = $anchor_dt->modify( '+1 day' )->format( 'Y-m-d' );
            $payload['day_timeline'] = $timeline;
        } elseif ( 'week' === $view ) {
            // Start week on Sunday (weekday 0) matching schedule table.
            $w_num      = (int) $anchor_dt->format( 'w' );
            $week_start = $anchor_dt->modify( '-' . $w_num . ' days' );
            $week_end   = $week_start->modify( '+7 days' );

            $range_start_utc = $week_start->setTimezone( $utc_tz )->modify( '-120 minutes' )->format( 'Y-m-d H:i:s' );
            $range_end_utc   = $week_end->setTimezone( $utc_tz )->modify( '+120 minutes' )->format( 'Y-m-d H:i:s' );
            $raw             = RajTechBD_Meeting_DB::get_active_bookings_in_utc_range( $range_start_utc, $range_end_utc, $include_cancelled );
            $formatted_all   = self::filter_and_format_rows( $raw, $status, $tz );

            // Active bounds for open slot computation (only non-cancelled).
            $active_bounds = self::extract_active_bounds( $raw, $utc_tz );

            $days = array();
            for ( $i = 0; $i < 7; $i++ ) {
                $d_obj     = $week_start->modify( '+' . $i . ' days' );
                $d_ymd     = $d_obj->format( 'Y-m-d' );
                $d_sched   = RajTechBD_Meeting_Availability::get_day_schedule( $d_ymd, $settings, $tz );
                $open_cnt  = self::count_open_slots_for_day( $d_ymd, $settings, $tz, $active_bounds );
                $day_items = array_values(
                    array_filter(
                        $formatted_all,
                        function ( $item ) use ( $d_ymd ) {
                            return $item['meeting_date'] === $d_ymd;
                        }
                    )
                );

                $days[] = array(
                    'date'             => $d_ymd,
                    'weekday_short'    => $d_obj->format( 'D' ),
                    'day_num'          => $d_obj->format( 'j' ),
                    'month_short'      => $d_obj->format( 'M' ),
                    'is_today'         => ( $d_ymd === $today_ymd ),
                    'enabled'          => $d_sched['enabled'],
                    'open_slots_count' => $open_cnt,
                    'bookings'         => $day_items,
                );
            }

            $week_last                = $week_start->modify( '+6 days' );
            $payload['period_label'] = $week_start->format( 'M j' ) . ' – ' . $week_last->format( 'M j, Y' );
            $payload['prev_date']    = $week_start->modify( '-7 days' )->format( 'Y-m-d' );
            $payload['next_date']    = $week_start->modify( '+7 days' )->format( 'Y-m-d' );
            $payload['days']         = $days;
        } else {
            // Month view.
            $month_first = DateTimeImmutable::createFromFormat( '!Y-m-d H:i:s', $anchor_dt->format( 'Y-m' ) . '-01 00:00:00', $tz );
            $start_pad   = (int) $month_first->format( 'w' );
            $grid_start  = $month_first->modify( '-' . $start_pad . ' days' );
            $days_in_mon = (int) $month_first->format( 't' );
            $total_cells = ( $start_pad + $days_in_mon > 35 ) ? 42 : 35;
            $grid_end    = $grid_start->modify( '+' . $total_cells . ' days' );

            $range_start_utc = $grid_start->setTimezone( $utc_tz )->modify( '-120 minutes' )->format( 'Y-m-d H:i:s' );
            $range_end_utc   = $grid_end->setTimezone( $utc_tz )->modify( '+120 minutes' )->format( 'Y-m-d H:i:s' );
            $raw             = RajTechBD_Meeting_DB::get_active_bookings_in_utc_range( $range_start_utc, $range_end_utc, $include_cancelled );
            $formatted_all   = self::filter_and_format_rows( $raw, $status, $tz );
            $active_bounds   = self::extract_active_bounds( $raw, $utc_tz );

            $by_date = array();
            foreach ( $formatted_all as $item ) {
                $by_date[ $item['meeting_date'] ][] = $item;
            }

            $target_month = $month_first->format( 'Y-m' );
            $cells        = array();
            for ( $i = 0; $i < $total_cells; $i++ ) {
                $d_obj    = $grid_start->modify( '+' . $i . ' days' );
                $d_ymd    = $d_obj->format( 'Y-m-d' );
                $d_sched  = RajTechBD_Meeting_Availability::get_day_schedule( $d_ymd, $settings, $tz );
                $open_cnt = self::count_open_slots_for_day( $d_ymd, $settings, $tz, $active_bounds );

                $cells[] = array(
                    'date'             => $d_ymd,
                    'day_num'          => $d_obj->format( 'j' ),
                    'weekday_short'    => $d_obj->format( 'D' ),
                    'in_month'         => ( $d_obj->format( 'Y-m' ) === $target_month ),
                    'is_today'         => ( $d_ymd === $today_ymd ),
                    'is_past'          => ( $d_ymd < $today_ymd ),
                    'enabled'          => $d_sched['enabled'],
                    'open_slots_count' => $open_cnt,
                    'bookings'         => isset( $by_date[ $d_ymd ] ) ? $by_date[ $d_ymd ] : array(),
                );
            }

            $payload['period_label'] = $month_first->format( 'F Y' );
            $payload['prev_date']    = $month_first->modify( '-1 month' )->format( 'Y-m-d' );
            $payload['next_date']    = $month_first->modify( '+1 month' )->format( 'Y-m-d' );
            $payload['days']         = $cells;
        }

        return $payload;
    }

    /**
     * Admin REST: Filtered & paginated bookings list.
     *
     * @param WP_REST_Request $request Request.
     * @return WP_REST_Response
     */
    public static function rest_admin_list( WP_REST_Request $request ) {
        $result = RajTechBD_Meeting_DB::query_bookings(
            array(
                'status'    => $request->get_param( 'status' ),
                'date'      => $request->get_param( 'date' ),
                'date_from' => $request->get_param( 'date_from' ),
                'date_to'   => $request->get_param( 'date_to' ),
                'email'     => $request->get_param( 'email' ),
                'search'    => $request->get_param( 'search' ),
                'page'      => $request->get_param( 'page' ),
                'per_page'  => $request->get_param( 'per_page' ),
            )
        );
        return new WP_REST_Response( array( 'success' => true, 'data' => $result ), 200 );
    }

    /**
     * Admin REST: Slots available for reschedule on a chosen date.
     *
     * @param WP_REST_Request $request Request.
     * @return WP_REST_Response
     */
    public static function rest_admin_slots( WP_REST_Request $request ) {
        $date       = sanitize_text_field( (string) $request->get_param( 'date' ) );
        $exclude_id = (int) $request->get_param( 'exclude_id' );
        $timeline   = RajTechBD_Meeting_Availability::get_admin_day_timeline( $date, $exclude_id );

        return new WP_REST_Response( array( 'success' => true, 'timeline' => $timeline ), 200 );
    }

    /**
     * Admin REST: Update booking status.
     *
     * @param WP_REST_Request $request Request.
     * @return WP_REST_Response
     */
    public static function rest_admin_update_status( WP_REST_Request $request ) {
        $booking_id = (int) $request->get_param( 'id' );
        $params     = $request->get_json_params();
        if ( ! is_array( $params ) || empty( $params ) ) {
            $params = $request->get_params();
        }

        $new_status = isset( $params['status'] ) ? sanitize_key( (string) $params['status'] ) : '';
        $notify     = isset( $params['notify_visitor'] ) && filter_var( $params['notify_visitor'], FILTER_VALIDATE_BOOLEAN );

        $updated = RajTechBD_Meeting_DB::update_status( $booking_id, $new_status );
        if ( is_wp_error( $updated ) ) {
            $err_data = $updated->get_error_data();
            $code     = is_array( $err_data ) && isset( $err_data['status'] ) ? (int) $err_data['status'] : 400;
            return new WP_REST_Response( array( 'success' => false, 'code' => $updated->get_error_code(), 'message' => $updated->get_error_message() ), $code );
        }

        if ( $notify && in_array( $new_status, array( 'cancelled', 'confirmed' ), true ) ) {
            try {
                RajTechBD_Meeting_Emails::send_visitor_status_update( $updated, $new_status );
            } catch ( Throwable $e ) {
                // Status update is already committed; do not fail API response on email transport error.
            }
        }

        $status_msg = ( 'cancelled' === $new_status )
            ? __( 'Meeting cancelled and time slot released.', 'rajtechbd' )
            : __( 'Booking status updated.', 'rajtechbd' );

        return new WP_REST_Response(
            array(
                'success' => true,
                'message' => $status_msg,
                'booking' => $updated,
                'counts'  => RajTechBD_Meeting_DB::get_status_counts(),
            ),
            200
        );
    }

    /**
     * Admin REST: Reschedule a booking atomically.
     *
     * @param WP_REST_Request $request Request.
     * @return WP_REST_Response
     */
    public static function rest_admin_reschedule( WP_REST_Request $request ) {
        $booking_id = (int) $request->get_param( 'id' );
        $params     = $request->get_json_params();
        if ( ! is_array( $params ) || empty( $params ) ) {
            $params = $request->get_params();
        }

        $new_date          = isset( $params['meeting_date'] ) ? sanitize_text_field( (string) $params['meeting_date'] ) : '';
        $new_time          = isset( $params['start_time'] ) ? sanitize_text_field( (string) $params['start_time'] ) : '';
        $allow_custom_time = ! empty( $params['allow_custom_time'] );
        $notify            = ! empty( $params['notify_visitor'] );

        $updated = RajTechBD_Meeting_DB::reschedule_booking( $booking_id, $new_date, $new_time, $allow_custom_time );
        if ( is_wp_error( $updated ) ) {
            $err_data = $updated->get_error_data();
            $code     = is_array( $err_data ) && isset( $err_data['status'] ) ? (int) $err_data['status'] : 400;
            return new WP_REST_Response( array( 'success' => false, 'message' => $updated->get_error_message() ), $code );
        }

        if ( $notify ) {
            RajTechBD_Meeting_Emails::send_visitor_status_update( $updated, 'rescheduled' );
        }

        return new WP_REST_Response(
            array(
                'success' => true,
                'message' => __( 'Meeting rescheduled successfully.', 'rajtechbd' ),
                'booking' => $updated,
                'counts'  => RajTechBD_Meeting_DB::get_status_counts(),
            ),
            200
        );
    }

    /**
     * Admin REST: Save internal admin notes.
     *
     * @param WP_REST_Request $request Request.
     * @return WP_REST_Response
     */
    public static function rest_admin_update_notes( WP_REST_Request $request ) {
        $booking_id = (int) $request->get_param( 'id' );
        $params     = $request->get_json_params();
        if ( ! is_array( $params ) || empty( $params ) ) {
            $params = $request->get_params();
        }
        $notes   = isset( $params['admin_notes'] ) ? (string) $params['admin_notes'] : '';
        $updated = RajTechBD_Meeting_DB::update_notes( $booking_id, $notes );

        if ( is_wp_error( $updated ) ) {
            return new WP_REST_Response( array( 'success' => false, 'message' => $updated->get_error_message() ), 404 );
        }

        return new WP_REST_Response(
            array(
                'success' => true,
                'message' => __( 'Admin notes saved.', 'rajtechbd' ),
                'booking' => $updated,
            ),
            200
        );
    }

    /**
     * Admin REST: Permanently delete a booking.
     *
     * @param WP_REST_Request $request Request.
     * @return WP_REST_Response
     */
    public static function rest_admin_delete( WP_REST_Request $request ) {
        $booking_id = (int) $request->get_param( 'id' );
        $deleted    = RajTechBD_Meeting_DB::delete_booking( $booking_id );

        if ( ! $deleted ) {
            return new WP_REST_Response( array( 'success' => false, 'message' => __( 'Booking not found or could not be deleted.', 'rajtechbd' ) ), 404 );
        }

        return new WP_REST_Response(
            array(
                'success' => true,
                'message' => __( 'Booking deleted.', 'rajtechbd' ),
                'counts'  => RajTechBD_Meeting_DB::get_status_counts(),
            ),
            200
        );
    }

    /**
     * Parse an ID list from REST/AJAX request payloads (array or comma-separated string).
     *
     * @param mixed $raw Raw IDs parameter.
     * @return array<int, int>
     */
    protected static function parse_id_list( $raw ) {
        if ( is_string( $raw ) ) {
            $raw = explode( ',', $raw );
        }
        if ( ! is_array( $raw ) ) {
            return array();
        }
        return array_values( array_unique( array_filter( array_map( 'absint', $raw ) ) ) );
    }

    /**
     * Admin REST: Bulk cancel selected meetings or all active upcoming meetings.
     *
     * @param WP_REST_Request $request Request.
     * @return WP_REST_Response
     */
    public static function rest_admin_bulk_cancel( WP_REST_Request $request ) {
        $params = $request->get_json_params();
        if ( ! is_array( $params ) || empty( $params ) ) {
            $params = $request->get_params();
        }

        $scope  = isset( $params['scope'] ) ? sanitize_key( (string) $params['scope'] ) : 'ids';
        $ids    = self::parse_id_list( isset( $params['ids'] ) ? $params['ids'] : array() );
        $notify = isset( $params['notify_visitor'] ) && filter_var( $params['notify_visitor'], FILTER_VALIDATE_BOOLEAN );

        $result = RajTechBD_Meeting_DB::bulk_cancel_bookings( $ids, $scope );
        if ( is_wp_error( $result ) ) {
            $err_data = $result->get_error_data();
            $code     = is_array( $err_data ) && isset( $err_data['status'] ) ? (int) $err_data['status'] : 400;
            return new WP_REST_Response(
                array(
                    'success' => false,
                    'code'    => $result->get_error_code(),
                    'message' => $result->get_error_message(),
                ),
                $code
            );
        }

        if ( $notify && ! empty( $result['cancelled_bookings'] ) && is_array( $result['cancelled_bookings'] ) ) {
            foreach ( $result['cancelled_bookings'] as $booking ) {
                try {
                    RajTechBD_Meeting_Emails::send_visitor_status_update( $booking, 'cancelled' );
                } catch ( Throwable $e ) {
                    // Never block bulk response on mail failure.
                }
            }
        }

        $cnt     = (int) $result['cancelled_count'];
        $skipped = (int) $result['skipped_completed'] + (int) $result['skipped_cancelled'];
        if ( $cnt > 0 ) {
            $message = sprintf(
                _n( '%d meeting cancelled and its slot released.', '%d meetings cancelled and their slots released.', $cnt, 'rajtechbd' ),
                $cnt
            );
            if ( $skipped > 0 ) {
                $message .= ' ' . sprintf(
                    _n( '(%d completed or already-cancelled meeting skipped)', '(%d completed or already-cancelled meetings skipped)', $skipped, 'rajtechbd' ),
                    $skipped
                );
            }
        } else {
            $message = ( $skipped > 0 )
                ? __( 'No eligible pending or confirmed meetings were cancelled (completed/cancelled meetings cannot be cancelled again).', 'rajtechbd' )
                : __( 'No active upcoming meetings found to cancel.', 'rajtechbd' );
        }

        return new WP_REST_Response(
            array(
                'success'           => true,
                'message'           => $message,
                'cancelled_count'   => $cnt,
                'cancelled_ids'     => $result['cancelled_ids'],
                'skipped_completed' => (int) $result['skipped_completed'],
                'skipped_cancelled' => (int) $result['skipped_cancelled'],
                'not_found_count'   => (int) $result['not_found_count'],
                'counts'            => $result['counts'],
            ),
            200
        );
    }

    /**
     * Admin REST: Permanently delete multiple meetings.
     *
     * @param WP_REST_Request $request Request.
     * @return WP_REST_Response
     */
    public static function rest_admin_bulk_delete( WP_REST_Request $request ) {
        $params = $request->get_json_params();
        if ( ! is_array( $params ) || empty( $params ) ) {
            $params = $request->get_params();
        }

        $ids    = self::parse_id_list( isset( $params['ids'] ) ? $params['ids'] : array() );
        $result = RajTechBD_Meeting_DB::bulk_delete_bookings( $ids );

        if ( is_wp_error( $result ) ) {
            $err_data = $result->get_error_data();
            $code     = is_array( $err_data ) && isset( $err_data['status'] ) ? (int) $err_data['status'] : 400;
            return new WP_REST_Response(
                array(
                    'success' => false,
                    'code'    => $result->get_error_code(),
                    'message' => $result->get_error_message(),
                ),
                $code
            );
        }

        $cnt     = (int) $result['deleted_count'];
        $message = ( $cnt > 0 )
            ? sprintf( _n( '%d meeting record permanently deleted.', '%d meeting records permanently deleted.', $cnt, 'rajtechbd' ), $cnt )
            : __( 'Selected meeting records were already removed.', 'rajtechbd' );

        return new WP_REST_Response(
            array(
                'success'         => true,
                'message'         => $message,
                'deleted_count'   => $cnt,
                'deleted_ids'     => $result['deleted_ids'],
                'not_found_count' => (int) $result['not_found_count'],
                'counts'          => $result['counts'],
            ),
            200
        );
    }

    /**
     * Admin AJAX fallback dispatcher in case REST API is restricted on host.
     *
     * @return void
     */
    public static function ajax_admin_dispatch() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json( array( 'success' => false, 'message' => __( 'Forbidden.', 'rajtechbd' ) ), 403 );
        }
        check_ajax_referer( 'rajtechbd_meeting_admin_action', 'admin_nonce' );

        $op  = isset( $_REQUEST['op'] ) ? sanitize_key( (string) $_REQUEST['op'] ) : '';
        $req = new WP_REST_Request( 'GET', '/' );

        foreach ( $_REQUEST as $k => $v ) {
            $req->set_param( sanitize_key( (string) $k ), wp_unslash( $v ) );
        }

        if ( 'calendar' === $op ) {
            $res = self::rest_admin_calendar( $req );
        } elseif ( 'list' === $op ) {
            $res = self::rest_admin_list( $req );
        } elseif ( 'slots' === $op ) {
            $res = self::rest_admin_slots( $req );
        } elseif ( 'status' === $op ) {
            $res = self::rest_admin_update_status( $req );
        } elseif ( 'reschedule' === $op ) {
            $res = self::rest_admin_reschedule( $req );
        } elseif ( 'notes' === $op ) {
            $res = self::rest_admin_update_notes( $req );
        } elseif ( 'delete' === $op ) {
            $res = self::rest_admin_delete( $req );
        } elseif ( 'bulk_cancel' === $op ) {
            $res = self::rest_admin_bulk_cancel( $req );
        } elseif ( 'bulk_delete' === $op ) {
            $res = self::rest_admin_bulk_delete( $req );
        } else {
            wp_send_json( array( 'success' => false, 'message' => __( 'Unknown action.', 'rajtechbd' ) ), 400 );
        }

        wp_send_json( $res->get_data(), $res->get_status() );
    }

    /**
     * Filter & format raw DB rows according to calendar status filter.
     *
     * @param array<int, array<string, mixed>> $rows   DB rows.
     * @param string                           $status Filter string.
     * @param DateTimeZone                     $tz     Display timezone.
     * @return array<int, array<string, mixed>>
     */
    protected static function filter_and_format_rows( array $rows, $status, DateTimeZone $tz ) {
        $out = array();
        foreach ( $rows as $row ) {
            if ( 'active' === $status && 'cancelled' === $row['status'] ) {
                continue;
            }
            if ( in_array( $status, RajTechBD_Meeting_DB::get_statuses(), true ) && $row['status'] !== $status ) {
                continue;
            }
            $out[] = RajTechBD_Meeting_DB::format_booking_row( $row, $tz );
        }
        return $out;
    }

    /**
     * Filter already-formatted booking rows by status filter.
     *
     * @param array<int, array<string, mixed>> $rows   Formatted rows.
     * @param string                           $status Filter string.
     * @return array<int, array<string, mixed>>
     */
    protected static function filter_and_format_rows_already_formatted( array $rows, $status ) {
        return array_values(
            array_filter(
                $rows,
                function ( $item ) use ( $status ) {
                    if ( 'active' === $status ) {
                        return 'cancelled' !== $item['status'];
                    }
                    if ( in_array( $status, RajTechBD_Meeting_DB::get_statuses(), true ) ) {
                        return $item['status'] === $status;
                    }
                    return true;
                }
            )
        );
    }

    /**
     * Extract active non-cancelled epoch bounds from raw DB rows.
     *
     * @param array<int, array<string, mixed>> $rows   Raw DB rows.
     * @param DateTimeZone                     $utc_tz UTC timezone.
     * @return array<int, array<string, int>>
     */
    protected static function extract_active_bounds( array $rows, DateTimeZone $utc_tz ) {
        $bounds = array();
        foreach ( $rows as $row ) {
            if ( 'cancelled' === $row['status'] ) {
                continue;
            }
            $s = DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $row['start_datetime_utc'], $utc_tz );
            $e = DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $row['end_datetime_utc'], $utc_tz );
            if ( $s && $e ) {
                $bounds[] = array(
                    'id'       => (int) $row['id'],
                    'start_ts' => $s->getTimestamp(),
                    'end_ts'   => $e->getTimestamp(),
                );
            }
        }
        return $bounds;
    }

    /**
     * Count genuinely open slots on a given local date for admin week/month grids.
     *
     * @param string                       $date_ymd      Date Y-m-d.
     * @param array<string, mixed>         $settings      Settings.
     * @param DateTimeZone                 $tz            Timezone.
     * @param array<int, array<string,int>> $active_bounds Active booking epoch bounds.
     * @return int
     */
    protected static function count_open_slots_for_day( $date_ymd, array $settings, DateTimeZone $tz, array $active_bounds ) {
        $candidates = RajTechBD_Meeting_Availability::generate_candidate_slots( $date_ymd, $settings, $tz );
        if ( empty( $candidates ) ) {
            return 0;
        }
        $buffer   = max( 0, (int) $settings['buffer_minutes'] );
        $max_day  = max( 0, (int) $settings['max_bookings_per_day'] );
        $utc_tz   = new DateTimeZone( 'UTC' );
        $d_start  = RajTechBD_Meeting_Availability::parse_local_date( $date_ymd, $tz );
        $d_end    = $d_start ? $d_start->modify( '+1 day' ) : null;

        if ( $max_day > 0 && $d_start && $d_end ) {
            $ds = $d_start->setTimezone( $utc_tz )->getTimestamp();
            $de = $d_end->setTimezone( $utc_tz )->getTimestamp();
            $cnt = 0;
            foreach ( $active_bounds as $b ) {
                if ( $b['start_ts'] >= $ds && $b['start_ts'] < $de ) {
                    $cnt++;
                }
            }
            if ( $cnt >= $max_day ) {
                return 0;
            }
        }

        $open = 0;
        foreach ( $candidates as $slot ) {
            if ( null === RajTechBD_Meeting_Availability::find_conflicting_booking( $slot['start_ts'], $slot['end_ts'], $buffer, $active_bounds ) ) {
                $open++;
            }
        }
        return $open;
    }
}
