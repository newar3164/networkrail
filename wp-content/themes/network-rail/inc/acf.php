<?php


/* ACF Flexible Content */
function parents($parents, $prevParents = array())
{

	//Are current parents and previous parents different?
	if ($parents != $prevParents) {

		//Setup variables we'll need
		$return = '';
		$parentsCopy = $parents;
		$parentsCount = count($parents);
		$prevParentsCount = count($prevParents);

		//If we had more previous parents than current, we need to close some of the previous
		if ($prevParentsCount > $parentsCount) {

			//Loop through previous parents until that count matches current parents
			for ($prevParentsCount; $prevParentsCount > $parentsCount; $prevParentsCount--) {
				if ($prevParentsCount != $parentsCount) {
					$return .= '</div>';
					unset($prevParents[$prevParentsCount - 1]);
				} else {
					break;
				}
			}
		} else if ($parentsCount > $prevParentsCount && $prevParentsCount > 0) {
			//If current parents is greater than previous, and previous is more than 0...

			//We need to loop through current parents and unset some until the counts match
			for ($parentsCount; $parentsCount > $prevParentsCount; $parentsCount--) {
				if ($prevParentsCount != $parentsCount) {
					unset($parents[$parentsCount - 1]);
				} else {
					$parentsCount--;
					break;
				}
			}
		}

		//Now that the counts match do current and previous match?
		if ($parents != $prevParents) {

			//If not we need to loop through and close previous parents until they do match
			for ($prevParentsCount; $prevParentsCount > 0; $prevParentsCount--) {
				$return .= '</div>';
				unset($prevParents[$prevParentsCount - 1]);
				unset($parents[$prevParentsCount - 1]);
				if ($parents == $prevParents) {
					$prevParentsCount--;
					break;
				}
			}
		}

		//Now that all the neccesary previous parents have been closed, go back through the current parents and open the neccesary ones
		for ($parentsPosition = $prevParentsCount + 1; count($parentsCopy) >= $parentsPosition; $parentsPosition++) {
			$return .= '<div class="' . $parentsCopy[$parentsPosition - 1] . '">';
		}

		return $return;
	} else {

		return false;
	}
}

add_filter('acf/settings/save_json', 'ey_acf_json_save_point');

function ey_acf_json_save_point($path)
{

	// update path
	$path = get_stylesheet_directory() . '/inc/acf';


	// return
	return $path;
}


function network_rail_acf_google_map_api($api)
{
	$api['key'] = 'AIzaSyAAgQt-Qm55gSASzUERkmRp571nO8KYC5s';
	return $api;
}
add_filter('acf/fields/google_map/api', 'network_rail_acf_google_map_api');


// remove draft from selection option
add_filter('acf/fields/relationship/query/name=select_schemes', 'relationship_options_filter', 10, 3);

function relationship_options_filter($options, $field, $the_post) {
  
  $options['post_status'] = array('publish');
  
  return $options;
}
