<?php
$title = get_sub_field('title');
$text = get_sub_field('text');
$icon = get_sub_field('icon');
$link = get_sub_field('apply_button');
$image = get_sub_field('image');
$image_position = get_sub_field('image_position');
$grey_background = get_sub_field('grey_background');
$apply_link = get_field('apply_job_url');
$show_confirmation = get_field('hide_confirmation_popup');
$show_map = get_field('hide_map');
$button_type = get_field('button_type');
?>
<section class="text-and-image my-4 <?php echo ($grey_background ? 'bg-gray p-4 px-lg-5 mb-5' : ''); ?>">

	<?php if ($image || $icon || $title || $text) : ?>
	<div class="row gx-5 gx-xl-7 <?php echo ($image_position == 'right' ? 'flex-row-reverse' : ''); ?>">
		<?php
			$size = 'full'; // (thumbnail, medium, large, full or custom size)
			if ($image) : ?>
		<div class="col-lg-4 my-4 my-lg-0">
			<?php
					echo wp_get_attachment_image($image, 'potrait-thumb', '', array('class' => 'img-fluid'));
					?>
		</div>
		<?php endif; ?>

		<div
			class="<?php echo ($image ? 'col-lg-8 my-lg-0' : 'col-lg-12'); ?> <?php echo ($grey_background ? '' : 'my-4'); ?>">
			<?php
				if ($icon) : ?>
			<div class="icon-wrap mb-4">
				<?php echo wp_get_attachment_image($icon, $size, '', array('class' => 'img-fluid')); ?>
			</div>

			<?php endif; ?>

			<?php if ($title) : ?>
			<h3> <?php echo acf_esc_html($title); ?></h3>
			<?php endif; ?>

			<?php echo acf_esc_html($text); ?>

		</div>
	</div>
	<?php endif; ?>

	<?php if ($link && $apply_link) : ?>
	<div class="row mt-4 mb-5">
		<div class="col-lg-12 text-center">
			<a class="btn btn-secondary text-xl rounded-pill px-4" href="<?php echo esc_url($apply_link); ?>" target="_blank"
				<?php echo ($show_map && $show_confirmation ? 'data-bs-toggle="modal" data-bs-target="#confirmationModal"' : ''); ?>>
				<?php echo ($button_type == 'applynow' ? 'Apply Now' : 'Register Interest'); ?>
			</a>
		</div>
	</div>
	<?php endif; ?>
</section>