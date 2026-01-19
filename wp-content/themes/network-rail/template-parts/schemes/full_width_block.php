<?php
$title = get_sub_field('title');
$text = get_sub_field('text');
$image = get_sub_field('image');
?>
<section class="full-width-block my-5">
	<div class="image-wrap">
		<?php
    if ($title && $text) {
      $img_class = 'img-fluid mb-3';
    } else {
      $img_class = 'img-fluid';
    }
    $size = 'scheme-hero';
    if ($image) {
      echo wp_get_attachment_image($image, $size, '', array('class' => $img_class));
    }
    ?>
	</div>

	<?php if ($title) : ?>
	<h2 class="mb-3"><?php echo acf_esc_html($title); ?></h2>
	<?php endif; ?>

	<?php if ($text) : ?>
	<?php echo acf_esc_html($text); ?>
	<?php endif; ?>

</section>