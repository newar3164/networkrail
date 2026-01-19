<?php
$title = get_sub_field('title');
$images = get_sub_field('logos')
?>

<section class="partners-logo my-5">

	<?php if($title): ?>
	<h2><?php echo acf_esc_html($title); ?></h2>
	<?php endif; ?>

	<?php if($images): ?>
	<div class="row justify-content-between gx-5">

		<?php foreach( $images as $image_id ): ?>

		<div class="col-md-4 col-6 text-center">
			<?php echo wp_get_attachment_image( $image_id, 'full', '', array('class'=> 'img-fluid') ); ?>
		</div>

		<?php endforeach; ?>

	</div>
	<?php endif; ?>
</section>