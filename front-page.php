<?php
/**
 * The front page template for MA Talent 5K Scholars.
 *
 * Every piece of copy on this page is pulled from matalent_get_setting(),
 * which is editable from Appearance > Theme Settings. Defaults live in
 * inc/theme-settings.php so the page still looks complete before anyone
 * touches the settings screen.
 *
 * @package MA_Talent
 */

get_header();

$hero_image   = matalent_get_setting( 'hero_image' );
$track1_image = matalent_get_setting( 'track_1_image' );
$track2_image = matalent_get_setting( 'track_2_image' );
?>

<!-- ============================= HERO ============================= -->
<section class="hero">
	<div class="container">
		<div class="hero-copy">
			<span class="eyebrow eyebrow--on-navy"><?php echo esc_html( matalent_get_setting( 'hero_eyebrow' ) ); ?></span>
			<h1><?php echo esc_html( matalent_get_setting( 'hero_heading' ) ); ?></h1>
			<p class="hero-lead">
				<?php echo esc_html( matalent_get_setting( 'hero_subtext' ) ); ?>
			</p>
			<a href="<?php echo esc_url( matalent_get_apply_page_url() ); ?>" class="btn btn--primary"><?php echo esc_html( matalent_get_setting( 'hero_button_text' ) ); ?></a>

			<hr class="hero-divider">

			<ul class="hero-list">
				<li><?php echo esc_html( matalent_get_setting( 'hero_bullet_1' ) ); ?></li>
				<li><?php echo esc_html( matalent_get_setting( 'hero_bullet_2' ) ); ?></li>
				<li><?php echo esc_html( matalent_get_setting( 'hero_bullet_3' ) ); ?></li>
			</ul>
		</div>

		<div class="hero-image">
			<?php if ( $hero_image ) : ?>
				<img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php esc_attr_e( 'MA Talent 5K Scholars learner working on a laptop', 'ma-talent' ); ?>" loading="eager">
			<?php else : ?>
				<img
					src="<?php echo esc_url( MATALENT_URI . '/assets/images/hero-scholar.svg' ); ?>"
					alt="<?php esc_attr_e( 'MA Talent 5K Scholars learner working on a laptop', 'ma-talent' ); ?>"
					width="640" height="760" loading="eager"
				>
			<?php endif; ?>
		</div>
	</div>
</section>

<!-- ============================= STAT RAIL ============================= -->
<section class="stat-rail">
	<div class="container">
		<div class="stat">
			<div class="stat-number"><?php echo esc_html( matalent_get_setting( 'stat_1_number' ) ); ?></div>
			<div class="stat-label"><?php echo esc_html( matalent_get_setting( 'stat_1_label' ) ); ?></div>
		</div>
		<div class="stat">
			<div class="stat-number"><?php echo esc_html( matalent_get_setting( 'stat_2_number' ) ); ?></div>
			<div class="stat-label"><?php echo esc_html( matalent_get_setting( 'stat_2_label' ) ); ?></div>
		</div>
		<div class="stat">
			<div class="stat-number"><?php echo esc_html( matalent_get_setting( 'stat_3_number' ) ); ?></div>
			<div class="stat-label"><?php echo esc_html( matalent_get_setting( 'stat_3_label' ) ); ?></div>
		</div>
	</div>
</section>

