<?php
/** Main fallback template for posts and pages. */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
if ( function_exists( 'get_header' ) ) {
	get_header();
}
?>
<main id="main-content" class="sp-container sp-main">
	<?php if ( have_posts() ) : ?>
		<?php if ( is_home() && ! is_front_page() ) : ?>
			<header class="archive-heading"><p class="eyebrow"><?php esc_html_e( 'Journal', 'shubhpress' ); ?></p><h1><?php single_post_title(); ?></h1></header>
		<?php endif; ?>
		<div class="<?php echo 'list' === shubhpress_get_option( 'archive_layout', 'grid' ) ? 'post-list' : 'post-grid'; ?>">
			<?php while ( have_posts() ) : ?>
				<?php the_post(); ?>
				<article <?php post_class( 'post-card' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="post-card__image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?></a>
					<?php endif; ?>
					<div class="post-card__body">
						<?php $categories = get_the_category_list( ', ' ); ?>
						<p class="post-meta"><?php echo esc_html( get_the_date() ); ?><?php if ( $categories ) : ?> <span aria-hidden="true">·</span> <?php echo wp_kses_post( $categories ); ?><?php endif; ?></p>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<div class="post-excerpt"><?php the_excerpt(); ?></div>
						<a class="read-more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read article', 'shubhpress' ); ?> <span aria-hidden="true">→</span></a>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
		<?php the_posts_pagination( array( 'prev_text' => __( '← Newer', 'shubhpress' ), 'next_text' => __( 'Older →', 'shubhpress' ) ) ); ?>
	<?php else : ?>
		<section class="empty-state">
			<p class="eyebrow"><?php esc_html_e( 'A fresh start', 'shubhpress' ); ?></p>
			<h1><?php esc_html_e( 'Your next idea starts here.', 'shubhpress' ); ?></h1>
			<p><?php esc_html_e( 'Publish your first article and it will appear here.', 'shubhpress' ); ?></p>
		</section>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
