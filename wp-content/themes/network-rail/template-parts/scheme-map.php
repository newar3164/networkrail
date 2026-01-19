<section class="location-maps" id="locationMaps">
	<?php
	$taxonomy = 'location';
	$locations = get_the_terms($post->ID, $taxonomy);
	?>

	<div class="acf-map text-center" data-zoom="16">
		<?php foreach ($locations as $location) :

			// Load sub field values.
			$term_id = $location->term_id;
			$location = get_field('location', $taxonomy . '_' . $term_id);

			//var_dump($location);

		?>
		<div class="marker" data-lat="<?php echo esc_attr($location['lat']); ?>"
			data-lng="<?php echo esc_attr($location['lng']); ?>">
			<h3><?php echo esc_html($title); ?></h3>
			<?php
				// Loop over segments and construct HTML.
				$address = '';
				foreach (array('street_number', 'street_name', 'city', 'state', 'post_code', 'country') as $i => $k) {
					if (isset($location[$k])) {
						$address .= sprintf('<span class="segment-%s">%s</span>, ', $k, $location[$k]);
					}
				}

				// Trim trailing comma.
				$address = trim($address, ', ');

				// Display HTML.
				echo '<p>' . $address . '.</p>';
				$map_url = 'https://www.google.com/maps/dir/?api=1&destination=' . $location['lat'] . ',' . $location['lng'];
				echo '<a class="btn btn-primary text-lg" target="_blank" href="' . esc_url($map_url) . '" rel="nopener">Get directions on Google Maps</a>';

				?>

			<p><?php echo esc_html($description); ?></p>
		</div>
		<?php endforeach; ?>
	</div>

</section>
<?php if ($locations) : ?>
<section class="text-location">

	<div class="text-location">
		<p class="d-inline-flex gap-1 mb-0">
			<a class="location-title" data-bs-toggle="collapse" href="#collapseLocations" role="button" aria-expanded="false"
				aria-controls="collapseLocations">
				see locations
			</a>
		</p>
		<div class="collapse" id="collapseLocations">
			<div class="card card-body mt-3">
				<?php
					if ($locations && !is_wp_error($locations)) {
						$address_names = array();

						foreach ($locations as $location) {
							// Load sub field values.
							$term_id = $location->term_id;
							$location = get_field('location', $taxonomy . '_' . $term_id);
							$address = '';
							foreach (array('street_number', 'street_name', 'city', 'state', 'post_code', 'country') as $i => $k) {
								if (isset($location[$k])) {
									$address .= sprintf('<span class="segment-%s">%s</span>, ', $k, $location[$k]);
								}
							}


							// Trim trailing comma.
							$address = trim($address, ', ');

							$address_names[] = $address;

							echo '<ul class="ps-4">';
							echo '<li>' . $address . '</li>';
							echo '</ul>';
						}



						//$list_locations = implode(', ', $address_names);

						//echo $list_locations;
					}
					?>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>


<style type="text/css">
.acf-map {
	width: 100%;
	height: 400px;
	border: #ccc solid 1px;
	margin: 32px 0;
}

.acf-map img {
	max-width: inherit !important;
}
</style>
<script
	src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBvKCPS1eBcFEYzNN2zXSvD1b3zdqkXxaw&callback=Function.prototype">
</script>
<script type="text/javascript">
(function($) {

	/**
	 * initMap
	 *
	 * Renders a Google Map onto the selected jQuery element
	 *
	 * @date    22/10/19
	 * @since   5.8.6
	 *
	 * @param   jQuery $el The jQuery element.
	 * @return  object The map instance.
	 */
	function initMap($el) {

		// Find marker elements within map.
		var $markers = $el.find('.marker');

		// Create gerenic map.
		var mapArgs = {
			zoom: $el.data('zoom') || 16,
			mapTypeId: google.maps.MapTypeId.ROADMAP
		};
		var map = new google.maps.Map($el[0], mapArgs);

		// Add markers.
		map.markers = [];
		$markers.each(function() {
			initMarker($(this), map);
		});

		// Center map based on markers.
		centerMap(map);

		// Return map instance.
		return map;
	}

	/**
	 * initMarker
	 *
	 * Creates a marker for the given jQuery element and map.
	 *
	 * @date    22/10/19
	 * @since   5.8.6
	 *
	 * @param   jQuery $el The jQuery element.
	 * @param   object The map instance.
	 * @return  object The marker instance.
	 */
	function initMarker($marker, map) {

		// Get position from marker.
		var lat = $marker.data('lat');
		var lng = $marker.data('lng');
		var latLng = {
			lat: parseFloat(lat),
			lng: parseFloat(lng)
		};

		// Create marker instance.
		var marker = new google.maps.Marker({
			position: latLng,
			map: map
		});

		// Append to reference for later use.
		map.markers.push(marker);

		// If marker contains HTML, add it to an infoWindow.
		if ($marker.html()) {

			// Create info window.
			var infowindow = new google.maps.InfoWindow({
				content: $marker.html()
			});

			// Show info window when marker is clicked.
			google.maps.event.addListener(marker, 'click', function() {
				infowindow.open(map, marker);
			});
		}
	}

	/**
	 * centerMap
	 *
	 * Centers the map showing all markers in view.
	 *
	 * @date    22/10/19
	 * @since   5.8.6
	 *
	 * @param   object The map instance.
	 * @return  void
	 */
	function centerMap(map) {

		// Create map boundaries from all map markers.
		var bounds = new google.maps.LatLngBounds();
		map.markers.forEach(function(marker) {
			bounds.extend({
				lat: marker.position.lat(),
				lng: marker.position.lng()
			});
		});

		// Case: Single marker.
		if (map.markers.length == 1) {
			map.setCenter(bounds.getCenter());

			// Case: Multiple markers.
		} else {
			map.fitBounds(bounds);
		}
	}

	// Render maps on page load.
	$(document).ready(function() {
		$('.acf-map').each(function() {
			var map = initMap($(this));
		});
	});

})(jQuery);
</script>