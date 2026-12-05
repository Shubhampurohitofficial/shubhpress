<?php
/** Standard page template. */
get_header();
?>
<main id="main-content" class="sp-main sp-container">
	<?php while ( have_posts() ) : the_post(); ?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'sp-content' ); ?>>
			<header class="article-header"><p class="eyebrow"><?php esc_html_e( 'Page', 'shubhpress' ); ?></p><h1><?php the_title(); ?></h1></header>
			<div class="article-content"><?php the_content(); ?></div>
		</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
