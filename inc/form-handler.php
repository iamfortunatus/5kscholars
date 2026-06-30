<?php
/**
 * MA Talent 5K Scholars — Application form handler
 *
 * Handles the POST submission from page-apply.php:
 *  - verifies a nonce + honeypot field
 *  - validates required fields
 *  - sanitizes everything before it touches the database
 *  - inserts a row into wp_matalent_applications
 *  - emails the site admin
 *  - redirects back to the form with a success/error flag, preserving
 *    submitted values via a short-lived transient so the user doesn't
 *    have to retype everything if validation fails
 *
 * @package MA_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MATALENT_FORM_ACTION', 'matalent_submit_application' );

/**
 * Field definitions used for both rendering (page-apply.php) and
 * validating (this file), so the two never drift out of sync.
 */
function matalent_scholarship_options() {
	return array(
		'otunba_ayodele'     => 'Otunba Ayodele Scholarship',
		'edufund_africa'     => 'EduFund Africa Scholarship',
		'ajiroba'            => 'Ajiroba Scholarship',
		'delmich_foundation' => 'Delmich Foundation Scholarship',
		'cfo'                => 'CFO Scholarship',
		'citifunds'          => 'CitiFunds Scholarship',
		'none'               => 'I do not want a scholarship',
	);
}

function matalent_current_status_options() {
	return array(
		'undergraduate'        => 'Undergraduate',
		'nysc'                 => 'NYSC Corps Member',
		'recent_graduate'      => 'Recent Graduate',
		'career_switcher'      => 'Career Switcher',
		'working_professional' => 'Working Professional',
		'self_employed'        => 'Self Employed',
		'other'                => 'Other',
	);
}

function matalent_education_level_options() {
	return array(
		'high_school' => 'High School',
		'ond'         => 'OND',
		'hnd'         => 'HND',
		'degree'      => 'Degree',
		'masters'     => 'Masters',
		'mphil_phd'   => 'MPhil or PhD',
		'other'       => 'Other',
	);
}

function matalent_track_options() {
	return array(
		'financial_analytics' => 'Financial Analytics Track',
		'data_analytics'      => 'Data Analytics Track',
	);
}

function matalent_experience_options() {
	return array(
		'experienced' => 'Yes, I already have some experience',
		'new'         => 'No, I am completely new to this',
		'some'        => 'A little, but I want to deepen my knowledge',
	);
}

/**
 * Template helpers used by page-apply.php to re-populate form fields
 * with previously submitted values after a validation error. Defined
 * here (loaded once via require_once in functions.php) rather than
 * inside the page template itself, since template files can be
 * parsed more than once in a single request by some plugins/caching
 * setups, which would otherwise cause a "Cannot redeclare function"
 * fatal error.
 */
function matalent_old( $old, $key, $default = '' ) {
	return isset( $old[ $key ] ) ? esc_attr( $old[ $key ] ) : $default;
}

function matalent_old_selected( $old, $key, $value ) {
	return ( isset( $old[ $key ] ) && $old[ $key ] === $value ) ? ' checked' : '';
}

/**
 * Handle the POST request. Hooked to init so it runs before any
 * output, allowing a clean redirect.
 */
