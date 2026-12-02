<?php
/**
 * Meeting Scheduler Availability & Slot Engine
 *
 * Dynamically calculates 7-day visitor availability, admin day timelines,
 * buffer-aware overlap conflicts, and strict server-side slot validation
 * using the configured site timezone.
 *
 * @package RajTech_BD
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class RajTechBD_Meeting_Availability {

    /**
     * Parse a strict Y-m-d date in the target timezone.
     *
     * @param string       $date_ymd Date string Y-m-d.
     * @param DateTimeZone $tz       Timezone.
     * @return DateTimeImmutable|false
     */
    public static function parse_local_date( $date_ymd, DateTimeZone $tz ) {
        if ( ! is_string( $date_ymd ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date_ymd ) ) {
            return false;
        }
        $dt = DateTimeImmutable::createFromFormat( '!Y-m-d', $date_ymd, $tz );
        if ( ! $dt || $dt->format( 'Y-m-d' ) !== $date_ymd ) {
            return false;
        }
        return $dt;
    }

    /**
     * Parse strict Y-m-d + H:i local datetime in the target timezone.
     *
     * @param string       $date_ymd Date Y-m-d.
     * @param string       $time_hi  Time H:i.
     * @param DateTimeZone $tz       Timezone.
     * @return DateTimeImmutable|false
     */
    public static function parse_local_datetime( $date_ymd, $time_hi, DateTimeZone $tz ) {
        if ( ! self::parse_local_date( $date_ymd, $tz ) || ! RajTechBD_Meeting_Settings::is_valid_time_hi( $time_hi ) ) {
            return false;
        }
        $dt = DateTimeImmutable::createFromFormat( '!Y-m-d H:i', $date_ymd . ' ' . $time_hi, $tz );
        if ( ! $dt || $dt->format( 'Y-m-d' ) !== $date_ymd || $dt->format( 'H:i' ) !== $time_hi ) {
            return false;
        }
        return $dt;
    }

    /**
     * Retrieve working-hour config for a specific local date.
     *
     * @param string               $date_ymd Date Y-m-d.
     * @param array<string, mixed> $settings Scheduler settings.
     * @param DateTimeZone         $tz       Timezone.
     * @return array<string, mixed>
     */
    public static function get_day_schedule( $date_ymd, array $settings, DateTimeZone $tz ) {
        $dt = self::parse_local_date( $date_ymd, $tz );
        if ( ! $dt ) {
            return array(
                'enabled'  => false,
                'start'    => '09:00',
                'end'      => '17:00',
                'weekday'  => 0,
                'date_obj' => null,
            );
        }

        $weekday = (int) $dt->format( 'w' );
        $sched   = isset( $settings['schedule'][ $weekday ] ) && is_array( $settings['schedule'][ $weekday ] )
            ? $settings['schedule'][ $weekday ]
            : array( 'enabled' => false, 'start' => '09:00', 'end' => '17:00' );

        return array(
            'enabled'  => ! empty( $sched['enabled'] ),
            'start'    => isset( $sched['start'] ) ? (string) $sched['start'] : '09:00',
            'end'      => isset( $sched['end'] ) ? (string) $sched['end'] : '17:00',
            'weekday'  => $weekday,
            'date_obj' => $dt,
        );
    }

    /**
     * Generate all theoretical slots for a given local date (ignoring bookings/notice).
     *
     * @param string               $date_ymd Date Y-m-d.
     * @param array<string, mixed> $settings Scheduler settings.
     * @param DateTimeZone         $tz       Timezone.
     * @return array<int, array<string, mixed>>
     */
    public static function generate_candidate_slots( $date_ymd, array $settings, DateTimeZone $tz ) {
        $day_sched = self::get_day_schedule( $date_ymd, $settings, $tz );
        if ( ! $day_sched['enabled'] || ! $day_sched['date_obj'] ) {
            return array();
        }

        $duration = max( 10, (int) $settings['duration_minutes'] );
        $buffer   = max( 0, (int) $settings['buffer_minutes'] );
        $step     = $duration + $buffer;

        $work_start = self::parse_local_datetime( $date_ymd, $day_sched['start'], $tz );
        $work_end   = self::parse_local_datetime( $date_ymd, $day_sched['end'], $tz );

        if ( ! $work_start || ! $work_end || $work_end->getTimestamp() <= $work_start->getTimestamp() ) {
            return array();
        }

        $utc_tz     = new DateTimeZone( 'UTC' );
        $work_end_ts = $work_end->getTimestamp();
        $slots      = array();

        $cursor = $work_start;
        $guard  = 0;

        while ( $guard < 200 ) {
            $guard++;
            $slot_end = $cursor->modify( '+' . $duration . ' minutes' );
            if ( $slot_end->getTimestamp() > $work_end_ts ) {
                break;
            }

            $start_utc = $cursor->setTimezone( $utc_tz );
            $end_utc   = $slot_end->setTimezone( $utc_tz );

            $slots[] = array(
                'time'      => $cursor->format( 'H:i' ),
                'end_time'  => $slot_end->format( 'H:i' ),
                'label'     => $cursor->format( 'g:i A' ),
                'end_label' => $slot_end->format( 'g:i A' ),
                'start_utc' => $start_utc->format( 'Y-m-d H:i:s' ),
                'end_utc'   => $end_utc->format( 'Y-m-d H:i:s' ),
                'start_ts'  => $start_utc->getTimestamp(),
                'end_ts'    => $end_utc->getTimestamp(),
            );

            $cursor = $cursor->modify( '+' . $step . ' minutes' );
        }

        return $slots;
    }

    /**
     * Determine whether a candidate slot [start_ts, end_ts) conflicts with any active booking,
     * factoring in buffer_minutes before and after.
     *
     * @param int                         $slot_start_ts      Candidate start UTC epoch.
     * @param int                         $slot_end_ts        Candidate end UTC epoch.
     * @param int                         $buffer_minutes     Required gap between meetings.
     * @param array<int, array<string,int>> $booking_bounds   Active bookings with start_ts, end_ts.
     * @return array<string, mixed>|null Matching conflicting booking or null.
     */
    public static function find_conflicting_booking( $slot_start_ts, $slot_end_ts, $buffer_minutes, array $booking_bounds ) {
        $buffer_sec = max( 0, (int) $buffer_minutes ) * 60;
        $window_start = $slot_start_ts - $buffer_sec;
        $window_end   = $slot_end_ts + $buffer_sec;

        foreach ( $booking_bounds as $booking ) {
            if ( $booking['start_ts'] < $window_end && $booking['end_ts'] > $window_start ) {
                return $booking;
            }
        }

        return null;
    }

    /**
     * Build the strict 7-day visitor availability payload starting today in configured timezone.
     *
     * @param array<string, mixed>|null $settings Optional settings.
     * @param DateTimeImmutable|null    $now_utc  Optional UTC instant (useful for deterministic tests).
     * @return array<string, mixed>
     */
    public static function get_7_day_availability( $settings = null, $now_utc = null ) {
        if ( null === $settings ) {
            $settings = RajTechBD_Meeting_Settings::get_all();
        }

        $tz        = RajTechBD_Meeting_Settings::resolve_timezone( $settings );
        $utc_tz    = new DateTimeZone( 'UTC' );
        $now_utc   = $now_utc instanceof DateTimeImmutable ? $now_utc->setTimezone( $utc_tz ) : new DateTimeImmutable( 'now', $utc_tz );
        $now_local = $now_utc->setTimezone( $tz );

        $today_ymd         = $now_local->format( 'Y-m-d' );
        $today_start_local = DateTimeImmutable::createFromFormat( '!Y-m-d H:i:s', $today_ymd . ' 00:00:00', $tz );

        $duration       = max( 10, (int) $settings['duration_minutes'] );
        $buffer         = max( 0, (int) $settings['buffer_minutes'] );
        $max_per_day    = max( 0, (int) $settings['max_bookings_per_day'] );
        $min_notice_sec = max( 0, (int) $settings['min_notice_minutes'] ) * 60;
        $window_days    = max( 1, (int) $settings['booking_window_days'] );

        $now_ts        = $now_utc->getTimestamp();
        $min_notice_ts = $now_ts + $min_notice_sec;

        // Fetch all active bookings in the 7-day window (+ padding for timezone & buffer).
        $query_start_utc = $today_start_local->setTimezone( $utc_tz )->modify( '-' . ( $buffer + 120 ) . ' minutes' )->format( 'Y-m-d H:i:s' );
        $query_end_utc   = $today_start_local->modify( '+8 days' )->setTimezone( $utc_tz )->modify( '+' . ( $buffer + 120 ) . ' minutes' )->format( 'Y-m-d H:i:s' );

        $raw_bookings   = RajTechBD_Meeting_DB::get_active_bookings_in_utc_range( $query_start_utc, $query_end_utc );
        $booking_bounds = array();

        foreach ( $raw_bookings as $b ) {
            $b_start = DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $b['start_datetime_utc'], $utc_tz );
            $b_end   = DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $b['end_datetime_utc'], $utc_tz );
            if ( $b_start && $b_end ) {
                $booking_bounds[] = array(
                    'id'       => (int) $b['id'],
                    'start_ts' => $b_start->getTimestamp(),
                    'end_ts'   => $b_end->getTimestamp(),
                );
            }
        }

        $days = array();

        for ( $offset = 0; $offset < 7; $offset++ ) {
            $day_start_local = $today_start_local->modify( '+' . $offset . ' days' );
            $day_end_local   = $day_start_local->modify( '+1 day' );
            $date_ymd        = $day_start_local->format( 'Y-m-d' );

            $day_utc_start_ts = $day_start_local->setTimezone( $utc_tz )->getTimestamp();
            $day_utc_end_ts   = $day_end_local->setTimezone( $utc_tz )->getTimestamp();

            $day_sched = self::get_day_schedule( $date_ymd, $settings, $tz );

            // Count active bookings belonging to this local day.
            $day_booking_count = 0;
            foreach ( $booking_bounds as $bound ) {
                if ( $bound['start_ts'] >= $day_utc_start_ts && $bound['start_ts'] < $day_utc_end_ts ) {
                    $day_booking_count++;
                }
            }

            $open_slots  = array();
            $day_status  = 'unavailable';
            $reason_text = __( 'Unavailable', 'rajtechbd' );

            if ( $offset >= $window_days ) {
                $day_status  = 'unavailable';
                $reason_text = __( 'Outside booking window', 'rajtechbd' );
            } elseif ( ! $day_sched['enabled'] ) {
                $day_status  = 'unavailable';
                $reason_text = __( 'Closed', 'rajtechbd' );
            } elseif ( $max_per_day > 0 && $day_booking_count >= $max_per_day ) {
                $day_status  = 'full';
                $reason_text = __( 'Fully booked', 'rajtechbd' );
            } else {
                $candidates              = self::generate_candidate_slots( $date_ymd, $settings, $tz );
                $notice_eligible_count   = 0;

                foreach ( $candidates as $slot ) {
                    if ( $slot['start_ts'] <= $now_ts || $slot['start_ts'] < $min_notice_ts ) {
                        continue;
                    }
                    $notice_eligible_count++;

                    if ( null !== self::find_conflicting_booking( $slot['start_ts'], $slot['end_ts'], $buffer, $booking_bounds ) ) {
                        continue;
                    }

                    $open_slots[] = array(
                        'time'      => $slot['time'],
                        'end_time'  => $slot['end_time'],
                        'label'     => $slot['label'],
                        'end_label' => $slot['end_label'],
                    );
                }

                if ( ! empty( $open_slots ) ) {
                    $day_status  = 'available';
                    $reason_text = sprintf(
                        /* translators: %d: number of available slots */
                        _n( '%d slot open', '%d slots open', count( $open_slots ), 'rajtechbd' ),
                        count( $open_slots )
                    );
                } elseif ( $notice_eligible_count > 0 ) {
                    $day_status  = 'full';
                    $reason_text = __( 'Fully booked', 'rajtechbd' );
                } else {
                    $day_status  = 'unavailable';
                    $reason_text = __( 'No slots left today', 'rajtechbd' );
                }
            }

            $days[] = array(
                'date'          => $date_ymd,
                'weekday_short' => $day_start_local->format( 'D' ),
                'weekday_full'  => $day_start_local->format( 'l' ),
                'day_num'       => $day_start_local->format( 'j' ),
                'month_short'   => $day_start_local->format( 'M' ),
                'month_full'    => $day_start_local->format( 'F' ),
                'year'          => $day_start_local->format( 'Y' ),
                'full_label'    => $day_start_local->format( 'l, M j, Y' ),
                'is_today'      => ( 0 === $offset ),
                'available'     => ( 'available' === $day_status ),
                'status'        => $day_status,
                'reason'        => $reason_text,
                'slots_count'   => count( $open_slots ),
                'slots'         => $open_slots,
            );
        }

        return array(
            'timezone'           => $tz->getName(),
            'timezone_label'     => RajTechBD_Meeting_Settings::get_timezone_label( $tz ),
            'current_date'       => $today_ymd,
            'current_time_label' => $now_local->format( 'g:i A' ),
            'duration_minutes'   => $duration,
            'buffer_minutes'     => $buffer,
            'days'               => $days,
        );
    }

    /**
     * Validate a requested booking date + time on the server.
     *
     * @param string                    $date_ymd          Date Y-m-d.
     * @param string                    $time_hi           Start time H:i.
     * @param array<string, mixed>      $settings          Scheduler settings.
     * @param DateTimeImmutable|null    $now_utc           Current UTC time.
     * @param bool                      $is_admin          Whether triggered by admin reschedule/override.
     * @param bool                      $allow_custom_time Whether admin allows off-grid time inside day.
     * @return array<string, mixed>|WP_Error
     */
    public static function validate_requested_slot( $date_ymd, $time_hi, array $settings, $now_utc = null, $is_admin = false, $allow_custom_time = false ) {
        $tz      = RajTechBD_Meeting_Settings::resolve_timezone( $settings );
        $utc_tz  = new DateTimeZone( 'UTC' );
        $now_utc = $now_utc instanceof DateTimeImmutable ? $now_utc->setTimezone( $utc_tz ) : new DateTimeImmutable( 'now', $utc_tz );

        $slot_start_local = self::parse_local_datetime( $date_ymd, $time_hi, $tz );
        if ( ! $slot_start_local ) {
            return new WP_Error(
                'invalid_datetime',
                __( 'Please select a valid meeting date and time.', 'rajtechbd' ),
                array( 'status' => 422 )
            );
        }

        $now_local      = $now_utc->setTimezone( $tz );
        $today_ymd      = $now_local->format( 'Y-m-d' );
        $today_local    = DateTimeImmutable::createFromFormat( '!Y-m-d H:i:s', $today_ymd . ' 00:00:00', $tz );
        $day_local      = DateTimeImmutable::createFromFormat( '!Y-m-d H:i:s', $date_ymd . ' 00:00:00', $tz );
        $day_end_local  = $day_local->modify( '+1 day' );

        $duration       = max( 10, (int) $settings['duration_minutes'] );
        $buffer         = max( 0, (int) $settings['buffer_minutes'] );
        $min_notice_sec = max( 0, (int) $settings['min_notice_minutes'] ) * 60;
        $window_days    = max( 1, (int) $settings['booking_window_days'] );

        if ( ! $is_admin ) {
            // Prevent past dates.
            if ( $date_ymd < $today_ymd ) {
                return new WP_Error(
                    'past_date',
                    __( 'Past dates cannot be booked. Please choose an upcoming date.', 'rajtechbd' ),
                    array( 'status' => 422 )
                );
            }

            // Strictly enforce visitor 7-day window (and respect shorter admin booking window).
            $max_visitor_days = min( 7, $window_days );
            $diff_days        = (int) $today_local->diff( $day_local )->format( '%r%a' );
            if ( $diff_days < 0 || $diff_days >= $max_visitor_days ) {
                return new WP_Error(
                    'outside_window',
                    __( 'Selected date is outside the available 7-day booking window.', 'rajtechbd' ),
                    array( 'status' => 422 )
                );
            }

            // Enforce minimum advance notice & non-past instant.
            $slot_start_ts = $slot_start_local->setTimezone( $utc_tz )->getTimestamp();
            $now_ts        = $now_utc->getTimestamp();
            if ( $slot_start_ts <= $now_ts || $slot_start_ts < ( $now_ts + $min_notice_sec ) ) {
                return new WP_Error(
                    'insufficient_notice',
                    __( 'This time slot no longer meets the minimum advance notice requirement. Please choose a later slot.', 'rajtechbd' ),
                    array( 'status' => 422 )
                );
            }

            // Verify weekday is enabled and time matches a valid candidate slot.
            $candidates = self::generate_candidate_slots( $date_ymd, $settings, $tz );
            $matched    = null;
            foreach ( $candidates as $cand ) {
                if ( $cand['time'] === $time_hi ) {
                    $matched = $cand;
                    break;
                }
            }

            if ( null === $matched ) {
                return new WP_Error(
                    'invalid_slot',
                    __( 'The selected time slot is not available under the current schedule.', 'rajtechbd' ),
                    array( 'status' => 422 )
                );
            }

            $slot_end_local = $slot_start_local->modify( '+' . $duration . ' minutes' );
        } else {
            // Admin mode (e.g. reschedule).
            if ( ! $allow_custom_time ) {
                $candidates = self::generate_candidate_slots( $date_ymd, $settings, $tz );
                $matched    = null;
                foreach ( $candidates as $cand ) {
                    if ( $cand['time'] === $time_hi ) {
                        $matched = $cand;
                        break;
                    }
                }
                if ( null === $matched ) {
                    return new WP_Error(
                        'invalid_slot',
                        __( 'The selected time does not match an active schedule slot. Enable custom time override to force a non-standard time.', 'rajtechbd' ),
                        array( 'status' => 422 )
                    );
                }
            }

            $slot_end_local = $slot_start_local->modify( '+' . $duration . ' minutes' );
        }

        $slot_start_utc = $slot_start_local->setTimezone( $utc_tz );
        $slot_end_utc   = $slot_end_local->setTimezone( $utc_tz );

        return array(
            'meeting_date'          => $date_ymd,
            'start_time'            => $slot_start_local->format( 'H:i' ),
            'end_time'              => $slot_end_local->format( 'H:i' ),
            'duration_minutes'      => $duration,
            'buffer_minutes'        => $buffer,
            'timezone'              => $tz->getName(),
            'start_datetime_utc'    => $slot_start_utc->format( 'Y-m-d H:i:s' ),
            'end_datetime_utc'      => $slot_end_utc->format( 'Y-m-d H:i:s' ),
            'day_start_utc'         => $day_local->setTimezone( $utc_tz )->format( 'Y-m-d H:i:s' ),
            'day_end_utc'           => $day_end_local->setTimezone( $utc_tz )->format( 'Y-m-d H:i:s' ),
            'check_start_minus_buf' => $slot_start_utc->modify( '-' . $buffer . ' minutes' )->format( 'Y-m-d H:i:s' ),
            'check_end_plus_buf'    => $slot_end_utc->modify( '+' . $buffer . ' minutes' )->format( 'Y-m-d H:i:s' ),
        );
    }

    /**
     * Build detailed Admin Day Timeline showing both open slots and booked meetings.
     *
     * @param string                    $date_ymd           Date Y-m-d.
     * @param int                       $exclude_booking_id Optional booking ID to exclude from conflicts.
     * @param array<string, mixed>|null $settings           Optional settings.
     * @return array<string, mixed>
     */
    public static function get_admin_day_timeline( $date_ymd, $exclude_booking_id = 0, $settings = null ) {
        if ( null === $settings ) {
            $settings = RajTechBD_Meeting_Settings::get_all();
        }

        $tz     = RajTechBD_Meeting_Settings::resolve_timezone( $settings );
        $utc_tz = new DateTimeZone( 'UTC' );

        $day_local = self::parse_local_date( $date_ymd, $tz );
        if ( ! $day_local ) {
            return array(
                'date'       => $date_ymd,
                'enabled'    => false,
                'slots'      => array(),
                'off_grid'   => array(),
            );
        }

        $day_end_local = $day_local->modify( '+1 day' );
        $buffer        = max( 0, (int) $settings['buffer_minutes'] );
        $day_sched     = self::get_day_schedule( $date_ymd, $settings, $tz );

        $query_start_utc = $day_local->setTimezone( $utc_tz )->modify( '-' . ( $buffer + 120 ) . ' minutes' )->format( 'Y-m-d H:i:s' );
        $query_end_utc   = $day_end_local->setTimezone( $utc_tz )->modify( '+' . ( $buffer + 120 ) . ' minutes' )->format( 'Y-m-d H:i:s' );

        $raw_bookings = RajTechBD_Meeting_DB::get_active_bookings_in_utc_range( $query_start_utc, $query_end_utc );

        $booking_bounds  = array();
        $day_start_ts    = $day_local->setTimezone( $utc_tz )->getTimestamp();
        $day_end_ts      = $day_end_local->setTimezone( $utc_tz )->getTimestamp();
        $day_bookings    = array();

        foreach ( $raw_bookings as $b ) {
            if ( $exclude_booking_id > 0 && (int) $b['id'] === $exclude_booking_id ) {
                continue;
            }
            $b_start = DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $b['start_datetime_utc'], $utc_tz );
            $b_end   = DateTimeImmutable::createFromFormat( 'Y-m-d H:i:s', $b['end_datetime_utc'], $utc_tz );
            if ( ! $b_start || ! $b_end ) {
                continue;
            }
            $b_start_ts = $b_start->getTimestamp();
            $b_end_ts   = $b_end->getTimestamp();

            $formatted = RajTechBD_Meeting_DB::format_booking_row( $b, $tz );

            $booking_bounds[] = array(
                'id'       => (int) $b['id'],
                'start_ts' => $b_start_ts,
                'end_ts'   => $b_end_ts,
                'booking'  => $formatted,
            );

            if ( $b_start_ts >= $day_start_ts && $b_start_ts < $day_end_ts ) {
                $day_bookings[ (int) $b['id'] ] = $formatted;
            }
        }

        $candidates = self::generate_candidate_slots( $date_ymd, $settings, $tz );
        $timeline   = array();
        $matched_ids = array();

        foreach ( $candidates as $slot ) {
            $conflict = self::find_conflicting_booking( $slot['start_ts'], $slot['end_ts'], $buffer, $booking_bounds );
            $state    = 'available';
            $booking  = null;

            if ( null !== $conflict ) {
                $state   = 'booked';
                $booking = $conflict['booking'];
                $matched_ids[ (int) $conflict['id'] ] = true;
            }

            $timeline[] = array(
                'time'      => $slot['time'],
                'end_time'  => $slot['end_time'],
                'label'     => $slot['label'],
                'end_label' => $slot['end_label'],
                'state'     => $state,
                'booking'   => $booking,
            );
        }

        // Capture any bookings on this day that weren't directly mapped onto grid slots (e.g. legacy duration or custom time).
        $off_grid = array();
        foreach ( $day_bookings as $bid => $b_row ) {
            if ( ! isset( $matched_ids[ $bid ] ) ) {
                $off_grid[] = $b_row;
            }
        }

        return array(
            'date'         => $date_ymd,
            'full_label'   => $day_local->format( 'l, F j, Y' ),
            'enabled'      => $day_sched['enabled'],
            'work_start'   => $day_sched['start'],
            'work_end'     => $day_sched['end'],
            'slots'        => $timeline,
            'off_grid'     => $off_grid,
            'day_bookings' => array_values( $day_bookings ),
        );
    }
}
