<?php
/**
 * ShubhPress theme setup and asset loading.
 *
 * @package ShubhPress
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SHUBHPRESS_VERSION', '1.3.0' );

/** Register theme features and navigation locations. */
function shubhpress_setup() {
	load_theme_textdomain( 'shubhpress', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/design-tokens.css' );
	add_editor_style( 'assets/css/global.css' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'appearance-tools' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 72,
			'width'       => 240,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'shubhpress' ),
			'footer'  => __( 'Footer Navigation', 'shubhpress' ),
			'legal'   => __( 'Legal Navigation', 'shubhpress' ),
		)
	);
}
add_action( 'after_setup_theme', 'shubhpress_setup' );

/** Enqueue design tokens before global styles for frontend and editor parity. */
function shubhpress_enqueue_assets() {
	wp_enqueue_style(
		'shubhpress-design-tokens',
		get_theme_file_uri( 'assets/css/design-tokens.css' ),
		array(),
		SHUBHPRESS_VERSION
	);
	wp_enqueue_style(
		'shubhpress-global',
		get_theme_file_uri( 'assets/css/global.css' ),
		array( 'shubhpress-design-tokens' ),
		SHUBHPRESS_VERSION
	);
	wp_add_inline_style( 'shubhpress-design-tokens', shubhpress_customizer_design_tokens() );
	wp_enqueue_script(
		'shubhpress-navigation',
		get_theme_file_uri( 'assets/js/theme.js' ),
		array(),
		SHUBHPRESS_VERSION,
		true
	);
	wp_localize_script(
		'shubhpress-navigation',
		'shubhPress',
		array(
			'menuOpen'    => __( 'Open navigation menu', 'shubhpress' ),
			'menuClose'   => __( 'Close navigation menu', 'shubhpress' ),
			'searchOpen'  => __( 'Open search', 'shubhpress' ),
			'searchClose' => __( 'Close search', 'shubhpress' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'shubhpress_enqueue_assets' );

/** Add a theme class to the body for future mode and layout variants. */
function shubhpress_body_classes( $classes ) {
	$classes[] = 'shubhpress';
	$classes[] = 'header-' . sanitize_html_class( shubhpress_get_option( 'header_position', 'sticky' ) );
	return $classes;
}
add_filter( 'body_class', 'shubhpress_body_classes' );

/** Safe Customizer getter. */
function shubhpress_get_option( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

/** Register widget areas used by the article, blog and footer layouts. */
function shubhpress_widgets_init() {
	$areas = array(
		'article-sidebar' => __( 'Article Sidebar', 'shubhpress' ),
		'blog-sidebar'    => __( 'Blog Sidebar', 'shubhpress' ),
		'footer-1'        => __( 'Footer Column 1', 'shubhpress' ),
		'footer-2'        => __( 'Footer Column 2', 'shubhpress' ),
		'footer-3'        => __( 'Footer Column 3', 'shubhpress' ),
		'footer-4'        => __( 'Footer Column 4', 'shubhpress' ),
	);
	foreach ( $areas as $id => $name ) {
		register_sidebar(
			array(
				'name'          => $name,
				'id'            => $id,
				'description'   => __( 'Appears in the matching ShubhPress layout.', 'shubhpress' ),
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', 'shubhpress_widgets_init' );

/** Build safe CSS custom properties from the Customizer color controls. */
function shubhpress_customizer_design_tokens() {
	$colors = array(
		'--sp-color-primary'       => array( 'brand_primary', '#0754ee' ),
		'--sp-color-primary-hover' => array( 'brand_primary_hover', '#0342c9' ),
		'--sp-color-accent'        => array( 'brand_accent', '#286cff' ),
		'--sp-color-navy'          => array( 'brand_navy', '#06132f' ),
		'--sp-color-navy-soft'     => array( 'brand_navy_soft', '#0b1d43' ),
		'--sp-color-background'    => array( 'brand_background', '#ffffff' ),
		'--sp-color-text'          => array( 'brand_text', '#111827' ),
		'--sp-color-muted'         => array( 'brand_muted', '#596579' ),
		'--sp-color-border'        => array( 'brand_border', '#e6eaf2' ),
	);
	$declarations = array();
	foreach ( $colors as $property => $setting ) {
		$color = sanitize_hex_color( shubhpress_get_option( $setting[0], $setting[1] ) );
		if ( $color ) {
			$declarations[] = $property . ':' . $color;
		}
	}
	return '[data-theme="light"]{' . implode( ';', $declarations ) . '}';
}

/** Add inline theme-mode bootstrap before the page renders. */
function shubhpress_theme_mode_bootstrap() {
	$default = shubhpress_get_option( 'color_mode', 'system' );
	?>
	<script>
	(function () {
		try {
			var choice = localStorage.getItem('shubhpress-theme');
			var mode = choice || <?php echo wp_json_encode( $default ); ?>;
			if (mode === 'system') {
				mode = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
			}
			document.documentElement.dataset.theme = mode;
			document.documentElement.style.colorScheme = mode;
		} catch (e) {}
	})();
	</script>
	<?php
}
add_action( 'wp_head', 'shubhpress_theme_mode_bootstrap', 1 );

/** Reading time without an extra database or plugin dependency. */
function shubhpress_reading_time( $post_id = null ) {
	$post_id = $post_id ?: get_the_ID();
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ) );
	$minutes = max( 1, (int) ceil( $words / 200 ) );
	/* translators: %s: reading time in minutes. */
	return sprintf( _n( '%s minute read', '%s minute read', $minutes, 'shubhpress' ), number_format_i18n( $minutes ) );
}

/** Load modular Customizer implementation. */
require_once get_theme_file_path( '/inc/customizer.php' );

/** Insert an approved advertisement after the second section heading. */
function shubhpress_insert_between_article_ad( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}
	$ad = shubhpress_get_option( 'ad_between_articles', '' );
	if ( '' === $ad ) {
		return $content;
	}
	$matches = array();
	preg_match_all( '/<h2\b[^>]*>.*?<\/h2>/is', $content, $matches, PREG_OFFSET_CAPTURE );
	if ( count( $matches[0] ) < 2 ) {
		return $content;
	}
	$offset = $matches[0][1][1] + strlen( $matches[0][1][0] );
	$slot = '<div class="ad-slot" role="region" aria-label="' . esc_attr__( 'Advertisement', 'shubhpress' ) . '">' . $ad . '</div>';
	return substr( $content, 0, $offset ) . $slot . substr( $content, $offset );
}
add_filter( 'the_content', 'shubhpress_insert_between_article_ad' );

/** Register reusable Gutenberg patterns. */
function shubhpress_register_patterns() {
	register_block_pattern_category( 'shubhpress', array( 'label' => __( 'ShubhPress', 'shubhpress' ) ) );
	register_block_pattern(
		'shubhpress/notice',
		array(
			'title'      => __( 'Learning notice', 'shubhpress' ),
			'categories' => array( 'shubhpress' ),
			'content'    => '<!-- wp:group {"className":"learning-notice","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}},"border":{"radius":"12px"}},"backgroundColor":"pale-blue"} --> <div class="wp-block-group learning-notice"><!-- wp:heading {"level":3} --><h3>Key takeaway</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Add a concise, useful summary for learners here.</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
		)
	);
}
add_action( 'init', 'shubhpress_register_patterns' );
