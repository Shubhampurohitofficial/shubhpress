<?php
/** Search results fallback. */
get_header();
?>
<main id="main-content" class="sp-main sp-container">
	<header class="archive-heading"><p class="eyebrow"><?php esc_html_e( 'Search', 'shubhpress' ); ?></p><h1><?php printf( esc_html__( 'Results for "%s"', 'shubhpress' ), get_search_query() ); ?></h1></header>
	<?php if ( have_posts() ) : ?>
		<div class="post-grid"><?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content/post-card' ); endwhile; ?></div>
		<?php the_posts_pagination(); ?>
	<?php else : ?>
		<section class="empty-state"><h2><?php esc_html_e( 'No results found.', 'shubhpress' ); ?></h2><p><?php esc_html_e( 'Try a broader search term.', 'shubhpress' ); ?></p></section>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
