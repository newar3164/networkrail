<?php

/**
 * The template for displaying all pages
 *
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

		<div class="row page-row gx-0 justify-content-center">

			<?php if(is_active_sidebar('sidebar-1')) : ?>
			<div class="col-lg-3">
				<?php get_template_part('template-parts/sidebar', 'menu'); ?>
			</div>
			<?php endif; ?>

			<div class="col-lg-9">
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
							get_template_part('template-parts/layouts/' . get_row_layout(), null, array('blockID' => $blockID));

						endwhile;

						echo parents(array(), $prevParents);

					endif;

				endwhile; // End of the loop.
				?>
			</div>
		</div>
	</div>
</main><!-- #main -->

<?php
get_footer();
