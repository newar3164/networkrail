<?php

/**
 * Network Rail functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Network_Rail
 */

if (!defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function network_rail_setup()
{
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on Network Rail, use a find and replace
		* to change 'network-rail' to the name of your theme in all the template files.
		*/
	load_theme_textdomain('network-rail', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support('title-tag');

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support('post-thumbnails');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__('Primary', 'network-rail'),
			'menu-2' => esc_html__('Footer', 'network-rail'),
			'menu-3' => esc_html__('Footer Legal', 'network-rail'),
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'network_rail_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action('after_setup_theme', 'network_rail_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function network_rail_content_width()
{
	$GLOBALS['content_width'] = apply_filters('network_rail_content_width', 640);
}
add_action('after_setup_theme', 'network_rail_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function network_rail_widgets_init()
{
	register_sidebar(
		array(
			'name'          => esc_html__('Sidebar', 'network-rail'),
			'id'            => 'sidebar-1',
			'description'   => esc_html__('Add widgets here.', 'network-rail'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action('widgets_init', 'network_rail_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function network_rail_scripts()
{
	wp_enqueue_style('network-rail-style', get_stylesheet_uri(), array(), _S_VERSION);
	wp_style_add_data('network-rail-style', 'rtl', 'replace');

	wp_enqueue_style('network-rail-main', get_template_directory_uri() . '/css/main.min.css', array(), '20230823');
	wp_style_add_data('network-rail-style', 'rtl', 'replace');

	wp_enqueue_script('jquery');

	wp_enqueue_script('network-rail-main', get_template_directory_uri() . '/build/index.js', array(), '20230820', true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'network_rail_scripts');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

/**
 * Advanced Custom fields
 */
require get_template_directory() . '/inc/acf.php';

/**
 * Register Custom Navigation Walker
 */
function register_navwalker()
{
	require_once get_template_directory() . '/inc/wp-bootstrap-navwalker.php';
}
add_action('after_setup_theme', 'register_navwalker');

add_image_size('service-block', 530, 230, true);
add_image_size('carousel-thumb', 680, 317, true);
add_image_size('scheme-hero', 1150, 466, true);
add_image_size('potrait-thumb', 470, 640, true);

/**
 * Move Yoast to Bottom
 */
function yoasttobottom()
{
	return 'low';
}
add_filter('wpseo_metabox_prio', 'yoasttobottom');

/**
 * Custom Exercept
 */

function network_rail_custom_excerpts($limit)
{
	return wp_trim_words(get_the_excerpt(), $limit, '');
}

/**
 * Create a shortcode to display on the footer copyright
 */
function network_rail_year_shortcode()
{
	$year = date_i18n('Y');
	return $year;
}
add_shortcode('year', 'network_rail_year_shortcode');

/* enable classic widget editor */
function network_rail_theme_support()
{
	remove_theme_support('widgets-block-editor');
}
add_action('after_setup_theme', 'network_rail_theme_support');

/* Disable Gutenberg */
add_filter('use_block_editor_for_post', '__return_false', 10);

add_action('wp_enqueue_scripts', 'network_rail_cleanse', 200);
function network_rail_cleanse()
{

	wp_dequeue_style('wp-block-library');
	// This also removes some inline CSS variables for colors since 5.9 - global-styles-inline-css
	wp_dequeue_style('global-styles');
	// since 6.1 or so, WP has been adding this nonsense
	wp_dequeue_style('classic-theme-styles');
}


add_filter('wpseo_breadcrumb_separator', function ($separator) {
	return '<span aria-hidden="true" class="px-3"><svg style="fill: currentColor" width="1em" height="1em" class="" alt="" viewBox="5 -40 31 41" version="1.1" xmlns="http://www.w3.org/2000/svg">
	<path transform="scale(0.037, -0.037)" glyph-name="arrow_right2" d="M258.867 920.473c-7.373-7.373-7.373-14.746-7.373-22.118s0-14.746 7.373-22.118l395.674-395.639c24.781-25.361 23.552-50.108 0-73.728l-395.674-395.639c-7.373-7.373-7.373-14.746-7.373-22.118s0-14.746 7.373-22.118c14.746-14.746 36.864-14.746 51.61 0l454.656 454.622c7.373 7.373 7.373 14.746 7.373 22.118s0 14.746-7.373 22.118l-454.656 454.622c-14.746 14.746-36.864 14.746-51.61 0v0z">
	</path>
</svg></span>';
});


// Add a custom column for the "Role" taxonomy to the "scheme" custom post type list
function custom_scheme_columns($columns)
{
	$new_columns = array();

	foreach ($columns as $key => $value) {
		$new_columns[$key] = $value;
		if ($key === 'title') {
			$new_columns['scheme_location'] = 'Grade';
		}
	}

	return $new_columns;
}
add_filter('manage_scheme_posts_columns', 'custom_scheme_columns');
add_filter('manage_indeed-job_posts_columns', 'custom_scheme_columns');

// Populate the custom column with the taxonomy terms
function custom_scheme_column_content($column, $post_id)
{
	if ($column == 'scheme_location') {
		$terms = get_the_terms($post_id, 'grade'); // 'location' is the taxonomy name

		if (!empty($terms)) {
			$term_names = array();
			foreach ($terms as $term) {
				$term_names[] = $term->name;
			}
			echo implode(', ', $term_names);
		} else {
			echo 'N/A'; // If there are no terms assigned
		}
	}
}
add_action('manage_scheme_posts_custom_column', 'custom_scheme_column_content', 10, 2);
add_action('manage_indeed-job_posts_custom_column', 'custom_scheme_column_content', 10, 2);



function hd_add_buttons() {
  global $pagenow;
  if(is_admin()){   
    echo '<style type="text/css">#location-adder{display: none;}</style>';
  }
}
add_action('admin_head','hd_add_buttons');

add_action('admin_head', 'admin_css');

function admin_css() {
  echo '<style>
    .acf-field.acf-field-url.acf-field-64df7f0f1a8f3 {
	display: none;
    }
  </style>';
}

/**
 * Auto-select Job Description PDF
 */

function networkrails_jd_pdf_field(){
	return 'pdf'; 
}

/** Normalise for matching (case/space tolerant) */
function networkrails_norm($s){
  $s = trim((string)$s);
  if ($s === '') return '';
  $s = mb_strtolower($s);
  return preg_replace('/\s+/u', ' ', $s);
}

/** Get a single term ID for a taxonomy on a post */
function networkrails_get_single_term_id($post_id, $tax){
  $terms = get_the_terms($post_id, $tax);
  if (is_wp_error($terms) || empty($terms)) return 0;
  return (int)$terms[0]->term_id;
}

/** Build strict match context from a source post (scheme or indeed-job) */
function networkrails_ctx_from_post($post_id){
  return [
    'title_norm' => networkrails_norm(get_the_title($post_id)),
    'grade_id'   => networkrails_get_single_term_id($post_id, 'grade'),
    'loc_id'     => networkrails_get_single_term_id($post_id, 'location'),
    'region_id'  => networkrails_get_single_term_id($post_id, 'region'),
  ];
}

/**
 * Find matching job-description ID:
 */
function networkrails_find_job_description_id_from_post($post_id){
  $ctx = networkrails_ctx_from_post($post_id);

  if (!$ctx['title_norm'] || !$ctx['grade_id'] || !$ctx['loc_id']) return 0;

	 $loc_terms = get_the_terms( $post_id, 'location' );
    if ( is_wp_error( $loc_terms ) || empty( $loc_terms ) ) {
        return 0;
    }

    $loc_ids = wp_list_pluck( $loc_terms, 'term_id' );

  // $ck = 'networkrails_jd_' . md5(implode('|', [$ctx['title_norm'], $ctx['grade_id'], $ctx['loc_id'], $ctx['region_id']]));
  // $cached = get_transient($ck);
  // if ($cached !== false) return (int)$cached;

  $q = new WP_Query([
    'post_type'      => 'job-description',
    'posts_per_page' => -1,
    'no_found_rows'  => true,
    'fields'         => 'ids',
    'tax_query'      => [
      'relation' => 'AND',
      [
        'taxonomy' => 'grade',
        'field'    => 'term_id',
        'terms'    => [$ctx['grade_id']],
      ],
      [
        'taxonomy' => 'location',
        'field'    => 'term_id',
        'terms'    => $loc_ids,
				'operator' => 'IN',
      ]
    ]
  ]);

  $match_id = 0;
  if ($q->have_posts()){
    foreach ($q->posts as $pid){
      if (networkrails_norm(get_the_title($pid)) === $ctx['title_norm']){
        $match_id = (int)$pid; break;
      }
    }
  }
  return $match_id;
}

/** Get ACF PDF (url/id) for the matched job-description */
function networkrails_get_job_description_pdf_from_post($post_id){
  $jd_id = networkrails_find_job_description_id_from_post($post_id);
  if (!$jd_id) return null;

  // Hard-coded ACF field name:
  $file = get_field('file', $jd_id);
  if (!$file) return null;

  if (is_array($file) && !empty($file['url'])){
    return ['url'=>$file['url'], 'id'=>(int)($file['ID'] ?? $file['id'] ?? 0)];
  }
  if (is_numeric($file)){
    $url = wp_get_attachment_url((int)$file);
    return $url ? ['url'=>$url, 'id'=>(int)$file] : null;
  }
  return null;
}

/** Render a download button */
function networkrails_render_job_description_download_button($post_id, $label='About this role'){
  $pdf = networkrails_get_job_description_pdf_from_post($post_id);
  if (!$pdf || empty($pdf['url'])) return;
  echo '<div class="btn-row mt-auto mb-4 pt-4"><a class="btn btn-primary text-lg px-4" href="'.esc_url($pdf['url']).'" download>'.esc_html($label).'</a></div>';
}

