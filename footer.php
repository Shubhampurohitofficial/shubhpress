<?php
/** Site footer. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$footer_email    = sanitize_email( shubhpress_get_option( 'footer_email', '' ) );
$footer_phone    = sanitize_text_field( shubhpress_get_option( 'footer_phone', '' ) );
$footer_location = sanitize_text_field( shubhpress_get_option( 'footer_location', '' ) );
$social_links    = array(
	'facebook'  => array( 'Facebook', 'f' ),
	'x'         => array( 'X', '𝕏' ),
	'youtube'   => array( 'YouTube', '▶' ),
	'instagram' => array( 'Instagram', '◎' ),
	'linkedin'  => array( 'LinkedIn', 'in' ),
);
$active_social_links = array();
foreach ( $social_links as $key => $social ) {
	$url = shubhpress_get_option( 'social_' . $key, '' );
	if ( $url ) {
		$active_social_links[] = array( $url, $social );
	}
}
?>
<footer class="site-footer" id="contact">
	<div class="sp-container">
		<div class="site-footer__inner">
			<section class="footer-brand" aria-label="<?php esc_attr_e( 'About this site', 'shubhpress' ); ?>">
				<?php get_template_part( 'template-parts/header/branding' ); ?>
				<p class="footer-copy"><?php echo esc_html( shubhpress_get_option( 'footer_description', __( 'Practical learning to help you learn, grow and succeed.', 'shubhpress' ) ) ); ?></p>
				<?php if ( $active_social_links ) : ?>
					<div class="footer-socials">
					<?php foreach ( $active_social_links as $social_link ) : ?>
						<a href="<?php echo esc_url( $social_link[0] ); ?>" aria-label="<?php echo esc_attr( $social_link[1][0] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $social_link[1][1] ); ?></a>
					<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</section>

			<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
				<div class="footer-column"><?php dynamic_sidebar( 'footer-1' ); ?></div>
			<?php elseif ( has_nav_menu( 'footer' ) ) : ?>
				<nav class="footer-column footer-navigation" aria-label="<?php esc_attr_e( 'Quick links', 'shubhpress' ); ?>">
					<h2 class="footer-navigation-title"><?php esc_html_e( 'Quick Links', 'shubhpress' ); ?></h2>
					<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'menu_class' => 'menu', 'fallback_cb' => false ) ); ?>
				</nav>
			<?php endif; ?>

			<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
				<div class="footer-column"><?php dynamic_sidebar( 'footer-2' ); ?></div>
			<?php else : ?>
				<?php $footer_categories = get_categories( array( 'hide_empty' => true, 'number' => 7, 'orderby' => 'count', 'order' => 'DESC' ) ); ?>
				<?php if ( $footer_categories ) : ?>
					<nav class="footer-column footer-navigation" aria-label="<?php esc_attr_e( 'Categories', 'shubhpress' ); ?>">
						<h2 class="footer-navigation-title"><?php esc_html_e( 'Categories', 'shubhpress' ); ?></h2>
						<ul class="menu">
							<?php foreach ( $footer_categories as $category ) : ?>
								<li><a href="<?php echo esc_url( get_category_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</nav>
				<?php endif; ?>
			<?php endif; ?>

			<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
				<div class="footer-column"><?php dynamic_sidebar( 'footer-3' ); ?></div>
			<?php elseif ( has_nav_menu( 'legal' ) ) : ?>
				<nav class="footer-column footer-navigation" aria-label="<?php esc_attr_e( 'Legal links', 'shubhpress' ); ?>">
					<h2 class="footer-navigation-title"><?php esc_html_e( 'Legal', 'shubhpress' ); ?></h2>
					<?php wp_nav_menu( array( 'theme_location' => 'legal', 'container' => false, 'menu_class' => 'menu', 'fallback_cb' => false ) ); ?>
				</nav>
			<?php endif; ?>

			<?php if ( is_active_sidebar( 'footer-4' ) || $footer_email || $footer_phone || $footer_location ) : ?>
				<div class="footer-column">
					<?php if ( is_active_sidebar( 'footer-4' ) ) : ?>
						<?php dynamic_sidebar( 'footer-4' ); ?>
					<?php else : ?>
						<h2 class="footer-navigation-title"><?php esc_html_e( 'Contact', 'shubhpress' ); ?></h2>
						<?php if ( $footer_email ) : ?><p><a href="<?php echo esc_url( 'mailto:' . $footer_email ); ?>"><?php echo esc_html( $footer_email ); ?></a></p><?php endif; ?>
						<?php if ( $footer_phone ) : ?><p><a href="<?php echo esc_attr( 'tel:' . preg_replace( '/[^0-9+]/', '', $footer_phone ) ); ?>"><?php echo esc_html( $footer_phone ); ?></a></p><?php endif; ?>
						<?php if ( $footer_location ) : ?><p><?php echo esc_html( $footer_location ); ?></p><?php endif; ?>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="footer-bottom">
			<span><?php echo esc_html( sprintf( /* translators: 1: copyright symbol, 2: year, 3: site name. */ __( '%1$s %2$s %3$s. All Rights Reserved.', 'shubhpress' ), '©', date_i18n( 'Y' ), get_bloginfo( 'name' ) ) ); ?></span>
			<?php if ( has_nav_menu( 'legal' ) ) : ?>
				<nav class="footer-legal" aria-label="<?php esc_attr_e( 'Legal navigation', 'shubhpress' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'legal', 'container' => false, 'menu_class' => 'menu', 'fallback_cb' => false ) ); ?></nav>
			<?php endif; ?>
		</div>
	</div>
	<?php
	$ad_footer = shubhpress_get_option( 'ad_footer', '' );
	if ( $ad_footer ) :
		?>
		<div class="sp-container ad-slot" aria-label="<?php esc_attr_e( 'Advertisement', 'shubhpress' ); ?>"><?php echo $ad_footer; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
	<?php endif; ?>
</footer>
<?php wp_footer(); ?>
</body>
</html>
