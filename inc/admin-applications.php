<?php
/**
 * MA Talent 5K Scholars — Admin: view, inspect, and manage applications
 *
 * Adds a top-level admin menu page that lists every row in
 * wp_matalent_applications, newest first, with CSV export, a full
 * detail view per application, and the ability to delete an
 * application entirely.
 *
 * @package MA_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the admin menu page.
 */
function matalent_register_admin_menu() {
	add_menu_page(
		__( 'Scholarship Applications', 'ma-talent' ),
		__( 'Applications', 'ma-talent' ),
		'manage_options',
		'matalent-applications',
		'matalent_render_applications_page',
		'dashicons-welcome-learn-more',
		25
	);
}
add_action( 'admin_menu', 'matalent_register_admin_menu' );

/**
 * Handle CSV export, before any HTML is sent.
 */
function matalent_maybe_export_csv() {
	if ( empty( $_GET['page'] ) || 'matalent-applications' !== $_GET['page'] ) {
		return;
	}
	if ( empty( $_GET['matalent_export'] ) || 'csv' !== $_GET['matalent_export'] ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'matalent_export_csv' ) ) {
		wp_die( esc_html__( 'Security check failed. Please reload the applications page and try exporting again.', 'ma-talent' ) );
	}

	global $wpdb;
	$table_name = $wpdb->prefix . 'matalent_applications';
	$rows       = $wpdb->get_results( "SELECT * FROM {$table_name} ORDER BY submitted_at DESC", ARRAY_A );

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=matalent-applications-' . gmdate( 'Y-m-d' ) . '.csv' );

	$output = fopen( 'php://output', 'w' );

	if ( ! empty( $rows ) ) {
		fputcsv( $output, array_keys( $rows[0] ) );
		foreach ( $rows as $row ) {
			fputcsv( $output, $row );
		}
	} else {
		fputcsv( $output, array( 'No applications yet.' ) );
	}

	fclose( $output );
	exit;
}
add_action( 'admin_init', 'matalent_maybe_export_csv' );

/**
 * Handle deleting a single application. Runs on admin_init so it can
 * redirect cleanly before any HTML has been sent.
 */
function matalent_maybe_delete_application() {
	if ( empty( $_GET['page'] ) || 'matalent-applications' !== $_GET['page'] ) {
		return;
	}
	if ( empty( $_GET['matalent_delete_application'] ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'matalent_delete_application' ) ) {
		wp_die( esc_html__( 'Security check failed. Please go back to the applications list and try again.', 'ma-talent' ) );
	}

	global $wpdb;
	$id = absint( $_GET['matalent_delete_application'] );

	if ( $id ) {
		$table_name = $wpdb->prefix . 'matalent_applications';
		$wpdb->delete( $table_name, array( 'id' => $id ), array( '%d' ) );

		add_action(
			'admin_notices',
			function () {
				echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Application deleted.', 'ma-talent' ) . '</p></div>';
			}
		);
	}

	wp_safe_redirect( remove_query_arg( array( 'matalent_delete_application', '_wpnonce' ) ) );
	exit;
}
add_action( 'admin_init', 'matalent_maybe_delete_application' );

/**
 * Router: show either the list view or a single application's detail
 * view, depending on whether ?view_application=ID is present.
 */
function matalent_render_applications_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( ! empty( $_GET['view_application'] ) ) {
		matalent_render_application_detail( absint( $_GET['view_application'] ) );
		return;
	}

	matalent_render_applications_list();
}

/**
 * The list view: a table of every application, newest first, with
 * pagination, a link to view full details, and a delete link.
 */
