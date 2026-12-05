<?php
/**
 * Educational portal homepage.
 *
 * @package ShubhPress
 */
get_header();
?>
<main id="main-content" class="sp-main">
	<?php
	$sections = array(
		'show_hero'           => array( 'template-parts/homepage/hero', true ),
		'show_categories'     => array( 'template-parts/homepage/categories', true ),
		'show_featured'       => array( 'template-parts/homepage/featured-posts', false ),
		'show_learning_paths' => array( 'template-parts/homepage/learning-paths', false ),
		'show_latest'         => array( 'template-parts/homepage/latest-posts', true ),
		'show_resources'      => array( 'template-parts/homepage/resources', true ),
		'show_author'         => array( 'template-parts/homepage/author', true ),
		'show_newsletter'     => array( 'template-parts/homepage/newsletter', true ),
	);
	foreach ( $sections as $setting => $section ) {
		if ( shubhpress_get_option( $setting, $section[1] ) ) {
			get_template_part( $section[0] );
		}
	}
	?>
</main>
<?php get_footer(); ?>
