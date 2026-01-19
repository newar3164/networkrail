<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://kespoke.co.uk
 * @since             1.0.0
 * @package           Nwr_Amberjack_Feed
 *
 * @wordpress-plugin
 * Plugin Name:       NWR Amberjack API Feed Downloader
 * Plugin URI:        https://kespoke.co.uk
 * Description:       Plugin which downloads the NWR/Amberjack Jobs Feed.
 * Version:           1.0.0
 * Author:            Kespoke
 * Author URI:        https://kespoke.co.uk
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       nwr-amberjack-feed
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'NWR_AMBERJACK_FEED_VERSION', '1.0.0' );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-nwr-amberjack-feed-activator.php
 */
function activate_ey_amberjack_feed() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-nwr-amberjack-feed-activator.php';
	Nwr_Amberjack_Feed_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-nwr-amberjack-feed-deactivator.php
 */
function deactivate_ey_amberjack_feed() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-nwr-amberjack-feed-deactivator.php';
	Nwr_Amberjack_Feed_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_ey_amberjack_feed' );
register_deactivation_hook( __FILE__, 'deactivate_ey_amberjack_feed' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-nwr-amberjack-feed.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function map_locations() {


    global $wpdb;

    $args = array(
        'taxonomy' => 'location',
        'hide_empty' => false, // This is the key to include unused terms
    );
    $locations = get_terms($args);

    foreach ($locations as $location) {
            // Check if location data exists for the term ID
            $count = $wpdb->get_var("SELECT COUNT(*) FROM wp_termmeta WHERE meta_key = 'location' AND term_id = {$location->term_id}");

            if ($count == 0) {

                if ($location->name) {
                    // Call Google Maps API to get lat and lng
                    $geocode_url = 'https://maps.googleapis.com/maps/api/geocode/json?address=' . urlencode($location->name) . '&key=AIzaSyAovC5zmsVqS-TH8a8l5dpZZ3UiQ65dnho';
                    $geocode_response = wp_remote_get($geocode_url);

                    if (!is_wp_error($geocode_response)) {
                        $geocode_data = json_decode($geocode_response['body'], true);

                        if ($geocode_data['status'] == 'OK') {
                            $lat = $geocode_data['results'][0]['geometry']['location']['lat'];
                            $lng = $geocode_data['results'][0]['geometry']['location']['lng'];

                            // Extract additional details from Google Maps API response
                            $address = $geocode_data['results'][0]['formatted_address'];
                            $place_id = $geocode_data['results'][0]['place_id'];
                            $name = $geocode_data['results'][0]['address_components'][0]['long_name']; // Adjust index as needed
                            $city = $geocode_data['results'][0]['address_components'][1]['long_name']; // Adjust index as needed
                            $state = $geocode_data['results'][0]['address_components'][2]['long_name']; // Adjust index as needed
                            $country = $geocode_data['results'][0]['address_components'][3]['long_name']; // Adjust index as needed
                            $country_short = $geocode_data['results'][0]['address_components'][3]['short_name']; // Adjust index as needed

                            // Determine zoom level based on your requirements (e.g., default to 12)
                            $zoom = 12;

                            // Format data for ACF 'location' field
                            $acf_location_data = array(
                                'lat' => $lat,
                                'lng' => $lng,
                                'address' => $address,
                                'zoom' => $zoom,
                                'place_id' => $place_id,
                                'name' => $name,
                                'city' => $city,
                                'state' => $state,
                                'country' => $country,
                                'country_short' => $country_short,
                            );

                            $data = array(
                                'term_id' => $location->term_id,
                                'meta_key' => 'location',
                                'meta_value' => serialize($acf_location_data)
                            );

                            // Insert data into the database
                            $wpdb->insert('wp_termmeta', $data, $format = null);

                            $data2 = array(
                                'term_id' => $location->term_id,
                                'meta_key' => '_location',
                                'meta_value' => 'field_669e58e2a242b'
                            );

                            // Insert data into the database
                            $wpdb->insert('wp_termmeta', $data2, $format = null);

                            error_log("Location updated: $location->name ");
                        } else {
                            error_log("Geocoding error for $location->name: " . $geocode_data['status']);
                        }
                    } else {
                        error_log("API request error for $location->name");
                    }
                } else {
                    error_log("Location address not found for $location->name");
                }

            } else {
                error_log("Location data already exists for $location->name");
            }

        }

}

function pull_and_save_feed() {

    // Get the token
    $token = get_token();

    if (!$token) {
        echo 'Failed to obtain the token.';
        return;
    }

    $url = 'https://networkrailapi.ambertrack.co.uk/api/v1/OpenRolesEx';

    $args = array(
        'headers' => array(
            'Authorization' => 'Bearer ' . $token,
        ),
    );

    // Send the GET request to pull down the feed
    $response = wp_remote_get($url, $args);

    if (is_wp_error($response)) {
        // Error handling if the request fails
        error_log('Error while pulling down the feed: ' . $response->get_error_message());
        echo 'Failed to pull down the feed.';
        return;
    }

    // Check if the request was successful (status code 200)
    if (wp_remote_retrieve_response_code($response) === 200) {
        $feed = wp_remote_retrieve_body($response);

        //convert json to array
        $decoded = json_decode($feed, true);

        $intakeUrl = '';
        $mapTaxonomies = array(
            'Vacancy Details Role' => 'grade', //
	        'Vacancy Details Region' => 'region',
            'Vacancy Details Depot Location' => 'location', //
        );

        //get array of all ids in post type
        $args = array(
            'post_type' => 'scheme',
            'posts_per_page' => -1,
            'fields' => 'ids',
        );
        $jobs = get_posts($args);

        $newArray = array();
        $i = 0;

        foreach($decoded as $top) {
            foreach($top as $key => $value) {
                if($key == 'IntakeUrl') {
                    $intakeUrl = $value;
                }
                if($key == 'Roles' && $intakeUrl == 'https://networkrailcandidate.ambertrack.global/signaller2026/Login.aspx') {
			
                    foreach($value as $role) {
                        //check if a taxonomy exists
                        foreach($mapTaxonomies as $feed => $taxonomy) {
                            if(isset($role[$feed]) && !term_exists($role[$feed], $taxonomy)) {
                                //add term to taxonomy
                                wp_insert_term(replacements($role[$feed]), $taxonomy);
                            }
                        }
                        if(isset($role['Vacancy Details Depot Location'])) {
                            $locationId = get_term_by('name', $role['Vacancy Details Depot Location'], 'location')->term_id;
                            $newArray[$i]['roles'][$role['Vacancy Details Grade']][$role['Vacancy Details Region']][$role['Vacancy Details Role']]['locations'][$locationId] = $role['Vacancy Details Additional'];
                        }
                    }
                }
            }
        }

        error_log(serialize($newArray));

        foreach($newArray as $row) {
            foreach($row['roles'] as $grade => $a) {
                foreach($a as $region => $b) {
			        foreach($b as $role => $locations) {
                        foreach($locations['locations'] as $location => $additional) {
                            //query to check if post exists
                            $args = array(
                                'post_type' => 'scheme',
                                'title_filter' => sanitize_title($grade),
                                'title_filter_relation' => 'AND',
                                'post_status' => 'any',
                                'tax_query' => array(
                                    'relation' => 'AND',
                                    array(
                                        'taxonomy' => 'grade',
                                        'field' => 'slug',
                                        'terms' => sanitize_title(replacements($role)),
                                    ),
                                    array(
                                        'taxonomy' => 'region',
                                        'field' => 'slug',
                                        'terms' => sanitize_title($region),
                                    ),
                                    array(
                                        'taxonomy' => 'location',
                                        'field' => 'id',
                                        'terms' => $location,
                                    )
                                ),
                            );
                            $query = new WP_Query($args);

                            if($query && isset($query->post)) {
                                //set post to published
                                $post_id = $query->post->ID;
                                wp_update_post(array(
                                    'ID' => $post_id,
                                    'post_status' => 'publish',
                                ));
                                //wp_set_post_terms($post_id, $locations, 'location');
                                //wp_set_object_terms($post_id, $locations['locations'], 'location');
                                update_post_meta($post_id, 'additional', $additional);
                                //remove post id from array
                                $jobs = array_diff($jobs, array($post_id));
                            } else {

                                error_log('adding... scheme');

                                $args = array(
                                    'post_title' => strtoupper(sanitize_title($grade)),
                                    'post_status' => 'publish',
                                    'post_type' => 'scheme'
                                );
                                $post_id = wp_insert_post($args);
                                wp_set_object_terms($post_id, sanitize_title(replacements($role)), 'grade');
                                wp_set_object_terms($post_id, sanitize_title($region), 'region');
                                wp_set_object_terms($post_id, $location, 'location');
                                update_post_meta($post_id, 'apply_job_url', 'https://networkrailcandidate.ambertrack.global/signaller2026/CandidateLogin.aspx'); //also update single-indeed-job.php
                                update_post_meta($post_id, 'button_type', 'applynow');
                                update_post_meta($post_id, 'additional', $additional);

                                error_log('added ...' . $post_id);

                            }
                        }
		    }
                }
            }
        }

        //check if any posts are left in the array
        if(!empty($jobs)) {
            //set posts to draft
            foreach($jobs as $job) {
                wp_update_post(array(
                    'ID' => $job,
                    'post_status' => 'draft',
                ));
            }
        }

        indeedJobs($decoded);

    } else {
        error_log('Failed to pull down the feed. Status code: ' . wp_remote_retrieve_response_code($response));
        echo 'Failed to pull down the feed.';
    }

	map_locations();
}

function indeedJobs($decoded) {

    $intakeUrl = '';

    //get array of all ids in post type
    $args = array(
        'post_type' => 'indeed-job',
        'posts_per_page' => -1,
        'fields' => 'ids',
    );
    $jobs = get_posts($args);

    $newArray = array();
    $i = 0;

    foreach($decoded as $top) {
        foreach($top as $key => $value) {
            if($key == 'IntakeUrl') {
                $intakeUrl = $value;
            }
            if($key == 'Roles' && $intakeUrl == 'https://networkrailcandidate.ambertrack.global/signaller2026/Login.aspx') {
                foreach($value as $role) {
                    if(isset($role['Vacancy Details Depot Location'])) {
                        $locationId = get_term_by('name', $role['Vacancy Details Depot Location'], 'location')->term_id;
                        $newArray[$i]['roles'][$role['Vacancy Details Grade']][$role['Vacancy Details Region']][$role['Vacancy Details Role']]['locations'][] = $locationId;
                    }
                }
            }
        }
    }

    foreach($newArray as $row) {
        foreach($row['roles'] as $grade => $a) {
            foreach($a as $region => $b) {
                foreach($b as $role => $locations) {

                    //query to check if post exists
                    $args = array(
                        'post_type' => 'indeed-job',
                        'title_filter' => sanitize_title($grade),
                        'title_filter_relation' => 'AND',
                        'post_status' => 'any',
                        'tax_query' => array(
                            'relation' => 'AND',
                            array(
                                'taxonomy' => 'grade',
                                'field' => 'slug',
                                'terms' => sanitize_title(replacements($role)),
                            ),
                            array(
                                'taxonomy' => 'region',
                                'field' => 'slug',
                                'terms' => sanitize_title($region),
                            ),
                        ),
                    );
                    $query = new WP_Query($args);
                    if($query && isset($query->post)) {
                        //set post to published
                        $post_id = $query->post->ID;
                        wp_update_post(array(
                            'ID' => $post_id,
                            'post_status' => 'publish',
                        ));
                        wp_set_object_terms($post_id, sanitize_title($region), 'region');
                        wp_set_object_terms($post_id, $locations['locations'], 'location');
                        //remove post id from array
                        $jobs = array_diff($jobs, array($post_id));
                    } else {
                        error_log("can't find indeed job");
                    }

                }
            }
        }
    }

    //check if any posts are left in the array
    if(!empty($jobs)) {
        //set posts to draft
        foreach($jobs as $job) {
            wp_update_post(array(
                'ID' => $job,
                'post_status' => 'draft',
            ));
        }
    }

}

function replacements($string) {

	$replacements = [
		'ECRO' => 'Electrical Control Room Operators'
	];
	
	if(isset($replacements[$string])) {
		return $replacements[$string];
	}
	
	return $string;

}

// Schedule the recurring event to run every hour
function schedule_pull_and_save_feed() {
    if (!wp_next_scheduled('pull_and_save_feed_event')) {
        // Schedule the event to run every hour (3600 seconds)
        wp_schedule_event(time(), 'hourly', 'pull_and_save_feed_event');
    }
}

// Hook the scheduling function to the 'init' action (runs once when WordPress loads)
add_action('init', 'schedule_pull_and_save_feed');

// Hook the pull_and_save_feed() function to the scheduled event
add_action('pull_and_save_feed_event', 'pull_and_save_feed');

//
function get_token() {
    $url = 'https://networkrailapi.ambertrack.co.uk/token';

    // The payload for the token request
    $payload = array(
        'grant_type' => 'password',
        'username' => 'NetworkRailPortalWebAPIUser',
        'password' => 'presIbLesHionMoNApAc'
    );

    $args = array(
        'body' => $payload,
    );

    // Send the POST request to obtain the token
    $response = wp_remote_post($url, $args);

    if (is_wp_error($response)) {
        // Error handling if the request fails
        error_log('Error while requesting the token: ' . $response->get_error_message());
        return null;
    }

    // Check if the request was successful (status code 200)
    if (wp_remote_retrieve_response_code($response) === 200) {
        $response_body = wp_remote_retrieve_body($response);
        $response_data = json_decode($response_body, true);

        // Extract the token from the response
        $token = isset($response_data['access_token']) ? $response_data['access_token'] : null;
        return $token;
    } else {
        error_log('Failed to obtain the token. Status code: ' . wp_remote_retrieve_response_code($response));
        return null;
    }
}

add_filter( 'posts_where', 'title_filter', 10, 2 );

function title_filter( $where, $wp_query ){
 global $wpdb;
 if( $search_term = $wp_query->get( 'title_filter' ) ) :
 //$search_term = $wpdb->esc_like( $search_term );
 //$title_filter_relation = ( strtoupper( $wp_query->get( 'title_filter_relation' ) ) == 'OR' ? 'OR' : 'AND' );
 $where .= " AND " . $wpdb->posts . ".post_title = '" . $search_term . "'";
 endif;
 return $where;
}