function matalent_handle_application_submit() {
	if ( empty( $_POST['matalent_action'] ) || MATALENT_FORM_ACTION !== $_POST['matalent_action'] ) {
		return;
	}

	$redirect_url = wp_get_referer() ? wp_get_referer() : matalent_get_apply_page_url();

	// Nonce check.
	$submitted_nonce = isset( $_POST['matalent_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['matalent_nonce'] ) ) : '';
	if ( '' === $submitted_nonce || ! wp_verify_nonce( $submitted_nonce, 'matalent_application' ) ) {
		matalent_redirect_with_errors( $redirect_url, array( 'general' => __( 'Your session expired. Please try submitting again.', 'ma-talent' ) ), array() );
	}

	// Honeypot: a hidden field real users never fill in. If it has a
	// value, silently treat as success to avoid tipping off bots.
	if ( ! empty( $_POST['matalent_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'application', 'success', $redirect_url ) );
		exit;
	}

	$errors = array();
	$data   = array();

	// --- 1. Scholarship selection -------------------------------------------------
	$scholarship_choices = matalent_scholarship_options();
	$data['scholarship']  = isset( $_POST['scholarship'] ) ? sanitize_text_field( wp_unslash( $_POST['scholarship'] ) ) : '';
	if ( '' === $data['scholarship'] || ! array_key_exists( $data['scholarship'], $scholarship_choices ) ) {
		$errors['scholarship'] = __( 'Please select a scholarship option (or choose "I do not want a scholarship").', 'ma-talent' );
	}

	// --- 2. Personal information ---------------------------------------------------
	$data['first_name'] = isset( $_POST['first_name'] ) ? sanitize_text_field( wp_unslash( $_POST['first_name'] ) ) : '';
	if ( '' === $data['first_name'] ) {
		$errors['first_name'] = __( 'First name is required.', 'ma-talent' );
	}

	$data['last_name'] = isset( $_POST['last_name'] ) ? sanitize_text_field( wp_unslash( $_POST['last_name'] ) ) : '';
	if ( '' === $data['last_name'] ) {
		$errors['last_name'] = __( 'Last name is required.', 'ma-talent' );
	}

	$data['email'] = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( '' === $data['email'] || ! is_email( $data['email'] ) ) {
		$errors['email'] = __( 'A valid email address is required.', 'ma-talent' );
	}

	$data['phone'] = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	if ( '' === $data['phone'] ) {
		$errors['phone'] = __( 'Phone number (WhatsApp preferred) is required.', 'ma-talent' );
	}

	$data['gender'] = isset( $_POST['gender'] ) ? sanitize_text_field( wp_unslash( $_POST['gender'] ) ) : '';
	if ( ! in_array( $data['gender'], array( 'male', 'female' ), true ) ) {
		$errors['gender'] = __( 'Please select a gender.', 'ma-talent' );
	}

	// --- 3. Location -----------------------------------------------------------------
	$data['country'] = isset( $_POST['country'] ) ? sanitize_text_field( wp_unslash( $_POST['country'] ) ) : '';
	if ( ! in_array( $data['country'], array( 'nigeria', 'other' ), true ) ) {
		$errors['country'] = __( 'Please select a country.', 'ma-talent' );
	}

	$data['state_city'] = isset( $_POST['state_city'] ) ? sanitize_text_field( wp_unslash( $_POST['state_city'] ) ) : '';
	if ( '' === $data['state_city'] ) {
		$errors['state_city'] = __( 'Please select your state, or "Other" if you are based outside Nigeria.', 'ma-talent' );
	}

	// --- 4. Background and eligibility -----------------------------------------------
	$status_choices         = matalent_current_status_options();
	$data['current_status'] = isset( $_POST['current_status'] ) ? sanitize_text_field( wp_unslash( $_POST['current_status'] ) ) : '';
	if ( '' === $data['current_status'] || ! array_key_exists( $data['current_status'], $status_choices ) ) {
		$errors['current_status'] = __( 'Please select your current status.', 'ma-talent' );
	}

	$education_choices       = matalent_education_level_options();
	$data['education_level'] = isset( $_POST['education_level'] ) ? sanitize_text_field( wp_unslash( $_POST['education_level'] ) ) : '';
	if ( '' === $data['education_level'] || ! array_key_exists( $data['education_level'], $education_choices ) ) {
		$errors['education_level'] = __( 'Please select your educational level.', 'ma-talent' );
	}

	// --- 5. Track preference -----------------------------------------------------------
	$track_choices = matalent_track_options();
	$data['track']  = isset( $_POST['track'] ) ? sanitize_text_field( wp_unslash( $_POST['track'] ) ) : '';
	if ( '' === $data['track'] || ! array_key_exists( $data['track'], $track_choices ) ) {
		$errors['track'] = __( 'Please choose a track to apply for.', 'ma-talent' );
	}
	$data['cohort_start'] = matalent_get_setting( 'cohort_date' );

	// --- 6. Motivation and readiness -----------------------------------------------------
	$data['motivation'] = isset( $_POST['motivation'] ) ? sanitize_textarea_field( wp_unslash( $_POST['motivation'] ) ) : '';
	if ( '' === $data['motivation'] ) {
		$errors['motivation'] = __( 'Please tell us why you want to join MA Talent 5K Scholars.', 'ma-talent' );
	}

	$experience_choices       = matalent_experience_options();
	$data['prior_experience'] = isset( $_POST['prior_experience'] ) ? sanitize_text_field( wp_unslash( $_POST['prior_experience'] ) ) : '';
	if ( '' === $data['prior_experience'] || ! array_key_exists( $data['prior_experience'], $experience_choices ) ) {
		$errors['prior_experience'] = __( 'Please tell us about your prior experience.', 'ma-talent' );
	}

	$data['internship_support'] = isset( $_POST['internship_support'] ) ? sanitize_text_field( wp_unslash( $_POST['internship_support'] ) ) : '';
	if ( ! in_array( $data['internship_support'], array( 'yes', 'not_now' ), true ) ) {
		$errors['internship_support'] = __( 'Please let us know if you want internship placement support.', 'ma-talent' );
	}

	// --- 7. Consent and submission --------------------------------------------------------
	$terms_value             = isset( $_POST['terms'] ) ? sanitize_text_field( wp_unslash( $_POST['terms'] ) ) : '';
	$data['terms']           = $terms_value;
	$data['terms_accepted']  = ( 'accept' === $terms_value ) ? 1 : 0;
	if ( 1 !== $data['terms_accepted'] ) {
		$errors['terms'] = __( 'You must accept the Terms and Conditions to submit your application.', 'ma-talent' );
	}

	// --- Referral code (only collected/validated while the module is on) ------------------
	$data['referral_code'] = '';
	if ( matalent_referral_module_enabled() ) {
		$raw_referral = isset( $_POST['referral_code'] ) ? sanitize_text_field( wp_unslash( $_POST['referral_code'] ) ) : '';
		if ( '' !== $raw_referral ) {
			$normalized = matalent_normalize_referral_code( $raw_referral );
			$referral   = matalent_get_referral_by_code( $normalized );
			if ( ! $referral ) {
				$errors['referral_code'] = __( "We couldn't find that referral ID. Double-check it, or leave the field blank.", 'ma-talent' );
			} elseif ( ! $referral->is_active ) {
				$errors['referral_code'] = __( 'That referral ID is no longer active. Leave the field blank to continue without one.', 'ma-talent' );
			} else {
				$data['referral_code'] = $referral->code;
			}
		}
	}

	if ( ! empty( $errors ) ) {
		matalent_redirect_with_errors( $redirect_url, $errors, $data );
	}

	// --- All validated. Insert into the database. -----------------------------------------
	global $wpdb;
	$table_name = $wpdb->prefix . 'matalent_applications';

	$scholarship_label = $scholarship_choices[ $data['scholarship'] ];
	$status_label      = $status_choices[ $data['current_status'] ];
	$education_label   = $education_choices[ $data['education_level'] ];
	$track_label       = $track_choices[ $data['track'] ];
	$experience_label  = $experience_choices[ $data['prior_experience'] ];

	$insert_data = array(
		'submitted_at'       => current_time( 'mysql' ),
		'scholarship'        => $scholarship_label,
		'first_name'         => $data['first_name'],
		'last_name'          => $data['last_name'],
		'email'              => $data['email'],
		'phone'              => $data['phone'],
		'gender'             => ucfirst( $data['gender'] ),
		'country'            => 'nigeria' === $data['country'] ? 'Nigeria' : 'Other',
		'state_city'         => $data['state_city'],
		'current_status'     => $status_label,
		'education_level'    => $education_label,
		'track'              => $track_label,
		'cohort_start'       => $data['cohort_start'],
		'motivation'         => $data['motivation'],
		'prior_experience'   => $experience_label,
		'internship_support' => 'yes' === $data['internship_support'] ? 'Yes, definitely' : 'Not now',
		'terms_accepted'     => $data['terms_accepted'],
		'ip_address'         => matalent_get_client_ip(),
	);
	$insert_formats = array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%s' );

	// Defensive check: only include referral_code in the insert if that
	// column actually exists on this site's database. On a site that's
	// had its theme files updated without reactivating, the column-add
	// migration may not have run yet by the time this fires; rather than
	// fail the whole submission over one optional column, just omit it.
	$has_referral_column = $wpdb->get_results(
		$wpdb->prepare( "SHOW COLUMNS FROM {$table_name} LIKE %s", 'referral_code' )
	);
	if ( ! empty( $has_referral_column ) ) {
		$insert_data['referral_code'] = $data['referral_code'];
		$insert_formats[]             = '%s';
	}

	$inserted = $wpdb->insert( $table_name, $insert_data, $insert_formats );

	if ( false === $inserted ) {
		matalent_redirect_with_errors(
			$redirect_url,
			array( 'general' => __( 'Something went wrong saving your application. Please try again.', 'ma-talent' ) ),
			$data
		);
	}

	$application_id = $wpdb->insert_id;

	// --- Build the merge-tag set once, shared by both email templates. --------------------
	$merge_tags = array(
		'first_name'          => $data['first_name'],
		'last_name'           => $data['last_name'],
		'email'               => $data['email'],
		'phone'               => $data['phone'],
		'gender'              => ucfirst( $data['gender'] ),
		'country'             => 'nigeria' === $data['country'] ? 'Nigeria' : 'Other',
		'state_city'          => $data['state_city'],
		'scholarship'         => $scholarship_label,
		'track'               => $track_label,
		'cohort_date'         => $data['cohort_start'],
		'current_status'      => $status_label,
		'education_level'     => $education_label,
		'prior_experience'    => $experience_label,
		'internship_support'  => 'yes' === $data['internship_support'] ? 'Yes, definitely' : 'Not now',
		'motivation'          => $data['motivation'],
		'referral_code'       => ! empty( $data['referral_code'] ) ? $data['referral_code'] : __( 'None', 'ma-talent' ),
		'application_id'      => (string) $application_id,
		'applications_url'    => admin_url( 'admin.php?page=matalent-applications' ),
	);

	// --- Email the applicant. --------------------------------------------------------------
	// Wrapped defensively: the application is already saved at this point,
	// so a mail-sending problem (e.g. a misconfigured SMTP plugin) should
	// never turn into a fatal error for the applicant.
	if ( '1' === matalent_get_setting( 'email_applicant_enabled' ) ) {
		try {
			matalent_send_templated_email(
				$data['email'],
				matalent_render_email_template( matalent_get_setting( 'email_applicant_subject' ), $merge_tags ),
				matalent_render_email_template( matalent_get_setting( 'email_applicant_body' ), $merge_tags ),
				matalent_get_setting( 'email_applicant_from_name' ),
				matalent_get_setting( 'email_applicant_from_email' )
			);
		} catch ( \Throwable $e ) {
			// Swallow the error; the application itself was already saved
			// successfully. Logged for diagnostics if WP_DEBUG_LOG is on.
			if ( defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
				error_log( 'MA Talent: applicant email failed — ' . $e->getMessage() );
			}
		}
	}

	// --- Email the admin. --------------------------------------------------------------------
	if ( '1' === matalent_get_setting( 'email_admin_enabled' ) ) {
		$admin_to = matalent_get_setting( 'email_admin_to' );
		$admin_to = $admin_to ? $admin_to : get_option( 'admin_email' );

		try {
			matalent_send_templated_email(
				$admin_to,
				matalent_render_email_template( matalent_get_setting( 'email_admin_subject' ), $merge_tags ),
				matalent_render_email_template( matalent_get_setting( 'email_admin_body' ), $merge_tags ),
				get_bloginfo( 'name' ),
				''
			);
		} catch ( \Throwable $e ) {
			if ( defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG ) {
				error_log( 'MA Talent: admin notification email failed — ' . $e->getMessage() );
			}
		}
	}

	$key = matalent_get_form_session_key();
	delete_transient( 'matalent_form_errors_' . $key );
	delete_transient( 'matalent_form_data_' . $key );

	wp_safe_redirect( add_query_arg( 'application', 'success', $redirect_url ) . '#apply-form' );
	exit;
}
add_action( 'init', 'matalent_handle_application_submit', 20 );

/**
 * Store validation errors + the user's submitted values in short-lived
 * transients keyed to a per-visitor session key (cookie), then redirect
 * back so the form can re-render with errors and prefilled values.
 */
function matalent_redirect_with_errors( $redirect_url, $errors, $data ) {
	$key = matalent_get_form_session_key();
	set_transient( 'matalent_form_errors_' . $key, $errors, 5 * MINUTE_IN_SECONDS );
	set_transient( 'matalent_form_data_' . $key, $data, 5 * MINUTE_IN_SECONDS );

	wp_safe_redirect( add_query_arg( 'application', 'error', $redirect_url ) . '#apply-form' );
	exit;
}

/**
 * A lightweight per-visitor key so re-displayed form errors/values are
 * scoped to the person who submitted, without requiring a logged-in
 * user. Falls back to a transient cookie set on first form view.
 */
function matalent_get_form_session_key() {
	if ( ! empty( $_COOKIE['matalent_session'] ) ) {
		return sanitize_text_field( wp_unslash( $_COOKIE['matalent_session'] ) );
	}

	$key = wp_generate_password( 20, false, false );
	setcookie( 'matalent_session', $key, time() + DAY_IN_SECONDS, ( COOKIEPATH ? COOKIEPATH : '/' ), COOKIE_DOMAIN, is_ssl(), true );
	$_COOKIE['matalent_session'] = $key;

	return $key;
}

/**
 * Best-effort client IP lookup. Stored only for spam triage; never
 * displayed publicly.
 */
function matalent_get_client_ip() {
	foreach ( array( 'HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR' ) as $key ) {
		if ( ! empty( $_SERVER[ $key ] ) ) {
			$ip = explode( ',', sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) ) )[0];
			return trim( $ip );
		}
	}
	return '';
}

/**
 * Send one email using the site's configured "From" name and either a
 * custom From address (applicant email) or the site default (admin
 * email). Falls back sensibly if a custom From email is left blank.
 */
function matalent_send_templated_email( $to, $subject, $body, $from_name = '', $from_email = '' ) {
	$site_name = get_bloginfo( 'name' );
	$from_name = $from_name ? $from_name : $site_name;

	if ( '' === $from_email ) {
		$from_email = get_option( 'admin_email' );
	}

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'From: %s <%s>', $from_name, $from_email ),
	);

	wp_mail( $to, $subject, $body, $headers );
}
