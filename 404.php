<?php
/** 404 fallback. */
get_header();
?>
<main id="main-content" class="sp-main sp-container">
	<section class="empty-state"><p class="eyebrow"><?php esc_html_e( '404', 'shubhpress' ); ?></p><h1><?php esc_html_e( 'This page could not be found.', 'shubhpress' ); ?></h1><p><?php esc_html_e( 'Continue exploring the latest articles or search for a topic.', 'shubhpress' ); ?></p><a class="sp-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'shubhpress' ); ?></a></section>
</main>
<?php get_footer(); ?>
