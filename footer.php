</main><!-- #main-content -->

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-col">
				<h4><?php bloginfo( 'name' ); ?></h4>
				<p><?php echo esc_html( matalent_get_setting( 'footer_tagline' ) ); ?></p>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'Tracks', 'ma-talent' ); ?></h4>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( home_url( '/#tracks' ) ); ?>"><?php esc_html_e( 'Financial Analytics Track', 'ma-talent' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/#tracks' ) ); ?>"><?php esc_html_e( 'Data Analytics Track', 'ma-talent' ); ?></a></li>
				</ul>
			</div>

			<div class="footer-col">
				<h4><?php esc_html_e( 'Quick Links', 'ma-talent' ); ?></h4>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( matalent_get_apply_page_url() ); ?>"><?php esc_html_e( 'Apply Now', 'ma-talent' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>"><?php esc_html_e( 'Terms & Conditions', 'ma-talent' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'ma-talent' ); ?></a></li>
				</ul>
			</div>
		</div>
	</div>

	<div class="footer-bottom">
		<div class="container">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'Copyright', 'ma-talent' ); ?> <?php bloginfo( 'name' ); ?></p>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
