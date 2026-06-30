<?php
/**
 * MA Talent 5K Scholars — Theme Settings
 *
 * A single admin screen (Appearance > Theme Settings) where the site
 * owner can edit every piece of landing-page copy, swap images, and
 * change the two brand colors, without touching code.
 *
 * Everything is stored as one serialized option (`matalent_settings`)
 * so the whole site reads from one source of truth via
 * matalent_get_setting( $key ).
 *
 * @package MA_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MATALENT_SETTINGS_OPTION', 'matalent_settings' );

/**
 * Default values for every setting. This doubles as the canonical
 * list of every key the theme understands — if a key isn't in here,
 * matalent_get_setting() won't return anything useful for it.
 */
function matalent_setting_defaults() {
	return array(
		// Brand colors.
		'color_navy'          => '#003466',
		'color_green'         => '#3ff500',

		// Logo.
		'logo_image'          => MATALENT_URI . '/assets/images/logo.png',
		'logo_width'          => '220',
		'logo_alt_text'       => 'MA Talent Africa',

		// Announcement bar.
		'announcement_text'   => 'Cohort 1 · {cohort_date} — Applications close once seats fill.',

		// Cohort date (single source of truth, used across hero/CTA/form).
		'cohort_date'         => 'September 19, 2026',

		// Hero section.
		'hero_eyebrow'        => 'MA TALENT 5K SCHOLARS',
		'hero_heading'        => 'From scholarship to skillset to workplace.',
		'hero_subtext'        => 'Apply for up to 100% funded training in Financial Analytics or Data Analytics, backed by six named scholarships and internship placement support when you finish.',
		'hero_button_text'    => 'Apply for a Scholarship',
		'hero_bullet_1'       => '6 named scholarships, up to 100% funded',
		'hero_bullet_2'       => '2 tracks: Financial Analytics or Data Analytics',
		'hero_bullet_3'       => 'Internship placement support after completion',
		'hero_image'          => '', // empty = use bundled SVG illustration.

		// Stat rail.
		'stat_1_number'       => '6',
		'stat_1_label'        => 'NAMED SCHOLARSHIPS',
		'stat_2_number'       => '100%',
		'stat_2_label'        => 'TUITION COVERAGE AVAILABLE',
		'stat_3_number'       => '2',
		'stat_3_label'        => 'TRACKS TO CHOOSE FROM',

		// Why-us section.
		'why_eyebrow'         => 'WHY MA TALENT',
		'why_heading'         => 'Built around getting you hired, not just trained',
		'why_card_1_title'    => 'Expert mentors',
		'why_card_1_text'     => 'Learn from finance and data professionals working in the field today.',
		'why_card_2_title'    => 'Track-based training',
		'why_card_2_text'     => 'Pick one track and go deep, with projects built on real scenarios.',
		'why_card_3_title'    => 'Internship placement',
		'why_card_3_text'     => 'Finish your track with a direct path into internship opportunities.',
		'why_card_4_title'    => 'Six named scholarships',
		'why_card_4_text'     => 'Each one covers up to 100% of tuition for your chosen track.',
		'why_card_5_title'    => 'A network that backs you',
		'why_card_5_text'     => 'Mentors and fellow scholars who stay in your corner after class ends.',

		// Tracks section.
		'tracks_eyebrow'      => 'CHOOSE YOUR TRACK',
		'tracks_heading'      => 'Two tracks. One application.',
		'tracks_subtext'      => "You'll pick one when you apply. Both are supported by the same six scholarships.",

		'track_1_title'       => 'Financial Analytics Track',
		'track_1_desc'        => 'Build real skills in financial modeling, analysis, and reporting, the kind used to evaluate budgets, forecasts, and investment decisions.',
		'track_1_skill_1'     => 'Financial modeling & forecasting',
		'track_1_skill_2'     => 'Reporting & data storytelling',
		'track_1_skill_3'     => 'Tools: Excel, Power BI, SQL',
		'track_1_image'       => '',

		'track_2_title'       => 'Data Analytics Track',
		'track_2_desc'        => 'Turn raw, messy data into dashboards and decisions, using the same tools and methods analytics teams use on the job.',
		'track_2_skill_1'     => 'Data cleaning & visualization',
		'track_2_skill_2'     => 'Dashboards & business insight',
		'track_2_skill_3'     => 'Tools: SQL, Python, Power BI',
		'track_2_image'       => '',

		// Scholarship ledger section.
		'ledger_eyebrow'      => 'THE FUNDING LEDGER',
		'ledger_heading'      => 'Six scholarships. One application.',
		'ledger_subtext'      => 'Pick one when you apply, or skip this step entirely. Every scholarship below covers up to 100% of tuition.',
		'scholarship_1'       => 'Otunba Ayodele Scholarship',
		'scholarship_2'       => 'EduFund Africa Scholarship',
		'scholarship_3'       => 'Ajiroba Scholarship',
		'scholarship_4'       => 'Delmich Foundation Scholarship',
		'scholarship_5'       => 'CFO Scholarship',
		'scholarship_6'       => 'CitiFunds Scholarship',

		// Timeline section.
		'timeline_eyebrow'    => 'HOW IT WORKS',
		'timeline_heading'    => 'Four steps from application to workplace',
		'timeline_1_title'    => 'Apply',
		'timeline_1_text'     => 'Submit your application and choose a track. Select a scholarship, or skip it.',
		'timeline_2_title'    => 'Get matched',
		'timeline_2_text'     => 'We review your application and match you to a scholarship and cohort.',
		'timeline_3_title'    => 'Train',
		'timeline_3_text'     => 'Complete your track with mentors, hands-on projects, and a support network.',
		'timeline_4_title'    => 'Get placed',
		'timeline_4_text'     => 'Graduate into internship placement support to start your career.',

		// Closing CTA.
		'closing_heading'     => 'Applications are open for the {cohort_date} cohort.',
		'closing_text'        => 'Seats are limited and scholarships are awarded as applications are reviewed. Apply today to secure your place.',
		'closing_button_text' => 'Apply Now',

		// Footer.
		'footer_tagline'      => 'MA Talent 5K Scholars: from scholarship, to skillset, to workplace.',

		// Apply page.
		'apply_heading'       => 'Apply for MA Talent 5K Scholars',
		'apply_subtext'       => "Fill out the form below. It takes about 10 minutes. You can apply for a named scholarship, or skip that step and apply without one.",
		'apply_success_title' => "You're in! Your application has been received.",
		'apply_success_text'  => "We'll review your application and reach out by email or WhatsApp with next steps.",

		// Email — applicant confirmation.
		'email_applicant_enabled' => '1',
		'email_applicant_from_name'  => 'MA Talent Africa',
		'email_applicant_from_email' => '', // empty = use the site's admin email.
		'email_applicant_subject'    => "We've received your MA Talent 5K Scholars application",
		'email_applicant_body'       => "Hi {first_name},\n\nThanks for applying to MA Talent 5K Scholars. We've received your application for the {track}.\n\nHere's a quick summary of what you submitted:\n\nScholarship selected: {scholarship}\nTrack: {track}\nCohort start: {cohort_date}\n\nWe'll review your application and follow up by email or WhatsApp ({phone}) with next steps. If anything in your application needs correcting, just reply to this email.\n\nWarm regards,\nThe MA Talent Africa Team",

		// Email — admin notification.
		'email_admin_enabled'     => '1',
		'email_admin_to'          => '', // empty = use the site's admin email.
		'email_admin_subject'     => 'New scholarship application: {first_name} {last_name}',
		'email_admin_body'        => "A new MA Talent 5K Scholars application has been submitted.\n\nApplication ID: #{application_id}\nScholarship: {scholarship}\nTrack: {track} ({cohort_date})\n\nName: {first_name} {last_name}\nEmail: {email}\nPhone (WhatsApp preferred): {phone}\nGender: {gender}\nLocation: {state_city}, {country}\n\nCurrent status: {current_status}\nEducational level: {education_level}\nPrior experience: {prior_experience}\nWants internship support: {internship_support}\nReferral code used: {referral_code}\n\nMotivation:\n{motivation}\n\nView all applications: {applications_url}",
	);
}