<!-- ============================= WHY US ============================= -->
<section class="why-section" id="why">
	<div class="container">
		<div class="section-heading">
			<span class="eyebrow"><?php echo esc_html( matalent_get_setting( 'why_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( matalent_get_setting( 'why_heading' ) ); ?></h2>
		</div>

		<div class="why-grid">
			<?php
			$why_icons = array( 'dashicons-businessman', 'dashicons-laptop', 'dashicons-portfolio', 'dashicons-awards', 'dashicons-groups' );
			for ( $i = 1; $i <= 5; $i++ ) :
				?>
				<div class="why-card">
					<div class="why-icon"><span class="dashicons <?php echo esc_attr( $why_icons[ $i - 1 ] ); ?>"></span></div>
					<h3><?php echo esc_html( matalent_get_setting( "why_card_{$i}_title" ) ); ?></h3>
					<p><?php echo esc_html( matalent_get_setting( "why_card_{$i}_text" ) ); ?></p>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>

<!-- ============================= TRACKS ============================= -->
<section class="tracks-section" id="tracks">
	<div class="container">
		<div class="section-heading">
			<span class="eyebrow"><?php echo esc_html( matalent_get_setting( 'tracks_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( matalent_get_setting( 'tracks_heading' ) ); ?></h2>
			<p><?php echo esc_html( matalent_get_setting( 'tracks_subtext' ) ); ?></p>
		</div>

		<div class="tracks-grid">
			<article class="track-card">
				<?php if ( $track1_image ) : ?>
					<img src="<?php echo esc_url( $track1_image ); ?>" alt="<?php esc_attr_e( 'Financial analytics dashboard on screen', 'ma-talent' ); ?>" loading="lazy">
				<?php else : ?>
					<img
						src="<?php echo esc_url( MATALENT_URI . '/assets/images/track-financial-analytics.svg' ); ?>"
						alt="<?php esc_attr_e( 'Financial analytics dashboard on screen', 'ma-talent' ); ?>"
						width="700" height="460" loading="lazy"
					>
				<?php endif; ?>
				<div class="track-body">
					<span class="track-eyebrow"><?php esc_html_e( 'TRACK 01', 'ma-talent' ); ?></span>
					<h3><?php echo esc_html( matalent_get_setting( 'track_1_title' ) ); ?></h3>
					<p class="track-desc"><?php echo esc_html( matalent_get_setting( 'track_1_desc' ) ); ?></p>
					<ul class="track-skills">
						<li><?php echo esc_html( matalent_get_setting( 'track_1_skill_1' ) ); ?></li>
						<li><?php echo esc_html( matalent_get_setting( 'track_1_skill_2' ) ); ?></li>
						<li><?php echo esc_html( matalent_get_setting( 'track_1_skill_3' ) ); ?></li>
					</ul>
					<a href="<?php echo esc_url( add_query_arg( 'track', 'financial_analytics', matalent_get_apply_page_url() ) ); ?>" class="btn btn--dark btn--sm"><?php esc_html_e( 'Apply for this track', 'ma-talent' ); ?></a>
				</div>
			</article>

			<article class="track-card">
				<?php if ( $track2_image ) : ?>
					<img src="<?php echo esc_url( $track2_image ); ?>" alt="<?php esc_attr_e( 'Data analytics dashboard with charts and visualizations', 'ma-talent' ); ?>" loading="lazy">
				<?php else : ?>
					<img
						src="<?php echo esc_url( MATALENT_URI . '/assets/images/track-data-analytics.svg' ); ?>"
						alt="<?php esc_attr_e( 'Data analytics dashboard with charts and visualizations', 'ma-talent' ); ?>"
						width="700" height="460" loading="lazy"
					>
				<?php endif; ?>
				<div class="track-body">
					<span class="track-eyebrow"><?php esc_html_e( 'TRACK 02', 'ma-talent' ); ?></span>
					<h3><?php echo esc_html( matalent_get_setting( 'track_2_title' ) ); ?></h3>
					<p class="track-desc"><?php echo esc_html( matalent_get_setting( 'track_2_desc' ) ); ?></p>
					<ul class="track-skills">
						<li><?php echo esc_html( matalent_get_setting( 'track_2_skill_1' ) ); ?></li>
						<li><?php echo esc_html( matalent_get_setting( 'track_2_skill_2' ) ); ?></li>
						<li><?php echo esc_html( matalent_get_setting( 'track_2_skill_3' ) ); ?></li>
					</ul>
					<a href="<?php echo esc_url( add_query_arg( 'track', 'data_analytics', matalent_get_apply_page_url() ) ); ?>" class="btn btn--dark btn--sm"><?php esc_html_e( 'Apply for this track', 'ma-talent' ); ?></a>
				</div>
			</article>
		</div>
	</div>
</section>

<!-- ============================= SCHOLARSHIP LEDGER ============================= -->
<section class="ledger-section" id="scholarships">
	<div class="container">
		<div class="section-heading">
			<span class="eyebrow"><?php echo esc_html( matalent_get_setting( 'ledger_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( matalent_get_setting( 'ledger_heading' ) ); ?></h2>
			<p><?php echo esc_html( matalent_get_setting( 'ledger_subtext' ) ); ?></p>
		</div>

		<div class="ledger-grid">
			<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
				<div class="ledger-ticket">
					<span class="ledger-num"><?php echo esc_html( sprintf( __( 'SCHOLARSHIP %d', 'ma-talent' ), $i ) ); ?></span>
					<h3><?php echo esc_html( matalent_get_setting( "scholarship_{$i}" ) ); ?></h3>
					<span class="ledger-stamp"><?php esc_html_e( 'UP TO 100% TUITION', 'ma-talent' ); ?></span>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>

<!-- ============================= HOW IT WORKS ============================= -->
<section class="timeline-section">
	<div class="container">
		<div class="section-heading section-heading--on-navy">
			<span class="eyebrow eyebrow--on-navy"><?php echo esc_html( matalent_get_setting( 'timeline_eyebrow' ) ); ?></span>
			<h2><?php echo esc_html( matalent_get_setting( 'timeline_heading' ) ); ?></h2>
		</div>

		<div class="timeline-grid">
			<?php
			$step_numbers = array( '01', '02', '03', '04' );
			for ( $i = 1; $i <= 4; $i++ ) :
				?>
				<div class="timeline-step">
					<div class="step-num"><?php echo esc_html( $step_numbers[ $i - 1 ] ); ?></div>
					<h3><?php echo esc_html( matalent_get_setting( "timeline_{$i}_title" ) ); ?></h3>
					<p><?php echo esc_html( matalent_get_setting( "timeline_{$i}_text" ) ); ?></p>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>

<!-- ============================= CLOSING CTA ============================= -->
<section class="closing-cta">
	<div class="container">
		<div>
			<h2><?php echo esc_html( matalent_get_setting( 'closing_heading' ) ); ?></h2>
			<p><?php echo esc_html( matalent_get_setting( 'closing_text' ) ); ?></p>
		</div>
		<a href="<?php echo esc_url( matalent_get_apply_page_url() ); ?>" class="btn btn--dark"><?php echo esc_html( matalent_get_setting( 'closing_button_text' ) ); ?></a>
	</div>
</section>

<?php
get_footer();
