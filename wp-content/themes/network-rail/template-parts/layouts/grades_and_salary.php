<?php
$title = get_sub_field('title');
$remove_top_spacing = get_sub_field('remove_top_spacing');
$remove_bottom_spacing = get_sub_field('remove_bottom_spacing');
$below_text = get_sub_field('text_below_list');
?>
<section class="grades-and-salary 
<?php echo ($remove_top_spacing ? '' : 'mt-5'); ?> <?php echo ($remove_bottom_spacing ? '' : 'mb-5'); ?>
">
	<?php if ($title) : ?>
	<h2 class="mb-4"><?php echo acf_esc_html($title); ?></h2>
	<?php endif; ?>

	<div class="bg-gray  <?php echo ($remove_top_spacing ? 'pb-4 pb-lg-5' : 'p-4 p-lg-5'); ?> px-xl-10">
		<?php if (have_rows('add_grades_and_salary')) : ?>
		<div class="row g-0 justify-content-center">
			<?php $i = 1; ?>
			<?php while (have_rows('add_grades_and_salary')) : the_row();
					// Load sub field values.
					$grades = get_sub_field('grades');
					$salary = get_sub_field('salary');
					$icon = get_sub_field('icon');
				?>
			<?php if ($grades || $salary) : ?>

			<div class="col-sm-4 mb-4 mb-sm-5">
				<div class="grades-salary-block text-center mx-auto">
					<?php if ($grades) : ?>
					<div class="grades text-xxl h4 mb-0 position-relative">
						<div
							class="icon-wrap d-flex justify-content-center align-items-center bg-white mb-3 p-2 rounded-pill border border-primary border-2 mx-auto
							position-relative z-index-2"
							style="width: 127px; height: 127px;">
							<?php
											$size = 'full'; // (thumbnail, medium, large, full or custom size)
											if ($icon) {
												echo wp_get_attachment_image($icon, $size, '', array('class' => 'img-fluid'));
											}
											?>
						</div>
						<span class="h2 text-primary"> <?php echo acf_esc_html($grades); ?> </span>
					</div>
					<?php endif; ?>

					<?php if ($salary) : ?>
					<div class="salary text-xl">
						<?php echo acf_esc_html($salary); ?>
					</div>
					<?php endif; ?>
				</div>
			</div>

			<?php endif; ?>

			<?php $i++; ?>
			<?php endwhile; ?>

		</div>
		<?php endif; ?>

		<?php if ($below_text) : ?>
		<div class="col-12 text-xl">
			<?php echo $below_text; ?>
		</div>
		<?php endif; ?>
	</div>
</section>
<style>
.icon-wrap>img {
	max-height: 67px;
	width: auto;
}

.grades:before {
	content: "";
	height: 2px;
	background: #e35100;
	width: 100%;
	position: absolute;
	top: 61px;
	left: 0;
}

.grades:after {
	content: "";
	height: 2px;
	background: #e35100;
	width: 100%;
	position: absolute;
	top: 66px;
	left: 0;
	z-index: 0;
}
</style>