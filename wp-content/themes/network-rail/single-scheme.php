<?php

/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Network_Rail
 */

get_header();
?>

<main id="primary" class="site-main">

  <?php
  while (have_posts()) :
    the_post();

    get_template_part('template-parts/page', 'title');

  endwhile;
  ?>

  <div class="container">

    <div class="row page-row gx-0">
      <div class="col-lg-3">
        <?php get_template_part('template-parts/sidebar', 'menu');
        get_template_part('template-parts/schemes/entry', 'requirement');
        ?>
      </div>

      <div class="col-lg-9 col-xxl-7 text-xl">

      <?php
        //$primary_term_name = yoast_get_primary_term( 'sector', $post->ID );
        $currentID = get_the_ID();
        $category = get_the_terms($currentID, 'grade');

        // Get primary (Yoast) term if it is set
        $category_display = '';
        $category_slug = '';

        if (class_exists('WPSEO_Primary_Term')) {

          // Show the post's 'Primary' category, if this Yoast feature is available, & one is set
          $wpseo_primary_term = new WPSEO_Primary_Term('programme', get_the_id());
          $wpseo_primary_term = $wpseo_primary_term->get_primary_term();
          $term = get_term($wpseo_primary_term);

          if (is_wp_error($term)) {

            // Default to first category (not Yoast) if an error is returned
            $category_display = $category[0]->name;
            $category_slug = $category[0]->slug;
          } else {

            // Set variables for category_display & category_slug based on Primary Yoast Term
            $category_id = $term->term_id;
            $category_term = get_category($category_id);
            $category_display = $term->name;
            $category_slug = $term->slug;
          }
        } else {

          // Default, display the first category in WP's list of assigned categories
          $category_display = $category[0]->name;
          $category_slug = $category[0]->slug;
        }
        ?>

        <div class="program-cat my-5">
          <?php
          $sub_heading = get_field('sub_heading');
          $colour_scheme = get_field('colour_scheme');
          if ($colour_scheme == 'yellow') {
            $sector_bg_colour = 'bg-yellow';
          } elseif ($colour_scheme == 'blue') {
            $sector_bg_colour = 'bg-secondary';
          } else {
            $sector_bg_colour = 'bg-primary';
          }
          ?>
					<span
						class="h2 fw-normal mb-0 py-1 px-3 rounded-1 <?php echo $sector_bg_colour; ?> <?php echo ($colour_scheme == 'yellow' ? 'text-dark' : 'text-light'); ?>"><?php echo $category_display; ?></span>
				</div>
				<div class="title-wrapper">
					<h1 class="h2 mt-5"><?php the_title(); ?></h1>
					<?php if ($sub_heading) : ?>
					<div class="fw-normal pt-2 h3">
						<?php echo acf_esc_html($sub_heading); ?>
					</div>
					<?php endif; ?>
				</div>

        <?php if(get_field('hide_map')):?>
        <?php get_template_part('template-parts/scheme', 'map'); ?>
        <?php endif; ?>

        <?php if (get_field('text_content')) : ?>
          <div class="short-description my-5">
            <?php echo acf_esc_html(get_field('text_content')); ?>
          </div>
        <?php endif; ?>


        <?php
        while (have_posts()) :
          the_post();

          // check if the flexible content field has rows of data
          if (have_rows('content')) :

            $blockID = 0;
            $prevParents = array();

            // loop through the rows of data
            while (have_rows('content')) : the_row();

              $blockID++;
              get_template_part('template-parts/schemes/' . get_row_layout(), null, array('blockID' => $blockID));

            endwhile;

            echo parents(array(), $prevParents);

          endif;

        endwhile; // End of the loop.
        ?>
      </div>
    </div>
  </div>
</main><!-- #main -->

<?php if (get_field('hide_map') && get_field('apply_job_url')) : ?>
<!-- Modal -->
<div class="modal fade" id="confirmationModal" tabindex="-1" aria-labelledby="confirmationModalLabel"
	aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="confirmationModalLabel">Please Confirm</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<form action="<?php echo esc_url(get_field('apply_job_url')); ?>" method="post" target="_blank">
					<div class="form-check form-check-inline">
						<input class="form-check-input" type="checkbox" id="confirmDistance" value="option1">
						<label class="form-check-label" for="confirmDistance">I confirm that there is a NWR location for this role
							within 60 minutes commute of my Address/Postcode.</label>
					</div>
					<div class="form-check form-check-inline mt-4">
						<label class="form-check-label">
							<a href="#locationMaps" id="checkCommute" title="check your commute distance here"
								data-bs-dismiss="modal">Check your commute distance here</a>
						</label>
					</div>
					<div class="btn-wrap  my-4">
						<button id="applyButton" class="btn btn-primary text-xl text-white" disabled>Apply Now</button>
					</div>
				</form>
			</div>

      </div>
    </div>
  </div>
<?php endif; ?>

<div class="backtotop position-fixed d-none">
	<a href="#primary" role="button">
		<svg xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512">
			<!--! Font Awesome Free 6.4.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2023 Fonticons, Inc. -->
			<path
				d="M233.4 105.4c12.5-12.5 32.8-12.5 45.3 0l192 192c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L256 173.3 86.6 342.6c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3l192-192z" />
		</svg>
	</a>
</div>

<?php
get_footer();
