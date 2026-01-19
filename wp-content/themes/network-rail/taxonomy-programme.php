<?php
/**
 * The template for displaying archive pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Network_Rail
 */

get_header();
?>

<main id="primary" class="site-main">

	<?php
		get_template_part('template-parts/page', 'title');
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
					$queried_object = get_queried_object(); 
					$taxonomy = $queried_object->taxonomy;
					$term_id = $queried_object->term_id;  
					// check if the flexible content field has rows of data
					if (have_rows('content', $taxonomy . '_' . $term_id)) :

						$blockID = 0;
						$prevParents = array();

						// loop through the rows of data
						while (have_rows('content', $taxonomy . '_' . $term_id)) : the_row();

							$blockID++;
							get_template_part('template-parts/layouts/' . get_row_layout(), null, array('blockID' => $blockID));

						endwhile;

						echo parents(array(), $prevParents);

					endif;

				?>
			</div>
		</div>
	</div>

</main><!-- #main -->

<?php
get_footer();