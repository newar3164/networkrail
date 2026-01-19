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

		<div class="page-row mt-5 mb-5">

			<?php
            while (have_posts()) :
                the_post(); ?>


			<div class="scheme-block bg-gray row h-100">

				<div class="col-lg-8">
					<div class="content-wrap mb-4 px-4 mt-4">
						<?php
							$region = get_the_terms(get_the_ID(), 'region');
							$location = get_the_terms(get_the_ID(), 'location');
							$location_param = isset($_GET['location']) ? sanitize_text_field(wp_unslash($_GET['location'])) : '';
							// Filter locations based on URL parameter
							if ($location && !is_wp_error($location)) {

									if (!empty($location_param)) {
											$filtered_locations = [];

											foreach ($location as $location_term) {

													if (
															$location_term->slug === $location_param
													) {
															$filtered_locations[] = $location_term;
													}
											}

											// If found matching locations, use them
											if (!empty($filtered_locations)) {
													$location = $filtered_locations;
											}
									}
							}

							$button_type = get_field('button_type');
							$apply_link = get_field('apply_job_url');
							if(!$apply_link) {
									$apply_link = 'https://networkrailcandidate.ambertrack.global/signaller2026/CandidateLogin.aspx';
							}
							$job_benefits = get_field('job_benefits');
							$job_details = get_field('job_details');
						?>
						<?php if ($region || $location) : ?>
						<p>
							Route: <span class="fw-bold"><?php echo esc_html($region[0]->name); ?></span><br />
							Location: <span class="fw-bold"><?php $lArray = [];
                                foreach($location as $l) {
                                    $address = get_field('location', 'location_' . $l->term_id);
                                    $lArray[] = $address['city'];
                                }
                                echo implode(', ', $lArray);
                                ?></span>
							<br />
							<?php if(get_field('additional')) { ?>
							Specific location: <span class="fw-bold"><?php echo get_field('additional'); ?></span><br />
							<?php } ?>
							<?php if(get_field('postcode', 'location_' . $l->term_id)) { ?>
							Postcode: <span class="fw-bold"><?php echo get_field('postcode', 'location_' . $l->term_id); ?></span>
							<?php } ?>
						</p>
						<?php endif; ?>

						<div class="content-block mt-4 mb-5">

							<?php the_content(); ?>

							<?php if ($job_details) {
                                echo '<h2 class="h3">Job Details</h2>';

                                echo $job_details;
                            }
                            ?>

							<?php if ($job_benefits) {
                                    echo '<h2 class="h3">Job Benefits</h2>';

                                    echo $job_benefits;
                                }
                                ?>

							<?php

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
                                
                            ?>
						</div>
					</div>

				</div>

				<div class="col-lg-4">
					<?php if(get_field('application_deadline') && false): ?>
					<div class="application-deadline mt-4 mb-5">
						<h2 class="h3">Application Deadline</h2>
						<p><?php echo get_field('application_deadline'); ?></p>
					</div>
					<?php endif; ?>

					<?php
                    $grade = get_the_terms(get_the_ID(), 'grade');
                    $more_about_scheme_link = get_field('more_about_scheme_link', 'grade_' . $grade[0]->term_id);
                    ?>
					<?php if ($apply_link OR $more_about_scheme_link) : ?>
					<div class="btn-row mt-auto mb-4 px-4 pt-4">
						<div class="col-lg-12 text-lg-end">
                            <?php networkrails_render_job_description_download_button(get_the_ID()); ?>
							<?php if ($apply_link) : ?>
							<a class="btn btn-primary text-lg px-4" target="_blank" href="<?php echo esc_url($apply_link); ?>">
								<?php echo ($button_type == 'applynow' ? 'Apply Now' : 'Register Interest'); ?>
							</a>
							<?php endif; ?>
                            <?php if($more_about_scheme_link) { ?>
							<div class="text-lg-end mt-4">
                                <a class="text-link text-lg fw-bold" target="_blank"
								href="<?php echo esc_url($more_about_scheme_link['url']); ?>">
								<?php echo $more_about_scheme_link['title']; ?>
							</a>
                            </div>
							<?php } ?>
						</div>
					</div>
					<?php endif; ?>

				</div>
			</div>

			<?php

            endwhile; // End of the loop.
            ?>

		</div>

	</div>

</main><!-- #main -->
<style>
.full-width-block {
	font-size: 1rem;
}
</style>
<?php
get_footer();