function matalent_render_applications_list() {
	global $wpdb;
	$table_name = $wpdb->prefix . 'matalent_applications';

	$per_page     = 20;
	$current_page = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
	$offset       = ( $current_page - 1 ) * $per_page;

	$total = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$table_name}" );
	$rows  = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT * FROM {$table_name} ORDER BY submitted_at DESC LIMIT %d OFFSET %d",
			$per_page,
			$offset
		)
	);

	$export_url = wp_nonce_url(
		add_query_arg(
			array(
				'page'            => 'matalent-applications',
				'matalent_export' => 'csv',
			),
			admin_url( 'admin.php' )
		),
		'matalent_export_csv'
	);

	?>
	<div class="wrap">
		<h1 class="wp-heading-inline"><?php esc_html_e( 'Scholarship Applications', 'ma-talent' ); ?></h1>
		<a href="<?php echo esc_url( $export_url ); ?>" class="page-title-action"><?php esc_html_e( 'Export CSV', 'ma-talent' ); ?></a>
		<hr class="wp-header-end">

		<p>
			<?php
			printf(
				/* translators: %d: total number of applications */
				esc_html__( '%d total applications.', 'ma-talent' ),
				(int) $total
			);
			?>
		</p>

		<table class="wp-list-table widefat fixed striped">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Submitted', 'ma-talent' ); ?></th>
					<th><?php esc_html_e( 'Name', 'ma-talent' ); ?></th>
					<th><?php esc_html_e( 'Email', 'ma-talent' ); ?></th>
					<th><?php esc_html_e( 'Phone', 'ma-talent' ); ?></th>
					<th><?php esc_html_e( 'Track', 'ma-talent' ); ?></th>
					<th><?php esc_html_e( 'Scholarship', 'ma-talent' ); ?></th>
					<th><?php esc_html_e( 'Status', 'ma-talent' ); ?></th>
					<th><?php esc_html_e( 'Location', 'ma-talent' ); ?></th>
					<th><?php esc_html_e( 'Referral', 'ma-talent' ); ?></th>
					<th><?php esc_html_e( 'Actions', 'ma-talent' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $rows ) ) : ?>
					<tr>
						<td colspan="10"><?php esc_html_e( 'No applications yet.', 'ma-talent' ); ?></td>
					</tr>
				<?php else : ?>
					<?php foreach ( $rows as $row ) : ?>
						<?php
						$view_url = add_query_arg(
							array(
								'page'             => 'matalent-applications',
								'view_application' => $row->id,
							),
							admin_url( 'admin.php' )
						);
						$delete_url = wp_nonce_url(
							add_query_arg(
								array(
									'page'                        => 'matalent-applications',
									'matalent_delete_application' => $row->id,
								),
								admin_url( 'admin.php' )
							),
							'matalent_delete_application'
						);
						?>
						<tr>
							<td><?php echo esc_html( mysql2date( 'M j, Y g:ia', $row->submitted_at ) ); ?></td>
							<td><a href="<?php echo esc_url( $view_url ); ?>"><strong><?php echo esc_html( $row->first_name . ' ' . $row->last_name ); ?></strong></a></td>
							<td><a href="mailto:<?php echo esc_attr( $row->email ); ?>"><?php echo esc_html( $row->email ); ?></a></td>
							<td><?php echo esc_html( $row->phone ); ?></td>
							<td><?php echo esc_html( $row->track ); ?></td>
							<td><?php echo esc_html( $row->scholarship ); ?></td>
							<td><?php echo esc_html( $row->current_status ); ?></td>
							<td><?php echo esc_html( $row->state_city . ', ' . $row->country ); ?></td>
							<td><?php echo ! empty( $row->referral_code ) ? '<code>' . esc_html( $row->referral_code ) . '</code>' : '—'; ?></td>
							<td>
								<a href="<?php echo esc_url( $view_url ); ?>" class="button button-small"><?php esc_html_e( 'View', 'ma-talent' ); ?></a>
								<a href="<?php echo esc_url( $delete_url ); ?>" class="button button-small" onclick="return confirm('<?php echo esc_js( __( 'Delete this application? This cannot be undone.', 'ma-talent' ) ); ?>');"><?php esc_html_e( 'Delete', 'ma-talent' ); ?></a>
							</td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>

		<?php
		$total_pages = (int) ceil( $total / $per_page );
		if ( $total_pages > 1 ) {
			echo '<div class="tablenav"><div class="tablenav-pages">';
			echo wp_kses_post(
				paginate_links(
					array(
						'base'      => add_query_arg( 'paged', '%#%' ),
						'format'    => '',
						'prev_text' => __( '&laquo;', 'ma-talent' ),
						'next_text' => __( '&raquo;', 'ma-talent' ),
						'total'     => $total_pages,
						'current'   => $current_page,
					)
				)
			);
			echo '</div></div>';
		}
		?>
	</div>
	<?php
}

/**
 * The detail view: every field captured for a single application,
 * laid out as a readable record, with Delete and Back actions.
 */
