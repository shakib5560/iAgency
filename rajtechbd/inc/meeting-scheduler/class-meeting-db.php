<?php
/**
 * Meeting Scheduler Database Layer & Transactional Conflict Prevention
 *
 * Manages the custom InnoDB bookings table, atomic row-locked booking
 * creation/rescheduling, status transitions, and filtered queries.
 *
 * @package RajTech_BD
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class RajTechBD_Meeting_DB {

    const DB_VERSION      = '1.1.0';
    const DB_VERSION_OPT  = 'rajtechbd_meeting_db_version';
    const LOCK_NAME       = 'rajtechbd_meeting_booking_lock';
    const LOCK_TIMEOUT    = 5;

    /**
     * Allowed booking statuses.
     *
     * @return array<int, string>
     */
    public static function get_statuses() {
        return array( 'pending', 'confirmed', 'cancelled', 'completed' );
    }

    /**
     * Statuses that occupy a calendar slot (cancelled releases the slot).
     *
     * @return array<int, string>
     */
    public static function get_blocking_statuses() {
        return array( 'pending', 'confirmed', 'completed' );
    }

    /**
     * Custom table name.
     *
     * @return string
     */
    public static function get_table_name() {
        global $wpdb;
        return $wpdb->prefix . 'rajtechbd_meetings';
    }

    /**
     * Create or upgrade the bookings table if needed.
     *
     * @return void
     */
    public static function maybe_install() {
        if ( get_option( self::DB_VERSION_OPT ) === self::DB_VERSION ) {
            return;
        }
        self::install_table();
    }

    /**
     * Run dbDelta table installation with InnoDB engine for row-level locking.
     *
     * @return void
     */
    public static function install_table() {
        global $wpdb;

        $table_name      = self::get_table_name();
        $charset_collate = $wpdb->get_charset_collate();

        if ( ! function_exists( 'dbDelta' ) && defined( 'ABSPATH' ) && file_exists( ABSPATH . 'wp-admin/includes/upgrade.php' ) ) {
            require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        }

        $sql = "CREATE TABLE {$table_name} (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            booking_ref varchar(32) NOT NULL,
            visitor_email varchar(190) NOT NULL,
            visitor_phone varchar(40) NOT NULL DEFAULT '',
            meeting_subject varchar(300) NOT NULL,
            meeting_date date NOT NULL,
            start_time char(5) NOT NULL,
            end_time char(5) NOT NULL,
            duration_minutes smallint(5) unsigned NOT NULL DEFAULT 30,
            buffer_minutes smallint(5) unsigned NOT NULL DEFAULT 15,
            start_datetime_utc datetime NOT NULL,
            end_datetime_utc datetime NOT NULL,
            timezone varchar(64) NOT NULL DEFAULT 'UTC',
            status varchar(20) NOT NULL DEFAULT 'confirmed',
            admin_notes text NULL,
            created_at datetime NOT NULL,
            updated_at datetime NOT NULL,
            PRIMARY KEY  (id),
            UNIQUE KEY booking_ref (booking_ref),
            KEY idx_status_utc (status, start_datetime_utc, end_datetime_utc),
            KEY idx_meeting_date (meeting_date, status),
            KEY idx_visitor_email (visitor_email),
            KEY idx_visitor_phone (visitor_phone)
        ) ENGINE=InnoDB {$charset_collate};";

        if ( function_exists( 'dbDelta' ) ) {
            dbDelta( $sql );
        }

        // Fallback check in case dbDelta skipped execution in restricted environments.
        $exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) );
        if ( $exists !== $table_name ) {
            $wpdb->query( $sql );
        } else {
            // Explicit column upgrade check for pre-1.1.0 tables.
            $phone_col = $wpdb->get_var( "SHOW COLUMNS FROM {$table_name} LIKE 'visitor_phone'" );
            if ( 'visitor_phone' !== $phone_col ) {
                $wpdb->query( "ALTER TABLE {$table_name} ADD COLUMN visitor_phone varchar(40) NOT NULL DEFAULT '' AFTER visitor_email, ADD KEY idx_visitor_phone (visitor_phone)" );
            }
        }

        update_option( self::DB_VERSION_OPT, self::DB_VERSION );
    }

    /**
     * Atomically create a new meeting booking with server-side validation,
     * MySQL advisory lock, InnoDB transaction, and buffer-aware conflict check.
     *
     * @param array<string, mixed>   $input             Raw booking input.
     * @param bool                   $is_admin          Whether created by an admin.
     * @param DateTimeImmutable|null $now_utc           Optional UTC timestamp override (tests).
     * @param bool                   $allow_custom_time Allow off-grid time when $is_admin is true.
     * @return array<string, mixed>|WP_Error Formatted booking row on success or WP_Error.
     */
    public static function create_booking( array $input, $is_admin = false, $now_utc = null, $allow_custom_time = false ) {
        global $wpdb;

        self::maybe_install();

        $settings = RajTechBD_Meeting_Settings::get_all();
        $tz       = RajTechBD_Meeting_Settings::resolve_timezone( $settings );
        $utc_tz   = new DateTimeZone( 'UTC' );
        $now_utc  = $now_utc instanceof DateTimeImmutable ? $now_utc->setTimezone( $utc_tz ) : new DateTimeImmutable( 'now', $utc_tz );

        // 1. Validate & sanitize email.
        $raw_email = isset( $input['visitor_email'] ) ? trim( (string) wp_unslash( $input['visitor_email'] ) ) : '';
        $email     = sanitize_email( $raw_email );
        if ( empty( $email ) || ! is_email( $email ) || strlen( $email ) > 190 ) {
            return new WP_Error(
                'invalid_email',
                __( 'Please enter a valid email address.', 'rajtechbd' ),
                array( 'status' => 422, 'field' => 'visitor_email' )
            );
        }

        // 1b. Validate & sanitize client contact number.
        $raw_phone = isset( $input['visitor_phone'] ) ? trim( (string) wp_unslash( $input['visitor_phone'] ) ) : '';
        $phone     = trim( (string) preg_replace( '/\s+/', ' ', preg_replace( '/[^0-9+\-\s()]/', '', sanitize_text_field( $raw_phone ) ) ) );
        $digits    = preg_replace( '/\D+/', '', $phone );
        if ( ! $is_admin ) {
            if ( '' === $phone || strlen( $digits ) < 7 || strlen( $digits ) > 20 || strlen( $phone ) > 40 ) {
                return new WP_Error(
                    'invalid_phone',
                    __( 'Please enter a valid contact number (at least 7 digits) so our team can reach you.', 'rajtechbd' ),
                    array( 'status' => 422, 'field' => 'visitor_phone' )
                );
            }
        } elseif ( '' !== $phone && ( strlen( $digits ) < 7 || strlen( $phone ) > 40 ) ) {
            return new WP_Error(
                'invalid_phone',
                __( 'Contact number format is invalid.', 'rajtechbd' ),
                array( 'status' => 422, 'field' => 'visitor_phone' )
            );
        } else {
            $phone = substr( $phone, 0, 40 );
        }

        // 2. Validate & sanitize meeting subject / agenda.
        $raw_subject = isset( $input['meeting_subject'] ) ? (string) wp_unslash( $input['meeting_subject'] ) : '';
        $subject     = trim( preg_replace( '/\s+/u', ' ', sanitize_textarea_field( $raw_subject ) ) );
        $subject_len = function_exists( 'mb_strlen' ) ? mb_strlen( $subject, 'UTF-8' ) : strlen( $subject );
        if ( $subject_len < 3 ) {
            return new WP_Error(
                'invalid_subject',
                __( 'Please enter a brief meeting subject or agenda (at least 3 characters).', 'rajtechbd' ),
                array( 'status' => 422, 'field' => 'meeting_subject' )
            );
        }
        if ( $subject_len > 250 ) {
            return new WP_Error(
                'subject_too_long',
                __( 'Meeting subject must be 250 characters or fewer.', 'rajtechbd' ),
                array( 'status' => 422, 'field' => 'meeting_subject' )
            );
        }

        // 3. Validate date & time against current schedule rules.
        $meeting_date = isset( $input['meeting_date'] ) ? sanitize_text_field( wp_unslash( (string) $input['meeting_date'] ) ) : '';
        $start_time   = isset( $input['start_time'] ) ? sanitize_text_field( wp_unslash( (string) $input['start_time'] ) ) : '';

        $slot_info = RajTechBD_Meeting_Availability::validate_requested_slot( $meeting_date, $start_time, $settings, $now_utc, $is_admin, ( $is_admin && $allow_custom_time ) );
        if ( is_wp_error( $slot_info ) ) {
            return $slot_info;
        }

        // 4. Determine initial status.
        $status = isset( $settings['default_status'] ) && 'pending' === $settings['default_status'] ? 'pending' : 'confirmed';
        if ( $is_admin && isset( $input['status'] ) ) {
            $req_status = sanitize_key( (string) $input['status'] );
            if ( in_array( $req_status, self::get_statuses(), true ) ) {
                $status = $req_status;
            }
        }

        // 5. Idempotency token check before touching DB lock.
        $request_token = isset( $input['request_token'] ) ? preg_replace( '/[^a-zA-Z0-9_-]/', '', (string) $input['request_token'] ) : '';
        if ( '' !== $request_token ) {
            $cached_id = get_transient( 'rajtechbd_mtg_req_' . md5( $request_token ) );
            if ( $cached_id ) {
                $existing = self::get_booking( (int) $cached_id );
                if ( $existing ) {
                    return $existing;
                }
            }
        }

        $table       = self::get_table_name();
        $max_per_day = max( 0, (int) $settings['max_bookings_per_day'] );
        $now_utc_str = $now_utc->format( 'Y-m-d H:i:s' );

        // 6. Acquire named mutex lock + InnoDB transaction for true concurrent safety.
        $lock_acquired = self::acquire_lock();
        if ( false === $lock_acquired ) {
            return new WP_Error(
                'booking_busy',
                __( 'Another booking is currently being finalized. Please try again in a moment.', 'rajtechbd' ),
                array( 'status' => 503 )
            );
        }

        $transaction_started = false;

        try {
            $wpdb->query( 'START TRANSACTION' );
            $transaction_started = true;

            // 6a. Prevent duplicate submission by the same visitor for the same start instant.
            $dup_id = $wpdb->get_var(
                $wpdb->prepare(
                    "SELECT id FROM {$table}
                     WHERE visitor_email = %s
                       AND start_datetime_utc = %s
                       AND status IN ('pending', 'confirmed', 'completed')
                     LIMIT 1
                     FOR UPDATE",
                    $email,
                    $slot_info['start_datetime_utc']
                )
            );
            if ( $dup_id ) {
                $wpdb->query( 'ROLLBACK' );
                $transaction_started = false;
                return new WP_Error(
                    'duplicate_booking',
                    __( 'A meeting for this email and time slot is already scheduled.', 'rajtechbd' ),
                    array( 'status' => 409 )
                );
            }

            // 6b. Enforce max bookings per day inside transaction.
            if ( $max_per_day > 0 ) {
                $day_count = (int) $wpdb->get_var(
                    $wpdb->prepare(
                        "SELECT COUNT(*) FROM {$table}
                         WHERE status IN ('pending', 'confirmed', 'completed')
                           AND start_datetime_utc >= %s
                           AND start_datetime_utc < %s
                         FOR UPDATE",
                        $slot_info['day_start_utc'],
                        $slot_info['day_end_utc']
                    )
                );
                if ( $day_count >= $max_per_day ) {
                    $wpdb->query( 'ROLLBACK' );
                    $transaction_started = false;
                    return new WP_Error(
                        'day_full',
                        __( 'This date has reached its maximum daily meeting limit. Please choose another date.', 'rajtechbd' ),
                        array( 'status' => 409 )
                    );
                }
            }

            // 6c. Enforce overlap & buffer conflict check inside transaction.
            $conflict_id = $wpdb->get_var(
                $wpdb->prepare(
                    "SELECT id FROM {$table}
                     WHERE status IN ('pending', 'confirmed', 'completed')
                       AND start_datetime_utc < %s
                       AND end_datetime_utc > %s
                     LIMIT 1
                     FOR UPDATE",
                    $slot_info['check_end_plus_buf'],
                    $slot_info['check_start_minus_buf']
                )
            );

            if ( $conflict_id ) {
                $wpdb->query( 'ROLLBACK' );
                $transaction_started = false;
                return new WP_Error(
                    'slot_conflict',
                    __( 'This time slot was just booked or overlaps with another meeting. Availability has been refreshed — please select another time.', 'rajtechbd' ),
                    array( 'status' => 409 )
                );
            }

            // 6d. Insert booking row.
            $booking_ref = self::generate_booking_ref( $slot_info['meeting_date'] );
            $admin_notes = ( $is_admin && isset( $input['admin_notes'] ) )
                ? sanitize_textarea_field( wp_unslash( (string) $input['admin_notes'] ) )
                : '';

            $inserted = $wpdb->insert(
                $table,
                array(
                    'booking_ref'        => $booking_ref,
                    'visitor_email'      => $email,
                    'visitor_phone'      => $phone,
                    'meeting_subject'    => $subject,
                    'meeting_date'       => $slot_info['meeting_date'],
                    'start_time'         => $slot_info['start_time'],
                    'end_time'           => $slot_info['end_time'],
                    'duration_minutes'   => $slot_info['duration_minutes'],
                    'buffer_minutes'     => $slot_info['buffer_minutes'],
                    'start_datetime_utc' => $slot_info['start_datetime_utc'],
                    'end_datetime_utc'   => $slot_info['end_datetime_utc'],
                    'timezone'           => $slot_info['timezone'],
                    'status'             => $status,
                    'admin_notes'        => $admin_notes,
                    'created_at'         => $now_utc_str,
                    'updated_at'         => $now_utc_str,
                ),
                array(
                    '%s', '%s', '%s', '%s', '%s', '%s', '%s',
                    '%d', '%d', '%s', '%s', '%s', '%s', '%s', '%s', '%s',
                )
            );

            if ( false === $inserted ) {
                $wpdb->query( 'ROLLBACK' );
                $transaction_started = false;
                return new WP_Error(
                    'db_insert_failed',
                    __( 'Unable to save your booking at this moment. Please try again.', 'rajtechbd' ),
                    array( 'status' => 500 )
                );
            }

            $booking_id = (int) $wpdb->insert_id;
            $wpdb->query( 'COMMIT' );
            $transaction_started = false;

            if ( '' !== $request_token ) {
                set_transient( 'rajtechbd_mtg_req_' . md5( $request_token ), $booking_id, 5 * MINUTE_IN_SECONDS );
            }

            return self::get_booking( $booking_id, $tz );
        } catch ( Throwable $e ) {
            if ( $transaction_started ) {
                $wpdb->query( 'ROLLBACK' );
            }
            return new WP_Error(
                'booking_exception',
                __( 'Unexpected server error while processing booking.', 'rajtechbd' ),
                array( 'status' => 500 )
            );
        } finally {
            if ( true === $lock_acquired ) {
                self::release_lock();
            }
        }
    }

    /**
     * Atomically reschedule an existing booking while checking conflicts and buffers.
     *
     * @param int    $booking_id        Target booking ID.
     * @param string $new_date          New Y-m-d date.
     * @param string $new_time          New H:i time.
     * @param bool   $allow_custom_time Allow off-grid time inside admin reschedule.
     * @return array<string, mixed>|WP_Error
     */
    public static function reschedule_booking( $booking_id, $new_date, $new_time, $allow_custom_time = false ) {
        global $wpdb;

        self::maybe_install();

        $booking_id = (int) $booking_id;
        if ( $booking_id <= 0 ) {
            return new WP_Error( 'invalid_id', __( 'Invalid booking ID.', 'rajtechbd' ), array( 'status' => 404 ) );
        }

        $settings = RajTechBD_Meeting_Settings::get_all();
        $tz       = RajTechBD_Meeting_Settings::resolve_timezone( $settings );
        $utc_tz   = new DateTimeZone( 'UTC' );
        $now_utc  = new DateTimeImmutable( 'now', $utc_tz );

        $slot_info = RajTechBD_Meeting_Availability::validate_requested_slot(
            $new_date,
            $new_time,
            $settings,
            $now_utc,
            true,
            $allow_custom_time
        );

        if ( is_wp_error( $slot_info ) ) {
            return $slot_info;
        }

        $table         = self::get_table_name();
        $max_per_day   = max( 0, (int) $settings['max_bookings_per_day'] );
        $lock_acquired = self::acquire_lock();

        if ( false === $lock_acquired ) {
            return new WP_Error( 'booking_busy', __( 'Scheduler is currently busy. Please retry.', 'rajtechbd' ), array( 'status' => 503 ) );
        }

        $transaction_started = false;

        try {
            $wpdb->query( 'START TRANSACTION' );
            $transaction_started = true;

            $existing = $wpdb->get_row(
                $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d FOR UPDATE", $booking_id ),
                ARRAY_A
            );

            if ( ! $existing ) {
                $wpdb->query( 'ROLLBACK' );
                $transaction_started = false;
                return new WP_Error( 'not_found', __( 'Booking not found.', 'rajtechbd' ), array( 'status' => 404 ) );
            }

            if ( $max_per_day > 0 ) {
                $day_count = (int) $wpdb->get_var(
                    $wpdb->prepare(
                        "SELECT COUNT(*) FROM {$table}
                         WHERE id <> %d
                           AND status IN ('pending', 'confirmed', 'completed')
                           AND start_datetime_utc >= %s
                           AND start_datetime_utc < %s
                         FOR UPDATE",
                        $booking_id,
                        $slot_info['day_start_utc'],
                        $slot_info['day_end_utc']
                    )
                );
                if ( $day_count >= $max_per_day ) {
                    $wpdb->query( 'ROLLBACK' );
                    $transaction_started = false;
                    return new WP_Error(
                        'day_full',
                        __( 'Target date has reached its maximum daily booking limit.', 'rajtechbd' ),
                        array( 'status' => 409 )
                    );
                }
            }

            $conflict_id = $wpdb->get_var(
                $wpdb->prepare(
                    "SELECT id FROM {$table}
                     WHERE id <> %d
                       AND status IN ('pending', 'confirmed', 'completed')
                       AND start_datetime_utc < %s
                       AND end_datetime_utc > %s
                     LIMIT 1
                     FOR UPDATE",
                    $booking_id,
                    $slot_info['check_end_plus_buf'],
                    $slot_info['check_start_minus_buf']
                )
            );

            if ( $conflict_id ) {
                $wpdb->query( 'ROLLBACK' );
                $transaction_started = false;
                return new WP_Error(
                    'slot_conflict',
                    __( 'Selected reschedule time conflicts with another active meeting or buffer period.', 'rajtechbd' ),
                    array( 'status' => 409 )
                );
            }

            $new_status = ( 'cancelled' === $existing['status'] ) ? 'confirmed' : $existing['status'];
            $now_str    = $now_utc->format( 'Y-m-d H:i:s' );

            $updated = $wpdb->update(
                $table,
                array(
                    'meeting_date'       => $slot_info['meeting_date'],
                    'start_time'         => $slot_info['start_time'],
                    'end_time'           => $slot_info['end_time'],
                    'duration_minutes'   => $slot_info['duration_minutes'],
                    'buffer_minutes'     => $slot_info['buffer_minutes'],
                    'start_datetime_utc' => $slot_info['start_datetime_utc'],
                    'end_datetime_utc'   => $slot_info['end_datetime_utc'],
                    'timezone'           => $slot_info['timezone'],
                    'status'             => $new_status,
                    'updated_at'         => $now_str,
                ),
                array( 'id' => $booking_id ),
                array( '%s', '%s', '%s', '%d', '%d', '%s', '%s', '%s', '%s', '%s' ),
                array( '%d' )
            );

            if ( false === $updated ) {
                $wpdb->query( 'ROLLBACK' );
                $transaction_started = false;
                return new WP_Error( 'db_update_failed', __( 'Could not reschedule booking.', 'rajtechbd' ), array( 'status' => 500 ) );
            }

            $wpdb->query( 'COMMIT' );
            $transaction_started = false;

            return self::get_booking( $booking_id, $tz );
        } catch ( Throwable $e ) {
            if ( $transaction_started ) {
                $wpdb->query( 'ROLLBACK' );
            }
            return new WP_Error( 'reschedule_exception', __( 'Error rescheduling booking.', 'rajtechbd' ), array( 'status' => 500 ) );
        } finally {
            if ( true === $lock_acquired ) {
                self::release_lock();
            }
        }
    }

    /**
     * Update booking status safely (verifying conflicts when reactivating a cancelled booking).
     *
     * @param int    $booking_id Booking ID.
     * @param string $new_status Target status.
     * @return array<string, mixed>|WP_Error
     */
    public static function update_status( $booking_id, $new_status ) {
        global $wpdb;

        self::maybe_install();

        $booking_id = (int) $booking_id;
        $new_status = sanitize_key( (string) $new_status );

        if ( $booking_id <= 0 || ! in_array( $new_status, self::get_statuses(), true ) ) {
            return new WP_Error( 'invalid_params', __( 'Invalid booking ID or status.', 'rajtechbd' ), array( 'status' => 422 ) );
        }

        $table         = self::get_table_name();
        $settings      = RajTechBD_Meeting_Settings::get_all();
        $tz            = RajTechBD_Meeting_Settings::resolve_timezone( $settings );
        $utc_tz        = new DateTimeZone( 'UTC' );
        $buffer        = max( 0, (int) $settings['buffer_minutes'] );
        $now_str       = ( new DateTimeImmutable( 'now', $utc_tz ) )->format( 'Y-m-d H:i:s' );
        $lock_acquired = self::acquire_lock();

        if ( false === $lock_acquired ) {
            return new WP_Error( 'booking_busy', __( 'Scheduler is currently busy. Please retry.', 'rajtechbd' ), array( 'status' => 503 ) );
        }

        $transaction_started = false;

        try {
            $wpdb->query( 'START TRANSACTION' );
            $transaction_started = true;

            $existing = $wpdb->get_row(
                $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d FOR UPDATE", $booking_id ),
                ARRAY_A
            );

            if ( ! $existing ) {
                $wpdb->query( 'ROLLBACK' );
                $transaction_started = false;
                return new WP_Error( 'not_found', __( 'Booking not found.', 'rajtechbd' ), array( 'status' => 404 ) );
            }

            // Prevent cancelling already-cancelled or completed meetings.
            if ( 'cancelled' === $new_status ) {
                if ( 'cancelled' === $existing['status'] ) {
                    $wpdb->query( 'ROLLBACK' );
                    $transaction_started = false;
                    return new WP_Error(
                        'already_cancelled',
                        __( 'This meeting is already cancelled.', 'rajtechbd' ),
                        array( 'status' => 409 )
                    );
                }
                if ( 'completed' === $existing['status'] ) {
                    $wpdb->query( 'ROLLBACK' );
                    $transaction_started = false;
                    return new WP_Error(
                        'cannot_cancel_completed',
                        __( 'Completed meetings cannot be cancelled.', 'rajtechbd' ),
                        array( 'status' => 409 )
                    );
                }
            }

            // If reactivating a cancelled booking, verify no other booking took the slot.
            if ( 'cancelled' === $existing['status'] && 'cancelled' !== $new_status ) {
                $start_dt = DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $existing['start_datetime_utc'], $utc_tz );
                $end_dt   = DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $existing['end_datetime_utc'], $utc_tz );

                if ( $start_dt && $end_dt ) {
                    $check_start = $start_dt->modify( '-' . $buffer . ' minutes' )->format( 'Y-m-d H:i:s' );
                    $check_end   = $end_dt->modify( '+' . $buffer . ' minutes' )->format( 'Y-m-d H:i:s' );

                    $conflict_id = $wpdb->get_var(
                        $wpdb->prepare(
                            "SELECT id FROM {$table}
                             WHERE id <> %d
                               AND status IN ('pending', 'confirmed', 'completed')
                               AND start_datetime_utc < %s
                               AND end_datetime_utc > %s
                             LIMIT 1
                             FOR UPDATE",
                            $booking_id,
                            $check_end,
                            $check_start
                        )
                    );

                    if ( $conflict_id ) {
                        $wpdb->query( 'ROLLBACK' );
                        $transaction_started = false;
                        return new WP_Error(
                            'slot_conflict',
                            __( 'Cannot reactivate this cancelled booking because its time slot has since been booked by another meeting.', 'rajtechbd' ),
                            array( 'status' => 409 )
                        );
                    }
                }
            }

            $updated = $wpdb->update(
                $table,
                array(
                    'status'     => $new_status,
                    'updated_at' => $now_str,
                ),
                array( 'id' => $booking_id ),
                array( '%s', '%s' ),
                array( '%d' )
            );

            if ( false === $updated ) {
                $wpdb->query( 'ROLLBACK' );
                $transaction_started = false;
                return new WP_Error( 'db_update_failed', __( 'Could not update booking status in database.', 'rajtechbd' ), array( 'status' => 500 ) );
            }

            $wpdb->query( 'COMMIT' );
            $transaction_started = false;

            return self::get_booking( $booking_id, $tz );
        } catch ( Throwable $e ) {
            if ( $transaction_started ) {
                $wpdb->query( 'ROLLBACK' );
            }
            return new WP_Error( 'status_exception', __( 'Unable to update booking status.', 'rajtechbd' ), array( 'status' => 500 ) );
        } finally {
            if ( true === $lock_acquired ) {
                self::release_lock();
            }
        }
    }

    /**
     * Save admin notes for a booking.
     *
     * @param int    $booking_id Booking ID.
     * @param string $notes      Notes text.
     * @return array<string, mixed>|WP_Error
     */
    public static function update_notes( $booking_id, $notes ) {
        global $wpdb;

        $booking_id = (int) $booking_id;
        $existing   = self::get_booking( $booking_id );
        if ( ! $existing ) {
            return new WP_Error( 'not_found', __( 'Booking not found.', 'rajtechbd' ), array( 'status' => 404 ) );
        }

        $clean_notes = sanitize_textarea_field( wp_unslash( (string) $notes ) );
        $now_str     = gmdate( 'Y-m-d H:i:s' );

        $wpdb->update(
            self::get_table_name(),
            array(
                'admin_notes' => $clean_notes,
                'updated_at'  => $now_str,
            ),
            array( 'id' => $booking_id ),
            array( '%s', '%s' ),
            array( '%d' )
        );

        return self::get_booking( $booking_id );
    }

    /**
     * Atomically cancel multiple meetings (selected IDs or all active upcoming meetings).
     * Completed and already-cancelled meetings are preserved untouched.
     *
     * @param array<int, int|string> $ids   Booking IDs when $scope is 'ids'.
     * @param string                 $scope 'ids' | 'upcoming_active'.
     * @return array<string, mixed>|WP_Error
     */
    public static function bulk_cancel_bookings( array $ids = array(), $scope = 'ids' ) {
        global $wpdb;

        self::maybe_install();

        $scope = ( 'upcoming_active' === $scope ) ? 'upcoming_active' : 'ids';
        $clean_ids = array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );

        if ( 'ids' === $scope && empty( $clean_ids ) ) {
            return new WP_Error( 'invalid_ids', __( 'Please select at least one valid meeting to cancel.', 'rajtechbd' ), array( 'status' => 422 ) );
        }

        $table         = self::get_table_name();
        $settings      = RajTechBD_Meeting_Settings::get_all();
        $tz            = RajTechBD_Meeting_Settings::resolve_timezone( $settings );
        $utc_tz        = new DateTimeZone( 'UTC' );
        $now_str       = ( new DateTimeImmutable( 'now', $utc_tz ) )->format( 'Y-m-d H:i:s' );
        $lock_acquired = self::acquire_lock();

        if ( false === $lock_acquired ) {
            return new WP_Error( 'booking_busy', __( 'Scheduler is currently busy. Please retry.', 'rajtechbd' ), array( 'status' => 503 ) );
        }

        $transaction_started = false;

        try {
            $wpdb->query( 'START TRANSACTION' );
            $transaction_started = true;

            $eligible_rows     = array();
            $skipped_completed = 0;
            $skipped_cancelled = 0;
            $not_found_count   = 0;

            if ( 'upcoming_active' === $scope ) {
                $rows = $wpdb->get_results(
                    $wpdb->prepare(
                        "SELECT * FROM {$table}
                         WHERE status IN ('pending', 'confirmed')
                           AND end_datetime_utc >= %s
                         FOR UPDATE",
                        $now_str
                    ),
                    ARRAY_A
                );
                if ( is_array( $rows ) ) {
                    $eligible_rows = $rows;
                }
            } else {
                $found_rows = array();
                foreach ( array_chunk( $clean_ids, 200 ) as $chunk ) {
                    $placeholders = implode( ',', array_fill( 0, count( $chunk ), '%d' ) );
                    $rows         = $wpdb->get_results(
                        $wpdb->prepare(
                            "SELECT * FROM {$table} WHERE id IN ({$placeholders}) FOR UPDATE",
                            $chunk
                        ),
                        ARRAY_A
                    );
                    if ( is_array( $rows ) ) {
                        foreach ( $rows as $row ) {
                            $found_rows[ (int) $row['id'] ] = $row;
                        }
                    }
                }

                $not_found_count = max( 0, count( $clean_ids ) - count( $found_rows ) );

                foreach ( $found_rows as $row ) {
                    if ( 'completed' === $row['status'] ) {
                        $skipped_completed++;
                    } elseif ( 'cancelled' === $row['status'] ) {
                        $skipped_cancelled++;
                    } elseif ( in_array( $row['status'], array( 'pending', 'confirmed' ), true ) ) {
                        $eligible_rows[] = $row;
                    }
                }
            }

            if ( empty( $eligible_rows ) ) {
                $wpdb->query( 'COMMIT' );
                $transaction_started = false;
                return array(
                    'cancelled_count'    => 0,
                    'cancelled_ids'      => array(),
                    'skipped_completed'  => $skipped_completed,
                    'skipped_cancelled'  => $skipped_cancelled,
                    'not_found_count'    => $not_found_count,
                    'cancelled_bookings' => array(),
                    'counts'             => self::get_status_counts( $tz ),
                );
            }

            $eligible_ids = array_map(
                function ( $r ) {
                    return (int) $r['id'];
                },
                $eligible_rows
            );

            $cancelled_count = 0;
            foreach ( array_chunk( $eligible_ids, 200 ) as $chunk ) {
                $placeholders = implode( ',', array_fill( 0, count( $chunk ), '%d' ) );
                $params       = array_merge( array( $now_str ), $chunk );
                $res          = $wpdb->query(
                    $wpdb->prepare(
                        "UPDATE {$table}
                         SET status = 'cancelled', updated_at = %s
                         WHERE id IN ({$placeholders}) AND status IN ('pending', 'confirmed')",
                        $params
                    )
                );
                if ( false === $res ) {
                    $wpdb->query( 'ROLLBACK' );
                    $transaction_started = false;
                    return new WP_Error( 'db_update_failed', __( 'Could not cancel selected meetings.', 'rajtechbd' ), array( 'status' => 500 ) );
                }
                $cancelled_count += (int) $res;
            }

            $wpdb->query( 'COMMIT' );
            $transaction_started = false;

            $cancelled_bookings = array();
            foreach ( $eligible_rows as $row ) {
                $row['status']        = 'cancelled';
                $row['updated_at']    = $now_str;
                $cancelled_bookings[] = self::format_booking_row( $row, $tz );
            }

            return array(
                'cancelled_count'    => $cancelled_count,
                'cancelled_ids'      => $eligible_ids,
                'skipped_completed'  => $skipped_completed,
                'skipped_cancelled'  => $skipped_cancelled,
                'not_found_count'    => $not_found_count,
                'cancelled_bookings' => $cancelled_bookings,
                'counts'             => self::get_status_counts( $tz ),
            );
        } catch ( Throwable $e ) {
            if ( $transaction_started ) {
                $wpdb->query( 'ROLLBACK' );
            }
            return new WP_Error( 'bulk_cancel_exception', __( 'Unexpected error while cancelling meetings.', 'rajtechbd' ), array( 'status' => 500 ) );
        } finally {
            if ( true === $lock_acquired ) {
                self::release_lock();
            }
        }
    }

    /**
     * Permanently delete multiple booking records inside a transaction.
     *
     * @param array<int, int|string> $ids Booking IDs.
     * @return array<string, mixed>|WP_Error
     */
    public static function bulk_delete_bookings( array $ids ) {
        global $wpdb;

        self::maybe_install();
        $clean_ids = array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );

        if ( empty( $clean_ids ) ) {
            return new WP_Error( 'invalid_ids', __( 'Please select at least one valid meeting to delete.', 'rajtechbd' ), array( 'status' => 422 ) );
        }

        $table         = self::get_table_name();
        $settings      = RajTechBD_Meeting_Settings::get_all();
        $tz            = RajTechBD_Meeting_Settings::resolve_timezone( $settings );
        $lock_acquired = self::acquire_lock();

        if ( false === $lock_acquired ) {
            return new WP_Error( 'booking_busy', __( 'Scheduler is currently busy. Please retry.', 'rajtechbd' ), array( 'status' => 503 ) );
        }

        $transaction_started = false;

        try {
            $wpdb->query( 'START TRANSACTION' );
            $transaction_started = true;

            $existing_ids = array();
            foreach ( array_chunk( $clean_ids, 200 ) as $chunk ) {
                $placeholders = implode( ',', array_fill( 0, count( $chunk ), '%d' ) );
                $found        = $wpdb->get_col(
                    $wpdb->prepare( "SELECT id FROM {$table} WHERE id IN ({$placeholders}) FOR UPDATE", $chunk )
                );
                if ( is_array( $found ) ) {
                    foreach ( $found as $fid ) {
                        $existing_ids[] = (int) $fid;
                    }
                }
            }

            $not_found_count = max( 0, count( $clean_ids ) - count( $existing_ids ) );

            if ( empty( $existing_ids ) ) {
                $wpdb->query( 'COMMIT' );
                $transaction_started = false;
                return array(
                    'deleted_count'   => 0,
                    'deleted_ids'     => array(),
                    'not_found_count' => $not_found_count,
                    'counts'          => self::get_status_counts( $tz ),
                );
            }

            $deleted_count = 0;
            foreach ( array_chunk( $existing_ids, 200 ) as $chunk ) {
                $placeholders = implode( ',', array_fill( 0, count( $chunk ), '%d' ) );
                $res          = $wpdb->query(
                    $wpdb->prepare( "DELETE FROM {$table} WHERE id IN ({$placeholders})", $chunk )
                );
                if ( false === $res ) {
                    $wpdb->query( 'ROLLBACK' );
                    $transaction_started = false;
                    return new WP_Error( 'db_delete_failed', __( 'Could not delete selected meetings.', 'rajtechbd' ), array( 'status' => 500 ) );
                }
                $deleted_count += (int) $res;
            }

            $wpdb->query( 'COMMIT' );
            $transaction_started = false;

            return array(
                'deleted_count'   => $deleted_count,
                'deleted_ids'     => $existing_ids,
                'not_found_count' => $not_found_count,
                'counts'          => self::get_status_counts( $tz ),
            );
        } catch ( Throwable $e ) {
            if ( $transaction_started ) {
                $wpdb->query( 'ROLLBACK' );
            }
            return new WP_Error( 'bulk_delete_exception', __( 'Unexpected error while deleting meetings.', 'rajtechbd' ), array( 'status' => 500 ) );
        } finally {
            if ( true === $lock_acquired ) {
                self::release_lock();
            }
        }
    }

    /**
     * Permanently delete a booking record.
     *
     * @param int $booking_id Booking ID.
     * @return bool
     */
    public static function delete_booking( $booking_id ) {
        global $wpdb;

        self::maybe_install();
        $booking_id = (int) $booking_id;
        if ( $booking_id <= 0 ) {
            return false;
        }

        $deleted = $wpdb->delete( self::get_table_name(), array( 'id' => $booking_id ), array( '%d' ) );
        return ( false !== $deleted && $deleted > 0 );
    }

    /**
     * Fetch a single booking formatted for display.
     *
     * @param int               $booking_id Booking ID.
     * @param DateTimeZone|null $display_tz Display timezone.
     * @return array<string, mixed>|null
     */
    public static function get_booking( $booking_id, $display_tz = null ) {
        global $wpdb;

        self::maybe_install();
        $table = self::get_table_name();
        $row   = $wpdb->get_row(
            $wpdb->prepare( "SELECT * FROM {$table} WHERE id = %d LIMIT 1", (int) $booking_id ),
            ARRAY_A
        );

        if ( ! $row ) {
            return null;
        }

        if ( null === $display_tz ) {
            $display_tz = RajTechBD_Meeting_Settings::resolve_timezone();
        }

        return self::format_booking_row( $row, $display_tz );
    }

    /**
     * Fetch active (non-cancelled) bookings overlapping a UTC range.
     *
     * @param string $start_utc         UTC start datetime Y-m-d H:i:s.
     * @param string $end_utc           UTC end datetime Y-m-d H:i:s.
     * @param bool   $include_cancelled Whether to include cancelled rows.
     * @return array<int, array<string, mixed>>
     */
    public static function get_active_bookings_in_utc_range( $start_utc, $end_utc, $include_cancelled = false ) {
        global $wpdb;

        self::maybe_install();
        $table = self::get_table_name();

        if ( $include_cancelled ) {
            $rows = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT * FROM {$table}
                     WHERE start_datetime_utc < %s
                       AND end_datetime_utc > %s
                     ORDER BY start_datetime_utc ASC",
                    $end_utc,
                    $start_utc
                ),
                ARRAY_A
            );
        } else {
            $rows = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT * FROM {$table}
                     WHERE status IN ('pending', 'confirmed', 'completed')
                       AND start_datetime_utc < %s
                       AND end_datetime_utc > %s
                     ORDER BY start_datetime_utc ASC",
                    $end_utc,
                    $start_utc
                ),
                ARRAY_A
            );
        }

        return is_array( $rows ) ? $rows : array();
    }

    /**
     * Query bookings with search, filters, pagination, and status counts.
     *
     * @param array<string, mixed> $args Query arguments.
     * @return array<string, mixed>
     */
    public static function query_bookings( array $args = array() ) {
        global $wpdb;

        self::maybe_install();
        $table    = self::get_table_name();
        $settings = RajTechBD_Meeting_Settings::get_all();
        $tz       = RajTechBD_Meeting_Settings::resolve_timezone( $settings );
        $utc_tz   = new DateTimeZone( 'UTC' );
        $now_utc  = gmdate( 'Y-m-d H:i:s' );

        $status        = isset( $args['status'] ) ? sanitize_key( (string) $args['status'] ) : '';
        $date          = isset( $args['date'] ) ? sanitize_text_field( (string) $args['date'] ) : '';
        $date_from     = isset( $args['date_from'] ) ? sanitize_text_field( (string) $args['date_from'] ) : '';
        $date_to       = isset( $args['date_to'] ) ? sanitize_text_field( (string) $args['date_to'] ) : '';
        $email         = isset( $args['email'] ) ? sanitize_text_field( (string) $args['email'] ) : '';
        $search        = isset( $args['search'] ) ? sanitize_text_field( (string) $args['search'] ) : '';
        $upcoming_only = ! empty( $args['upcoming_only'] );
        $page          = isset( $args['page'] ) ? max( 1, (int) $args['page'] ) : 1;
        $per_page      = isset( $args['per_page'] ) ? max( 1, min( 100, (int) $args['per_page'] ) ) : 20;
        $order         = isset( $args['order'] ) && 'ASC' === strtoupper( (string) $args['order'] ) ? 'ASC' : 'DESC';

        $where  = array( '1=1' );
        $params = array();

        if ( '' !== $status && in_array( $status, self::get_statuses(), true ) ) {
            $where[]  = 'status = %s';
            $params[] = $status;
        } elseif ( 'upcoming' === $status || $upcoming_only ) {
            $where[]  = "status IN ('pending', 'confirmed')";
            $where[]  = 'end_datetime_utc >= %s';
            $params[] = $now_utc;
            $order    = 'ASC';
        }

        if ( '' !== $date && ( $d_obj = RajTechBD_Meeting_Availability::parse_local_date( $date, $tz ) ) ) {
            $d_start_utc = $d_obj->setTimezone( $utc_tz )->format( 'Y-m-d H:i:s' );
            $d_end_utc   = $d_obj->modify( '+1 day' )->setTimezone( $utc_tz )->format( 'Y-m-d H:i:s' );
            $where[]     = 'start_datetime_utc >= %s AND start_datetime_utc < %s';
            $params[]    = $d_start_utc;
            $params[]    = $d_end_utc;
        } else {
            if ( '' !== $date_from && ( $df_obj = RajTechBD_Meeting_Availability::parse_local_date( $date_from, $tz ) ) ) {
                $where[]  = 'start_datetime_utc >= %s';
                $params[] = $df_obj->setTimezone( $utc_tz )->format( 'Y-m-d H:i:s' );
            }
            if ( '' !== $date_to && ( $dt_obj = RajTechBD_Meeting_Availability::parse_local_date( $date_to, $tz ) ) ) {
                $where[]  = 'start_datetime_utc < %s';
                $params[] = $dt_obj->modify( '+1 day' )->setTimezone( $utc_tz )->format( 'Y-m-d H:i:s' );
            }
        }

        if ( '' !== $email ) {
            $like_email = '%' . $wpdb->esc_like( $email ) . '%';
            $where[]    = 'visitor_email LIKE %s';
            $params[]   = $like_email;
        }

        if ( '' !== $search ) {
            $like_search = '%' . $wpdb->esc_like( $search ) . '%';
            $where[]     = '(booking_ref LIKE %s OR visitor_email LIKE %s OR visitor_phone LIKE %s OR meeting_subject LIKE %s)';
            $params[]    = $like_search;
            $params[]    = $like_search;
            $params[]    = $like_search;
            $params[]    = $like_search;
        }

        $where_sql = implode( ' AND ', $where );

        $count_sql = "SELECT COUNT(*) FROM {$table} WHERE {$where_sql}";
        if ( ! empty( $params ) ) {
            $count_sql = $wpdb->prepare( $count_sql, $params );
        }
        $total = (int) $wpdb->get_var( $count_sql );

        $offset    = ( $page - 1 ) * $per_page;
        $list_sql  = "SELECT * FROM {$table} WHERE {$where_sql} ORDER BY start_datetime_utc {$order}, id {$order} LIMIT %d OFFSET %d";
        $list_args = array_merge( $params, array( $per_page, $offset ) );
        $rows      = $wpdb->get_results( $wpdb->prepare( $list_sql, $list_args ), ARRAY_A );

        $items = array();
        if ( is_array( $rows ) ) {
            foreach ( $rows as $row ) {
                $items[] = self::format_booking_row( $row, $tz );
            }
        }

        return array(
            'items'       => $items,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $per_page,
            'total_pages' => max( 1, (int) ceil( $total / $per_page ) ),
            'counts'      => self::get_status_counts( $tz ),
        );
    }

    /**
     * Get summary counts for admin dashboard KPIs and filter tabs.
     *
     * @param DateTimeZone|null $tz Display timezone.
     * @return array<string, int>
     */
    public static function get_status_counts( $tz = null ) {
        global $wpdb;

        self::maybe_install();
        if ( null === $tz ) {
            $tz = RajTechBD_Meeting_Settings::resolve_timezone();
        }

        $table   = self::get_table_name();
        $utc_tz  = new DateTimeZone( 'UTC' );
        $now_utc = new DateTimeImmutable( 'now', $utc_tz );
        $now_str = $now_utc->format( 'Y-m-d H:i:s' );

        $today_local     = $now_utc->setTimezone( $tz )->format( 'Y-m-d' );
        $today_start_obj = DateTimeImmutable::createFromFormat( '!Y-m-d H:i:s', $today_local . ' 00:00:00', $tz );
        $today_start_utc = $today_start_obj->setTimezone( $utc_tz )->format( 'Y-m-d H:i:s' );
        $today_end_utc   = $today_start_obj->modify( '+1 day' )->setTimezone( $utc_tz )->format( 'Y-m-d H:i:s' );

        $counts = array(
            'all'       => 0,
            'upcoming'  => 0,
            'today'     => 0,
            'pending'   => 0,
            'confirmed' => 0,
            'completed' => 0,
            'cancelled' => 0,
        );

        $grouped = $wpdb->get_results( "SELECT status, COUNT(*) AS cnt FROM {$table} GROUP BY status", ARRAY_A );
        if ( is_array( $grouped ) ) {
            foreach ( $grouped as $g ) {
                $st = $g['status'];
                $c  = (int) $g['cnt'];
                $counts['all'] += $c;
                if ( isset( $counts[ $st ] ) ) {
                    $counts[ $st ] = $c;
                }
            }
        }

        $counts['upcoming'] = (int) $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$table} WHERE status IN ('pending', 'confirmed') AND end_datetime_utc >= %s",
                $now_str
            )
        );

        $counts['today'] = (int) $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$table} WHERE status IN ('pending', 'confirmed', 'completed') AND start_datetime_utc >= %s AND start_datetime_utc < %s",
                $today_start_utc,
                $today_end_utc
            )
        );

        return $counts;
    }

    /**
     * Format a raw DB booking row for frontend/admin JSON & HTML display.
     *
     * @param array<string, mixed> $row        Raw DB row.
     * @param DateTimeZone         $display_tz Configured site timezone.
     * @return array<string, mixed>
     */
    public static function format_booking_row( array $row, DateTimeZone $display_tz ) {
        $utc_tz  = new DateTimeZone( 'UTC' );
        $now_ts  = time();

        $start_utc = DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $row['start_datetime_utc'], $utc_tz );
        $end_utc   = DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $row['end_datetime_utc'], $utc_tz );

        $start_local = $start_utc ? $start_utc->setTimezone( $display_tz ) : null;
        $end_local   = $end_utc ? $end_utc->setTimezone( $display_tz ) : null;

        $local_date       = $start_local ? $start_local->format( 'Y-m-d' ) : $row['meeting_date'];
        $local_start_hi   = $start_local ? $start_local->format( 'H:i' ) : $row['start_time'];
        $local_end_hi     = $end_local ? $end_local->format( 'H:i' ) : $row['end_time'];
        $date_label       = $start_local ? $start_local->format( 'D, M j, Y' ) : $row['meeting_date'];
        $date_full_label  = $start_local ? $start_local->format( 'l, F j, Y' ) : $row['meeting_date'];
        $time_label       = $start_local ? $start_local->format( 'g:i A' ) : $row['start_time'];
        $end_time_label   = $end_local ? $end_local->format( 'g:i A' ) : $row['end_time'];
        $time_range_label = $time_label . ' – ' . $end_time_label;

        $created_utc   = DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $row['created_at'], $utc_tz );
        $created_local = $created_utc ? $created_utc->setTimezone( $display_tz )->format( 'M j, Y g:i A' ) : $row['created_at'];

        $is_upcoming = ( $end_utc && $end_utc->getTimestamp() >= $now_ts && in_array( $row['status'], array( 'pending', 'confirmed' ), true ) );

        return array(
            'id'                 => (int) $row['id'],
            'booking_ref'        => (string) $row['booking_ref'],
            'visitor_email'      => (string) $row['visitor_email'],
            'visitor_phone'      => isset( $row['visitor_phone'] ) ? (string) $row['visitor_phone'] : '',
            'meeting_subject'    => (string) $row['meeting_subject'],
            'meeting_date'       => $local_date,
            'start_time'         => $local_start_hi,
            'end_time'           => $local_end_hi,
            'duration_minutes'   => (int) $row['duration_minutes'],
            'buffer_minutes'     => (int) $row['buffer_minutes'],
            'start_datetime_utc' => (string) $row['start_datetime_utc'],
            'end_datetime_utc'   => (string) $row['end_datetime_utc'],
            'timezone'           => $display_tz->getName(),
            'timezone_label'     => RajTechBD_Meeting_Settings::get_timezone_label( $display_tz ),
            'date_label'         => $date_label,
            'date_full_label'    => $date_full_label,
            'time_label'         => $time_label,
            'end_time_label'     => $end_time_label,
            'time_range_label'   => $time_range_label,
            'status'             => (string) $row['status'],
            'is_upcoming'        => $is_upcoming,
            'admin_notes'        => isset( $row['admin_notes'] ) ? (string) $row['admin_notes'] : '',
            'created_at'         => (string) $row['created_at'],
            'created_at_label'   => $created_local,
            'updated_at'         => (string) $row['updated_at'],
        );
    }

    /**
     * Generate a short human-readable booking reference.
     *
     * @param string $date_ymd Date Y-m-d.
     * @return string
     */
    protected static function generate_booking_ref( $date_ymd ) {
        $compact = str_replace( '-', '', $date_ymd );
        try {
            $suffix = strtoupper( bin2hex( random_bytes( 2 ) ) );
        } catch ( Exception $e ) {
            $suffix = strtoupper( substr( md5( uniqid( '', true ) ), 0, 4 ) );
        }
        return 'MTG-' . $compact . '-' . $suffix;
    }

    /**
     * Acquire MySQL/MariaDB named advisory lock.
     * Returns true if locked, false if explicitly timed out (0), null if unsupported.
     *
     * @return bool|null
     */
    protected static function acquire_lock() {
        global $wpdb;
        $res = $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, %d)', self::LOCK_NAME, self::LOCK_TIMEOUT ) );
        if ( null === $res ) {
            return null;
        }
        return ( '1' === (string) $res );
    }

    /**
     * Release MySQL/MariaDB named advisory lock.
     *
     * @return void
     */
    protected static function release_lock() {
        global $wpdb;
        $wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', self::LOCK_NAME ) );
    }
}
