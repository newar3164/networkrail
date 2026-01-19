<?php
$title = get_sub_field('title');
$text = get_sub_field('text');
$remove_top_spacing = get_sub_field('remove_top_spacing');
$remove_bottom_spacing = get_sub_field('remove_bottom_spacing');
?>
<section class="grades-and-salary-new 
<?php echo ($remove_top_spacing ? '' : 'mt-5'); ?> <?php echo ($remove_bottom_spacing ? '' : 'mb-5'); ?>
">
	<?php if ($title) : ?>
	<h2 class="mb-4"><?php echo acf_esc_html($title); ?></h2>
	<?php endif; ?>

	<?php if($text): ?>

	<div class="salary-text text-xl mb-5">
		<?php echo acf_esc_html($text); ?>
	</div>

	<?php endif; ?>

	<div class=" <?php echo ($remove_top_spacing ? 'pb-4 pb-lg-5' : 'p-4 p-lg-5'); ?> px-lg-5">
		<?php $rowcount = count(get_sub_field('add_grades_and_salary')); ?>
		<?php if (have_rows('add_grades_and_salary')) : ?>
		<div class="grades-salary-row position-relative">
			<span class="mobile-timeline-vr d-md-none">

		</span>
			<?php $i = 0; ?>
			<?php while (have_rows('add_grades_and_salary')) : the_row();
					// Load sub field values.
					$grades = get_sub_field('grades');
					$salary = get_sub_field('salary');
				?>
			<?php if ($grades || $salary) : ?>

			<?php
        // Check if it's the first column in the row, open a new row
        if ($i % 3 === 0) :
        ?>
			<div class="row g-0 position-relative pt-md-5">
				<?php endif; ?>


				<div class="col-12 col-md-4">
					<div class="grades-salary-block bg-gray text-center ms-6 mx-md-auto position-relative" style="max-width: 160px;">
						<?php if ($grades) : ?>
						<div class="grades text-xxl h4 mb-0 text-primary pt-3">
							<?php echo acf_esc_html($grades); ?>
						</div>
						<?php endif; ?>

						<?php if ($salary) : ?>
						<div class="salary text-xl h4 mb-0 fw-normal pb-3">
							<?php echo acf_esc_html($salary); ?>
						</div>
						<?php endif; ?>
					</div>

					<div class="timeline-dot"><span></span></div>
				</div>

				<?php
        // Check if it's the last column in the row, close the row
        if ((($i + 1) % 3 === 0) || ($i === $rowcount - 1)) :
        ?>
				<div class="timeline row g-0">
					<div class="col-2">
						<?php if($i === 2): ?>
						<hr>
						<hr class="mt-1">
						<?php endif; ?>
					</div>
					<div class="col-8">
						<hr>
						<hr class="mt-1">
					</div>
					<div class="col-2">
						<!-- <div class="corner top-left"></div>
						<div class="corner top-left mt-3"></div> -->
					</div>
				</div>
				<?php if($i !== 2): ?>
				<div class="timeline-vr">
					<div class="corner top-left"></div>
					<div class="corner top-left"></div>

				</div>

				<?php endif; ?>

			</div>
			<?php endif; ?>

			<?php endif; ?>

			<?php $i++; ?>
			<?php endwhile; ?>

		</div>
		<?php endif; ?>
	</div>
</section>