function matalent_render_application_detail( $id ) {
	global $wpdb;
	$table_name = $wpdb->prefix . 'matalent_applications';

	$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table_name} WHERE id = %d", $id ) );

	$list_url = remove_query_arg( 'view_application' );

	if ( ! $row ) {
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Application Not Found', 'ma-talent' ); ?></h1>
			<p><?php esc_html_e( 'This application may have already been deleted.', 'ma-talent' ); ?></p>
			<a href="<?php echo esc_url( $list_url ); ?>" class="button"><?php esc_html_e( '← Back to all applications', 'ma-talent' ); ?></a>
		</div>
		<?php
		return;
	}

	$delete_url = wp_nonce_url(
		add_query_arg(
			array(
				'page'                        => 'matalent-applications',
				'matalent_delete_application' => $row->id,
			),
			admin_url( 'admin.php' )
		),
		'matalent_delete_application'
	);

	$groups = array(
		__( 'Scholarship Selection', 'ma-talent' ) => array(
			array( 'label' => __( 'Scholarship', 'ma-talent' ), 'value' => $row->scholarship, 'type' => 'text' ),
		),
		__( 'Personal Information', 'ma-talent' ) => array(
			array( 'label' => __( 'First Name', 'ma-talent' ), 'value' => $row->first_name, 'type' => 'text' ),
			array( 'label' => __( 'Last Name', 'ma-talent' ), 'value' => $row->last_name, 'type' => 'text' ),
			array( 'label' => __( 'Email Address', 'ma-talent' ), 'value' => $row->email, 'type' => 'email' ),
			array( 'label' => __( 'Phone (WhatsApp preferred)', 'ma-talent' ), 'value' => $row->phone, 'type' => 'text' ),
			array( 'label' => __( 'Gender', 'ma-talent' ), 'value' => $row->gender, 'type' => 'text' ),
		),
		__( 'Location', 'ma-talent' ) => array(
			array( 'label' => __( 'Country', 'ma-talent' ), 'value' => $row->country, 'type' => 'text' ),
			array( 'label' => __( 'State / City', 'ma-talent' ), 'value' => $row->state_city, 'type' => 'text' ),
		),
		__( 'Background and Eligibility', 'ma-talent' ) => array(
			array( 'label' => __( 'Current Status', 'ma-talent' ), 'value' => $row->current_status, 'type' => 'text' ),
			array( 'label' => __( 'Educational Level', 'ma-talent' ), 'value' => $row->education_level, 'type' => 'text' ),
		),
		__( 'Track Preference', 'ma-talent' ) => array(
			array( 'label' => __( 'Track', 'ma-talent' ), 'value' => $row->track, 'type' => 'text' ),
			array( 'label' => __( 'Cohort Start', 'ma-talent' ), 'value' => $row->cohort_start, 'type' => 'text' ),
		),
		__( 'Motivation and Readiness', 'ma-talent' ) => array(
			array( 'label' => __( 'Why they want to join', 'ma-talent' ), 'value' => $row->motivation, 'type' => 'multiline' ),
			array( 'label' => __( 'Prior experience', 'ma-talent' ), 'value' => $row->prior_experience, 'type' => 'text' ),
			array( 'label' => __( 'Wants internship support', 'ma-talent' ), 'value' => $row->internship_support, 'type' => 'text' ),
		),
		__( 'Consent', 'ma-talent' ) => array(
			array( 'label' => __( 'Accepted Terms & Conditions', 'ma-talent' ), 'value' => $row->terms_accepted ? __( 'Yes', 'ma-talent' ) : __( 'No', 'ma-talent' ), 'type' => 'text' ),
		),
	);

	if ( ! empty( $row->referral_code ) ) {
		$groups[ __( 'Referral', 'ma-talent' ) ] = array(
			array( 'label' => __( 'Referral code used', 'ma-talent' ), 'value' => $row->referral_code, 'type' => 'text' ),
		);
	}

	$groups[ __( 'Submission Details', 'ma-talent' ) ] = array(
		array( 'label' => __( 'Application ID', 'ma-talent' ), 'value' => '#' . $row->id, 'type' => 'text' ),
		array( 'label' => __( 'Submitted', 'ma-talent' ), 'value' => mysql2date( 'F j, Y \a\t g:ia', $row->submitted_at ), 'type' => 'text' ),
		array( 'label' => __( 'IP address', 'ma-talent' ), 'value' => $row->ip_address ? $row->ip_address : '—', 'type' => 'text' ),
	);

	?>
	<div class="wrap">
		<h1 class="wp-heading-inline">
			<?php echo esc_html( $row->first_name . ' ' . $row->last_name ); ?>
		</h1>
		<a href="<?php echo esc_url( $list_url ); ?>" class="page-title-action"><?php esc_html_e( '← Back to all applications', 'ma-talent' ); ?></a>
		<a href="<?php echo esc_url( $delete_url ); ?>" class="page-title-action" style="color:#b32d2e;" onclick="return confirm('<?php echo esc_js( __( 'Delete this application? This cannot be undone.', 'ma-talent' ) ); ?>');"><?php esc_html_e( 'Delete Application', 'ma-talent' ); ?></a>
		<hr class="wp-header-end">

		<div style="max-width:760px;">
			<?php foreach ( $groups as $group_title => $fields ) : ?>
				<div class="card" style="max-width:100%;margin-top:16px;padding:16px 20px;">
					<h2 style="font-size:14px;text-transform:uppercase;letter-spacing:0.5px;color:#646970;margin:0 0 12px;"><?php echo esc_html( $group_title ); ?></h2>
					<table class="form-table" role="presentation" style="margin:0;">
						<?php foreach ( $fields as $field ) : ?>
							<tr>
								<th scope="row" style="width:220px;padding:10px 10px 10px 0;"><?php echo esc_html( $field['label'] ); ?></th>
								<td style="padding:10px 0;">
									<?php if ( 'email' === $field['type'] ) : ?>
										<a href="mailto:<?php echo esc_attr( $field['value'] ); ?>"><?php echo esc_html( $field['value'] ); ?></a>
									<?php elseif ( 'multiline' === $field['type'] ) : ?>
										<span style="white-space:pre-wrap;"><?php echo esc_html( $field['value'] ); ?></span>
									<?php else : ?>
										<?php echo esc_html( $field['value'] ); ?>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</table>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}
