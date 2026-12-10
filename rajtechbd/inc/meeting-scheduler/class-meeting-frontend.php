<?php
/**
 * Meeting Scheduler Frontend Popup, Assets & Reusable Triggers
 *
 * Renders the minimalistic, responsive meeting booking popup modal in wp_footer,
 * enqueues lightweight modular CSS/JS assets, and provides a shortcode & template
 * helper for reusable "Book a Meeting" triggers across the site.
 *
 * @package RajTech_BD
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class RajTechBD_Meeting_Frontend {

    /**
     * Prevents duplicate modal output.
     *
     * @var bool
     */
    protected static $modal_rendered = false;

    /**
     * Register frontend hooks & shortcode.
     *
     * @return void
     */
    public static function register_hooks() {
        add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ) );
        add_action( 'wp_footer', array( __CLASS__, 'render_booking_modal' ), 50 );
        add_shortcode( 'rajtechbd_book_meeting', array( __CLASS__, 'shortcode_book_meeting' ) );
    }

    /**
     * Determine whether we are inside Elementor editor/preview mode.
     *
     * @return bool
     */
    protected static function is_elementor_editor_context() {
        if ( isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
            return true;
        }
        if ( class_exists( '\\Elementor\\Plugin' ) ) {
            if ( isset( \Elementor\Plugin::$instance->editor ) && \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
                return true;
            }
            if ( isset( \Elementor\Plugin::$instance->preview ) && \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
                return true;
            }
        }
        return false;
    }

    /**
     * Enqueue lightweight modular popup CSS and vanilla JS on public frontend pages.
     *
     * @return void
     */
    public static function enqueue_assets() {
        if ( is_admin() || is_feed() || self::is_elementor_editor_context() ) {
            return;
        }

        $settings = RajTechBD_Meeting_Settings::get_all();

        // If the calendar popup is dynamically disabled in Admin Settings, load zero popup assets.
        if ( empty( $settings['modal_enabled'] ) ) {
            return;
        }

        wp_enqueue_style(
            'rajtechbd-meeting-booking',
            RAJTECHBD_URI . '/assets/css/meeting-booking.css',
            array(),
            RAJTECHBD_VERSION
        );

        wp_enqueue_script(
            'rajtechbd-meeting-booking',
            RAJTECHBD_URI . '/assets/js/meeting-booking.js',
            array(),
            RAJTECHBD_VERSION,
            true
        );

        wp_localize_script(
            'rajtechbd-meeting-booking',
            'rajtechbdMeetingConfig',
            self::get_frontend_config( $settings )
        );
    }

    /**
     * Build the localized frontend configuration array for the booking modal script.
     *
     * @param array|null $settings Optional pre-fetched meeting settings.
     * @return array
     */
    public static function get_frontend_config( $settings = null ) {
        if ( null === $settings ) {
            $settings = RajTechBD_Meeting_Settings::get_all();
        }

        $fallback_status = isset( $_GET['meeting_booking'] ) ? sanitize_key( wp_unslash( $_GET['meeting_booking'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $fallback_msg    = isset( $_GET['meeting_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['meeting_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $fallback_ref    = isset( $_GET['meeting_ref'] ) ? sanitize_text_field( wp_unslash( $_GET['meeting_ref'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

        $is_landing_page = ( function_exists( 'is_front_page' ) && is_front_page() )
            || ( function_exists( 'is_home' ) && is_home() )
            || ( function_exists( 'is_page' ) && is_page( array( 'home', 'front-page' ) ) );
        $popup_scope     = isset( $settings['popup_scope'] ) ? (string) $settings['popup_scope'] : 'disabled';
        $should_auto     = false;

        if ( ! empty( $settings['popup_enabled'] ) && 'disabled' !== $popup_scope ) {
            if ( 'all_pages' === $popup_scope ) {
                $should_auto = true;
            } elseif ( 'landing_page' === $popup_scope ) {
                $should_auto = $is_landing_page;
            }
        }

        return array(
            'restBase'        => esc_url_raw( rest_url( 'rajtechbd/v1/meetings' ) ),
            'ajaxUrl'         => esc_url_raw( admin_url( 'admin-ajax.php' ) ),
            'nonce'           => wp_create_nonce( 'rajtechbd_meeting_booking' ),
            'modalEnabled'    => true,
            'popupEnabled'    => $should_auto,
            'popupScope'      => $popup_scope,
            'isLandingPage'   => $is_landing_page,
            'popupDelayMs'    => max( 0, (int) $settings['popup_delay_seconds'] ) * 1000,
            'fallbackStatus'  => $fallback_status,
            'fallbackMsg'     => $fallback_msg,
            'fallbackRef'     => $fallback_ref,
            'siteName'        => get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'RajTech BD Limited',
            'siteUrl'         => home_url( '/' ),
            'strings'         => array(
                'loading'           => __( 'Checking real-time availability...', 'rajtechbd' ),
                'noSlotsForDay'     => __( 'No open time slots remain for this date. Please select another day.', 'rajtechbd' ),
                'allDaysFull'       => __( 'All upcoming slots in the next 7 days are currently booked. Please reach out via our Contact page or WhatsApp.', 'rajtechbd' ),
                'emailRequired'     => __( 'Please enter your email address.', 'rajtechbd' ),
                'emailInvalid'      => __( 'Please enter a valid email address (e.g., name@company.com).', 'rajtechbd' ),
                'phoneRequired'     => __( 'Please enter your contact number.', 'rajtechbd' ),
                'phoneInvalid'      => __( 'Please enter a valid contact number (at least 7 digits).', 'rajtechbd' ),
                'dateRequired'      => __( 'Please select an available date.', 'rajtechbd' ),
                'timeRequired'      => __( 'Please select an available time slot.', 'rajtechbd' ),
                'subjectRequired'   => __( 'Please describe the meeting subject or agenda (minimum 3 characters).', 'rajtechbd' ),
                'subjectMax'        => __( 'Meeting subject must be 250 characters or fewer.', 'rajtechbd' ),
                'submitting'        => __( 'Scheduling...', 'rajtechbd' ),
                'submitLabel'       => __( 'Schedule Meeting', 'rajtechbd' ),
                'networkError'      => __( 'Unable to reach the scheduling server. Please check your connection and try again.', 'rajtechbd' ),
                'availableFor'      => __( 'Available times for', 'rajtechbd' ),
                'sessionMinutes'    => __( 'min session', 'rajtechbd' ),
                'downloadPng'       => __( 'Download PNG', 'rajtechbd' ),
                'downloadPdf'       => __( 'Download PDF', 'rajtechbd' ),
                'downloading'       => __( 'Preparing...', 'rajtechbd' ),
                'meetingLinkNote'   => __( 'We\'ll send your Google Meet or Microsoft Teams link via email 15 minutes before the meeting starts.', 'rajtechbd' ),
            ),
        );
    }

    /**
     * Render the meeting booking popup modal markup in wp_footer.
     * Includes progressive-enhancement server-rendered initial slots for non-JS fallback.
     *
     * @return void
     */
    public static function render_booking_modal() {
        if ( self::$modal_rendered || is_admin() || is_feed() || self::is_elementor_editor_context() ) {
            return;
        }

        $settings = RajTechBD_Meeting_Settings::get_all();
        if ( empty( $settings['modal_enabled'] ) ) {
            return;
        }

        self::$modal_rendered = true;

        $availability = RajTechBD_Meeting_Availability::get_7_day_availability( $settings );

        $popup_title    = ! empty( $settings['popup_title'] ) ? $settings['popup_title'] : __( 'Schedule a Meeting', 'rajtechbd' );
        $popup_subtitle = ! empty( $settings['popup_subtitle'] )
            ? $settings['popup_subtitle']
            : __( 'Select an available day and time slot to connect with our team.', 'rajtechbd' );

        $first_open_day = null;
        foreach ( $availability['days'] as $d ) {
            if ( ! empty( $d['available'] ) ) {
                $first_open_day = $d;
                break;
            }
        }

        $fallback_status = isset( $_GET['meeting_booking'] ) ? sanitize_key( wp_unslash( $_GET['meeting_booking'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $fallback_msg    = isset( $_GET['meeting_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['meeting_msg'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $fallback_ref    = isset( $_GET['meeting_ref'] ) ? sanitize_text_field( wp_unslash( $_GET['meeting_ref'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
        $has_fallback_banner = in_array( $fallback_status, array( 'success', 'error' ), true ) && '' !== $fallback_msg;
        ?>
        <div id="rajtechbd-booking-modal"
             class="rajtechbd-mtg-modal<?php echo $has_fallback_banner ? ' is-open' : ''; ?>"
             role="dialog"
             aria-modal="true"
             aria-labelledby="rajtechbd-mtg-title"
             aria-hidden="<?php echo $has_fallback_banner ? 'false' : 'true'; ?>">

            <div class="rajtechbd-mtg-backdrop" data-mtg-close></div>

            <!-- Decorative 4-Corner Tension Cable Overlay (60fps SVG, pointer-events: none) -->
            <svg id="rajtechbd-mtg-cables" class="rajtechbd-mtg-cables" aria-hidden="true" focusable="false">
                <g class="rajtechbd-mtg-cable-group" data-corner="tl">
                    <line class="rajtechbd-mtg-cable-shadow" x1="0" y1="0" x2="0" y2="0"></line>
                    <line class="rajtechbd-mtg-cable-wire" x1="0" y1="0" x2="0" y2="0"></line>
                    <rect class="rajtechbd-mtg-cable-pin" x="-2.5" y="-2.5" width="5" height="5"></rect>
                </g>
                <g class="rajtechbd-mtg-cable-group" data-corner="tr">
                    <line class="rajtechbd-mtg-cable-shadow" x1="0" y1="0" x2="0" y2="0"></line>
                    <line class="rajtechbd-mtg-cable-wire" x1="0" y1="0" x2="0" y2="0"></line>
                    <rect class="rajtechbd-mtg-cable-pin" x="-2.5" y="-2.5" width="5" height="5"></rect>
                </g>
                <g class="rajtechbd-mtg-cable-group" data-corner="bl">
                    <line class="rajtechbd-mtg-cable-shadow" x1="0" y1="0" x2="0" y2="0"></line>
                    <line class="rajtechbd-mtg-cable-wire" x1="0" y1="0" x2="0" y2="0"></line>
                    <rect class="rajtechbd-mtg-cable-pin" x="-2.5" y="-2.5" width="5" height="5"></rect>
                </g>
                <g class="rajtechbd-mtg-cable-group" data-corner="br">
                    <line class="rajtechbd-mtg-cable-shadow" x1="0" y1="0" x2="0" y2="0"></line>
                    <line class="rajtechbd-mtg-cable-wire" x1="0" y1="0" x2="0" y2="0"></line>
                    <rect class="rajtechbd-mtg-cable-pin" x="-2.5" y="-2.5" width="5" height="5"></rect>
                </g>
            </svg>

            <div class="rajtechbd-mtg-dialog" role="document">
                <!-- Header -->
                <div class="rajtechbd-mtg-header">
                    <div class="rajtechbd-mtg-header-text">
                        <div class="rajtechbd-mtg-eyebrow-row">
                            <span class="rajtechbd-mtg-eyebrow"><?php esc_html_e( 'BOOK A CONSULTATION', 'rajtechbd' ); ?></span>
                            <span class="rajtechbd-mtg-tz-badge" id="rajtechbd-mtg-tz-label">
                                <?php echo esc_html( $availability['timezone_label'] ); ?>
                            </span>
                        </div>
                        <h2 id="rajtechbd-mtg-title" class="rajtechbd-mtg-title"><?php echo esc_html( $popup_title ); ?></h2>
                        <p class="rajtechbd-mtg-subtitle"><?php echo esc_html( $popup_subtitle ); ?></p>
                        <?php
                        $direct_phone = isset( $settings['contact_phone'] ) ? trim( (string) $settings['contact_phone'] ) : '';
                        if ( '' !== $direct_phone ) :
                            $tel_href  = preg_replace( '/[^0-9+]/', '', $direct_phone );
                            $wa_digits = preg_replace( '/\D+/', '', $direct_phone );
                            ?>
                            <div class="rajtechbd-mtg-direct-contact">
                                <span class="rajtechbd-mtg-direct-label"><?php esc_html_e( 'Direct Call / WhatsApp:', 'rajtechbd' ); ?></span>
                                <a href="tel:<?php echo esc_attr( $tel_href ); ?>" class="rajtechbd-mtg-direct-link"><?php echo esc_html( $direct_phone ); ?></a>
                                <?php if ( '' !== $wa_digits ) : ?>
                                    <span class="rajtechbd-mtg-direct-sep" aria-hidden="true">|</span>
                                    <a href="https://wa.me/<?php echo esc_attr( $wa_digits ); ?>" target="_blank" rel="noopener" class="rajtechbd-mtg-direct-wa"><?php esc_html_e( 'WhatsApp', 'rajtechbd' ); ?></a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <button type="button"
                            class="rajtechbd-mtg-close"
                            id="rajtechbd-mtg-close-btn"
                            data-mtg-close
                            aria-label="<?php esc_attr_e( 'Close meeting booking dialog', 'rajtechbd' ); ?>">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>

                <!-- Body -->
                <div class="rajtechbd-mtg-body">
                    <!-- Alert Banner (Validation / Server Conflict / Fallback Result) -->
                    <div id="rajtechbd-mtg-alert"
                         class="rajtechbd-mtg-alert<?php echo $has_fallback_banner ? ( 'success' === $fallback_status ? ' is-success' : ' is-error' ) : ''; ?>"
                         role="alert"
                         <?php echo $has_fallback_banner ? '' : 'hidden'; ?>>
                        <?php if ( $has_fallback_banner ) : ?>
                            <strong><?php echo 'success' === $fallback_status && $fallback_ref ? esc_html( $fallback_ref ) . ' — ' : ''; ?></strong>
                            <span><?php echo esc_html( $fallback_msg ); ?></span>
                        <?php endif; ?>
                    </div>

                    <!-- Booking Form (Progressive Enhancement: works via REST/AJAX or standard POST fallback) -->
                    <form id="rajtechbd-mtg-form"
                          class="rajtechbd-mtg-form"
                          method="post"
                          action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
                          novalidate>
                        <?php wp_nonce_field( 'rajtechbd_meeting_booking', 'rajtechbd_meeting_nonce' ); ?>
                        <input type="hidden" name="action" value="rajtechbd_book_meeting_fallback">
                        <input type="hidden" id="rajtechbd-mtg-request-token" name="request_token" value="">

                        <!-- Honeypot field (hidden from assistive tech and sighted visitors) -->
                        <div class="rajtechbd-mtg-hp" aria-hidden="true">
                            <label for="rajtechbd-mtg-hp-url">Company Website</label>
                            <input type="text" id="rajtechbd-mtg-hp-url" name="company_website" value="" tabindex="-1" autocomplete="off">
                        </div>

                        <!-- 1. Email Address & Contact Number -->
                        <div class="rajtechbd-mtg-contact-grid">
                            <div class="rajtechbd-mtg-section">
                                <div class="rajtechbd-mtg-section-head">
                                    <label for="rajtechbd-mtg-email" class="rajtechbd-mtg-label">
                                        <?php esc_html_e( 'Email Address', 'rajtechbd' ); ?> <span class="rajtechbd-req" aria-hidden="true">*</span>
                                    </label>
                                    <span class="rajtechbd-mtg-hint"><?php esc_html_e( 'Link sent here', 'rajtechbd' ); ?></span>
                                </div>
                                <input type="email"
                                       id="rajtechbd-mtg-email"
                                       name="visitor_email"
                                       class="rajtechbd-mtg-input"
                                       required
                                       maxlength="190"
                                       autocomplete="email"
                                       placeholder="you@company.com">
                                <p id="rajtechbd-mtg-email-err" class="rajtechbd-mtg-field-err" hidden></p>
                            </div>

                            <div class="rajtechbd-mtg-section">
                                <div class="rajtechbd-mtg-section-head">
                                    <label for="rajtechbd-mtg-phone" class="rajtechbd-mtg-label">
                                        <?php esc_html_e( 'Contact Number', 'rajtechbd' ); ?> <span class="rajtechbd-req" aria-hidden="true">*</span>
                                    </label>
                                    <span class="rajtechbd-mtg-hint"><?php esc_html_e( 'Call / WhatsApp', 'rajtechbd' ); ?></span>
                                </div>
                                <input type="tel"
                                       id="rajtechbd-mtg-phone"
                                       name="visitor_phone"
                                       class="rajtechbd-mtg-input"
                                       required
                                       maxlength="40"
                                       autocomplete="tel"
                                       placeholder="+880 17XX-XXXXXX">
                                <p id="rajtechbd-mtg-phone-err" class="rajtechbd-mtg-field-err" hidden></p>
                            </div>
                        </div>

                        <!-- 2. Dynamic 7-Day Calendar -->
                        <div class="rajtechbd-mtg-section">
                            <div class="rajtechbd-mtg-section-head">
                                <span class="rajtechbd-mtg-label" id="rajtechbd-mtg-date-label">
                                    <?php esc_html_e( 'Select Date (Next 7 Days)', 'rajtechbd' ); ?> <span class="rajtechbd-req" aria-hidden="true">*</span>
                                </span>
                                <span class="rajtechbd-mtg-hint" id="rajtechbd-mtg-month-span">
                                    <?php
                                    if ( ! empty( $availability['days'] ) ) {
                                        $first_d = $availability['days'][0];
                                        $last_d  = $availability['days'][ count( $availability['days'] ) - 1 ];
                                        echo esc_html( $first_d['month_short'] === $last_d['month_short']
                                            ? $first_d['month_full'] . ' ' . $first_d['year']
                                            : $first_d['month_short'] . ' – ' . $last_d['month_short'] . ' ' . $last_d['year'] );
                                    }
                                    ?>
                                </span>
                            </div>

                            <div id="rajtechbd-mtg-days" class="rajtechbd-mtg-days" role="radiogroup" aria-labelledby="rajtechbd-mtg-date-label">
                                <?php foreach ( $availability['days'] as $day ) :
                                    $is_disabled = empty( $day['available'] );
                                    $is_selected = ( $first_open_day && $day['date'] === $first_open_day['date'] );
                                    ?>
                                    <label class="rajtechbd-mtg-day<?php echo $is_disabled ? ' is-disabled' : ''; ?><?php echo $is_selected ? ' is-selected' : ''; ?>"
                                           title="<?php echo esc_attr( $day['full_label'] . ' — ' . $day['reason'] ); ?>">
                                        <input type="radio"
                                               name="meeting_date"
                                               value="<?php echo esc_attr( $day['date'] ); ?>"
                                               <?php checked( $is_selected ); ?>
                                               <?php disabled( $is_disabled ); ?>>
                                        <span class="rajtechbd-day-wk"><?php echo esc_html( $day['weekday_short'] ); ?></span>
                                        <span class="rajtechbd-day-num"><?php echo esc_html( $day['day_num'] ); ?></span>
                                        <span class="rajtechbd-day-mo"><?php echo esc_html( $day['month_short'] ); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <p id="rajtechbd-mtg-date-err" class="rajtechbd-mtg-field-err" hidden></p>
                        </div>

                        <!-- 3. Available Time Slots -->
                        <div class="rajtechbd-mtg-section">
                            <div class="rajtechbd-mtg-section-head">
                                <span class="rajtechbd-mtg-label" id="rajtechbd-mtg-time-label">
                                    <?php
                                    if ( $first_open_day ) {
                                        echo esc_html( __( 'Available times for', 'rajtechbd' ) . ' ' . $first_open_day['weekday_short'] . ', ' . $first_open_day['month_short'] . ' ' . $first_open_day['day_num'] );
                                    } else {
                                        esc_html_e( 'Available Time Slots', 'rajtechbd' );
                                    }
                                    ?>
                                    <span class="rajtechbd-req" aria-hidden="true">*</span>
                                </span>
                                <span class="rajtechbd-mtg-hint" id="rajtechbd-mtg-duration-badge">
                                    <?php echo esc_html( sprintf( __( '%d min session', 'rajtechbd' ), (int) $availability['duration_minutes'] ) ); ?>
                                </span>
                            </div>

                            <div id="rajtechbd-mtg-slots" class="rajtechbd-mtg-slots" role="radiogroup" aria-labelledby="rajtechbd-mtg-time-label">
                                <?php if ( $first_open_day && ! empty( $first_open_day['slots'] ) ) : ?>
                                    <?php foreach ( $first_open_day['slots'] as $idx => $slot ) : ?>
                                        <label class="rajtechbd-mtg-slot<?php echo 0 === $idx ? ' is-selected' : ''; ?>">
                                            <input type="radio"
                                                   name="start_time"
                                                   value="<?php echo esc_attr( $slot['time'] ); ?>"
                                                   <?php checked( 0 === $idx ); ?>>
                                            <span><?php echo esc_html( $slot['label'] ); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <div class="rajtechbd-mtg-empty"><?php esc_html_e( 'No open time slots available for this date.', 'rajtechbd' ); ?></div>
                                <?php endif; ?>
                            </div>
                            <p id="rajtechbd-mtg-time-err" class="rajtechbd-mtg-field-err" hidden></p>
                        </div>

                        <!-- 4. Meeting Subject / Agenda -->
                        <div class="rajtechbd-mtg-section">
                            <div class="rajtechbd-mtg-section-head">
                                <label for="rajtechbd-mtg-subject" class="rajtechbd-mtg-label">
                                    <?php esc_html_e( 'Meeting Subject / Agenda', 'rajtechbd' ); ?> <span class="rajtechbd-req" aria-hidden="true">*</span>
                                </label>
                                <span class="rajtechbd-mtg-hint" id="rajtechbd-mtg-char-count">0 / 250</span>
                            </div>

                            <div class="rajtechbd-mtg-topics" aria-label="<?php esc_attr_e( 'Quick topic suggestions', 'rajtechbd' ); ?>">
                                <?php
                                $topic_suggestions = array(
                                    __( 'Project Discussion', 'rajtechbd' ),
                                    __( 'Website Development', 'rajtechbd' ),
                                    __( 'Business Consultation', 'rajtechbd' ),
                                    __( 'Partnership', 'rajtechbd' ),
                                    __( 'Technical Discussion', 'rajtechbd' ),
                                );
                                foreach ( $topic_suggestions as $topic ) :
                                    ?>
                                    <button type="button" class="rajtechbd-mtg-topic-chip" data-mtg-topic="<?php echo esc_attr( $topic ); ?>">
                                        <?php echo esc_html( $topic ); ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>

                            <textarea id="rajtechbd-mtg-subject"
                                      name="meeting_subject"
                                      class="rajtechbd-mtg-textarea"
                                      rows="2"
                                      required
                                      minlength="3"
                                      maxlength="250"
                                      placeholder="<?php esc_attr_e( 'Briefly describe the purpose of the meeting (e.g. Project Discussion, Website Development)...', 'rajtechbd' ); ?>"></textarea>
                            <p id="rajtechbd-mtg-subject-err" class="rajtechbd-mtg-field-err" hidden></p>
                        </div>

                        <!-- 5. Submit Bar -->
                        <div class="rajtechbd-mtg-footer">
                            <div class="rajtechbd-mtg-selection-summary" id="rajtechbd-mtg-summary">
                                <?php
                                if ( $first_open_day && ! empty( $first_open_day['slots'] ) ) {
                                    echo esc_html( $first_open_day['weekday_short'] . ', ' . $first_open_day['month_short'] . ' ' . $first_open_day['day_num'] . ' at ' . $first_open_day['slots'][0]['label'] );
                                } else {
                                    esc_html_e( 'Select a date & time slot', 'rajtechbd' );
                                }
                                ?>
                            </div>
                            <button type="submit" id="rajtechbd-mtg-submit-btn" class="rajtechbd-mtg-submit">
                                <?php esc_html_e( 'Schedule Meeting', 'rajtechbd' ); ?>
                            </button>
                        </div>
                    </form>

                    <!-- Confirmation View (shown on successful JS booking) -->
                    <div id="rajtechbd-mtg-success" class="rajtechbd-mtg-success" hidden>
                        <div class="rajtechbd-mtg-success-icon" aria-hidden="true">
                            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                        <h3 class="rajtechbd-mtg-success-title" id="rajtechbd-mtg-success-title"><?php esc_html_e( 'Meeting Scheduled', 'rajtechbd' ); ?></h3>
                        <p class="rajtechbd-mtg-success-desc" id="rajtechbd-mtg-success-desc">
                            <?php esc_html_e( 'A confirmation email with your meeting details has been sent to your inbox.', 'rajtechbd' ); ?>
                        </p>

                        <dl class="rajtechbd-mtg-confirm-card">
                            <div>
                                <dt><?php esc_html_e( 'Reference', 'rajtechbd' ); ?></dt>
                                <dd id="rajtechbd-conf-ref"></dd>
                            </div>
                            <div>
                                <dt><?php esc_html_e( 'Date', 'rajtechbd' ); ?></dt>
                                <dd id="rajtechbd-conf-date"></dd>
                            </div>
                            <div>
                                <dt><?php esc_html_e( 'Time', 'rajtechbd' ); ?></dt>
                                <dd id="rajtechbd-conf-time"></dd>
                            </div>
                            <div>
                                <dt><?php esc_html_e( 'Email', 'rajtechbd' ); ?></dt>
                                <dd id="rajtechbd-conf-email"></dd>
                            </div>
                            <div>
                                <dt><?php esc_html_e( 'Contact Number', 'rajtechbd' ); ?></dt>
                                <dd id="rajtechbd-conf-phone"></dd>
                            </div>
                            <div>
                                <dt><?php esc_html_e( 'Subject', 'rajtechbd' ); ?></dt>
                                <dd id="rajtechbd-conf-subject"></dd>
                            </div>
                        </dl>

                        <p class="rajtechbd-mtg-link-note" id="rajtechbd-mtg-link-note">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polygon points="23 7 16 12 23 17 23 7"></polygon>
                                <rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect>
                            </svg>
                            <span><?php esc_html_e( 'We\'ll send your Google Meet or Microsoft Teams link via email 15 minutes before the meeting starts.', 'rajtechbd' ); ?></span>
                        </p>

                        <div class="rajtechbd-mtg-download-row" aria-label="<?php esc_attr_e( 'Download meeting confirmation', 'rajtechbd' ); ?>">
                            <button type="button" class="rajtechbd-mtg-download-btn" id="rajtechbd-mtg-download-png">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                    <polyline points="21 15 16 10 5 21"></polyline>
                                </svg>
                                <span><?php esc_html_e( 'Download PNG', 'rajtechbd' ); ?></span>
                            </button>
                            <button type="button" class="rajtechbd-mtg-download-btn" id="rajtechbd-mtg-download-pdf">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                    <polyline points="14 2 14 8 20 8"></polyline>
                                    <path d="M12 18v-6"></path>
                                    <path d="M9 15l3 3 3-3"></path>
                                </svg>
                                <span><?php esc_html_e( 'Download PDF', 'rajtechbd' ); ?></span>
                            </button>
                        </div>

                        <div class="rajtechbd-mtg-success-actions">
                            <button type="button" class="rajtechbd-mtg-submit" data-mtg-close><?php esc_html_e( 'Done', 'rajtechbd' ); ?></button>
                            <button type="button" class="rajtechbd-mtg-secondary-btn" id="rajtechbd-mtg-book-another"><?php esc_html_e( 'Book Another Meeting', 'rajtechbd' ); ?></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }

    /**
     * Reusable shortcode: [rajtechbd_book_meeting label="Book a Meeting" class="" variant="primary"]
     *
     * @param array<string, string> $atts Shortcode attributes.
     * @return string
     */
    public static function shortcode_book_meeting( $atts ) {
        $atts = shortcode_atts(
            array(
                'label'   => __( 'Book a Meeting', 'rajtechbd' ),
                'class'   => '',
                'variant' => 'primary',
            ),
            $atts,
            'rajtechbd_book_meeting'
        );

        return self::render_trigger_button( $atts );
    }

    /**
     * Reusable button HTML generator for theme templates and shortcodes.
     *
     * @param array<string, string> $args Button options.
     * @return string
     */
    public static function render_trigger_button( $args = array() ) {
        $defaults = array(
            'label'   => __( 'Book a Meeting', 'rajtechbd' ),
            'class'   => '',
            'variant' => 'primary',
        );
        $args     = wp_parse_args( $args, $defaults );

        $base_class = 'rajtechbd-mtg-trigger-btn rajtechbd-mtg-trigger-' . sanitize_html_class( $args['variant'] );
        if ( ! empty( $args['class'] ) ) {
            $base_class .= ' ' . $args['class'];
        }

        $settings = RajTechBD_Meeting_Settings::get_all();
        if ( empty( $settings['modal_enabled'] ) ) {
            $contact_url = home_url( '/contact/' );
            return sprintf(
                '<a href="%s" class="%s">%s</a>',
                esc_url( $contact_url ),
                esc_attr( trim( $base_class ) ),
                esc_html( $args['label'] )
            );
        }

        return sprintf(
            '<button type="button" class="%s" data-open-meeting-modal>%s</button>',
            esc_attr( trim( $base_class ) ),
            esc_html( $args['label'] )
        );
    }
}
