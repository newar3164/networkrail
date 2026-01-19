<?php

/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package Network_Rail
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function network_rail_body_classes($classes)
{
	// Adds a class of hfeed to non-singular pages.
	if (!is_singular()) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if (!is_active_sidebar('sidebar-1')) {
		$classes[] = 'no-sidebar';
	}

	return $classes;
}
add_filter('body_class', 'network_rail_body_classes');

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function network_rail_pingback_header()
{
	if (is_singular() && pings_open()) {
		printf('<link rel="pingback" href="%s">', esc_url(get_bloginfo('pingback_url')));
	}
}
add_action('wp_head', 'network_rail_pingback_header');


/* enqueue ajax files */
add_action('wp_enqueue_scripts', 'enqueue_ey_ajax_scripts');
function enqueue_ey_ajax_scripts()
{
	wp_register_script('search-js', get_bloginfo('template_url') . '/js/search.js', array('jquery'), '20250817', true);
	wp_localize_script('search-js', 'ajax_params', array('ajax_url' => admin_url('admin-ajax.php')));
	wp_enqueue_script('search-js');
}

//add ajax actions
add_action('wp_ajax_search_filter', 'ajax_search_filter');
add_action('wp_ajax_nopriv_search_filter', 'ajax_search_filter');
add_action('wp_ajax_update_map', 'update_map');
add_action('wp_ajax_nopriv_update_map', 'update_map');

// Function to fetch latitude and longitude for a given postcode
function fetch_lat_lng_for_postcode($postcode) {
	// Check if coordinates are cached in transient
	$coords_key = 'postcode_coords_' . md5($postcode); 
	$cached_coords = get_transient($coords_key);

	if ($cached_coords !== false && $cached_coords !== NULL) {
			//var_dump($cached_coords);
			return $cached_coords;
	}

	$coords = networkrail_get_lat_and_lng($postcode);
	
	set_transient($coords_key, $coords, 86400);

	return $coords;
}


function load_roles()
{
	$query_data = $_GET;

	$query_data['jobs'] = explode('&', $query_data['jobs']);
	$jobs = array();
	foreach ($query_data['jobs'] as $data) {
		if (strstr($data, "[]=")) {
			list($cat, $id) = explode('[]=', $data);
			$jobs[$cat][] = $id;
		}
	}

	$selected_term_names = array();

	if ($jobs && count($jobs) > 0) {
		$tax_query = array(
			'relation' => 'AND'
		);

		foreach ($jobs as $key => $values) {
			$tax_query[] = array(
				'taxonomy' => $key,
				'terms' => $values
			);

			$term_objects = get_terms(array('taxonomy' => $key, 'include' => $values));
			foreach ($term_objects as $term_object) {
				$selected_term_names[] = $term_object->name;
			}
		}
	} else {
		$tax_query = false;
	}

	$search_value = ($query_data['searchText']) ? strtolower(trim($query_data['searchText'])) : false;
	$postcode = isset($query_data['postCode']) ? urldecode($_GET['postCode']) : '';

	$paged = (isset($query_data['paged'])) ? intval($query_data['paged']) : 1;

	$terms_args = array(
		'post_type' => 'scheme',
		's' => $search_value,
		'posts_per_page' => -1,
		'post_status' => 'publish',
		'tax_query' => $tax_query,
		'paged' => $paged
	);
	$query_terms_loop = new WP_Query($terms_args);
	echo '<div class="terms-container">';
	while ($query_terms_loop->have_posts()) : $query_terms_loop->the_post();
		echo get_template_part('template-parts/search/term-ids');
	endwhile;
	echo '</div>';
	wp_reset_postdata();

	/* get post ids below 15 miles when postcode search */
	$postcode_postids = array();
	if($postcode != '') {
		$postcode_args = array(
			'post_type' => 'scheme',
			's' => $search_value,
			'posts_per_page' => -1,
			'post_status' => 'publish',
			'tax_query' => $tax_query,
			'paged' => $paged
		);
		$query_postcode_loop = new WP_Query($postcode_args);

		$origin_coords = fetch_lat_lng_for_postcode($postcode);
		$lat1 = $origin_coords["lat"];
		$lng1 = $origin_coords["lng"];

		while ($query_postcode_loop->have_posts()) : $query_postcode_loop->the_post();

				$post_terms = wp_get_post_terms(get_the_ID(), 'location');

				foreach ($post_terms as $location) {
					$termid = $location->term_id;
					$location_data = get_field('location', 'location_' . $termid);



					if (!empty($location_data) && isset($location_data['lat']) && isset($location_data['lng'])) {
						// Calculate distance between location and postcode
						$distance = networkrail_get_distance($lat1, $lng1, $location_data['lat'], $location_data['lng'], 'Miles');

						// Filter locations within 15 miles
						if ($distance <= 15) {
							$postcode_postids[] = get_the_ID();
						}
					}
			}
		endwhile;
		wp_reset_postdata();
	}

	$args = array(
		'post_type' => 'scheme',
		's' => $search_value,
		'posts_per_page' => 12,
		'post_status' => 'publish',
		'tax_query' => $tax_query,
		'paged' => $paged,
		'order' => 'ASC',
		'orderby' => 'title'
	);

	// check if there are any postids on query
	if (!empty($postcode_postids)) {
    $args['post__in'] = $postcode_postids;
	} else {
			if ($postcode != '') {
					$args['post__in'] = array(0); 
			}
	}

	$query_loop = new WP_Query($args);
	//echo "Last SQL-Query: {$query_loop->request}";

	if ($query_loop->have_posts()) {

		// Calculate the total number of pages based on the WP_Query object
		$total_pages = $query_loop->max_num_pages;

		// Set the "X-WP-TotalPages" header in the response
		header('X-WP-TotalPages: ' . $total_pages);

		$postcode_results = false;
		if ($paged == 1) {
			if (!empty($selected_term_names)) {
				$selected_term_name = implode(', ', $selected_term_names);
				echo '<h2 class="mb-4 searchtitle">All ' . esc_html($selected_term_name) . ' Vacancies</h2>';
			} else {
				echo '<h2 class="mb-4 searchtitle">All Vacancies</h2>'; // Default if no terms selected
			}
		}

		echo '<div class="row g-4">';

		$i = 0;
		while ($query_loop->have_posts()) : $query_loop->the_post();

				echo get_template_part('template-parts/search/content-scheme', null, array('i' => $i));

			$i++;
		endwhile;

		echo '</div>';


	} else {
		/* echo '<div class="col-xs-12 clearfix">
						<div class="results-data">
							<div class="total-results">
								<h3 class="mb-4">Sorry, there are currently no roles open;</h3>

								<p>To find out when something is available <a href="https://form.typeform.com/to/PXwF2BXC" target="_blank" class="text-dark">Click Here</a> to express an interest.</p>

								<p>Or try changing your search criteria.</p>
							</div>
						</div>
					</div>'; */
	}
	wp_reset_postdata();

	if ($total_pages > $paged) {
		echo '<div class="text-center">
			<button class="btn btn-outline-secondary load-more-button">Load More</button>
		</div>';
	}

	/* echo '
		<section class="call-to-action bg-gray p-4 p-lg-5 my-5">

		<div class="row g-4 g-lg-5 justify-content-center align-items-center">
			<div class=" col-auto 
			">
							<h2 class="mb-0 fw-normal">Cant find a role near you?</h2>
				
					<p class="text-xl pt-3">Register your interest to be notified when we open new roles in your location.</p>
						</div>
			<div class=" col-auto">
							<a class="btn btn-primary" href="https://form.typeform.com/to/PXwF2BXC?typeform-source=wordpress-823336-4361362.cloudwaysapps.com" target="_black">Register your interest</a>
						</div>
		</div>
	
		</section>
		'; */
}

