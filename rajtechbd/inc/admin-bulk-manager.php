<?php
/**
 * Admin Bulk & Single Record Deletion System for Discovery Inquiries & Job Applications
 *
 * Provides:
 * - Capability-gated REST API & Admin AJAX endpoints for individual, bulk, and delete-all removal
 * - InnoDB transactional batch deletion with postmeta, comments, and taxonomy cleanup
 * - Native WordPress "Delete Permanently" bulk action integration
 * - Synchronized admin toolbar UI, selection counter, row Delete buttons, and job position filter
 *
 * @package RajTech_BD
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Allowed CPT configurations managed by the bulk deletion system.
 *
 * @param string $post_type Post type slug.
 * @return array<string, string>|null
 */
function rajtechbd_get_bulk_cpt_config( $post_type ) {
	$configs = array(
		'discovery_inquiry' => array(
			'post_type'             => 'discovery_inquiry',
			'singular'              => __( 'Inquiry', 'rajtechbd' ),
			'plural'                => __( 'Inquiries', 'rajtechbd' ),
			'delete_selected_label' => __( 'Bulk Delete Selected', 'rajtechbd' ),
			'delete_all_label'      => __( 'Delete All Inquiries', 'rajtechbd' ),
		),
		'job_application'   => array(
			'post_type'             => 'job_application',
			'singular'              => __( 'Application', 'rajtechbd' ),
			'plural'                => __( 'Applications', 'rajtechbd' ),
			'delete_selected_label' => __( 'Bulk Delete Selected', 'rajtechbd' ),
			'delete_all_label'      => __( 'Delete All Applications', 'rajtechbd' ),
		),
	);

	return isset( $configs[ $post_type ] ) ? $configs[ $post_type ] : null;
}

/**
 * Compute synchronized post status counts for a CPT.
 *
 * @param string $post_type Post type slug.
 * @return array<string, int>
 */
function rajtechbd_get_cpt_status_counts( $post_type ) {
	wp_cache_delete( "count_posts_{$post_type}", 'counts' );
	$raw = wp_count_posts( $post_type );

	$publish = isset( $raw->publish ) ? (int) $raw->publish : 0;
	$draft   = isset( $raw->draft ) ? (int) $raw->draft : 0;
	$pending = isset( $raw->pending ) ? (int) $raw->pending : 0;
	$private = isset( $raw->private ) ? (int) $raw->private : 0;
	$future  = isset( $raw->future ) ? (int) $raw->future : 0;
	$trash   = isset( $raw->trash ) ? (int) $raw->trash : 0;

	return array(
		'all'     => $publish + $draft + $pending + $private + $future,
		'publish' => $publish,
		'trash'   => $trash,
	);
}

/**
 * Resolve matching CPT post IDs for "delete all" within current view/filters.
 *
 * @param string               $post_type Post type slug.
 * @param array<string, mixed> $filters   Optional post_status, search, position_filter.
 * @return array<int, int>
 */
function rajtechbd_resolve_matching_cpt_ids( $post_type, array $filters = array() ) {
	$status_arg = isset( $filters['post_status'] ) ? sanitize_key( (string) $filters['post_status'] ) : '';
	$search     = isset( $filters['search'] ) ? sanitize_text_field( (string) $filters['search'] ) : '';
	$pos_filter = isset( $filters['position_filter'] ) ? sanitize_text_field( (string) $filters['position_filter'] ) : '';

	if ( '' === $status_arg || 'all' === $status_arg ) {
		$statuses = array( 'publish', 'draft', 'pending', 'private', 'future' );
	} elseif ( 'any_including_trash' === $status_arg ) {
		$statuses = array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' );
	} else {
		$statuses = array( $status_arg );
	}

	$query_args = array(
		'post_type'              => $post_type,
		'post_status'            => $statuses,
		'posts_per_page'         => -1,
		'fields'                 => 'ids',
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
		'update_post_term_cache' => false,
		'cache_results'          => false,
	);

	if ( '' !== $search ) {
		$query_args['s'] = $search;
	}

	if ( 'job_application' === $post_type && '' !== $pos_filter ) {
		$meta_query = rajtechbd_build_job_application_position_meta_query( $pos_filter );
		if ( ! empty( $meta_query ) ) {
			$query_args['meta_query'] = $meta_query;
		}
	}

	$ids = get_posts( $query_args );
	if ( ! is_array( $ids ) ) {
		return array();
	}

	return array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );
}

