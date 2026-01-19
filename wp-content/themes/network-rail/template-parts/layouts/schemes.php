<?php
$title = get_sub_field('title');
$schemes = get_sub_field('select_schemes');
?>

<section class="schemes my-5">

	<?php
	if ($schemes) :
		$args = array(
			'post__in'    => $schemes,
			'post_type'   => 'scheme',
			'post_status' => 'publish',
			'post_per_page' => -1,
			'orderby'        => 'post__in',
		);

		$schemes_query = new WP_Query($args);

		if ($schemes_query->have_posts()) : ?>
			<?php if ($title) : ?>
				<h2 class="mb-5"><?php echo acf_esc_html($title); ?> </h2>
			<?php endif; ?>
			<div class="row ">
				<?php
				while ($schemes_query->have_posts()) {
					$schemes_query->the_post();
				?>


					<?php
					//var_dump($schemes); 
					?>
					<?php
					get_template_part('template-parts/search/content', 'scheme');

					?>

				<?php
					// Reset the global post object so that the rest of the page works correctly.
				}
				?>
			</div>
		<?php
		endif; ?>
	<?php
		wp_reset_postdata();
	endif; ?>

</section>