function update_map()
{
	$query_data = $_GET;
	$term_id = isset($query_data['term_id']) ? $query_data['term_id'] : '';
	$postcode = isset($query_data['postCode']) ? urldecode($_GET['postCode']) : '';


	// Convert postcode to latitude and longitude
	// $postcode_coords = networkrail_get_lat_and_lng($postcode);
	// $postcode_lat = $postcode_coords["lat"];
	// $postcode_lng = $postcode_coords["lng"];


	$tax_query = false;

	if (!empty($term_id)) {
		$tax_query = array(
			array(
				'taxonomy' => 'grade',
				'field' => 'id',
				'terms' => $term_id,
			),
		);
	}

	$args = array(
		'post_type' => 'scheme',
		'posts_per_page' => -1,
		'post_status' => 'publish',
		'tax_query' => $tax_query,
	);

	$query = new WP_Query($args);

	$post_ids = array();

	if($postcode != '') {
		$origin_coords = fetch_lat_lng_for_postcode($postcode);
		$lat1 = $origin_coords["lat"];
		$lng1 = $origin_coords["lng"];
	}


	if ($query->have_posts()) {
		while ($query->have_posts()) : $query->the_post();

			if ($postcode != '') {

				$post_terms = wp_get_post_terms(get_the_ID(), 'location');

				//$post_ids[] = get_the_ID();

				foreach ($post_terms as $location) {
					$termid = $location->term_id;
					$location_data = get_field('location', 'location_' . $termid);



					if (!empty($location_data) && isset($location_data['lat']) && isset($location_data['lng'])) {
						// Calculate distance between location and postcode
						$distance = networkrail_get_distance($lat1, $lng1, $location_data['lat'], $location_data['lng'], 'Miles');

						// Filter locations within 15 miles
						if ($distance <= 15) {
							$post_ids[] = get_the_ID();
						}
					}
				}
			} else {
				$post_ids[] = get_the_ID();
			}

		endwhile;
		wp_reset_postdata();
	}

	generate_map_html($post_ids, $term_id);


	$map_html = ob_get_clean();

	echo $map_html;
}



