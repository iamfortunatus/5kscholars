<?php
/**
 * Template Name: Apply Page (Application Form)
 *
 * The MA Talent 5K Scholars application form: scholarship selection,
 * personal information, location, background and eligibility, track
 * preference, motivation and readiness, and consent and submission —
 * in that order, matching the program's application form structure.
 *
 * Assign this template to a page (e.g. "Apply") from the Page
 * Attributes panel in the block editor, or it is used automatically
 * as the fallback /apply/ URL via matalent_get_apply_page_url().
 *
 * @package MA_Talent
 */

get_header();

$session_key = matalent_get_form_session_key();
$errors      = get_transient( 'matalent_form_errors_' . $session_key );
$old         = get_transient( 'matalent_form_data_' . $session_key );
$errors      = is_array( $errors ) ? $errors : array();
$old         = is_array( $old ) ? $old : array();

$status = isset( $_GET['application'] ) ? sanitize_text_field( wp_unslash( $_GET['application'] ) ) : '';

// Allow the track to be pre-selected via ?track=... from the front page CTAs.
$preselected_track = isset( $_GET['track'] ) ? sanitize_text_field( wp_unslash( $_GET['track'] ) ) : '';
if ( $preselected_track && ! isset( $old['track'] ) ) {
	$old['track'] = $preselected_track;
}
?>

<section class="apply-hero">
	<div class="container">
		<h1><?php echo esc_html( matalent_get_setting( 'apply_heading' ) ); ?></h1>
		<p><?php echo esc_html( matalent_get_setting( 'apply_subtext' ) ); ?></p>
	</div>
</section>

<?php if ( 'success' === $status ) : ?>
<div class="matalent-modal-overlay" id="matalent-success-modal" role="dialog" aria-modal="true" aria-labelledby="matalent-success-modal-title">
	<div class="matalent-modal">
		<div class="matalent-modal-icon">
			<svg width="56" height="56" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
				<circle cx="28" cy="28" r="28" fill="#3ff500"/>
				<path d="M17 29L24 36L39 20" stroke="#003466" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
			</svg>
		</div>
		<h2 id="matalent-success-modal-title"><?php echo esc_html( matalent_get_setting( 'apply_success_title' ) ); ?></h2>
		<p><?php echo esc_html( matalent_get_setting( 'apply_success_text' ) ); ?></p>
		<button type="button" class="btn btn--primary matalent-modal-close"><?php esc_html_e( 'Done', 'ma-talent' ); ?></button>
	</div>
</div>
<?php endif; ?>

