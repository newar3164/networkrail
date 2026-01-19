<?php

global $wp;

//$primary_term_name = yoast_get_primary_term( 'role', $post->ID );
$currentID = get_the_ID();
$category = get_the_terms($currentID, 'grade' );

// Get primary (Yoast) term if it is set
$category_display = '';
$category_term_id = '';

if ( class_exists('WPSEO_Primary_Term') ) {

     // Show the post's 'Primary' category, if this Yoast feature is available, & one is set
	$wpseo_primary_term = new WPSEO_Primary_Term( 'category', get_the_id() );
	$wpseo_primary_term = $wpseo_primary_term->get_primary_term();
	$term = get_term( $wpseo_primary_term );

     if ( is_wp_error( $term ) ) {

          // Default to first category (not Yoast) if an error is returned
          $category_display = $category[0]->name;
          $category_term_id = $category[0]->term_id;

     } else {

          // Set variables for category_display & category_term_id based on Primary Yoast Term
          $category_id = $term->term_id;
          $category_term = get_category($category_id);
          $category_display = $term->name;
          $category_term_id = $term->term_id;

     }

} else {

     // Default, display the first category in WP's list of assigned categories
     $category_display = $category[0]->name;
     $category_term_id = $category[0]->term_id;

}

/* get custom fields */
$colour_scheme = get_field('colour_scheme', 'grade_'.$category_term_id );
if($colour_scheme == 'yellow') {
	$sector_bg_colour = 'bg-yellow';
} elseif($colour_scheme == 'blue'){
	$sector_bg_colour = 'bg-secondary';
} else {
	$sector_bg_colour = 'bg-primary';
}

if($category_display == 'Level 3 Rail Infrastructure Operations') {
    $sector_bg_colour = 'bg-light-blue';
}
?>
<div class="col-lg-4 mb-4">
	<div class="scheme-block bg-gray d-flex flex-wrap flex-column h-100">
		<div class="image-wrap mb-3 position-relative">
			<!-- <a href="<?php the_permalink(); ?>" class="text-decoration-none"> -->
				<?php if(has_post_thumbnail()) {
			//the_post_thumbnail('service-block', array('class' => 'img-fluid'));
		}
		
		?>
				<h4
					class="fw-normal <?php echo $sector_bg_colour; ?> <?php echo ($colour_scheme == 'yellow' ? 'text-dark' : ''); ?>">
					<?php echo $category_display; ?></h4>
			<!-- </a> -->
		</div>
		<div class="content-wrap mb-4 px-4">
			<!-- <a href="<?php the_permalink(); ?>" class="text-decoration-none text-dark"> -->
				<h3 class="mb-4 "><span class="fw-normal">Grade:</span> <?php the_title(); ?></h3>

				<?php 
					$region = get_the_terms($currentID, 'region' );
					$location = get_the_terms($currentID, 'location' );
					$button_type = get_field('button_type');
					$apply_link = get_field('apply_job_url');
				?>
				<?php if($region || $location): ?>
				<p>
					Route: <span class="fw-bold"><?php echo  $region[0]->name; ?></span> <br />
                    Location: <span class="fw-bold"><?php echo  $location[0]->name; ?></span><br/>
                    Specific location: <span class="fw-bold"><?php echo get_field('additional'); ?></span><br/>
				</p>
				<?php endif; ?>
			<!-- </a> -->
		</div>

		<?php if ($apply_link) : ?>
				<div class="btn-row mt-auto mb-4 px-4">
					<div class="col-lg-12 text-end">
                        <?php /* if(get_field('about_this_role_link', $category[0]->taxonomy . '_' . $category[0]->term_id) && home_url( add_query_arg( array(), $wp->request ) ) . '/' != get_field('about_this_role_link', $category[0]->taxonomy . '_' . $category[0]->term_id)) { ?>
                        <a href="<?php echo get_field('about_this_role_link', $category[0]->taxonomy . '_' . $category[0]->term_id); ?>" class="me-3">About this role</a>
                        <?php } */ ?>
						<?php
							$pdf = networkrails_get_job_description_pdf_from_post($currentID);
							if ($pdf){
								echo '<a class="me-3" href="'.esc_url($pdf['url']).'" download>About this role</a>';
							}
						?>
						<a class="btn btn-secondary text-lg px-4" target="_blank" href="<?php echo esc_url($apply_link); ?>">
							<?php echo ($button_type == 'applynow' ? 'Apply Now' : 'Register Interest'); ?>
						</a>
					</div>
				</div>
		<?php endif; ?>
	</div>
</div>