/**
 * Replace {merge_tags} in a subject or body string with real values
 * from a submitted application. Used by both the applicant and admin
 * email templates so the available tag set stays identical for both.
 */
function matalent_render_email_template( $template, $tags ) {
	$replacements = array();
	foreach ( $tags as $tag => $value ) {
		$replacements[ '{' . $tag . '}' ] = $value;
	}
	return strtr( $template, $replacements );
}

/**
 * Read one setting, falling back to its default if not yet saved.
 * This is the single function the rest of the theme should call.
 *
 * The result is cached in a static variable for the lifetime of the
 * request, since the front-end may call this dozens of times per
 * page load. In wp-admin, where the settings page reads its own
 * values right after saving them in the same request, the static
 * cache is skipped so freshly saved values show up immediately
 * instead of the stale pre-save copy.
 */
function matalent_get_setting( $key ) {
	static $settings = null;

	if ( null === $settings || is_admin() ) {
		$defaults = matalent_setting_defaults();
		$saved    = get_option( MATALENT_SETTINGS_OPTION, array() );
		$settings = wp_parse_args( is_array( $saved ) ? $saved : array(), $defaults );
	}

	if ( 'cohort_date' !== $key && isset( $settings[ $key ] ) && is_string( $settings[ $key ] ) && false !== strpos( $settings[ $key ], '{cohort_date}' ) ) {
		return str_replace( '{cohort_date}', $settings['cohort_date'], $settings[ $key ] );
	}

	return isset( $settings[ $key ] ) ? $settings[ $key ] : '';
}

