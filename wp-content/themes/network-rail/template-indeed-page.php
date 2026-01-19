<?php

/**
 * The template for displaying all Indeed pages
 *
 Template Name: Indeed Landing Page
 
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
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
			<?php if ($title) : ?>
				<h2 class="mb-5"><?php echo esc_html($title); ?> </h2>
			<?php endif; ?>

			<?php
			$grade_terms = get_terms(array(
				'taxonomy' => 'grade',
				'hide_empty' => true,
			));

			if (!empty($grade_terms) && !is_wp_error($grade_terms)) :
				foreach ($grade_terms as $grade_term) :
			?>
					<div class="grade-section">

                        <?php $args = array(
								'post_type' => 'indeed-job',
								'post_status' => 'publish',
								'posts_per_page' => -1,
								'tax_query' => array(
									array(
										'taxonomy' => 'grade',
										'field'    => 'term_id',
										'terms'    => $grade_term->term_id,
									),
								),
							);

							$schemes_query = new WP_Query($args); ?>

						<h3 class="mb-4">Grade: <?php echo esc_html($grade_term->name); ?> <span class="post-count">(<?php echo esc_html($schemes_query->post_count); ?>)</span></h3>

						<div class="row">
							<?php if ($schemes_query->have_posts()) :
								while ($schemes_query->have_posts()) :
									$schemes_query->the_post();
							?>

									<div class="col-lg-12 mb-4">
										<div class="scheme-block bg-gray row h-100">

											<div class="col-lg-8">
												<div class="content-wrap mb-4 px-4 mt-4">
													<h4 class="mb-4 h5"><span class="fw-normal"><?php echo $grade_term->name; ?> Grade:</span>
														<?php the_title(); ?></h4>

													<?php
													$region = get_the_terms(get_the_ID(), 'region');
													$location = get_the_terms(get_the_ID(), 'location');
													$button_type = get_field('button_type');
													$apply_link = get_field('apply_job_url');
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
                                                            <br/>
                                                            Specific location: <span class="fw-bold"><?php echo get_field('additional'); ?></span><br/>
														</p>
													<?php endif; ?>

													<div class="content-block mt-4 mb-5">
														<?php the_content(); ?>
													</div>
												</div>

											</div>

											<div class="col-lg-4">
												<?php networkrails_render_job_description_download_button(get_the_ID()); ?>

												<?php if ($apply_link) : ?>
													<div class="btn-row mt-auto mb-4 px-4 pt-4">
														<div class="col-lg-12 text-end">
															<a class="btn btn-secondary text-lg px-4" target="_blank"
																href="<?php echo esc_url($apply_link); ?>">
																<?php echo ($button_type == 'applynow' ? 'Apply Now' : 'Register Interest'); ?>
															</a>
														</div>
													</div>
												<?php endif; ?>

											</div>
										</div>
									</div>

							<?php
								endwhile;
								wp_reset_postdata();
							else :
								echo '<p>No jobs available for this grade.</p>';
							endif;
							?>
						</div>
					</div>

			<?php
				endforeach;
			endif;
			?>
		</div>

	</div>
</main><!-- #main -->

<?php
get_footer();
