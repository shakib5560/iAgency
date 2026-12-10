<?php
/**
 * WordPress Admin Dashboard — Meeting Schedule Manager
 *
 * Adds the "Meeting Scheduler" admin menu with:
 * 1. Schedule & Calendar (Upcoming, Day, Week, Month views + Detail/Reschedule modal)
 * 2. All Bookings (Search, date/status/email filters, status & reschedule actions)
 * 3. Settings (Weekdays, working hours, duration, buffer, max/day, min notice, timezone, window, emails)
 *
 * @package RajTech_BD
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class RajTechBD_Meeting_Admin {

    /**
     * Hook admin menus, scripts, and settings POST handler.
     *
     * @return void
     */
    public static function register_hooks() {
        add_action( 'admin_menu', array( __CLASS__, 'register_menus' ) );
        add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
        add_action( 'admin_post_rajtechbd_save_meeting_settings', array( __CLASS__, 'handle_save_settings' ) );
        add_action( 'admin_post_rajtechbd_toggle_meeting_popup', array( __CLASS__, 'handle_toggle_popup' ) );
        add_action( 'admin_post_rajtechbd_test_meeting_email', array( __CLASS__, 'handle_test_email' ) );
    }

    /**
     * Register Meeting Scheduler top-level menu and submenus.
     *
     * @return void
     */
    public static function register_menus() {
        $counts      = RajTechBD_Meeting_DB::get_status_counts();
        $pending_cnt = isset( $counts['pending'] ) ? (int) $counts['pending'] : 0;
        $menu_label  = __( 'Meeting Scheduler', 'rajtechbd' );

        if ( $pending_cnt > 0 ) {
            $menu_label .= ' <span class="awaiting-mod count-' . $pending_cnt . '"><span class="pending-count">' . $pending_cnt . '</span></span>';
        }

        add_menu_page(
            __( 'Meeting Scheduler', 'rajtechbd' ),
            $menu_label,
            'manage_options',
            'rajtechbd-meetings',
            array( __CLASS__, 'render_calendar_page' ),
            'dashicons-calendar-alt',
            28
        );

        add_submenu_page(
            'rajtechbd-meetings',
            __( 'Calendar & Schedule', 'rajtechbd' ),
            __( 'Calendar & Schedule', 'rajtechbd' ),
            'manage_options',
            'rajtechbd-meetings',
            array( __CLASS__, 'render_calendar_page' )
        );

        add_submenu_page(
            'rajtechbd-meetings',
            __( 'All Bookings', 'rajtechbd' ),
            __( 'All Bookings', 'rajtechbd' ),
            'manage_options',
            'rajtechbd-meetings-list',
            array( __CLASS__, 'render_bookings_page' )
        );

        add_submenu_page(
            'rajtechbd-meetings',
            __( 'Popup & Scheduling Settings', 'rajtechbd' ),
            __( 'Popup & Settings', 'rajtechbd' ),
            'manage_options',
            'rajtechbd-meetings-settings',
            array( __CLASS__, 'render_settings_page' )
        );
    }

    /**
     * Load modular admin CSS/JS only on Meeting Scheduler screens.
     *
     * @param string $hook_suffix Current admin page hook.
     * @return void
     */
    public static function enqueue_assets( $hook_suffix ) {
        $allowed_hooks = array(
            'toplevel_page_rajtechbd-meetings',
            'meeting-scheduler_page_rajtechbd-meetings-list',
            'meeting-scheduler_page_rajtechbd-meetings-settings',
        );

        // WordPress prefixes submenu hooks with sanitized menu title when unread badge HTML exists; match by page query arg safely too.
        $current_page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $is_our_page  = in_array( $hook_suffix, $allowed_hooks, true )
            || in_array( $current_page, array( 'rajtechbd-meetings', 'rajtechbd-meetings-list', 'rajtechbd-meetings-settings' ), true );

        if ( ! $is_our_page ) {
            return;
        }

        wp_enqueue_style(
            'rajtechbd-meeting-admin',
            RAJTECHBD_URI . '/assets/css/meeting-admin.css',
            array(),
            RAJTECHBD_VERSION
        );

        wp_enqueue_script(
            'rajtechbd-meeting-admin',
            RAJTECHBD_URI . '/assets/js/meeting-admin.js',
            array(),
            RAJTECHBD_VERSION,
            true
        );

        $settings = RajTechBD_Meeting_Settings::get_all();
        $tz       = RajTechBD_Meeting_Settings::resolve_timezone( $settings );

        $screen = 'calendar';
        if ( 'rajtechbd-meetings-list' === $current_page ) {
            $screen = 'list';
        } elseif ( 'rajtechbd-meetings-settings' === $current_page ) {
            $screen = 'settings';
        }

        $bootstrap = array(
            'screen'         => $screen,
            'restBase'       => esc_url_raw( rest_url( 'rajtechbd/v1/admin/meetings' ) ),
            'ajaxUrl'        => esc_url_raw( admin_url( 'admin-ajax.php' ) ),
            'restNonce'      => wp_create_nonce( 'wp_rest' ),
            'adminNonce'     => wp_create_nonce( 'rajtechbd_meeting_admin_action' ),
            'timezoneLabel'  => RajTechBD_Meeting_Settings::get_timezone_label( $tz ),
            'todayDate'      => ( new DateTimeImmutable( 'now', $tz ) )->format( 'Y-m-d' ),
            'initialBooking' => isset( $_GET['booking_id'] ) ? RajTechBD_Meeting_DB::get_booking( (int) $_GET['booking_id'], $tz ) : null, // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        );

        if ( 'calendar' === $screen ) {
            $bootstrap['initialCalendar'] = RajTechBD_Meeting_REST::build_admin_calendar_payload( 'upcoming', '', 'active' );
        } elseif ( 'list' === $screen ) {
            $bootstrap['initialList'] = RajTechBD_Meeting_DB::query_bookings( array( 'page' => 1, 'per_page' => 20 ) );
        }

        wp_localize_script( 'rajtechbd-meeting-admin', 'rajtechbdAdminMeetings', $bootstrap );
    }

    /**
     * Render Calendar & Schedule screen.
     *
     * @return void
     */
    public static function render_calendar_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'You do not have permission to access this page.', 'rajtechbd' ) );
        }

        $settings = RajTechBD_Meeting_Settings::get_all();
        $tz       = RajTechBD_Meeting_Settings::resolve_timezone( $settings );
        $counts   = RajTechBD_Meeting_DB::get_status_counts( $tz );
        $now_str  = ( new DateTimeImmutable( 'now', $tz ) )->format( 'D, M j, Y • g:i A' );
        ?>
        <div class="wrap rajtechbd-mtg-admin-wrap">
            <?php self::render_admin_header( 'calendar', $tz, $now_str ); ?>

            <!-- KPI Cards -->
            <div class="rajtechbd-kpi-grid" id="rajtechbd-admin-kpis">
                <div class="rajtechbd-kpi-card">
                    <span class="rajtechbd-kpi-label"><?php esc_html_e( 'Total Received', 'rajtechbd' ); ?></span>
                    <strong class="rajtechbd-kpi-value" data-kpi="all"><?php echo esc_html( (string) $counts['all'] ); ?></strong>
                </div>
                <div class="rajtechbd-kpi-card">
                    <span class="rajtechbd-kpi-label"><?php esc_html_e( "Today's Meetings", 'rajtechbd' ); ?></span>
                    <strong class="rajtechbd-kpi-value" data-kpi="today"><?php echo esc_html( (string) $counts['today'] ); ?></strong>
                </div>
                <div class="rajtechbd-kpi-card">
                    <span class="rajtechbd-kpi-label"><?php esc_html_e( 'Upcoming Active', 'rajtechbd' ); ?></span>
                    <strong class="rajtechbd-kpi-value rajtechbd-kpi-sky" data-kpi="upcoming"><?php echo esc_html( (string) $counts['upcoming'] ); ?></strong>
                </div>
                <div class="rajtechbd-kpi-card">
                    <span class="rajtechbd-kpi-label"><?php esc_html_e( 'Pending Confirmation', 'rajtechbd' ); ?></span>
                    <strong class="rajtechbd-kpi-value rajtechbd-kpi-amber" data-kpi="pending"><?php echo esc_html( (string) $counts['pending'] ); ?></strong>
                </div>
                <div class="rajtechbd-kpi-card">
                    <span class="rajtechbd-kpi-label"><?php esc_html_e( 'Completed Total', 'rajtechbd' ); ?></span>
                    <strong class="rajtechbd-kpi-value rajtechbd-kpi-emerald" data-kpi="completed"><?php echo esc_html( (string) $counts['completed'] ); ?></strong>
                </div>
            </div>

            <!-- Calendar Shell -->
            <div class="rajtechbd-panel">
                <div class="rajtechbd-cal-toolbar">
                    <div class="rajtechbd-view-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Calendar Views', 'rajtechbd' ); ?>">
                        <button type="button" class="rajtechbd-tab-btn is-active" data-cal-view="upcoming"><?php esc_html_e( 'Upcoming', 'rajtechbd' ); ?></button>
                        <button type="button" class="rajtechbd-tab-btn" data-cal-view="day"><?php esc_html_e( 'Day', 'rajtechbd' ); ?></button>
                        <button type="button" class="rajtechbd-tab-btn" data-cal-view="week"><?php esc_html_e( 'Week', 'rajtechbd' ); ?></button>
                        <button type="button" class="rajtechbd-tab-btn" data-cal-view="month"><?php esc_html_e( 'Month', 'rajtechbd' ); ?></button>
                    </div>

                    <div class="rajtechbd-cal-nav">
                        <button type="button" class="button" id="rajtechbd-cal-prev" aria-label="<?php esc_attr_e( 'Previous period', 'rajtechbd' ); ?>">&lsaquo; <?php esc_html_e( 'Prev', 'rajtechbd' ); ?></button>
                        <button type="button" class="button" id="rajtechbd-cal-today"><?php esc_html_e( 'Today', 'rajtechbd' ); ?></button>
                        <button type="button" class="button" id="rajtechbd-cal-next" aria-label="<?php esc_attr_e( 'Next period', 'rajtechbd' ); ?>"><?php esc_html_e( 'Next', 'rajtechbd' ); ?> &rsaquo;</button>
                        <span class="rajtechbd-cal-period" id="rajtechbd-cal-period-label"></span>
                    </div>

                    <div class="rajtechbd-cal-filters">
                        <label class="screen-reader-text" for="rajtechbd-cal-date-jump"><?php esc_html_e( 'Jump to date', 'rajtechbd' ); ?></label>
                        <input type="date" id="rajtechbd-cal-date-jump" class="rajtechbd-input-sm" title="<?php esc_attr_e( 'Jump to date', 'rajtechbd' ); ?>">

                        <label class="screen-reader-text" for="rajtechbd-cal-status-filter"><?php esc_html_e( 'Filter by status', 'rajtechbd' ); ?></label>
                        <select id="rajtechbd-cal-status-filter" class="rajtechbd-input-sm">
                            <option value="active"><?php esc_html_e( 'Active (Hide Cancelled)', 'rajtechbd' ); ?></option>
                            <option value="all"><?php esc_html_e( 'All Statuses', 'rajtechbd' ); ?></option>
                            <option value="confirmed"><?php esc_html_e( 'Confirmed', 'rajtechbd' ); ?></option>
                            <option value="pending"><?php esc_html_e( 'Pending', 'rajtechbd' ); ?></option>
                            <option value="completed"><?php esc_html_e( 'Completed', 'rajtechbd' ); ?></option>
                            <option value="cancelled"><?php esc_html_e( 'Cancelled', 'rajtechbd' ); ?></option>
                        </select>
                    </div>
                </div>

                <!-- Legend -->
                <div class="rajtechbd-cal-legend">
                    <span><i class="rajtechbd-dot dot-available"></i> <?php esc_html_e( 'Available Period', 'rajtechbd' ); ?></span>
                    <span><i class="rajtechbd-dot dot-confirmed"></i> <?php esc_html_e( 'Confirmed', 'rajtechbd' ); ?></span>
                    <span><i class="rajtechbd-dot dot-pending"></i> <?php esc_html_e( 'Pending', 'rajtechbd' ); ?></span>
                    <span><i class="rajtechbd-dot dot-completed"></i> <?php esc_html_e( 'Completed', 'rajtechbd' ); ?></span>
                    <span><i class="rajtechbd-dot dot-cancelled"></i> <?php esc_html_e( 'Cancelled (Slot Free)', 'rajtechbd' ); ?></span>
                    <span><i class="rajtechbd-dot dot-off"></i> <?php esc_html_e( 'Off Day', 'rajtechbd' ); ?></span>
                </div>

                <!-- Feedback Toast -->
                <div id="rajtechbd-admin-toast" class="rajtechbd-admin-toast" hidden role="status" aria-live="polite"></div>

                <!-- Bulk Action Bar (Calendar Upcoming / Day Views) -->
                <div class="rajtechbd-bulk-bar" id="rajtechbd-cal-bulk-bar">
                    <div class="rajtechbd-bulk-left">
                        <label class="rajtechbd-inline-check rajtechbd-bulk-select-all">
                            <input type="checkbox" id="rajtechbd-cal-select-all">
                            <span><?php esc_html_e( 'Select All', 'rajtechbd' ); ?></span>
                        </label>
                        <span class="rajtechbd-selected-pill" id="rajtechbd-cal-selected-count">0 <?php esc_html_e( 'selected', 'rajtechbd' ); ?></span>
                        <button type="button" class="button rajtechbd-btn-warn" id="rajtechbd-cal-bulk-cancel" disabled>
                            <?php esc_html_e( 'Bulk Cancel Selected', 'rajtechbd' ); ?>
                        </button>
                        <button type="button" class="button rajtechbd-btn-danger" id="rajtechbd-cal-bulk-delete" disabled>
                            <?php esc_html_e( 'Bulk Delete Selected', 'rajtechbd' ); ?>
                        </button>
                    </div>
                    <div class="rajtechbd-bulk-right">
                        <label class="rajtechbd-inline-check rajtechbd-notify-toggle">
                            <input type="checkbox" id="rajtechbd-cal-bulk-notify">
                            <span><?php esc_html_e( 'Email visitors on cancel', 'rajtechbd' ); ?></span>
                        </label>
                        <button type="button" class="button rajtechbd-btn-warn" id="rajtechbd-cal-cancel-all-upcoming" <?php disabled( (int) $counts['upcoming'] <= 0 ); ?>>
                            <?php esc_html_e( 'Cancel All Upcoming', 'rajtechbd' ); ?>
                        </button>
                    </div>
                </div>

                <div id="rajtechbd-admin-calendar-root" class="rajtechbd-cal-workspace">
                    <div class="rajtechbd-loading-state"><?php esc_html_e( 'Loading schedule...', 'rajtechbd' ); ?></div>
                </div>
            </div>

            <?php self::render_booking_detail_modal(); ?>
        </div>
        <?php
    }

    /**
     * Render All Bookings management screen.
     *
     * @return void
     */
    public static function render_bookings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'You do not have permission to access this page.', 'rajtechbd' ) );
        }

        $settings = RajTechBD_Meeting_Settings::get_all();
        $tz       = RajTechBD_Meeting_Settings::resolve_timezone( $settings );
        $counts   = RajTechBD_Meeting_DB::get_status_counts( $tz );
        $now_str  = ( new DateTimeImmutable( 'now', $tz ) )->format( 'D, M j, Y • g:i A' );
        ?>
        <div class="wrap rajtechbd-mtg-admin-wrap">
            <?php self::render_admin_header( 'list', $tz, $now_str ); ?>

            <div class="rajtechbd-panel">
                <!-- Status Tabs -->
                <div class="rajtechbd-status-tabs" id="rajtechbd-list-status-tabs">
                    <button type="button" class="rajtechbd-pill-tab is-active" data-list-status=""><?php esc_html_e( 'All', 'rajtechbd' ); ?> <span class="rajtechbd-count" data-count-key="all"><?php echo esc_html( (string) $counts['all'] ); ?></span></button>
                    <button type="button" class="rajtechbd-pill-tab" data-list-status="upcoming"><?php esc_html_e( 'Upcoming', 'rajtechbd' ); ?> <span class="rajtechbd-count" data-count-key="upcoming"><?php echo esc_html( (string) $counts['upcoming'] ); ?></span></button>
                    <button type="button" class="rajtechbd-pill-tab" data-list-status="confirmed"><?php esc_html_e( 'Confirmed', 'rajtechbd' ); ?> <span class="rajtechbd-count" data-count-key="confirmed"><?php echo esc_html( (string) $counts['confirmed'] ); ?></span></button>
                    <button type="button" class="rajtechbd-pill-tab" data-list-status="pending"><?php esc_html_e( 'Pending', 'rajtechbd' ); ?> <span class="rajtechbd-count" data-count-key="pending"><?php echo esc_html( (string) $counts['pending'] ); ?></span></button>
                    <button type="button" class="rajtechbd-pill-tab" data-list-status="completed"><?php esc_html_e( 'Completed', 'rajtechbd' ); ?> <span class="rajtechbd-count" data-count-key="completed"><?php echo esc_html( (string) $counts['completed'] ); ?></span></button>
                    <button type="button" class="rajtechbd-pill-tab" data-list-status="cancelled"><?php esc_html_e( 'Cancelled', 'rajtechbd' ); ?> <span class="rajtechbd-count" data-count-key="cancelled"><?php echo esc_html( (string) $counts['cancelled'] ); ?></span></button>
                </div>

                <!-- Search & Filter Bar -->
                <form id="rajtechbd-list-filter-form" class="rajtechbd-filter-bar">
                    <div class="rajtechbd-filter-group rajtechbd-filter-grow">
                        <label for="rajtechbd-filter-search"><?php esc_html_e( 'Search', 'rajtechbd' ); ?></label>
                        <input type="search" id="rajtechbd-filter-search" placeholder="<?php esc_attr_e( 'Search reference, email, or meeting subject...', 'rajtechbd' ); ?>">
                    </div>
                    <div class="rajtechbd-filter-group">
                        <label for="rajtechbd-filter-email"><?php esc_html_e( 'Visitor Email', 'rajtechbd' ); ?></label>
                        <input type="text" id="rajtechbd-filter-email" placeholder="<?php esc_attr_e( 'Filter by email...', 'rajtechbd' ); ?>">
                    </div>
                    <div class="rajtechbd-filter-group">
                        <label for="rajtechbd-filter-date"><?php esc_html_e( 'Specific Date', 'rajtechbd' ); ?></label>
                        <input type="date" id="rajtechbd-filter-date">
                    </div>
                    <div class="rajtechbd-filter-actions">
                        <button type="submit" class="button button-primary"><?php esc_html_e( 'Apply Filters', 'rajtechbd' ); ?></button>
                        <button type="button" id="rajtechbd-filter-reset" class="button"><?php esc_html_e( 'Reset', 'rajtechbd' ); ?></button>
                    </div>
                </form>

                <!-- Feedback Toast -->
                <div id="rajtechbd-admin-toast" class="rajtechbd-admin-toast" hidden role="status" aria-live="polite"></div>

                <!-- Bulk Action Bar (All Bookings Table) -->
                <div class="rajtechbd-bulk-bar" id="rajtechbd-list-bulk-bar">
                    <div class="rajtechbd-bulk-left">
                        <label class="rajtechbd-inline-check rajtechbd-bulk-select-all">
                            <input type="checkbox" id="rajtechbd-list-select-all">
                            <span><?php esc_html_e( 'Select All', 'rajtechbd' ); ?></span>
                        </label>
                        <span class="rajtechbd-selected-pill" id="rajtechbd-list-selected-count">0 <?php esc_html_e( 'selected', 'rajtechbd' ); ?></span>
                        <button type="button" class="button rajtechbd-btn-warn" id="rajtechbd-list-bulk-cancel" disabled>
                            <?php esc_html_e( 'Bulk Cancel Selected', 'rajtechbd' ); ?>
                        </button>
                        <button type="button" class="button rajtechbd-btn-danger" id="rajtechbd-list-bulk-delete" disabled>
                            <?php esc_html_e( 'Bulk Delete Selected', 'rajtechbd' ); ?>
                        </button>
                    </div>
                    <div class="rajtechbd-bulk-right">
                        <label class="rajtechbd-inline-check rajtechbd-notify-toggle">
                            <input type="checkbox" id="rajtechbd-list-bulk-notify">
                            <span><?php esc_html_e( 'Email visitors on cancel', 'rajtechbd' ); ?></span>
                        </label>
                        <button type="button" class="button rajtechbd-btn-warn" id="rajtechbd-list-cancel-all-upcoming" <?php disabled( (int) $counts['upcoming'] <= 0 ); ?>>
                            <?php esc_html_e( 'Cancel All Upcoming', 'rajtechbd' ); ?>
                        </button>
                    </div>
                </div>

                <div id="rajtechbd-admin-bookings-root">
                    <div class="rajtechbd-loading-state"><?php esc_html_e( 'Loading bookings...', 'rajtechbd' ); ?></div>
                </div>
            </div>

            <?php self::render_booking_detail_modal(); ?>
        </div>
        <?php
    }

    /**
     * Render Scheduling Configuration & Email Notifications settings screen.
     *
     * @return void
     */
    public static function render_settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'You do not have permission to access this page.', 'rajtechbd' ) );
        }

        $settings  = RajTechBD_Meeting_Settings::get_all();
        $tz        = RajTechBD_Meeting_Settings::resolve_timezone( $settings );
        $now_str   = ( new DateTimeImmutable( 'now', $tz ) )->format( 'D, M j, Y • g:i A' );
        $weekdays  = RajTechBD_Meeting_Settings::get_weekday_definitions();
        $wp_tz_str   = function_exists( 'wp_timezone_string' ) ? wp_timezone_string() : 'UTC';
        $updated     = isset( $_GET['updated'] ) && '1' === $_GET['updated']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $test_status = isset( $_GET['test_email'] ) ? sanitize_key( wp_unslash( $_GET['test_email'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $diagnostics = self::get_email_deliverability_diagnostics( $settings );
        $test_result = null;
        if ( '' !== $test_status ) {
            $user_key    = function_exists( 'get_current_user_id' ) ? (int) get_current_user_id() : 0;
            $test_result = get_transient( 'rajtechbd_mtg_test_email_res_' . $user_key );
            if ( false !== $test_result ) {
                delete_transient( 'rajtechbd_mtg_test_email_res_' . $user_key );
            }
        }
        ?>
        <div class="wrap rajtechbd-mtg-admin-wrap">
            <?php self::render_admin_header( 'settings', $tz, $now_str ); ?>

            <?php if ( $updated ) : ?>
                <div class="notice notice-success is-dismissible">
                    <p><strong><?php esc_html_e( 'Settings saved.', 'rajtechbd' ); ?></strong> <?php esc_html_e( 'Frontend booking availability and notifications now reflect your updated configuration.', 'rajtechbd' ); ?></p>
                </div>
            <?php endif; ?>

            <?php if ( 'sent' === $test_status ) : ?>
                <div class="notice notice-success is-dismissible">
                    <p>
                        <strong><?php esc_html_e( 'Test email handed off to WordPress wp_mail().', 'rajtechbd' ); ?></strong>
                        <?php
                        if ( is_array( $test_result ) && ! empty( $test_result['to'] ) ) {
                            echo esc_html( sprintf( __( 'Sent from %1$s to %2$s. If it lands in Spam, check the Deliverability Health panel below.', 'rajtechbd' ), $test_result['from_email'], $test_result['to'] ) );
                        }
                        ?>
                    </p>
                </div>
            <?php elseif ( 'failed' === $test_status ) : ?>
                <div class="notice notice-error is-dismissible">
                    <p>
                        <strong><?php esc_html_e( 'Test email failed.', 'rajtechbd' ); ?></strong>
                        <?php
                        $err_detail = is_array( $test_result ) && ! empty( $test_result['error'] )
                            ? $test_result['error']
                            : __( 'WordPress wp_mail() returned false. Check your SMTP plugin or hosting mail logs.', 'rajtechbd' );
                        echo esc_html( $err_detail );
                        ?>
                    </p>
                </div>
            <?php endif; ?>

            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="rajtechbd-settings-form">
                <?php wp_nonce_field( 'rajtechbd_save_meeting_settings_action', 'rajtechbd_meeting_settings_nonce' ); ?>
                <input type="hidden" name="action" value="rajtechbd_save_meeting_settings">

                <div class="rajtechbd-settings-grid">
                    <!-- Section 1: Popup & General Behavior -->
                    <div class="rajtechbd-panel">
                        <h2 class="rajtechbd-panel-title"><?php esc_html_e( '1. Calendar Popup Control & Booking Defaults', 'rajtechbd' ); ?></h2>
                        <div class="rajtechbd-form-rows">
                            <div class="rajtechbd-field-row">
                                <input type="hidden" name="settings[modal_enabled]" value="0">
                                <label class="rajtechbd-toggle-label">
                                    <input type="checkbox" name="settings[modal_enabled]" value="1" <?php checked( ! empty( $settings['modal_enabled'] ) ); ?>>
                                    <span><strong><?php esc_html_e( 'Enable Meeting Calendar Popup on Website', 'rajtechbd' ); ?></strong><br><small><?php esc_html_e( 'Uncheck this to dynamically disable the calendar popup everywhere on the site (navbar "Schedule Consultation" links will navigate to /contact/ instead).', 'rajtechbd' ); ?></small></span>
                                </label>
                            </div>

                            <div class="rajtechbd-field">
                                <label for="mtg_popup_scope"><?php esc_html_e( 'Automatic Popup Behavior', 'rajtechbd' ); ?></label>
                                <select id="mtg_popup_scope" name="settings[popup_scope]">
                                    <option value="disabled" <?php selected( isset( $settings['popup_scope'] ) ? $settings['popup_scope'] : 'disabled', 'disabled' ); ?>>
                                        <?php esc_html_e( 'Disable Auto-Popup — Open only when clicking Schedule Consultation / Book a Meeting (Recommended)', 'rajtechbd' ); ?>
                                    </option>
                                    <option value="all_pages" <?php selected( isset( $settings['popup_scope'] ) ? $settings['popup_scope'] : 'disabled', 'all_pages' ); ?>>
                                        <?php esc_html_e( 'All Website Pages — Auto-show once per browsing session', 'rajtechbd' ); ?>
                                    </option>
                                    <option value="landing_page" <?php selected( isset( $settings['popup_scope'] ) ? $settings['popup_scope'] : 'disabled', 'landing_page' ); ?>>
                                        <?php esc_html_e( 'Landing Page (Homepage) Only — Auto-show after delay', 'rajtechbd' ); ?>
                                    </option>
                                </select>
                            </div>

                            <div class="rajtechbd-two-col">
                                <div class="rajtechbd-field">
                                    <label for="mtg_popup_delay"><?php esc_html_e( 'Auto-Popup Delay (seconds)', 'rajtechbd' ); ?></label>
                                    <input type="number" id="mtg_popup_delay" name="settings[popup_delay_seconds]" min="0" max="60" value="<?php echo esc_attr( (string) $settings['popup_delay_seconds'] ); ?>">
                                </div>
                                <div class="rajtechbd-field">
                                    <label for="mtg_default_status"><?php esc_html_e( 'Default New Booking Status', 'rajtechbd' ); ?></label>
                                    <select id="mtg_default_status" name="settings[default_status]">
                                        <option value="confirmed" <?php selected( $settings['default_status'], 'confirmed' ); ?>><?php esc_html_e( 'Confirmed (Instant confirmation)', 'rajtechbd' ); ?></option>
                                        <option value="pending" <?php selected( $settings['default_status'], 'pending' ); ?>><?php esc_html_e( 'Pending (Requires admin approval)', 'rajtechbd' ); ?></option>
                                    </select>
                                </div>
                            </div>

                            <div class="rajtechbd-two-col">
                                <div class="rajtechbd-field">
                                    <label for="mtg_popup_title"><?php esc_html_e( 'Popup Heading', 'rajtechbd' ); ?></label>
                                    <input type="text" id="mtg_popup_title" name="settings[popup_title]" value="<?php echo esc_attr( $settings['popup_title'] ); ?>">
                                </div>
                                <div class="rajtechbd-field">
                                    <label for="mtg_popup_subtitle"><?php esc_html_e( 'Popup Subtitle', 'rajtechbd' ); ?></label>
                                    <input type="text" id="mtg_popup_subtitle" name="settings[popup_subtitle]" value="<?php echo esc_attr( $settings['popup_subtitle'] ); ?>">
                                </div>
                            </div>

                            <div class="rajtechbd-field">
                                <label for="mtg_contact_phone"><?php esc_html_e( 'Popup Direct Contact Number (Phone / WhatsApp)', 'rajtechbd' ); ?></label>
                                <input type="text" id="mtg_contact_phone" name="settings[contact_phone]" value="<?php echo esc_attr( isset( $settings['contact_phone'] ) ? $settings['contact_phone'] : '+8801758522846' ); ?>" placeholder="+8801758522846">
                                <small><?php esc_html_e( 'Shown on the booking popup header with one-click Call & WhatsApp links. Leave blank to hide.', 'rajtechbd' ); ?></small>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Slot Rules & Limits -->
                    <div class="rajtechbd-panel">
                        <h2 class="rajtechbd-panel-title"><?php esc_html_e( '2. Time Slots, Buffer, Limits & Timezone', 'rajtechbd' ); ?></h2>
                        <div class="rajtechbd-form-rows">
                            <div class="rajtechbd-two-col">
                                <div class="rajtechbd-field">
                                    <label for="mtg_duration"><?php esc_html_e( 'Meeting Duration', 'rajtechbd' ); ?></label>
                                    <select id="mtg_duration" name="settings[duration_minutes]">
                                        <?php foreach ( array( 15, 30, 45, 60, 90, 120 ) as $dur ) : ?>
                                            <option value="<?php echo esc_attr( (string) $dur ); ?>" <?php selected( (int) $settings['duration_minutes'], $dur ); ?>>
                                                <?php echo esc_html( sprintf( __( '%d minutes', 'rajtechbd' ), $dur ) ); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="rajtechbd-field">
                                    <label for="mtg_buffer"><?php esc_html_e( 'Buffer Time Between Meetings', 'rajtechbd' ); ?></label>
                                    <select id="mtg_buffer" name="settings[buffer_minutes]">
                                        <?php foreach ( array( 0, 5, 10, 15, 20, 30, 45, 60 ) as $buf ) : ?>
                                            <option value="<?php echo esc_attr( (string) $buf ); ?>" <?php selected( (int) $settings['buffer_minutes'], $buf ); ?>>
                                                <?php echo ( 0 === $buf ) ? esc_html__( 'No buffer (0 min)', 'rajtechbd' ) : esc_html( sprintf( __( '%d minutes', 'rajtechbd' ), $buf ) ); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="rajtechbd-two-col">
                                <div class="rajtechbd-field">
                                    <label for="mtg_max_day"><?php esc_html_e( 'Maximum Bookings Per Day', 'rajtechbd' ); ?></label>
                                    <input type="number" id="mtg_max_day" name="settings[max_bookings_per_day]" min="0" max="100" value="<?php echo esc_attr( (string) $settings['max_bookings_per_day'] ); ?>">
                                    <small><?php esc_html_e( 'Enter 0 for unlimited daily bookings.', 'rajtechbd' ); ?></small>
                                </div>

                                <div class="rajtechbd-field">
                                    <label for="mtg_min_notice"><?php esc_html_e( 'Minimum Advance Notice', 'rajtechbd' ); ?></label>
                                    <select id="mtg_min_notice" name="settings[min_notice_minutes]">
                                        <?php
                                        $notice_options = array(
                                            0    => __( 'No minimum notice (0 min)', 'rajtechbd' ),
                                            15   => __( '15 minutes', 'rajtechbd' ),
                                            30   => __( '30 minutes', 'rajtechbd' ),
                                            60   => __( '1 hour', 'rajtechbd' ),
                                            120  => __( '2 hours', 'rajtechbd' ),
                                            240  => __( '4 hours', 'rajtechbd' ),
                                            720  => __( '12 hours', 'rajtechbd' ),
                                            1440 => __( '24 hours (1 day)', 'rajtechbd' ),
                                            2880 => __( '48 hours (2 days)', 'rajtechbd' ),
                                        );
                                        foreach ( $notice_options as $mins => $lbl ) :
                                            ?>
                                            <option value="<?php echo esc_attr( (string) $mins ); ?>" <?php selected( (int) $settings['min_notice_minutes'], $mins ); ?>>
                                                <?php echo esc_html( $lbl ); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="rajtechbd-two-col">
                                <div class="rajtechbd-field">
                                    <label for="mtg_timezone"><?php esc_html_e( 'Scheduling Timezone', 'rajtechbd' ); ?></label>
                                    <select id="mtg_timezone" name="settings[timezone]">
                                        <option value="site" <?php selected( $settings['timezone'], 'site' ); ?>>
                                            <?php echo esc_html( sprintf( __( 'Use WordPress Site Timezone (%s)', 'rajtechbd' ), $wp_tz_str ) ); ?>
                                        </option>
                                        <?php echo wp_timezone_choice( 'site' === $settings['timezone'] ? '' : $settings['timezone'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                    </select>
                                    <small><?php echo esc_html( sprintf( __( 'Active right now: %s', 'rajtechbd' ), RajTechBD_Meeting_Settings::get_timezone_label( $tz ) ) ); ?></small>
                                </div>

                                <div class="rajtechbd-field">
                                    <label for="mtg_window"><?php esc_html_e( 'Booking Window (Days Ahead)', 'rajtechbd' ); ?></label>
                                    <input type="number" id="mtg_window" name="settings[booking_window_days]" min="1" max="90" value="<?php echo esc_attr( (string) $settings['booking_window_days'] ); ?>">
                                    <small><?php esc_html_e( 'Note: The frontend visitor calendar strictly displays only the next 7 days even when this window is longer.', 'rajtechbd' ); ?></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Available Weekdays & Daily Working Hours -->
                    <div class="rajtechbd-panel rajtechbd-panel-full">
                        <div class="rajtechbd-panel-head-inline">
                            <div>
                                <h2 class="rajtechbd-panel-title" style="margin-bottom:4px;"><?php esc_html_e( '3. Available Weekdays & Daily Working Hours', 'rajtechbd' ); ?></h2>
                                <p class="description" style="margin:0;"><?php esc_html_e( 'Enable available weekdays and configure working hours for each day.', 'rajtechbd' ); ?></p>
                            </div>
                            <div class="rajtechbd-bulk-hours">
                                <label for="mtg_work_start"><?php esc_html_e( 'Default:', 'rajtechbd' ); ?></label>
                                <input type="time" id="mtg_work_start" name="settings[work_start_time]" value="<?php echo esc_attr( $settings['work_start_time'] ); ?>">
                                <span>&ndash;</span>
                                <input type="time" id="mtg_work_end" name="settings[work_end_time]" value="<?php echo esc_attr( $settings['work_end_time'] ); ?>">
                                <button type="button" class="button" id="rajtechbd-apply-default-hours"><?php esc_html_e( 'Apply to All Days', 'rajtechbd' ); ?></button>
                            </div>
                        </div>

                        <div class="rajtechbd-weekday-table-wrap">
                            <table class="rajtechbd-weekday-table">
                                <thead>
                                    <tr>
                                        <th><?php esc_html_e( 'Weekday', 'rajtechbd' ); ?></th>
                                        <th><?php esc_html_e( 'Available', 'rajtechbd' ); ?></th>
                                        <th><?php esc_html_e( 'Start Time', 'rajtechbd' ); ?></th>
                                        <th><?php esc_html_e( 'End Time', 'rajtechbd' ); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ( $weekdays as $day_idx => $day_info ) :
                                        $day_cfg = isset( $settings['schedule'][ $day_idx ] ) ? $settings['schedule'][ $day_idx ] : array( 'enabled' => false, 'start' => '09:00', 'end' => '21:00' );
                                        ?>
                                        <tr>
                                            <td><strong><?php echo esc_html( $day_info['full'] ); ?></strong></td>
                                            <td>
                                                <label class="rajtechbd-inline-check">
                                                    <input type="checkbox" name="settings[schedule][<?php echo esc_attr( (string) $day_idx ); ?>][enabled]" value="1" <?php checked( ! empty( $day_cfg['enabled'] ) ); ?>>
                                                    <span><?php esc_html_e( 'Open for meetings', 'rajtechbd' ); ?></span>
                                                </label>
                                            </td>
                                            <td>
                                                <input type="time" class="rajtechbd-day-start" name="settings[schedule][<?php echo esc_attr( (string) $day_idx ); ?>][start]" value="<?php echo esc_attr( $day_cfg['start'] ); ?>">
                                            </td>
                                            <td>
                                                <input type="time" class="rajtechbd-day-end" name="settings[schedule][<?php echo esc_attr( (string) $day_idx ); ?>][end]" value="<?php echo esc_attr( $day_cfg['end'] ); ?>">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Section 4: Email Notifications -->
                    <div class="rajtechbd-panel rajtechbd-panel-full">
                        <h2 class="rajtechbd-panel-title"><?php esc_html_e( '4. Email Notifications (wp_mail)', 'rajtechbd' ); ?></h2>
                        <div class="rajtechbd-form-rows">
                            <div class="rajtechbd-checkbox-row">
                                <label class="rajtechbd-toggle-label">
                                    <input type="checkbox" name="settings[notify_visitor]" value="1" <?php checked( ! empty( $settings['notify_visitor'] ) ); ?>>
                                    <span><strong><?php esc_html_e( 'Send visitor confirmation email', 'rajtechbd' ); ?></strong></span>
                                </label>
                                <label class="rajtechbd-toggle-label">
                                    <input type="checkbox" name="settings[notify_admin]" value="1" <?php checked( ! empty( $settings['notify_admin'] ) ); ?>>
                                    <span><strong><?php esc_html_e( 'Send admin notification email on new booking', 'rajtechbd' ); ?></strong></span>
                                </label>
                                <label class="rajtechbd-toggle-label">
                                    <input type="checkbox" name="settings[notify_on_status_change]" value="1" <?php checked( ! empty( $settings['notify_on_status_change'] ) ); ?>>
                                    <span><strong><?php esc_html_e( 'Notify visitor when rescheduled or cancelled by admin', 'rajtechbd' ); ?></strong></span>
                                </label>
                            </div>

                            <div class="rajtechbd-three-col">
                                <div class="rajtechbd-field">
                                    <label for="mtg_admin_email"><?php esc_html_e( 'Admin Recipient Email(s)', 'rajtechbd' ); ?></label>
                                    <input type="text" id="mtg_admin_email" name="settings[admin_email]" value="<?php echo esc_attr( $settings['admin_email'] ); ?>">
                                    <small><?php esc_html_e( 'Comma-separated emails supported.', 'rajtechbd' ); ?></small>
                                </div>
                                <div class="rajtechbd-field">
                                    <label for="mtg_from_name"><?php esc_html_e( 'Sender Name', 'rajtechbd' ); ?></label>
                                    <input type="text" id="mtg_from_name" name="settings[from_name]" value="<?php echo esc_attr( $settings['from_name'] ); ?>">
                                </div>
                                <div class="rajtechbd-field">
                                    <label for="mtg_from_email"><?php esc_html_e( 'Reply / Sender Email Address', 'rajtechbd' ); ?></label>
                                    <input type="email" id="mtg_from_email" name="settings[from_email]" value="<?php echo esc_attr( $settings['from_email'] ); ?>">
                                    <small>
                                        <?php
                                        if ( ! empty( $diagnostics['is_free_webmail_from'] ) ) {
                                            echo esc_html( sprintf( __( 'Auto-sending From %s (with Reply-To set to your email) so free webmail DMARC rules do not send mail to Spam.', 'rajtechbd' ), $diagnostics['effective_from'] ) );
                                        } else {
                                            echo esc_html( sprintf( __( 'Active From address: %s (must belong to your domain or authenticated SMTP account).', 'rajtechbd' ), $diagnostics['effective_from'] ) );
                                        }
                                        ?>
                                    </small>
                                </div>
                            </div>

                            <div class="rajtechbd-two-col">
                                <div class="rajtechbd-field">
                                    <label for="mtg_visitor_subj"><?php esc_html_e( 'Visitor Email Subject', 'rajtechbd' ); ?></label>
                                    <input type="text" id="mtg_visitor_subj" name="settings[visitor_email_subject]" value="<?php echo esc_attr( $settings['visitor_email_subject'] ); ?>">
                                </div>
                                <div class="rajtechbd-field">
                                    <label for="mtg_admin_subj"><?php esc_html_e( 'Admin Email Subject', 'rajtechbd' ); ?></label>
                                    <input type="text" id="mtg_admin_subj" name="settings[admin_email_subject]" value="<?php echo esc_attr( $settings['admin_email_subject'] ); ?>">
                                </div>
                            </div>
                            <p class="description" style="margin-top:-6px;">
                                <?php esc_html_e( 'Available placeholders: {site_name}, {ref}, {date}, {time}, {timezone}, {duration}, {subject}, {visitor_email}, {visitor_phone}, {status}', 'rajtechbd' ); ?>
                            </p>

                            <div class="rajtechbd-field">
                                <label for="mtg_visitor_note"><?php esc_html_e( 'Visitor Confirmation Email Note', 'rajtechbd' ); ?></label>
                                <textarea id="mtg_visitor_note" name="settings[visitor_email_footer_note]" rows="3"><?php echo esc_textarea( $settings['visitor_email_footer_note'] ); ?></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Section 5: Reusable Triggers -->
                    <div class="rajtechbd-panel rajtechbd-panel-full">
                        <h2 class="rajtechbd-panel-title"><?php esc_html_e( '5. Reusable Frontend Trigger Snippets', 'rajtechbd' ); ?></h2>
                        <p class="description" style="margin-top:0;">
                            <?php esc_html_e( 'Place a "Book a Meeting" button anywhere in pages, posts, Gutenberg, or Elementor:', 'rajtechbd' ); ?>
                        </p>
                        <div class="rajtechbd-two-col">
                            <div class="rajtechbd-code-box">
                                <strong><?php esc_html_e( 'WordPress Shortcode:', 'rajtechbd' ); ?></strong>
                                <code>[rajtechbd_book_meeting label="Book a Meeting"]</code>
                            </div>
                            <div class="rajtechbd-code-box">
                                <strong><?php esc_html_e( 'HTML / Elementor Button Attribute or URL:', 'rajtechbd' ); ?></strong>
                                <code>&lt;button type="button" data-open-meeting-modal&gt;Book a Meeting&lt;/button&gt;</code> &nbsp;or&nbsp; <code>#book-meeting</code>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rajtechbd-settings-submit-bar">
                    <button type="submit" class="button button-primary button-hero"><?php esc_html_e( 'Save Scheduling Configuration', 'rajtechbd' ); ?></button>
                </div>
            </form>

            <!-- Standalone Email Deliverability Diagnostic & Test Email Panel -->
            <div class="rajtechbd-panel rajtechbd-panel-full" style="margin-top:20px;">
                <h2 class="rajtechbd-panel-title"><?php esc_html_e( 'Email Deliverability Check (Prevent Spam Folder)', 'rajtechbd' ); ?></h2>
                <p class="description" style="margin-top:0;">
                    <?php esc_html_e( 'Gmail and Outlook classify server-generated WordPress emails as Spam when the From domain mismatches the server, DNS SPF/DKIM records are missing, or PHP mail() is used instead of authenticated SMTP.', 'rajtechbd' ); ?>
                </p>

                <div class="rajtechbd-diag-grid">
                    <div class="rajtechbd-diag-card <?php echo $diagnostics['from_aligned'] ? 'is-ok' : 'is-warn'; ?>">
                        <strong><?php esc_html_e( '1. From Header Domain Alignment', 'rajtechbd' ); ?></strong>
                        <p>
                            <code><?php echo esc_html( $diagnostics['effective_from'] ); ?></code><br>
                            <?php
                            echo $diagnostics['from_aligned']
                                ? esc_html__( 'Aligned with your website domain.', 'rajtechbd' )
                                : esc_html__( 'Warning: Effective From domain does not match site domain. Set a mailbox on your own domain.', 'rajtechbd' );
                            ?>
                        </p>
                    </div>

                    <div class="rajtechbd-diag-card is-ok">
                        <strong><?php esc_html_e( '2. Multipart Plain-Text + HTML MIME', 'rajtechbd' ); ?></strong>
                        <p><?php esc_html_e( 'Enabled. Outgoing booking emails automatically include both plain-text (AltBody) and clean HTML plus aligned Return-Path headers.', 'rajtechbd' ); ?></p>
                    </div>

                    <div class="rajtechbd-diag-card <?php echo $diagnostics['smtp_detected'] ? 'is-ok' : 'is-warn'; ?>">
                        <strong><?php esc_html_e( '3. Authenticated SMTP Plugin', 'rajtechbd' ); ?></strong>
                        <p>
                            <?php
                            echo $diagnostics['smtp_detected']
                                ? esc_html( sprintf( __( 'Detected (%s). Ensure the SMTP sender domain matches "%s".', 'rajtechbd' ), $diagnostics['smtp_label'], $diagnostics['effective_from'] ) )
                                : esc_html__( 'No WordPress SMTP plugin detected. PHP native mail() lacks DKIM signing on most hosts; install WP Mail SMTP or FluentSMTP with your host/Brevo/Mailgun SMTP credentials.', 'rajtechbd' );
                            ?>
                        </p>
                    </div>

                    <div class="rajtechbd-diag-card <?php echo ( $diagnostics['spf_ok'] && $diagnostics['dmarc_ok'] ) ? 'is-ok' : 'is-warn'; ?>">
                        <strong><?php esc_html_e( '4. Domain DNS (SPF & DMARC)', 'rajtechbd' ); ?></strong>
                        <p>
                            <?php echo esc_html( $diagnostics['dns_summary'] ); ?>
                        </p>
                    </div>
                </div>

                <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="rajtechbd-test-email-form">
                    <?php wp_nonce_field( 'rajtechbd_test_meeting_email_action', 'rajtechbd_test_email_nonce' ); ?>
                    <input type="hidden" name="action" value="rajtechbd_test_meeting_email">
                    <label for="mtg_test_email_to"><strong><?php esc_html_e( 'Send Test Confirmation Email To:', 'rajtechbd' ); ?></strong></label>
                    <input type="email" id="mtg_test_email_to" name="test_email_to" value="<?php echo esc_attr( $diagnostics['default_test_to'] ); ?>" required>
                    <button type="submit" class="button button-secondary"><?php esc_html_e( 'Send Test Email', 'rajtechbd' ); ?></button>
                </form>
            </div>
        </div>
        <?php
    }

    /**
     * Collect live deliverability diagnostics for the Settings screen.
     *
     * @param array<string, mixed> $settings Scheduler settings.
     * @return array<string, mixed>
     */
    protected static function get_email_deliverability_diagnostics( array $settings ) {
        $site_host       = RajTechBD_Meeting_Settings::get_site_host();
        $configured_from = isset( $settings['from_email'] ) ? sanitize_email( (string) $settings['from_email'] ) : '';
        $effective_from  = RajTechBD_Meeting_Settings::resolve_sender_email( $configured_from );
        $from_domain     = strtolower( substr( (string) strrchr( $effective_from, '@' ), 1 ) );
        $from_aligned    = ( $from_domain === $site_host || false !== strpos( $from_domain, $site_host ) );

        $smtp_label = '';
        if ( defined( 'WPMS_PLUGIN_VER' ) || class_exists( 'WPMailSMTP\\Core' ) ) {
            $smtp_label = 'WP Mail SMTP';
        } elseif ( defined( 'FLUENTMAIL' ) || defined( 'FLUENTMAIL_PLUGIN_FILE' ) ) {
            $smtp_label = 'FluentSMTP';
        } elseif ( class_exists( 'Postman' ) || defined( 'POST_SMTP_VER' ) ) {
            $smtp_label = 'Post SMTP';
        } elseif ( class_exists( 'SWPSmtp_Core' ) || defined( 'EasyWPSMTP_PLUGIN_VERSION' ) ) {
            $smtp_label = 'Easy WP SMTP';
        } elseif ( function_exists( 'has_action' ) && has_action( 'phpmailer_init' ) ) {
            $smtp_label = 'Custom phpmailer_init hook';
        }

        $spf_ok      = false;
        $dmarc_ok    = false;
        $dns_summary = __( 'DNS check unavailable on local or CLI environments.', 'rajtechbd' );

        $is_local_host = ( 'cli' === PHP_SAPI )
            || 'localhost' === $site_host
            || '.test' === substr( $site_host, -5 )
            || '.local' === substr( $site_host, -6 );

        if ( ! $is_local_host && function_exists( 'dns_get_record' ) ) {
            $cache_key = 'rajtechbd_mtg_dns_' . md5( $site_host );
            $dns_data  = get_transient( $cache_key );
            if ( ! is_array( $dns_data ) ) {
                $txt_records = @dns_get_record( $site_host, DNS_TXT ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
                if ( is_array( $txt_records ) ) {
                    foreach ( $txt_records as $rec ) {
                        if ( ! empty( $rec['txt'] ) && false !== stripos( $rec['txt'], 'v=spf1' ) ) {
                            $spf_ok = true;
                            break;
                        }
                    }
                }
                $dmarc_records = @dns_get_record( '_dmarc.' . $site_host, DNS_TXT ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
                if ( is_array( $dmarc_records ) ) {
                    foreach ( $dmarc_records as $rec ) {
                        if ( ! empty( $rec['txt'] ) && false !== stripos( $rec['txt'], 'v=DMARC1' ) ) {
                            $dmarc_ok = true;
                            break;
                        }
                    }
                }
                $dns_data = array(
                    'spf'   => $spf_ok,
                    'dmarc' => $dmarc_ok,
                );
                set_transient( $cache_key, $dns_data, 10 * MINUTE_IN_SECONDS );
            } else {
                $spf_ok   = ! empty( $dns_data['spf'] );
                $dmarc_ok = ! empty( $dns_data['dmarc'] );
            }

            $dns_summary = sprintf(
                /* translators: 1: host, 2: SPF status, 3: DMARC status */
                __( '%1$s — SPF: %2$s | DMARC: %3$s. Ensure DKIM is also enabled in your DNS / hosting email panel.', 'rajtechbd' ),
                $site_host,
                $spf_ok ? __( 'Found', 'rajtechbd' ) : __( 'Missing', 'rajtechbd' ),
                $dmarc_ok ? __( 'Found', 'rajtechbd' ) : __( 'Missing', 'rajtechbd' )
            );
        }

        $default_test_to = '';
        $admin_raw       = isset( $settings['admin_email'] ) ? (string) $settings['admin_email'] : '';
        foreach ( explode( ',', $admin_raw ) as $addr ) {
            $addr = sanitize_email( trim( $addr ) );
            if ( ! empty( $addr ) && is_email( $addr ) ) {
                $default_test_to = $addr;
                break;
            }
        }
        if ( '' === $default_test_to ) {
            $default_test_to = $effective_from;
        }

        return array(
            'site_host'             => $site_host,
            'configured_from'       => $configured_from,
            'effective_from'        => $effective_from,
            'is_free_webmail_from'  => ( '' !== $configured_from && RajTechBD_Meeting_Settings::is_free_webmail_domain( $configured_from ) ),
            'from_aligned'          => $from_aligned,
            'smtp_detected'         => ( '' !== $smtp_label ),
            'smtp_label'            => $smtp_label,
            'spf_ok'                => $spf_ok,
            'dmarc_ok'              => $dmarc_ok,
            'dns_summary'           => $dns_summary,
            'default_test_to'       => $default_test_to,
        );
    }

    /**
     * Send test email POST handler from Admin Settings.
     *
     * @return void
     */
    public static function handle_test_email() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'Unauthorized request.', 'rajtechbd' ), 403 );
        }

        check_admin_referer( 'rajtechbd_test_meeting_email_action', 'rajtechbd_test_email_nonce' );

        $to     = isset( $_POST['test_email_to'] ) ? sanitize_email( wp_unslash( $_POST['test_email_to'] ) ) : '';
        $result = RajTechBD_Meeting_Emails::send_test_email( $to );

        $user_key = function_exists( 'get_current_user_id' ) ? (int) get_current_user_id() : 0;
        set_transient( 'rajtechbd_mtg_test_email_res_' . $user_key, $result, 120 );

        wp_safe_redirect(
            admin_url( 'admin.php?page=rajtechbd-meetings-settings&test_email=' . ( ! empty( $result['sent'] ) ? 'sent' : 'failed' ) )
        );
        exit;
    }

    /**
     * Save settings POST handler.
     *
     * @return void
     */
    public static function handle_save_settings() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'Unauthorized request.', 'rajtechbd' ), 403 );
        }

        check_admin_referer( 'rajtechbd_save_meeting_settings_action', 'rajtechbd_meeting_settings_nonce' );

        $raw_settings = isset( $_POST['settings'] ) && is_array( $_POST['settings'] ) ? $_POST['settings'] : array();
        RajTechBD_Meeting_Settings::save( $raw_settings );
        self::purge_page_caches();

        wp_safe_redirect( admin_url( 'admin.php?page=rajtechbd-meetings-settings&updated=1' ) );
        exit;
    }

    /**
     * Quick 1-click handler to dynamically enable or disable the frontend calendar popup.
     *
     * @return void
     */
    public static function handle_toggle_popup() {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'Unauthorized request.', 'rajtechbd' ), 403 );
        }

        check_admin_referer( 'rajtechbd_toggle_meeting_popup_action', 'rajtechbd_toggle_nonce' );

        $settings                  = RajTechBD_Meeting_Settings::get_all();
        $target_state              = isset( $_POST['modal_enabled'] ) && '1' === $_POST['modal_enabled'];
        $settings['modal_enabled'] = $target_state;
        update_option( RajTechBD_Meeting_Settings::OPTION_KEY, $settings );
        self::purge_page_caches();

        $redirect = wp_get_referer();
        if ( ! $redirect ) {
            $redirect = admin_url( 'admin.php?page=rajtechbd-meetings' );
        }
        wp_safe_redirect( add_query_arg( 'popup_toggled', $target_state ? 'on' : 'off', $redirect ) );
        exit;
    }

    /**
     * Purge full-page caches (e.g. LiteSpeed Cache) after popup settings change.
     *
     * @return void
     */
    protected static function purge_page_caches() {
        do_action( 'litespeed_purge_all' );
        if ( class_exists( 'LiteSpeed_Cache_API' ) ) {
            LiteSpeed_Cache_API::purge_all();
        }
        if ( class_exists( 'LiteSpeed\\Cache\\API' ) ) {
            \LiteSpeed\Cache\API::purge_all();
        }
        if ( function_exists( 'wp_cache_clear_cache' ) ) {
            wp_cache_clear_cache();
        }
        if ( function_exists( 'rocket_clean_domain' ) ) {
            rocket_clean_domain();
        }
    }

    /**
     * Render shared top header bar across Meeting Scheduler admin screens.
     *
     * @param string       $active_tab 'calendar' | 'list' | 'settings'.
     * @param DateTimeZone $tz         Timezone.
     * @param string       $now_str    Formatted current local time.
     * @return void
     */
    protected static function render_admin_header( $active_tab, DateTimeZone $tz, $now_str ) {
        $settings      = RajTechBD_Meeting_Settings::get_all();
        $modal_enabled = ! empty( $settings['modal_enabled'] );
        $toggled       = isset( $_GET['popup_toggled'] ) ? sanitize_key( wp_unslash( $_GET['popup_toggled'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        ?>
        <div class="rajtechbd-admin-header">
            <div>
                <h1 class="rajtechbd-admin-title"><?php esc_html_e( 'Meeting Scheduler', 'rajtechbd' ); ?></h1>
                <p class="rajtechbd-admin-subtitle">
                    <span><?php echo esc_html( RajTechBD_Meeting_Settings::get_timezone_label( $tz ) ); ?></span>
                    <span class="rajtechbd-sep">&bull;</span>
                    <span><?php echo esc_html( $now_str ); ?></span>
                </p>
            </div>
            <div style="display:flex; flex-wrap:wrap; align-items:center; gap:10px;">
                <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin:0;">
                    <?php wp_nonce_field( 'rajtechbd_toggle_meeting_popup_action', 'rajtechbd_toggle_nonce' ); ?>
                    <input type="hidden" name="action" value="rajtechbd_toggle_meeting_popup">
                    <input type="hidden" name="modal_enabled" value="<?php echo $modal_enabled ? '0' : '1'; ?>">
                    <button type="submit" class="button <?php echo $modal_enabled ? 'rajtechbd-btn-warn' : 'button-primary'; ?>">
                        <?php echo $modal_enabled ? esc_html__( 'Disable Calendar Popup', 'rajtechbd' ) : esc_html__( 'Enable Calendar Popup', 'rajtechbd' ); ?>
                    </button>
                </form>

                <nav class="rajtechbd-subnav" aria-label="<?php esc_attr_e( 'Meeting Scheduler Navigation', 'rajtechbd' ); ?>">
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=rajtechbd-meetings' ) ); ?>" class="rajtechbd-subnav-link <?php echo 'calendar' === $active_tab ? 'is-active' : ''; ?>"><?php esc_html_e( 'Calendar & Schedule', 'rajtechbd' ); ?></a>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=rajtechbd-meetings-list' ) ); ?>" class="rajtechbd-subnav-link <?php echo 'list' === $active_tab ? 'is-active' : ''; ?>"><?php esc_html_e( 'All Bookings', 'rajtechbd' ); ?></a>
                    <a href="<?php echo esc_url( admin_url( 'admin.php?page=rajtechbd-meetings-settings' ) ); ?>" class="rajtechbd-subnav-link <?php echo 'settings' === $active_tab ? 'is-active' : ''; ?>"><?php esc_html_e( 'Popup & Settings', 'rajtechbd' ); ?></a>
                </nav>
            </div>
        </div>

        <?php if ( 'on' === $toggled || 'off' === $toggled ) : ?>
            <div class="notice notice-success is-dismissible">
                <p>
                    <?php
                    echo 'on' === $toggled
                        ? esc_html__( 'Calendar popup enabled on the website.', 'rajtechbd' )
                        : esc_html__( 'Calendar popup dynamically disabled on the website. Clicking Schedule Consultation will open the Contact page.', 'rajtechbd' );
                    ?>
                </p>
            </div>
        <?php endif; ?>

        <?php if ( ! $modal_enabled ) : ?>
            <div class="notice notice-warning">
                <p>
                    <strong><?php esc_html_e( 'Calendar Popup is currently disabled.', 'rajtechbd' ); ?></strong>
                    <?php esc_html_e( 'Visitors will not see the popup automatically or when clicking Schedule Consultation. Use "Enable Calendar Popup" above anytime to re-enable it.', 'rajtechbd' ); ?>
                </p>
            </div>
        <?php endif; ?>
        <?php
    }

    /**
     * Render reusable admin modal for reviewing, managing status, rescheduling, and deleting bookings.
     *
     * @return void
     */
    protected static function render_booking_detail_modal() {
        ?>
        <div id="rajtechbd-admin-modal" class="rajtechbd-admin-modal" hidden role="dialog" aria-modal="true" aria-labelledby="rajtechbd-admin-modal-title">
            <div class="rajtechbd-admin-modal-backdrop" data-admin-modal-close></div>
            <div class="rajtechbd-admin-modal-dialog">
                <div class="rajtechbd-admin-modal-head">
                    <div>
                        <span class="rajtechbd-modal-ref" id="rajtechbd-modal-ref"></span>
                        <h2 id="rajtechbd-admin-modal-title"><?php esc_html_e( 'Meeting Details', 'rajtechbd' ); ?></h2>
                    </div>
                    <button type="button" class="rajtechbd-admin-modal-close" data-admin-modal-close aria-label="<?php esc_attr_e( 'Close modal', 'rajtechbd' ); ?>">&times;</button>
                </div>

                <div class="rajtechbd-admin-modal-body" id="rajtechbd-admin-modal-body">
                    <div id="rajtechbd-admin-modal-alert" class="rajtechbd-admin-alert" hidden></div>

                    <div class="rajtechbd-detail-grid">
                        <div class="rajtechbd-detail-item">
                            <span><?php esc_html_e( 'Status', 'rajtechbd' ); ?></span>
                            <div id="rajtechbd-detail-status"></div>
                        </div>
                        <div class="rajtechbd-detail-item">
                            <span><?php esc_html_e( 'Visitor Email', 'rajtechbd' ); ?></span>
                            <div id="rajtechbd-detail-email"></div>
                        </div>
                        <div class="rajtechbd-detail-item">
                            <span><?php esc_html_e( 'Contact Number', 'rajtechbd' ); ?></span>
                            <div id="rajtechbd-detail-phone"></div>
                        </div>
                        <div class="rajtechbd-detail-item">
                            <span><?php esc_html_e( 'Date', 'rajtechbd' ); ?></span>
                            <strong id="rajtechbd-detail-date"></strong>
                        </div>
                        <div class="rajtechbd-detail-item">
                            <span><?php esc_html_e( 'Time & Duration', 'rajtechbd' ); ?></span>
                            <strong id="rajtechbd-detail-time"></strong>
                        </div>
                    </div>

                    <div class="rajtechbd-detail-block">
                        <span><?php esc_html_e( 'Meeting Subject / Agenda', 'rajtechbd' ); ?></span>
                        <div class="rajtechbd-detail-subject" id="rajtechbd-detail-subject"></div>
                    </div>

                    <div class="rajtechbd-detail-block">
                        <label for="rajtechbd-detail-notes"><?php esc_html_e( 'Internal Admin Notes', 'rajtechbd' ); ?></label>
                        <textarea id="rajtechbd-detail-notes" rows="2" placeholder="<?php esc_attr_e( 'Optional internal notes for your team...', 'rajtechbd' ); ?>"></textarea>
                        <div class="rajtechbd-notes-actions">
                            <button type="button" class="button" id="rajtechbd-save-notes-btn"><?php esc_html_e( 'Save Notes', 'rajtechbd' ); ?></button>
                            <span id="rajtechbd-detail-created" class="rajtechbd-meta-muted"></span>
                        </div>
                    </div>

                    <!-- Reschedule Drawer -->
                    <div id="rajtechbd-reschedule-panel" class="rajtechbd-reschedule-panel" hidden>
                        <h3><?php esc_html_e( 'Reschedule Meeting', 'rajtechbd' ); ?></h3>
                        <div class="rajtechbd-resched-row">
                            <div>
                                <label for="rajtechbd-resched-date"><?php esc_html_e( 'New Date', 'rajtechbd' ); ?></label>
                                <input type="date" id="rajtechbd-resched-date">
                            </div>
                            <label class="rajtechbd-inline-check">
                                <input type="checkbox" id="rajtechbd-resched-custom-toggle">
                                <span><?php esc_html_e( 'Allow custom off-grid time', 'rajtechbd' ); ?></span>
                            </label>
                        </div>

                        <div id="rajtechbd-resched-slots-wrap" class="rajtechbd-resched-slots"></div>

                        <div id="rajtechbd-resched-custom-wrap" class="rajtechbd-resched-custom" hidden>
                            <label for="rajtechbd-resched-custom-time"><?php esc_html_e( 'Custom Start Time', 'rajtechbd' ); ?></label>
                            <input type="time" id="rajtechbd-resched-custom-time">
                        </div>

                        <label class="rajtechbd-inline-check" style="margin-top:10px;">
                            <input type="checkbox" id="rajtechbd-resched-notify" checked>
                            <span><?php esc_html_e( 'Email updated schedule to visitor', 'rajtechbd' ); ?></span>
                        </label>

                        <div class="rajtechbd-resched-actions">
                            <button type="button" class="button button-primary" id="rajtechbd-resched-confirm-btn"><?php esc_html_e( 'Confirm Reschedule', 'rajtechbd' ); ?></button>
                            <button type="button" class="button" id="rajtechbd-resched-cancel-btn"><?php esc_html_e( 'Cancel', 'rajtechbd' ); ?></button>
                        </div>
                    </div>
                </div>

                <div class="rajtechbd-admin-modal-foot">
                    <div class="rajtechbd-modal-action-group">
                        <button type="button" class="button" data-modal-status="confirmed"><?php esc_html_e( 'Confirm', 'rajtechbd' ); ?></button>
                        <button type="button" class="button" data-modal-status="completed"><?php esc_html_e( 'Mark Completed', 'rajtechbd' ); ?></button>
                        <button type="button" class="button" id="rajtechbd-open-reschedule-btn"><?php esc_html_e( 'Reschedule', 'rajtechbd' ); ?></button>
                        <button type="button" class="button rajtechbd-btn-warn" data-modal-status="cancelled"><?php esc_html_e( 'Cancel Meeting', 'rajtechbd' ); ?></button>
                    </div>
                    <button type="button" class="button rajtechbd-btn-danger" id="rajtechbd-delete-booking-btn"><?php esc_html_e( 'Delete', 'rajtechbd' ); ?></button>
                </div>
            </div>
        </div>
        <?php
    }
}