//Search Filter Results
function ajax_search_filter()
{

	load_roles();
	//update_map();

	die();
}

function generate_map_html($post_ids, $termid)
{

	$taxonomy = 'location';
	$markers = array();
	//ob_start();

	if (!empty($post_ids)) {
?>
<?php foreach ($post_ids as $post_id) {
			$post_terms = wp_get_post_terms($post_id, $taxonomy);

			foreach ($post_terms as $location) {
				$term_id = $location->term_id;
				$location_data = get_field('location', $taxonomy . '_' . $term_id);

				if (!empty($location_data) && isset($location_data['lat']) && isset($location_data['lng'])) {
					
					$existing_marker = array_search(array($location_data['lat'], $location_data['lng']), $markers, true);

					if ($existing_marker !== false) {
					  $count = 0;
					  foreach ($markers as $marker) {
					    $tolerance = 0.0010;
					      if (abs($marker[0] - $location_data['lat']) < $tolerance && abs($marker[1] - $location_data['lng']) < $tolerance) {
					        $count++;
					      }
					  }
					  $location_data['lat'] += 0.0002 * $count; 
					  $location_data['lng'] += 0.0004 * $count; 
					}
					
					$markers[] = array($location_data['lat'], $location_data['lng']);
					// Get post title based on post ID
					$post_title = get_the_title($post_id);

					// Get term name based on term ID
					//$term_name = get_term($term_id, 'grade')->name;
					$grade_terms = wp_get_post_terms($post_id, 'grade');

					$term_name = $grade_terms[0]->name;
					

		?>
<div class="marker d-none" data-lat="<?php echo esc_attr($location_data['lat']); ?>"
	data-lng="<?php echo esc_attr($location_data['lng']); ?>">
	<div class="text-start">
	
		<?php if ($term_name) : ?>
		<h3><?php echo esc_html($term_name); ?></h3>
		<?php endif; ?>

		<p class="mb-3" style="line-height: 1.5;">Role: <span class="fw-bold"><?php echo esc_html($post_title); ?></span>
		</p>

		<?php
							$region = get_the_terms($post_id, 'region');
							$location = get_the_terms($post_id, 'location');
							$button_type = get_field('button_type', $post_id);
							$apply_link = get_field('apply_job_url', $post_id);
							?>

		<div class="row gx-0 align-items-center">
			<div class="col-7">
				<?php if ($region || $location) : ?>
				<p style="font-size: 12px; line-height: 1.5;">
					Route: <span class="fw-bold"><?php echo  $region[0]->name; ?></span> <br />
					Location: <span class="fw-bold"><?php echo  $location[0]->name; ?></span><br/>
                    Specific location: <span class="fw-bold"><?php echo get_field('additional', $post_id); ?></span><br/>
				</p>
				<?php endif; ?>
			</div>

			<div class="col-5 text-end">
				<?php if ($apply_link) : ?>
				<a class="btn btn-secondary rounded-pill px-2" target="_blank" href="<?php echo esc_url($apply_link ); ?>"
					style="font-size: 12px;">
					<?php echo ($button_type == 'applynow' ? 'Apply Now' : 'Register Interest'); ?>
				</a>
				<?php endif; ?>
			</div>
		</div>
	</div>

</div>
<?php
				}
			}
		} ?>
<?php
	} else {
		echo '<p>No map data available for the selected role.</p>';
	}

	//return ob_get_clean();
}


// returns longitude and latitude from a location
function networkrail_get_lat_and_lng($origin)
{
	//$api_key = "AIzaSyAkfXU1NRhUW5fNY4ggxbgVhvOMbBtseUE";
	$api_key = "AIzaSyAovC5zmsVqS-TH8a8l5dpZZ3UiQ65dnho";
	$url =
		"https://maps.googleapis.com/maps/api/geocode/json?address=" .
		urlencode($origin) .
		"&key=" .
		$api_key;
	$result_string = file_get_contents($url);
	$result = json_decode($result_string, true);
	$result1[] = $result["results"][0];
	$result2[] = $result1[0]["geometry"];
	$result3[] = $result2[0]["location"];
	return $result3[0];
}

// returns distance between two locations
function networkrail_get_distance(
	$origin_lat,
	$origin_lng,
	$address_lat,
	$address_lng,
	$unit
) {
	// get lat and lng from provided location
	//$origin_coords = networkrail_get_lat_and_lng($origin);
	$lat1 = $origin_lat;
	$lng1 = $origin_lng;

	// get lat and lng from the address field on the custom post type
	$lat2 = $address_lat;
	$lng2 = $address_lng;

	// calculate distance between locations
	$theta = $lng1 - $lng2;
	$dist =
		sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +
		cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
	$dist = acos($dist);
	$dist = rad2deg($dist);
	$miles = $dist * 60 * 1.1515;
	$unit = strtoupper($unit);

	// adjust calculation depending on unit
	if ($unit == "K") {
		return $miles * 1.609344;
	} elseif ($unit == "N") {
		return $miles * 0.8684;
	} else {
		return $miles;
	}
}