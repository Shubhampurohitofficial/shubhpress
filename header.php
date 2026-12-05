<?php
/** The document head and site header. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php esc_html_e( 'Skip to content', 'shubhpress' ); ?></a>
<?php get_template_part( 'template-parts/header/site-header' ); ?>
<?php
$ad_below_header = shubhpress_get_option( 'ad_below_header', '' );
if ( $ad_below_header ) : ?>
	<div class="sp-container ad-slot" aria-label="<?php esc_attr_e( 'Advertisement', 'shubhpress' ); ?>"><?php echo $ad_below_header; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
<?php endif; ?>