/**
 * Build meta_query clause for General vs Job Opening-specific applications.
 *
 * @param string $pos_filter Filter value ('__general__', '__specific__', or exact position string).
 * @return array<int, mixed>
 */
function rajtechbd_build_job_application_position_meta_query( $pos_filter ) {
	if ( '__general__' === $pos_filter ) {
		return array(
			'relation' => 'OR',
			array(
				'key'     => '_applicant_position',
				'value'   => 'General',
				'compare' => 'LIKE',
			),
			array(
				'key'     => '_applicant_position',
				'compare' => 'NOT EXISTS',
			),
		);
	}

	if ( '__specific__' === $pos_filter ) {
		return array(
			array(
				'key'     => '_applicant_position',
				'value'   => 'General',
				'compare' => 'NOT LIKE',
			),
		);
	}

	if ( '' !== $pos_filter ) {
		return array(
			array(
				'key'     => '_applicant_position',
				'value'   => $pos_filter,
				'compare' => '=',
			),
		);
	}

	return array();
}

/**
 * Execute transactional permanent deletion for selected or all matching CPT records.
 *
 * Handles invalid IDs, already-deleted records, large batches, and database integrity
 * inside an InnoDB transaction without sending hundreds of individual HTTP requests.
 *
 * @param array<string, mixed> $args Deletion arguments.
 * @return array<string, mixed>|WP_Error
 */
