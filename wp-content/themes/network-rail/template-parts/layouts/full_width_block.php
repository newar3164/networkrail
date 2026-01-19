<?php
$title = get_sub_field('title');
$text = get_sub_field('text');
$image = get_sub_field('image');
$bgcolor = get_sub_field('is_grey_background');
$remove_top_spacing = get_sub_field('remove_top_spacing');
$remove_bottom_spacing = get_sub_field('remove_bottom_spacing');
?>
<section class="full-width-block <?php echo ($bgcolor ? 'bg-gray p-4 p-lg-5' : ''); ?> 
text-xl <?php echo ($remove_top_spacing ? '' : 'mt-5'); ?> <?php echo ($remove_bottom_spacing ? '' : 'mb-5'); ?>">
	<div class="image-wrap">
		<?php
		$size = 'scheme-hero';
		if ($image) {
			echo wp_get_attachment_image($image, $size, '', array('class' => 'img-fluid mb-4 w-100'));
		}
		?>
	</div>

	<?php if ($title) : ?>
		<h2 class="mb-4"><?php echo acf_esc_html($title); ?></h2>
	<?php endif; ?>

	<?php if ($text) : ?>
		<?php echo acf_esc_html($text); ?>
	<?php endif; ?>

</section>