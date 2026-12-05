<?php
/**
 * Single article template.
 *
 * @package ShubhPress
 */
get_header();
$position = shubhpress_get_option( 'sidebar_position', 'right' );
$layout = in_array( $position, array( 'left', 'right', 'none' ), true ) ? $position : 'right';
$article_has_sidebar = 'none' !== $layout && ( is_active_sidebar( 'article-sidebar' ) || is_customize_preview() );
?>
<main id="main-content" class="sp-main sp-container">
	<?php while ( have_posts() ) : the_post(); ?>
		<div class="article-layout sidebar-<?php echo esc_attr( $article_has_sidebar ? $layout : 'none' ); ?>">
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'article-main' ); ?>>
				<?php get_template_part( 'template-parts/content/single-header' ); ?>
				<?php get_template_part( 'template-parts/content/featured-image' ); ?>
				<?php if ( shubhpress_get_option( 'show_table_of_contents', true ) ) : ?>
					<?php get_template_part( 'template-parts/content/table-of-contents' ); ?>
				<?php endif; ?>
				<?php get_template_part( 'template-parts/content/article-body' ); ?>
				<?php if ( shubhpress_get_option( 'show_author_box', true ) ) : get_template_part( 'template-parts/content/author-box' ); endif; ?>
				<?php if ( shubhpress_get_option( 'show_related_posts', true ) ) : get_template_part( 'template-parts/content/related-posts' ); endif; ?>
				<?php get_template_part( 'template-parts/content/post-navigation' ); ?>
			</article>
			<?php if ( $article_has_sidebar ) : ?>
				<aside class="article-sidebar<?php echo shubhpress_get_option( 'sticky_sidebar', true ) ? ' is-sticky' : ''; ?>" aria-label="<?php esc_attr_e( 'Article sidebar', 'shubhpress' ); ?>">
					<?php dynamic_sidebar( 'article-sidebar' ); ?>
					<?php
					$sidebar_ad = shubhpress_get_option( 'ad_sidebar', '' );
					if ( $sidebar_ad ) :
					?>
						<div class="ad-slot" aria-label="<?php esc_attr_e( 'Advertisement', 'shubhpress' ); ?>"><?php echo $sidebar_ad; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php endif; ?>
				</aside>
			<?php endif; ?>
		</div>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