/**
 * Register the admin menu page under Appearance.
 */
function matalent_register_settings_page() {
	add_theme_page(
		__( 'Theme Settings', 'ma-talent' ),
		__( 'Theme Settings', 'ma-talent' ),
		'manage_options',
		'matalent-theme-settings',
		'matalent_render_settings_page'
	);
}
add_action( 'admin_menu', 'matalent_register_settings_page' );

/**
 * Enqueue the color picker + media uploader scripts only on our
 * settings screen.
 */
function matalent_settings_assets( $hook ) {
	if ( 'appearance_page_matalent-theme-settings' !== $hook ) {
		return;
	}
	wp_enqueue_style( 'wp-color-picker' );
	wp_enqueue_script( 'wp-color-picker' );
	wp_enqueue_media();
	wp_enqueue_script( 'matalent-settings-admin', MATALENT_URI . '/assets/js/admin-settings.js', array( 'wp-color-picker', 'jquery' ), MATALENT_VERSION, true );
}
add_action( 'admin_enqueue_scripts', 'matalent_settings_assets' );

/**
 * Handle the settings form submission.
 */
function matalent_handle_settings_save() {
	if ( empty( $_POST['matalent_settings_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['matalent_settings_nonce'] ) ), 'matalent_save_settings' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$defaults = matalent_setting_defaults();
	$new      = array();

	// Checkbox fields: WordPress/HTML forms omit a checkbox from $_POST
	// entirely when it's unchecked, so these need special handling --
	// "not present" means "0", not "leave whatever was saved before".
	$checkbox_keys = array(
		'email_applicant_enabled',
		'email_admin_enabled',
	);

	// Fields rendered with matalent_settings_textarea_row() need
	// sanitize_textarea_field() (preserves line breaks); every other
	// field is a single-line text input and uses sanitize_text_field().
	$textarea_keys = array(
		'hero_subtext',
		'tracks_subtext',
		'ledger_subtext',
		'closing_text',
		'apply_subtext',
		'apply_success_text',
		'footer_tagline',
		'why_card_1_text',
		'why_card_2_text',
		'why_card_3_text',
		'why_card_4_text',
		'why_card_5_text',
		'timeline_1_text',
		'timeline_2_text',
		'timeline_3_text',
		'timeline_4_text',
		'track_1_desc',
		'track_2_desc',
		'email_applicant_body',
		'email_admin_body',
	);

	// This save handler only ever processes the fields visible on the
	// active tab (other tabs' fields simply won't be in $_POST['matalent']
	// at all, not just checkboxes/images) — track which tab was active
	// to set checkbox defaults only when that section was actually
	// the one being saved.
	$saved_from_tab = isset( $_POST['matalent_active_tab'] ) ? sanitize_key( wp_unslash( $_POST['matalent_active_tab'] ) ) : '';

	foreach ( $defaults as $key => $default_value ) {
		if ( in_array( $key, $checkbox_keys, true ) && 'emails' === $saved_from_tab ) {
			$new[ $key ] = isset( $_POST['matalent'][ $key ] ) ? '1' : '0';
			continue;
		}

		if ( ! isset( $_POST['matalent'][ $key ] ) ) {
			// Image fields and unchecked items may legitimately be absent;
			// keep whatever was already saved rather than wiping it.
			$existing    = get_option( MATALENT_SETTINGS_OPTION, array() );
			$new[ $key ] = isset( $existing[ $key ] ) ? $existing[ $key ] : $default_value;
			continue;
		}

		$raw = wp_unslash( $_POST['matalent'][ $key ] );

		if ( in_array( $key, $textarea_keys, true ) ) {
			$new[ $key ] = sanitize_textarea_field( $raw );
		} elseif ( 0 === strpos( $key, 'color_' ) ) {
			$new[ $key ] = sanitize_hex_color( $raw ) ? sanitize_hex_color( $raw ) : $default_value;
		} elseif ( false !== strpos( $key, '_image' ) ) {
			$new[ $key ] = esc_url_raw( $raw );
		} elseif ( 'logo_width' === $key ) {
			$width       = absint( $raw );
			$new[ $key ] = ( $width >= 40 && $width <= 400 ) ? (string) $width : $default_value;
		} else {
			$new[ $key ] = sanitize_text_field( $raw );
		}
	}

	update_option( MATALENT_SETTINGS_OPTION, $new );

	add_action(
		'admin_notices',
		function () {
			echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__( 'Theme settings saved.', 'ma-talent' ) . '</p></div>';
		}
	);
}
add_action( 'admin_init', 'matalent_handle_settings_save' );

/**
 * Small helper to render a text input row.
 */
function matalent_settings_text_row( $key, $label, $hint = '' ) {
	$value = matalent_get_setting( $key );
	?>
	<tr>
		<th scope="row"><label for="matalent_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
		<td>
			<input type="text" class="regular-text" id="matalent_<?php echo esc_attr( $key ); ?>" name="matalent[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>">
			<?php if ( $hint ) : ?>
				<p class="description"><?php echo esc_html( $hint ); ?></p>
			<?php endif; ?>
		</td>
	</tr>
	<?php
}

/**
 * Small helper to render a textarea row.
 */
function matalent_settings_textarea_row( $key, $label, $hint = '', $rows = 3 ) {
	$value = matalent_get_setting( $key );
	?>
	<tr>
		<th scope="row"><label for="matalent_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
		<td>
			<textarea class="large-text" rows="<?php echo esc_attr( $rows ); ?>" id="matalent_<?php echo esc_attr( $key ); ?>" name="matalent[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $value ); ?></textarea>
			<?php if ( $hint ) : ?>
				<p class="description"><?php echo esc_html( $hint ); ?></p>
			<?php endif; ?>
		</td>
	</tr>
	<?php
}

/**
 * Small helper to render a single checkbox row (used for the email
 * on/off toggles).
 */
function matalent_settings_checkbox_row( $key, $label, $hint = '' ) {
	$value = matalent_get_setting( $key );
	?>
	<tr>
		<th scope="row"><?php echo esc_html( $label ); ?></th>
		<td>
			<label>
				<input type="checkbox" id="matalent_<?php echo esc_attr( $key ); ?>" name="matalent[<?php echo esc_attr( $key ); ?>]" value="1" <?php checked( '1', $value ); ?>>
				<?php esc_html_e( 'Enabled', 'ma-talent' ); ?>
			</label>
			<?php if ( $hint ) : ?>
				<p class="description"><?php echo esc_html( $hint ); ?></p>
			<?php endif; ?>
		</td>
	</tr>
	<?php
}

/**
 * Small helper to render a number input row (used for the logo width).
 */
function matalent_settings_number_row( $key, $label, $min = 0, $max = 1000, $hint = '' ) {
	$value = matalent_get_setting( $key );
	?>
	<tr>
		<th scope="row"><label for="matalent_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
		<td>
			<input type="number" min="<?php echo esc_attr( $min ); ?>" max="<?php echo esc_attr( $max ); ?>" id="matalent_<?php echo esc_attr( $key ); ?>" name="matalent[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>" style="width:100px;"> px
			<?php if ( $hint ) : ?>
				<p class="description"><?php echo esc_html( $hint ); ?></p>
			<?php endif; ?>
		</td>
	</tr>
	<?php
}

/**
 * Small helper to render a color picker row.
 */
function matalent_settings_color_row( $key, $label ) {
	$value = matalent_get_setting( $key );
	?>
	<tr>
		<th scope="row"><label for="matalent_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
		<td>
			<input type="text" class="matalent-color-field" id="matalent_<?php echo esc_attr( $key ); ?>" name="matalent[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>" data-default-color="<?php echo esc_attr( $value ); ?>">
		</td>
	</tr>
	<?php
}

/**
 * Small helper to render an image upload row (media library button + preview).
 */
function matalent_settings_image_row( $key, $label, $hint = '' ) {
	$value = matalent_get_setting( $key );
	?>
	<tr>
		<th scope="row"><label><?php echo esc_html( $label ); ?></label></th>
		<td>
			<div class="matalent-image-field" data-target="matalent_<?php echo esc_attr( $key ); ?>">
				<div class="matalent-image-preview" style="margin-bottom:8px;<?php echo $value ? '' : 'display:none;'; ?>">
					<img src="<?php echo esc_url( $value ); ?>" style="max-width:240px;height:auto;display:block;border:1px solid #ddd;border-radius:6px;">
				</div>
				<input type="hidden" id="matalent_<?php echo esc_attr( $key ); ?>" name="matalent[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $value ); ?>">
				<button type="button" class="button matalent-upload-button"><?php esc_html_e( 'Select Image', 'ma-talent' ); ?></button>
				<button type="button" class="button matalent-remove-button" <?php echo $value ? '' : 'style="display:none;"'; ?>><?php esc_html_e( 'Remove', 'ma-talent' ); ?></button>
				<?php if ( $hint ) : ?>
					<p class="description"><?php echo esc_html( $hint ); ?></p>
				<?php endif; ?>
			</div>
		</td>
	</tr>
	<?php
}

/**
 * Render the full settings page, organized into tabs.
 */
function matalent_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$tabs = array(
		'content' => __( 'Content', 'ma-talent' ),
		'tracks'  => __( 'Tracks & Scholarships', 'ma-talent' ),
		'design'  => __( 'Design & Images', 'ma-talent' ),
		'emails'  => __( 'Emails', 'ma-talent' ),
	);
	$active_tab = isset( $_GET['tab'] ) && array_key_exists( sanitize_key( $_GET['tab'] ), $tabs ) ? sanitize_key( $_GET['tab'] ) : 'content';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'MA Talent 5K Scholars — Theme Settings', 'ma-talent' ); ?></h1>
		<p><?php esc_html_e( 'Edit your landing page content, images, and brand colors. Changes apply across the whole site immediately after saving.', 'ma-talent' ); ?></p>

		<h2 class="nav-tab-wrapper">
			<?php foreach ( $tabs as $tab_key => $tab_label ) : ?>
				<a href="<?php echo esc_url( add_query_arg( array( 'page' => 'matalent-theme-settings', 'tab' => $tab_key ), admin_url( 'themes.php' ) ) ); ?>" class="nav-tab <?php echo $active_tab === $tab_key ? 'nav-tab-active' : ''; ?>">
					<?php echo esc_html( $tab_label ); ?>
				</a>
			<?php endforeach; ?>
		</h2>

		<form method="post" action="">
			<?php wp_nonce_field( 'matalent_save_settings', 'matalent_settings_nonce' ); ?>

			<?php if ( 'content' === $active_tab ) : ?>

				<h2><?php esc_html_e( 'Announcement & Cohort', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'cohort_date', __( 'Cohort start date', 'ma-talent' ), __( 'Used across the hero, closing CTA, and the application form.', 'ma-talent' ) );
					matalent_settings_text_row( 'announcement_text', __( 'Announcement bar text', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Hero Section', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'hero_eyebrow', __( 'Eyebrow label', 'ma-talent' ) );
					matalent_settings_text_row( 'hero_heading', __( 'Headline', 'ma-talent' ) );
					matalent_settings_textarea_row( 'hero_subtext', __( 'Subtext', 'ma-talent' ) );
					matalent_settings_text_row( 'hero_button_text', __( 'Button text', 'ma-talent' ) );
					matalent_settings_text_row( 'hero_bullet_1', __( 'Bullet 1', 'ma-talent' ) );
					matalent_settings_text_row( 'hero_bullet_2', __( 'Bullet 2', 'ma-talent' ) );
					matalent_settings_text_row( 'hero_bullet_3', __( 'Bullet 3', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Impact Stats', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'stat_1_number', __( 'Stat 1 number', 'ma-talent' ) );
					matalent_settings_text_row( 'stat_1_label', __( 'Stat 1 label', 'ma-talent' ) );
					matalent_settings_text_row( 'stat_2_number', __( 'Stat 2 number', 'ma-talent' ) );
					matalent_settings_text_row( 'stat_2_label', __( 'Stat 2 label', 'ma-talent' ) );
					matalent_settings_text_row( 'stat_3_number', __( 'Stat 3 number', 'ma-talent' ) );
					matalent_settings_text_row( 'stat_3_label', __( 'Stat 3 label', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Why Us Cards', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'why_eyebrow', __( 'Eyebrow label', 'ma-talent' ) );
					matalent_settings_text_row( 'why_heading', __( 'Heading', 'ma-talent' ) );
					for ( $i = 1; $i <= 5; $i++ ) :
						matalent_settings_text_row( "why_card_{$i}_title", sprintf( __( 'Card %d title', 'ma-talent' ), $i ) );
						matalent_settings_textarea_row( "why_card_{$i}_text", sprintf( __( 'Card %d text', 'ma-talent' ), $i ) );
					endfor;
					?>
				</table>

				<h2><?php esc_html_e( 'How It Works Timeline', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'timeline_eyebrow', __( 'Eyebrow label', 'ma-talent' ) );
					matalent_settings_text_row( 'timeline_heading', __( 'Heading', 'ma-talent' ) );
					for ( $i = 1; $i <= 4; $i++ ) :
						matalent_settings_text_row( "timeline_{$i}_title", sprintf( __( 'Step %d title', 'ma-talent' ), $i ) );
						matalent_settings_textarea_row( "timeline_{$i}_text", sprintf( __( 'Step %d text', 'ma-talent' ), $i ) );
					endfor;
					?>
				</table>

				<h2><?php esc_html_e( 'Closing CTA', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'closing_heading', __( 'Heading', 'ma-talent' ), __( 'Use {cohort_date} to insert the cohort date automatically.', 'ma-talent' ) );
					matalent_settings_textarea_row( 'closing_text', __( 'Text', 'ma-talent' ) );
					matalent_settings_text_row( 'closing_button_text', __( 'Button text', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Footer', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php matalent_settings_textarea_row( 'footer_tagline', __( 'Footer tagline', 'ma-talent' ) ); ?>
				</table>

				<h2><?php esc_html_e( 'Apply Page', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'apply_heading', __( 'Page heading', 'ma-talent' ) );
					matalent_settings_textarea_row( 'apply_subtext', __( 'Page subtext', 'ma-talent' ) );
					matalent_settings_text_row( 'apply_success_title', __( 'Success message title', 'ma-talent' ) );
					matalent_settings_textarea_row( 'apply_success_text', __( 'Success message text', 'ma-talent' ) );
					?>
				</table>

			<?php elseif ( 'tracks' === $active_tab ) : ?>

				<h2><?php esc_html_e( 'Tracks Section Intro', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'tracks_eyebrow', __( 'Eyebrow label', 'ma-talent' ) );
					matalent_settings_text_row( 'tracks_heading', __( 'Heading', 'ma-talent' ) );
					matalent_settings_textarea_row( 'tracks_subtext', __( 'Subtext', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Track 1 — Financial Analytics', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'track_1_title', __( 'Title', 'ma-talent' ) );
					matalent_settings_textarea_row( 'track_1_desc', __( 'Description', 'ma-talent' ) );
					matalent_settings_text_row( 'track_1_skill_1', __( 'Skill 1', 'ma-talent' ) );
					matalent_settings_text_row( 'track_1_skill_2', __( 'Skill 2', 'ma-talent' ) );
					matalent_settings_text_row( 'track_1_skill_3', __( 'Skill 3', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Track 2 — Data Analytics', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'track_2_title', __( 'Title', 'ma-talent' ) );
					matalent_settings_textarea_row( 'track_2_desc', __( 'Description', 'ma-talent' ) );
					matalent_settings_text_row( 'track_2_skill_1', __( 'Skill 1', 'ma-talent' ) );
					matalent_settings_text_row( 'track_2_skill_2', __( 'Skill 2', 'ma-talent' ) );
					matalent_settings_text_row( 'track_2_skill_3', __( 'Skill 3', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Scholarship Ledger', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_text_row( 'ledger_eyebrow', __( 'Eyebrow label', 'ma-talent' ) );
					matalent_settings_text_row( 'ledger_heading', __( 'Heading', 'ma-talent' ) );
					matalent_settings_textarea_row( 'ledger_subtext', __( 'Subtext', 'ma-talent' ) );
					for ( $i = 1; $i <= 6; $i++ ) :
						matalent_settings_text_row( "scholarship_{$i}", sprintf( __( 'Scholarship %d name', 'ma-talent' ), $i ) );
					endfor;
					?>
				</table>

			<?php elseif ( 'design' === $active_tab ) : ?>

				<h2><?php esc_html_e( 'Logo', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_image_row( 'logo_image', __( 'Logo image', 'ma-talent' ), __( 'Recommended: a transparent PNG or SVG that reads well on a dark navy background.', 'ma-talent' ) );
					matalent_settings_number_row( 'logo_width', __( 'Logo width', 'ma-talent' ), 40, 400, __( 'Height scales automatically to keep the logo in proportion.', 'ma-talent' ) );
					matalent_settings_text_row( 'logo_alt_text', __( 'Logo alt text', 'ma-talent' ), __( 'Describes the logo for screen readers and search engines.', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Brand Colors', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_color_row( 'color_navy', __( 'Primary (navy)', 'ma-talent' ) );
					matalent_settings_color_row( 'color_green', __( 'Accent (green)', 'ma-talent' ) );
					?>
				</table>

				<h2><?php esc_html_e( 'Images', 'ma-talent' ); ?></h2>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_image_row( 'hero_image', __( 'Hero image', 'ma-talent' ), __( 'Leave empty to use the bundled illustration.', 'ma-talent' ) );
					matalent_settings_image_row( 'track_1_image', __( 'Track 1 image', 'ma-talent' ), __( 'Leave empty to use the bundled illustration.', 'ma-talent' ) );
					matalent_settings_image_row( 'track_2_image', __( 'Track 2 image', 'ma-talent' ), __( 'Leave empty to use the bundled illustration.', 'ma-talent' ) );
					?>
				</table>

			<?php elseif ( 'emails' === $active_tab ) : ?>

				<div class="notice notice-info" style="margin:16px 0;padding:12px 16px;">
					<p style="margin:0.5em 0;"><strong><?php esc_html_e( 'Available merge tags', 'ma-talent' ); ?></strong></p>
					<p style="margin:0.5em 0;"><?php esc_html_e( 'Use these in either subject line or body — they\'re replaced with the actual application details when each email is sent.', 'ma-talent' ); ?></p>
					<code>{first_name} {last_name} {email} {phone} {gender} {country} {state_city} {scholarship} {track} {cohort_date} {current_status} {education_level} {prior_experience} {internship_support} {motivation} {referral_code} {application_id} {applications_url}</code>
				</div>

				<h2><?php esc_html_e( 'Applicant Confirmation Email', 'ma-talent' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Sent automatically to the applicant\'s email address right after they submit the form.', 'ma-talent' ); ?></p>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_checkbox_row( 'email_applicant_enabled', __( 'Send this email', 'ma-talent' ), __( 'Turn off to stop sending a confirmation to applicants.', 'ma-talent' ) );
					matalent_settings_text_row( 'email_applicant_from_name', __( 'From name', 'ma-talent' ) );
					matalent_settings_text_row( 'email_applicant_from_email', __( 'From email', 'ma-talent' ), __( 'Leave empty to use your site\'s admin email address.', 'ma-talent' ) );
					matalent_settings_text_row( 'email_applicant_subject', __( 'Subject line', 'ma-talent' ) );
					matalent_settings_textarea_row( 'email_applicant_body', __( 'Email body', 'ma-talent' ), '', 12 );
					?>
				</table>

				<h2><?php esc_html_e( 'Admin Notification Email', 'ma-talent' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Sent automatically to you (or whoever you choose) every time someone applies.', 'ma-talent' ); ?></p>
				<table class="form-table" role="presentation">
					<?php
					matalent_settings_checkbox_row( 'email_admin_enabled', __( 'Send this email', 'ma-talent' ), __( 'Turn off to stop receiving a notification for every new application.', 'ma-talent' ) );
					matalent_settings_text_row( 'email_admin_to', __( 'Send to', 'ma-talent' ), __( 'Leave empty to use your site\'s admin email address. Separate multiple addresses with commas.', 'ma-talent' ) );
					matalent_settings_text_row( 'email_admin_subject', __( 'Subject line', 'ma-talent' ) );
					matalent_settings_textarea_row( 'email_admin_body', __( 'Email body', 'ma-talent' ), '', 16 );
					?>
				</table>

			<?php endif; ?>

			<input type="hidden" name="matalent_active_tab" value="<?php echo esc_attr( $active_tab ); ?>">
			<?php submit_button( __( 'Save Settings', 'ma-talent' ) ); ?>
		</form>
	</div>
	<?php
}

/**
 * Output brand colors as CSS custom properties, overriding the
 * defaults baked into main.css, using whatever is saved in settings.
 */
function matalent_output_dynamic_colors() {
	$navy  = matalent_get_setting( 'color_navy' );
	$green = matalent_get_setting( 'color_green' );
	?>
	<style id="matalent-dynamic-colors">
		:root {
			--navy: <?php echo esc_html( $navy ); ?>;
			--green: <?php echo esc_html( $green ); ?>;
		}
	</style>
	<?php
}
add_action( 'wp_head', 'matalent_output_dynamic_colors', 20 );
