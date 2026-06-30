<?php
/**
 * MA Talent 5K Scholars — Theme functions
 *
 * Sets up theme support, enqueues assets, registers the navigation menu,
 * creates the custom database table used to store scholarship applications,
 * and loads the form handler + admin screen.
 *
 * @package MA_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'MATALENT_VERSION', '2.0.1' );
define( 'MATALENT_DIR', get_template_directory() );
define( 'MATALENT_URI', get_template_directory_uri() );

/**
 * Theme setup: title tag, menus, featured images, HTML5 markup.
 */
function matalent_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style' ) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'ma-talent' ),
			'footer'  => __( 'Footer Menu', 'ma-talent' ),
		)
	);
}
add_action( 'after_setup_theme', 'matalent_setup' );

/**
 * Enqueue styles and scripts.
 */
function matalent_assets() {
	// Google Fonts: Poppins (display) + Inter (body).
	wp_enqueue_style(
		'matalent-fonts',
		'https://fonts.googleapis.com/css2?family=Poppins:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'matalent-main', MATALENT_URI . '/assets/css/main.css', array(), MATALENT_VERSION );
	// WordPress requires the theme's style.css to be enqueued too (theme header lives there).
	wp_enqueue_style( 'matalent-style', get_stylesheet_uri(), array( 'matalent-main' ), MATALENT_VERSION );

	wp_enqueue_script( 'matalent-main', MATALENT_URI . '/assets/js/main.js', array(), MATALENT_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'matalent_assets' );

/**
 * Register widget areas (kept minimal — theme is landing-page focused).
 */
function matalent_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Footer Widgets', 'ma-talent' ),
			'id'            => 'footer-1',
			'before_widget' => '<div class="footer-widget">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4>',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'matalent_widgets_init' );

/**
 * ------------------------------------------------------------------
 * CUSTOM DATABASE TABLE FOR SCHOLARSHIP APPLICATIONS
 * ------------------------------------------------------------------
 * Created on theme activation via `after_switch_theme`, and also
 * checked on init in case the theme was already active when this
 * version shipped (covers updates without reactivation).
 */
function matalent_create_applications_table() {
	global $wpdb;

	$table_name      = $wpdb->prefix . 'matalent_applications';
	$charset_collate = $wpdb->get_charset_collate();

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$sql = "CREATE TABLE {$table_name} (
		id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
		submitted_at DATETIME NOT NULL,
		scholarship VARCHAR(191) NOT NULL,
		first_name VARCHAR(191) NOT NULL,
		last_name VARCHAR(191) NOT NULL,
		email VARCHAR(191) NOT NULL,
		phone VARCHAR(60) NOT NULL,
		gender VARCHAR(30) NOT NULL,
		country VARCHAR(120) NOT NULL,
		state_city VARCHAR(120) NOT NULL,
		current_status VARCHAR(120) NOT NULL,
		education_level VARCHAR(60) NOT NULL,
		track VARCHAR(60) NOT NULL,
		cohort_start VARCHAR(60) NOT NULL,
		motivation TEXT NOT NULL,
		prior_experience VARCHAR(120) NOT NULL,
		internship_support VARCHAR(30) NOT NULL,
		terms_accepted TINYINT(1) NOT NULL DEFAULT 0,
		ip_address VARCHAR(100) DEFAULT '',
		PRIMARY KEY  (id)
	) {$charset_collate};";

	dbDelta( $sql );

	update_option( 'matalent_db_version', MATALENT_VERSION );
}
add_action( 'after_switch_theme', 'matalent_create_applications_table' );

/**
 * Safety net: if the table is somehow missing (e.g. theme files updated
 * without a reactivation), create it on init as well. dbDelta is safe
 * to call repeatedly — it only applies the diff.
 */
function matalent_maybe_upgrade_db() {
	if ( get_option( 'matalent_db_version' ) !== MATALENT_VERSION ) {
		matalent_create_applications_table();
	}
}
add_action( 'init', 'matalent_maybe_upgrade_db', 1 );

/**
 * Load the form handler (processes POST submissions), the wp-admin
 * screen that lists submitted applications, the theme settings panel,
 * and the referral module.
 */
require_once MATALENT_DIR . '/inc/theme-settings.php';
require_once MATALENT_DIR . '/inc/form-handler.php';
require_once MATALENT_DIR . '/inc/admin-applications.php';
require_once MATALENT_DIR . '/inc/referral-module.php';

/**
 * Custom excerpt length / cleanup of default WP cruft is intentionally
 * skipped — this theme is built around two static templates
 * (front-page.php and page-apply.php) rather than a blog loop.
 */

/**
 * Helper: render the main nav menu, or a sensible fallback list of
 * page anchors if no menu has been assigned yet in Appearance > Menus.
 */
function matalent_nav_menu( $location = 'primary' ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu(
			array(
				'theme_location' => $location,
				'container'       => false,
				'menu_class'      => '',
				'depth'           => 1,
				'fallback_cb'     => false,
			)
		);
		return;
	}

	// Fallback menu so the theme looks complete out of the box.
	$apply_page = matalent_get_apply_page_url();
	?>
	<ul>
		<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ma-talent' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#why' ) ); ?>"><?php esc_html_e( 'Why Us', 'ma-talent' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#tracks' ) ); ?>"><?php esc_html_e( 'Tracks', 'ma-talent' ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/#scholarships' ) ); ?>"><?php esc_html_e( 'Scholarships', 'ma-talent' ); ?></a></li>
		<li><a href="<?php echo esc_url( $apply_page ); ?>"><?php esc_html_e( 'Apply Now', 'ma-talent' ); ?></a></li>
	</ul>
	<?php
}

/**
 * Helper: resolve the URL of the page using page-apply.php, falling
 * back to /apply/ if no such page exists yet (e.g. fresh install).
 */
function matalent_get_apply_page_url() {
	$pages = get_pages(
		array(
			'meta_key'   => '_wp_page_template',
			'meta_value' => 'page-apply.php',
		)
	);

	if ( ! empty( $pages ) ) {
		return get_permalink( $pages[0]->ID );
	}

	return home_url( '/apply/' );
}
