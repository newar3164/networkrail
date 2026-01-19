<?php
$title = get_sub_field('title');
$text = get_sub_field('text');
$image = get_sub_field('image');
$image_position = get_sub_field('image_position');
$large_image_column = get_sub_field('large_image_column');
?>
<section class="full-width-block my-5">

	<div class="row gx-lg-5 <?php echo ($image_position == 'right' ? 'flex-row-reverse' : ''); ?>">
		<div class="<?php echo ($large_image_column ? 'col-lg-8' : 'col-lg-6'); ?>">
			<div class="image-wrap">
				<?php
				$size = 'scheme-hero';
				if ($image) {
					$size = 'large';
					echo wp_get_attachment_image($image, $size, '', array('class' => 'img-fluid mb-4'));
				}
				?>
			</div>
		</div>

		<div class="<?php echo ($large_image_column ? 'col-lg-4' : 'col-lg-6'); ?> text-xl">
			<?php if ($title) : ?>
			<h2 class="mb-3"><?php echo acf_esc_html($title); ?></h2>
			<?php endif; ?>

			<?php if ($text) : ?>
			<?php echo acf_esc_html($text); ?>
			<?php endif; ?>
		</div>
	</div>




</section>