function rajtechbd_bulk_delete_cpt_records( array $args ) {
	global $wpdb;

	$post_type = isset( $args['post_type'] ) ? sanitize_key( (string) $args['post_type'] ) : '';
	$config    = rajtechbd_get_bulk_cpt_config( $post_type );
	if ( ! $config ) {
		return new WP_Error( 'invalid_post_type', __( 'Unsupported record type.', 'rajtechbd' ), array( 'status' => 400 ) );
	}

	if ( ! current_user_can( 'delete_posts' ) ) {
		return new WP_Error( 'forbidden', __( 'You do not have permission to delete these records.', 'rajtechbd' ), array( 'status' => 403 ) );
	}

	$mode = isset( $args['mode'] ) ? sanitize_key( (string) $args['mode'] ) : 'ids';
	if ( ! in_array( $mode, array( 'ids', 'all' ), true ) ) {
		$mode = 'ids';
	}

	$already_missing = 0;
	$unauthorized    = 0;

	if ( 'all' === $mode ) {
		if ( ! current_user_can( 'delete_others_posts' ) && ! current_user_can( 'manage_options' ) ) {
			return new WP_Error( 'forbidden', __( 'Administrator permission is required to delete all records.', 'rajtechbd' ), array( 'status' => 403 ) );
		}

		$candidate_ids = rajtechbd_resolve_matching_cpt_ids(
			$post_type,
			array(
				'post_status'     => isset( $args['post_status'] ) ? $args['post_status'] : '',
				'search'          => isset( $args['search'] ) ? $args['search'] : '',
				'position_filter' => isset( $args['position_filter'] ) ? $args['position_filter'] : '',
			)
		);

		if ( empty( $candidate_ids ) ) {
			return array(
				'success'               => true,
				'post_type'             => $post_type,
				'deleted_count'         => 0,
				'deleted_ids'           => array(),
				'already_missing_count' => 0,
				'unauthorized_count'    => 0,
				'counts'                => rajtechbd_get_cpt_status_counts( $post_type ),
				'message'               => sprintf( __( 'No %s matched the current filter.', 'rajtechbd' ), strtolower( $config['plural'] ) ),
			);
		}
	} else {
		$raw_ids = isset( $args['ids'] ) ? $args['ids'] : array();
		if ( is_string( $raw_ids ) ) {
			$raw_ids = explode( ',', $raw_ids );
		}
		if ( ! is_array( $raw_ids ) ) {
			$raw_ids = array();
		}

		$requested_ids = array_values( array_unique( array_filter( array_map( 'absint', $raw_ids ) ) ) );
		if ( empty( $requested_ids ) ) {
			return new WP_Error( 'invalid_ids', __( 'Please select at least one valid record to delete.', 'rajtechbd' ), array( 'status' => 422 ) );
		}

		// Verify requested IDs actually exist and belong to this CPT.
		$existing_ids = array();
		foreach ( array_chunk( $requested_ids, 200 ) as $chunk ) {
			$placeholders = implode( ',', array_fill( 0, count( $chunk ), '%d' ) );
			$query_params = array_merge( $chunk, array( $post_type ) );
			$found        = $wpdb->get_col(
				$wpdb->prepare(
					"SELECT ID FROM {$wpdb->posts} WHERE ID IN ({$placeholders}) AND post_type = %s",
					$query_params
				)
			);
			if ( is_array( $found ) ) {
				foreach ( $found as $fid ) {
					$existing_ids[] = (int) $fid;
				}
			}
		}

		$already_missing = count( $requested_ids ) - count( $existing_ids );
		$candidate_ids   = array();

		foreach ( $existing_ids as $eid ) {
			if ( current_user_can( 'delete_post', $eid ) || current_user_can( 'manage_options' ) ) {
				$candidate_ids[] = $eid;
			} else {
				$unauthorized++;
			}
		}

		if ( empty( $candidate_ids ) ) {
			if ( $unauthorized > 0 ) {
				return new WP_Error( 'forbidden', __( 'You are not allowed to delete the selected records.', 'rajtechbd' ), array( 'status' => 403 ) );
			}
			return array(
				'success'               => true,
				'post_type'             => $post_type,
				'deleted_count'         => 0,
				'deleted_ids'           => array(),
				'already_missing_count' => $already_missing,
				'unauthorized_count'    => 0,
				'counts'                => rajtechbd_get_cpt_status_counts( $post_type ),
				'message'               => __( 'Selected records were already deleted.', 'rajtechbd' ),
			);
		}
	}

	$deleted_count       = 0;
	$deleted_ids         = array();
	$transaction_started = false;

	try {
		$wpdb->query( 'START TRANSACTION' );
		$transaction_started = true;

		foreach ( array_chunk( $candidate_ids, 200 ) as $chunk ) {
			$placeholders = implode( ',', array_fill( 0, count( $chunk ), '%d' ) );

			// Lock target post rows first to guard against concurrent edits/deletes.
			$locked_ids = $wpdb->get_col(
				$wpdb->prepare(
					"SELECT ID FROM {$wpdb->posts} WHERE ID IN ({$placeholders}) AND post_type = %s FOR UPDATE",
					array_merge( $chunk, array( $post_type ) )
				)
			);

			if ( empty( $locked_ids ) ) {
				$already_missing += count( $chunk );
				continue;
			}

			$locked_ids   = array_map( 'intval', $locked_ids );
			$already_missing += ( count( $chunk ) - count( $locked_ids ) );
			$lock_ph      = implode( ',', array_fill( 0, count( $locked_ids ), '%d' ) );

			// 1. Clean commentmeta & comments associated with these posts.
			$wpdb->query(
				$wpdb->prepare(
					"DELETE cm FROM {$wpdb->commentmeta} cm INNER JOIN {$wpdb->comments} c ON cm.comment_id = c.comment_ID WHERE c.comment_post_ID IN ({$lock_ph})",
					$locked_ids
				)
			);
			$wpdb->query(
				$wpdb->prepare(
					"DELETE FROM {$wpdb->comments} WHERE comment_post_ID IN ({$lock_ph})",
					$locked_ids
				)
			);

			// 2. Clean postmeta & term relationships.
			$wpdb->query(
				$wpdb->prepare(
					"DELETE FROM {$wpdb->postmeta} WHERE post_id IN ({$lock_ph})",
					$locked_ids
				)
			);
			$wpdb->query(
				$wpdb->prepare(
					"DELETE FROM {$wpdb->term_relationships} WHERE object_id IN ({$lock_ph})",
					$locked_ids
				)
			);

			// 3. Delete post records themselves.
			$res = $wpdb->query(
				$wpdb->prepare(
					"DELETE FROM {$wpdb->posts} WHERE ID IN ({$lock_ph}) AND post_type = %s",
					array_merge( $locked_ids, array( $post_type ) )
				)
			);

			if ( false === $res ) {
				$wpdb->query( 'ROLLBACK' );
				$transaction_started = false;
				return new WP_Error( 'db_delete_failed', __( 'Database error while deleting records. No changes were committed.', 'rajtechbd' ), array( 'status' => 500 ) );
			}

			$deleted_count += (int) $res;
			foreach ( $locked_ids as $lid ) {
				$deleted_ids[] = $lid;
			}
		}

		$wpdb->query( 'COMMIT' );
		$transaction_started = false;
	} catch ( Throwable $e ) {
		if ( $transaction_started ) {
			$wpdb->query( 'ROLLBACK' );
		}
		return new WP_Error( 'delete_exception', __( 'Unexpected error while deleting records.', 'rajtechbd' ), array( 'status' => 500 ) );
	}

	foreach ( $deleted_ids as $did ) {
		clean_post_cache( $did );
	}
	if ( function_exists( 'wp_cache_flush_group' ) ) {
		@wp_cache_flush_group( 'posts' ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	$counts      = rajtechbd_get_cpt_status_counts( $post_type );
	$noun_label  = ( 1 === $deleted_count ) ? $config['singular'] : $config['plural'];
	$msg         = sprintf(
		/* translators: 1: number deleted, 2: record type label */
		__( '%1$d %2$s permanently deleted from the database.', 'rajtechbd' ),
		$deleted_count,
		strtolower( $noun_label )
	);
	if ( $already_missing > 0 ) {
		$msg .= ' ' . sprintf(
			/* translators: %d: skipped count */
			__( '(%d already removed)', 'rajtechbd' ),
			$already_missing
		);
	}

	return array(
		'success'               => true,
		'post_type'             => $post_type,
		'deleted_count'         => $deleted_count,
		'deleted_ids'           => $deleted_ids,
		'already_missing_count' => $already_missing,
		'unauthorized_count'    => $unauthorized,
		'counts'                => $counts,
		'message'               => $msg,
	);
}

/**
 * Register REST API endpoint for bulk & single CPT record deletion.
 *
 * @return void
 */
function rajtechbd_register_admin_bulk_rest_routes() {
	register_rest_route(
		'rajtechbd/v1',
		'/admin/records/delete',
		array(
			'methods'             => 'POST',
			'callback'            => 'rajtechbd_rest_admin_records_delete',
			'permission_callback' => function () {
				return is_user_logged_in() && current_user_can( 'delete_posts' );
			},
		)
	);
}
add_action( 'rest_api_init', 'rajtechbd_register_admin_bulk_rest_routes' );

/**
 * REST callback for deleting Discovery Inquiries or Job Applications.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function rajtechbd_rest_admin_records_delete( WP_REST_Request $request ) {
	$params = $request->get_json_params();
	if ( ! is_array( $params ) || empty( $params ) ) {
		$params = $request->get_params();
	}

	$result = rajtechbd_bulk_delete_cpt_records( is_array( $params ) ? $params : array() );
	if ( is_wp_error( $result ) ) {
		$err_data = $result->get_error_data();
		$status   = is_array( $err_data ) && isset( $err_data['status'] ) ? (int) $err_data['status'] : 400;
		return new WP_REST_Response(
			array(
				'success' => false,
				'code'    => $result->get_error_code(),
				'message' => $result->get_error_message(),
			),
			$status
		);
	}

	return new WP_REST_Response( $result, 200 );
}

/**
 * Admin AJAX fallback handler for bulk & single CPT deletion.
 *
 * @return void
 */
function rajtechbd_ajax_admin_records_delete() {
	if ( ! is_user_logged_in() || ! current_user_can( 'delete_posts' ) ) {
		wp_send_json( array( 'success' => false, 'message' => __( 'Forbidden.', 'rajtechbd' ) ), 403 );
	}
	check_ajax_referer( 'rajtechbd_admin_bulk_action', 'nonce' );

	$params = array(
		'post_type'       => isset( $_POST['post_type'] ) ? wp_unslash( $_POST['post_type'] ) : '',
		'mode'            => isset( $_POST['mode'] ) ? wp_unslash( $_POST['mode'] ) : 'ids',
		'ids'             => isset( $_POST['ids'] ) ? wp_unslash( $_POST['ids'] ) : array(),
		'post_status'     => isset( $_POST['post_status'] ) ? wp_unslash( $_POST['post_status'] ) : '',
		'search'          => isset( $_POST['search'] ) ? wp_unslash( $_POST['search'] ) : '',
		'position_filter' => isset( $_POST['position_filter'] ) ? wp_unslash( $_POST['position_filter'] ) : '',
	);

	$result = rajtechbd_bulk_delete_cpt_records( $params );
	if ( is_wp_error( $result ) ) {
		$err_data = $result->get_error_data();
		$status   = is_array( $err_data ) && isset( $err_data['status'] ) ? (int) $err_data['status'] : 400;
		wp_send_json(
			array(
				'success' => false,
				'code'    => $result->get_error_code(),
				'message' => $result->get_error_message(),
			),
			$status
		);
	}

	wp_send_json( $result, 200 );
}
add_action( 'wp_ajax_rajtechbd_admin_records_delete', 'rajtechbd_ajax_admin_records_delete' );

/**
 * Add "Delete Permanently" option to native WordPress Bulk Actions dropdown.
 *
 * @param array<string, string> $actions Existing bulk actions.
 * @return array<string, string>
 */
function rajtechbd_register_cpt_permanent_bulk_action( $actions ) {
	$actions['rajtechbd_permanent_delete'] = __( 'Delete Permanently', 'rajtechbd' );
	return $actions;
}
add_filter( 'bulk_actions-edit-discovery_inquiry', 'rajtechbd_register_cpt_permanent_bulk_action' );
add_filter( 'bulk_actions-edit-job_application', 'rajtechbd_register_cpt_permanent_bulk_action' );

/**
 * Handle native WordPress Bulk Actions dropdown -> "Delete Permanently".
 *
 * @param string           $redirect_to Redirect URL.
 * @param string           $doaction    Selected action slug.
 * @param array<int, int>  $post_ids    Selected post IDs.
 * @return string
 */
function rajtechbd_handle_cpt_permanent_bulk_action( $redirect_to, $doaction, $post_ids ) {
	if ( 'rajtechbd_permanent_delete' !== $doaction ) {
		return $redirect_to;
	}

	$screen    = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	$post_type = ( $screen && ! empty( $screen->post_type ) ) ? $screen->post_type : '';

	if ( '' === $post_type && ! empty( $post_ids ) ) {
		$post_type = (string) get_post_type( (int) $post_ids[0] );
	}

	$result = rajtechbd_bulk_delete_cpt_records(
		array(
			'post_type' => $post_type,
			'mode'      => 'ids',
			'ids'       => $post_ids,
		)
	);

	if ( is_wp_error( $result ) ) {
		return add_query_arg(
			array(
				'rajtechbd_bulk_err' => rawurlencode( $result->get_error_message() ),
			),
			remove_query_arg( array( 'trashed', 'deleted', 'rajtechbd_bulk_deleted' ), $redirect_to )
		);
	}

	return add_query_arg(
		array(
			'rajtechbd_bulk_deleted' => (int) $result['deleted_count'],
		),
		remove_query_arg( array( 'trashed', 'deleted', 'rajtechbd_bulk_err' ), $redirect_to )
	);
}
add_filter( 'handle_bulk_actions-edit-discovery_inquiry', 'rajtechbd_handle_cpt_permanent_bulk_action', 10, 3 );
add_filter( 'handle_bulk_actions-edit-job_application', 'rajtechbd_handle_cpt_permanent_bulk_action', 10, 3 );

/**
 * Display admin notice if redirected from native WordPress bulk permanent delete.
 *
 * @return void
 */
function rajtechbd_render_cpt_bulk_redirect_notice() {
	if ( isset( $_GET['rajtechbd_bulk_deleted'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$cnt = absint( wp_unslash( $_GET['rajtechbd_bulk_deleted'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<div class="notice notice-success is-dismissible"><p>' . esc_html( sprintf( _n( '%d record permanently deleted.', '%d records permanently deleted.', $cnt, 'rajtechbd' ), $cnt ) ) . '</p></div>';
	}
	if ( isset( $_GET['rajtechbd_bulk_err'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$err = sanitize_text_field( wp_unslash( $_GET['rajtechbd_bulk_err'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		echo '<div class="notice notice-error is-dismissible"><p>' . esc_html( $err ) . '</p></div>';
	}
}
add_action( 'admin_notices', 'rajtechbd_render_cpt_bulk_redirect_notice' );

/**
 * Render the custom bulk deletion toolbar directly inside the WordPress list table top tablenav.
 *
 * @param string $which 'top' or 'bottom'.
 * @return void
 */
function rajtechbd_render_cpt_bulk_toolbar( $which ) {
	if ( 'top' !== $which ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit' !== $screen->base ) {
		return;
	}
	$config = rajtechbd_get_bulk_cpt_config( $screen->post_type );
	if ( ! $config ) {
		return;
	}

	$counts          = rajtechbd_get_cpt_status_counts( $screen->post_type );
	$current_status  = isset( $_GET['post_status'] ) ? sanitize_key( wp_unslash( $_GET['post_status'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$total_in_scope  = ( 'trash' === $current_status ) ? $counts['trash'] : ( ( 'publish' === $current_status ) ? $counts['publish'] : $counts['all'] );
	?>
	<div class="rajtechbd-cpt-bulk-bar" id="rajtechbd-cpt-bulk-bar" data-post-type="<?php echo esc_attr( $config['post_type'] ); ?>">
		<label class="rajtechbd-cpt-select-all-wrap">
			<input type="checkbox" id="rajtechbd-cpt-select-all">
			<span><?php esc_html_e( 'Select All', 'rajtechbd' ); ?></span>
		</label>

		<span class="rajtechbd-cpt-selected-pill" id="rajtechbd-cpt-selected-count">0 <?php esc_html_e( 'selected', 'rajtechbd' ); ?></span>

		<button type="button"
				class="button rajtechbd-cpt-btn-danger"
				id="rajtechbd-cpt-bulk-delete-btn"
				disabled>
			<?php echo esc_html( $config['delete_selected_label'] ); ?>
		</button>

		<button type="button"
				class="button rajtechbd-cpt-btn-danger-outline"
				id="rajtechbd-cpt-delete-all-btn"
				<?php disabled( $total_in_scope <= 0 ); ?>>
			<?php echo esc_html( $config['delete_all_label'] ); ?>
		</button>
	</div>
	<?php
}
add_action( 'manage_posts_extra_tablenav', 'rajtechbd_render_cpt_bulk_toolbar' );

/**
 * Enqueue bulk management assets on Discovery Inquiries & Job Applications admin screens.
 *
 * @param string $hook_suffix Current admin screen hook.
 * @return void
 */
function rajtechbd_enqueue_cpt_bulk_assets( $hook_suffix ) {
	if ( 'edit.php' !== $hook_suffix ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen ) {
		return;
	}
	$config = rajtechbd_get_bulk_cpt_config( $screen->post_type );
	if ( ! $config ) {
		return;
	}

	wp_enqueue_style(
		'rajtechbd-admin-bulk-records',
		RAJTECHBD_URI . '/assets/css/admin-bulk-records.css',
		array(),
		RAJTECHBD_VERSION
	);

	wp_enqueue_script(
		'rajtechbd-admin-bulk-records',
		RAJTECHBD_URI . '/assets/js/admin-bulk-records.js',
		array(),
		RAJTECHBD_VERSION,
		true
	);

	$counts          = rajtechbd_get_cpt_status_counts( $screen->post_type );
	$current_status  = isset( $_GET['post_status'] ) ? sanitize_key( wp_unslash( $_GET['post_status'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$current_search  = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$position_filter = isset( $_GET['rajtechbd_position_filter'] ) ? sanitize_text_field( wp_unslash( $_GET['rajtechbd_position_filter'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	wp_localize_script(
		'rajtechbd-admin-bulk-records',
		'rajtechbdAdminBulk',
		array(
			'postType'       => $screen->post_type,
			'singular'       => $config['singular'],
			'plural'         => $config['plural'],
			'restUrl'        => esc_url_raw( rest_url( 'rajtechbd/v1/admin/records/delete' ) ),
			'ajaxUrl'        => esc_url_raw( admin_url( 'admin-ajax.php' ) ),
			'restNonce'      => wp_create_nonce( 'wp_rest' ),
			'ajaxNonce'      => wp_create_nonce( 'rajtechbd_admin_bulk_action' ),
			'postStatus'     => $current_status,
			'search'         => $current_search,
			'positionFilter' => $position_filter,
			'counts'         => $counts,
		)
	);
}
add_action( 'admin_enqueue_scripts', 'rajtechbd_enqueue_cpt_bulk_assets' );
