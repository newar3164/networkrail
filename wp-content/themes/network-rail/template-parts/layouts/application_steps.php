<section class="application-steps my-5">
	<div class="application-steps-wrapper">
		<?php
		// Check rows exists.
		if (have_rows('steps')) :

			// Loop through rows.
			$count = 1;
			while (have_rows('steps')) : the_row();

				$title = get_sub_field('title');
				$text = get_sub_field('text');
		?>
		<div class="application-step d-flex flex-wrap align-items-center gap-2 position-relative">

			<div class="step-count">
				<span><?php echo $count; ?></span>
			</div>

			<div class="step-content flex-grow-1 p-4 px-lg-5 text-lg position-relative">
				<?php if ($title) : ?>
				<h2 class="h3 text-primary mb-3 fw-semibold"><?php echo acf_esc_html($title); ?></h2>
				<?php endif; ?>

				<?php if ($text) : ?>
				<?php echo acf_esc_html($text); ?>
				<?php endif; ?>
			</div>
		</div>
		<?php
				$count++;
			endwhile;


		endif;
		?>

	</div>

</section>