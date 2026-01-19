<?php
$title = get_sub_field('title');
$layout = get_sub_field('layout');
?>

<section class="three-columns-block my-5">
	<?php if ($title) : ?>
	<h2 class="mb-4"><?php echo acf_esc_html($title); ?></h2>
	<?php endif; ?>

	<div class="row g-4 gx-lg-5">
		<?php

		// Check rows existexists.
		if (have_rows('blocks')) :

			// Loop through rows.
			while (have_rows('blocks')) : the_row();

				// Load sub field value.
				$title = get_sub_field('title');
				$text = get_sub_field('text');
				$image = get_sub_field('image');
				$link = get_sub_field('link');
		?>

		<div class="<?php echo ($layout == 3 ? 'col-lg-4' : 'col-lg-6'); ?> text-lg position-relative">

			<div class="d-flex flex-column h-100">
				<?php if ($image) {
							echo wp_get_attachment_image($image, 'service-block', '', array('class' => 'img-fluid mb-4'));
						}
						?>

				<?php if ($title) : ?>
				<h3 class=" h4 pb-1"><?php echo acf_esc_html($title); ?></h3>
				<?php endif; ?>

				<?php if ($text) : ?>
				<?php echo acf_esc_html($text); ?>
				<?php endif; ?>
				<?php if ($link) :
							$link_url = $link['url'];
							$link_title = $link['title'];
							$link_target = $link['target'] ? $link['target'] : '_self';
						?>
				<p class="mt-auto"><a class="btn btn-primary" href="<?php echo esc_url($link_url); ?>"
						target="<?php echo esc_attr($link_target); ?>" aria-label="Link to a <?php echo acf_esc_html($title); ?>"
						role="button"><?php echo acf_esc_html($link_title); ?></a></p>
				<?php endif; ?>
			</div>
		</div>

		<?php
			// End loop.
			endwhile;

		endif;
		?>
	</div>
</section>