<section class="apply-section" id="apply-form">
	<div class="container">
		<div class="apply-form">

			<?php if ( ! empty( $errors ) ) : ?>
				<div class="form-feedback form-feedback--error">
					<strong><?php esc_html_e( 'Please fix the following before submitting:', 'ma-talent' ); ?></strong>
					<ul>
						<?php foreach ( $errors as $error_message ) : ?>
							<li><?php echo esc_html( $error_message ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<?php
			// Submit straight back to the current page; the `init` hook in
			// inc/form-handler.php intercepts the POST before any output.
			?>
			<form method="post" action="<?php echo esc_url( get_permalink() ); ?>" novalidate>
				<input type="hidden" name="matalent_action" value="matalent_submit_application">
				<?php wp_nonce_field( 'matalent_application', 'matalent_nonce' ); ?>

				<!-- Honeypot field — hidden from real users via CSS, bots tend to fill every field. -->
				<div style="position:absolute;left:-9999px;" aria-hidden="true">
					<label for="matalent_website">Website</label>
					<input type="text" id="matalent_website" name="matalent_website" tabindex="-1" autocomplete="off">
				</div>

					<!-- ============== 1. SCHOLARSHIP SELECTION ============== -->
					<div class="form-group">
						<span class="group-label"><?php esc_html_e( '1. Scholarship Selection', 'ma-talent' ); ?></span>

						<div class="field">
							<label for="scholarship"><?php esc_html_e( 'Select Scholarship', 'ma-talent' ); ?> <span class="req">*</span></label>
							<select id="scholarship" name="scholarship" required>
								<option value=""><?php esc_html_e( '— Select a scholarship —', 'ma-talent' ); ?></option>
								<?php foreach ( matalent_scholarship_options() as $value => $label ) : ?>
									<option value="<?php echo esc_attr( $value ); ?>" <?php selected( matalent_old( $old, 'scholarship' ), $value ); ?>>
										<?php echo esc_html( 'none' === $value ? $label : $label . ' (up to 100%)' ); ?>
									</option>
								<?php endforeach; ?>
							</select>
							<p class="field-hint"><?php esc_html_e( 'Choose the scholarship that fits you best, or select "I do not want a scholarship" to apply without one.', 'ma-talent' ); ?></p>
						</div>
					</div>

					<!-- ============== 2. PERSONAL INFORMATION ============== -->
					<div class="form-group">
						<span class="group-label"><?php esc_html_e( '2. Personal Information', 'ma-talent' ); ?></span>

						<div class="field-row">
							<div class="field">
								<label for="first_name"><?php esc_html_e( 'First Name', 'ma-talent' ); ?> <span class="req">*</span></label>
								<input type="text" id="first_name" name="first_name" value="<?php echo matalent_old( $old, 'first_name' ); ?>" required>
							</div>
							<div class="field">
								<label for="last_name"><?php esc_html_e( 'Last Name', 'ma-talent' ); ?> <span class="req">*</span></label>
								<input type="text" id="last_name" name="last_name" value="<?php echo matalent_old( $old, 'last_name' ); ?>" required>
							</div>
						</div>

						<div class="field">
							<label for="email"><?php esc_html_e( 'Email Address', 'ma-talent' ); ?> <span class="req">*</span></label>
							<input type="email" id="email" name="email" value="<?php echo matalent_old( $old, 'email' ); ?>" required>
						</div>

						<div class="field">
							<label for="phone"><?php esc_html_e( 'Phone Number (WhatsApp preferred)', 'ma-talent' ); ?> <span class="req">*</span></label>
							<input type="tel" id="phone" name="phone" value="<?php echo matalent_old( $old, 'phone' ); ?>" required>
						</div>

						<div class="field">
							<label><?php esc_html_e( 'Gender', 'ma-talent' ); ?> <span class="req">*</span></label>
							<div class="radio-grid" style="grid-template-columns:1fr 1fr;">
								<label class="radio-option">
									<input type="radio" name="gender" value="male" <?php echo matalent_old_selected( $old, 'gender', 'male' ); ?> required>
									<?php esc_html_e( 'Male', 'ma-talent' ); ?>
								</label>
								<label class="radio-option">
									<input type="radio" name="gender" value="female" <?php echo matalent_old_selected( $old, 'gender', 'female' ); ?>>
									<?php esc_html_e( 'Female', 'ma-talent' ); ?>
								</label>
							</div>
						</div>
					</div>

					<!-- ============== 3. LOCATION ============== -->
					<div class="form-group">
						<span class="group-label"><?php esc_html_e( '3. Location', 'ma-talent' ); ?></span>

						<div class="field">
							<label><?php esc_html_e( 'Country', 'ma-talent' ); ?> <span class="req">*</span></label>
							<div class="radio-grid" style="grid-template-columns:1fr 1fr;">
								<label class="radio-option">
									<input type="radio" name="country" value="nigeria" id="country_nigeria" <?php echo matalent_old_selected( $old, 'country', 'nigeria' ); ?> required>
									<?php esc_html_e( 'Nigeria', 'ma-talent' ); ?>
								</label>
								<label class="radio-option">
									<input type="radio" name="country" value="other" id="country_other" <?php echo matalent_old_selected( $old, 'country', 'other' ); ?>>
									<?php esc_html_e( 'Other', 'ma-talent' ); ?>
								</label>
							</div>
						</div>

						<div class="field">
							<label for="state_city"><?php esc_html_e( 'State or City', 'ma-talent' ); ?> <span class="req">*</span></label>
							<select id="state_city" name="state_city" required>
								<option value=""><?php esc_html_e( '— Select your state —', 'ma-talent' ); ?></option>
								<?php
								$nigerian_states = array(
									'Abia', 'Adamawa', 'Akwa Ibom', 'Anambra', 'Bauchi', 'Bayelsa', 'Benue', 'Borno',
									'Cross River', 'Delta', 'Ebonyi', 'Edo', 'Ekiti', 'Enugu', 'FCT - Abuja', 'Gombe',
									'Imo', 'Jigawa', 'Kaduna', 'Kano', 'Katsina', 'Kebbi', 'Kogi', 'Kwara', 'Lagos',
									'Nasarawa', 'Niger', 'Ogun', 'Ondo', 'Osun', 'Oyo', 'Plateau', 'Rivers', 'Sokoto',
									'Taraba', 'Yobe', 'Zamfara',
								);
								foreach ( $nigerian_states as $state ) :
									?>
									<option value="<?php echo esc_attr( $state ); ?>" <?php selected( matalent_old( $old, 'state_city' ), $state ); ?>>
										<?php echo esc_html( $state ); ?>
									</option>
								<?php endforeach; ?>
								<option value="Other" <?php selected( matalent_old( $old, 'state_city' ), 'Other' ); ?>><?php esc_html_e( 'Other (based outside Nigeria)', 'ma-talent' ); ?></option>
							</select>
							<p class="field-hint"><?php esc_html_e( 'Choose "Other" if you are based outside Nigeria.', 'ma-talent' ); ?></p>
						</div>
					</div>

					<!-- ============== 4. BACKGROUND AND ELIGIBILITY ============== -->
					<div class="form-group">
						<span class="group-label"><?php esc_html_e( '4. Background and Eligibility', 'ma-talent' ); ?></span>

						<div class="field">
							<label for="current_status"><?php esc_html_e( 'Current Status', 'ma-talent' ); ?> <span class="req">*</span></label>
							<select id="current_status" name="current_status" required>
								<option value=""><?php esc_html_e( '— Select your current status —', 'ma-talent' ); ?></option>
								<?php foreach ( matalent_current_status_options() as $value => $label ) : ?>
									<option value="<?php echo esc_attr( $value ); ?>" <?php selected( matalent_old( $old, 'current_status' ), $value ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>

						<div class="field">
							<label for="education_level"><?php esc_html_e( 'Educational Level', 'ma-talent' ); ?> <span class="req">*</span></label>
							<select id="education_level" name="education_level" required>
								<option value=""><?php esc_html_e( '— Select your educational level —', 'ma-talent' ); ?></option>
								<?php foreach ( matalent_education_level_options() as $value => $label ) : ?>
									<option value="<?php echo esc_attr( $value ); ?>" <?php selected( matalent_old( $old, 'education_level' ), $value ); ?>><?php echo esc_html( $label ); ?></option>
								<?php endforeach; ?>
							</select>
						</div>
					</div>

					<!-- ============== 5. TRACK PREFERENCE ============== -->
					<div class="form-group">
						<span class="group-label"><?php esc_html_e( '5. Track Preference', 'ma-talent' ); ?></span>

						<div class="field">
							<label><?php esc_html_e( 'Which track would you like to apply for?', 'ma-talent' ); ?> <span class="req">*</span></label>
							<div class="radio-grid">
								<?php foreach ( matalent_track_options() as $value => $label ) : ?>
									<label class="radio-option">
										<input type="radio" name="track" value="<?php echo esc_attr( $value ); ?>" <?php echo matalent_old_selected( $old, 'track', $value ); ?> required>
										<?php echo esc_html( $label ); ?>
									</label>
								<?php endforeach; ?>
							</div>
						</div>

						<div class="field">
							<label><?php esc_html_e( 'Cohort Start Date', 'ma-talent' ); ?></label>
							<input type="text" value="<?php echo esc_attr( matalent_get_setting( 'cohort_date' ) ); ?>" disabled style="background:var(--paper);">
						</div>
					</div>

					<!-- ============== 6. MOTIVATION AND READINESS ============== -->
					<div class="form-group">
						<span class="group-label"><?php esc_html_e( '6. Motivation and Readiness', 'ma-talent' ); ?></span>

						<div class="field">
							<label for="motivation"><?php esc_html_e( 'Why do you want to join MA Talent 5K Scholars?', 'ma-talent' ); ?> <span class="req">*</span></label>
							<textarea id="motivation" name="motivation" rows="4" required><?php echo esc_textarea( isset( $old['motivation'] ) ? $old['motivation'] : '' ); ?></textarea>
							<p class="field-hint"><?php esc_html_e( 'A few sentences is enough.', 'ma-talent' ); ?></p>
						</div>

						<div class="field">
							<label><?php esc_html_e( 'Do you have any prior experience in finance or data analytics?', 'ma-talent' ); ?> <span class="req">*</span></label>
							<div class="radio-grid">
								<?php foreach ( matalent_experience_options() as $value => $label ) : ?>
									<label class="radio-option">
										<input type="radio" name="prior_experience" value="<?php echo esc_attr( $value ); ?>" <?php echo matalent_old_selected( $old, 'prior_experience', $value ); ?> required>
										<?php echo esc_html( $label ); ?>
									</label>
								<?php endforeach; ?>
							</div>
						</div>

						<div class="field">
							<label><?php esc_html_e( 'Would you like MA Talent Africa to support you with internship placement after completing your track?', 'ma-talent' ); ?> <span class="req">*</span></label>
							<div class="radio-grid" style="grid-template-columns:1fr 1fr;">
								<label class="radio-option">
									<input type="radio" name="internship_support" value="yes" <?php echo matalent_old_selected( $old, 'internship_support', 'yes' ); ?> required>
									<?php esc_html_e( 'Yes, definitely', 'ma-talent' ); ?>
								</label>
								<label class="radio-option">
									<input type="radio" name="internship_support" value="not_now" <?php echo matalent_old_selected( $old, 'internship_support', 'not_now' ); ?>>
									<?php esc_html_e( 'Not now', 'ma-talent' ); ?>
								</label>
							</div>
						</div>
					</div>

					<?php if ( matalent_referral_module_enabled() ) : ?>
					<!-- ============== REFERRAL ID (optional, shown only while the referral module is enabled) ============== -->
					<div class="form-group">
						<span class="group-label"><?php esc_html_e( 'Referral', 'ma-talent' ); ?></span>

						<div class="field">
							<label for="referral_code"><?php esc_html_e( 'Referral ID', 'ma-talent' ); ?></label>
							<input type="text" id="referral_code" name="referral_code" value="<?php echo matalent_old( $old, 'referral_code' ); ?>" placeholder="<?php esc_attr_e( 'e.g. JOHN-4F2A', 'ma-talent' ); ?>">
							<p class="field-hint"><?php esc_html_e( 'If someone referred you, enter their referral ID here. Optional — leave blank if you don\'t have one.', 'ma-talent' ); ?></p>
						</div>
					</div>
					<?php endif; ?>

					<!-- ============== 7. CONSENT AND SUBMISSION ============== -->
					<div class="form-group">
						<span class="group-label"><?php esc_html_e( '7. Consent and Submission', 'ma-talent' ); ?></span>

						<p class="consent-line">
							<?php
							printf(
								/* translators: %s: link to Terms and Conditions */
								esc_html__( 'By submitting this form, you confirm that you have read and accepted MA Talent Africa\'s %s.', 'ma-talent' ),
								'<a href="' . esc_url( home_url( '/terms-and-conditions/' ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Terms and Conditions', 'ma-talent' ) . '</a>'
							);
							?>
						</p>

						<div class="field">
							<div class="radio-grid" style="grid-template-columns:1fr 1fr;">
								<label class="radio-option">
									<input type="radio" name="terms" value="accept" <?php echo matalent_old_selected( $old, 'terms', 'accept' ); ?> required>
									<?php esc_html_e( 'I accept', 'ma-talent' ); ?>
								</label>
								<label class="radio-option">
									<input type="radio" name="terms" value="decline" <?php echo matalent_old_selected( $old, 'terms', 'decline' ); ?>>
									<?php esc_html_e( 'I do not accept', 'ma-talent' ); ?>
								</label>
							</div>
						</div>
					</div>

					<div class="apply-submit-row">
						<button type="submit" class="btn btn--primary"><?php esc_html_e( 'Apply Now', 'ma-talent' ); ?></button>
					</div>

				</form>

		</div>
	</div>
</section>

<?php
get_footer();
