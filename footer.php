<?php
/** Site footer. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<footer class="site-footer">
	<div class="sp-container site-footer__inner">
		<p><?php echo esc_html( get_bloginfo( 'name' ) ); ?> <span aria-hidden="true">·</span> <?php echo esc_html( date_i18n( 'Y' ) ); ?></p>
		<nav aria-label="<?php esc_attr_e( 'Footer navigation', 'shubhpress' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'menu',
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
