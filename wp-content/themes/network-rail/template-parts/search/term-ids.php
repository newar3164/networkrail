<?php

//$programmes = get_the_terms($post->ID, 'programme');
$roles = get_terms(array('taxonomy' => 'grade', 'fields' => 'ids'));


 $term_ids = [];
//$term_ids = array_merge(array_column($programmes, 'term_id'), array_column($business_areas, 'term_id'), array_column($locations, 'term_id'), array_column($sub_business_areas, 'term_id'));
// if (!empty($programmes)) {
// 	$term_ids = array_merge($term_ids, array_column($programmes, 'term_id'));
// }
if (!empty($roles)) {
    $term_ids = $roles;
}

?>



<div class="row" data-term-ids="<?php echo implode(',', $term_ids); ?>"></div>