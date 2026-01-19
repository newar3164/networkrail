<?php

$blockID = 0;

if ($args['blockID']) {
	$blockID = $args['blockID'];
}


$title = get_sub_field('title');
?>
<section class="faqs my-5">
	<?php if ($title) : ?>
	<h2 class="mb-4"> <?php echo acf_esc_html($title); ?></h2>
	<?php endif; ?>

	<?php if (have_rows('faqs')) : ?>
	<div class="accordion accordion-flush" id="nwrFaqs-<?php echo $blockID; ?>">
		<?php $i = 1; ?>
		<?php while (have_rows('faqs')) : the_row();
				// Load sub field values.
				$question = get_sub_field('question');
				$answer = get_sub_field('answer');
			?>
		<?php if ($question || $answer) : ?>
		<div class="accordion-item">
			<h2 class="accordion-header">
				<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
					data-bs-target="#flush-collapse-<?php echo $blockID; ?><?php echo $i; ?>" aria-expanded="false"
					aria-controls="flush-collapse-<?php echo $blockID; ?><?php echo $i; ?>">
					<?php echo acf_esc_html($question); ?>
				</button>
			</h2>
			<div id="flush-collapse-<?php echo $blockID; ?><?php echo $i; ?>" class="accordion-collapse collapse"
				data-bs-parent="#nwrFaqs-<?php echo $blockID; ?>">
				<div class="accordion-body"><?php echo acf_esc_html($answer); ?>
				</div>
			</div>
		</div>
		<?php endif; ?>

		<?php $i++; ?>
		<?php endwhile; ?>

	</div>
	<?php endif; ?>
</section>