<?php
$title = get_sub_field('title');
?>


<section class="page-carousel my-6">

	<?php if ($title) : ?>
	<h2 class="mb-4"><?php echo acf_esc_html($title); ?></h2>
	<?php endif; ?>
	
	<?php 
		$count = count(get_sub_field('slides'));
	?>
	<?php if (have_rows('slides')) : ?>
	<div id="NwrCarousel" class="carousel slide">
		<div class="carousel-inner">
			<?php
				$i = 0;
				while (have_rows('slides')) : the_row();

					// Load sub field value.
					$text = get_sub_field('text');
					$image = get_sub_field('image');
					$image_position = get_sub_field('image_position');
				?>
			<div class="carousel-item <?php echo ($i == 0 ? 'active' : ''); ?>">
				<div class="row align-items-center <?php echo ($image_position == 'left' ? 'flex-row-reverse' : ''); ?>">
					<div class="col-lg-6 pe-lg-5 text-xl">
						<?php if ($text) : ?>
						<p><?php echo acf_esc_html($text); ?></p>
						<?php endif; ?>
					</div>
					<div class="col-lg-6">
						<?php if ($image) {
									echo wp_get_attachment_image($image, 'carousel-thumb', '', array('class' => 'img-fluid carousel-thumb'));
								}
								?>
					</div>
				</div>
			</div>
			<?php $i++; ?>
			<?php endwhile; ?>
		</div>

		<?php if($count > 1): ?>
			
		<div class="carousel-container position-relative py-4 d-flex justify-content-between align-items-center">
			<button class="carousel-control-prev" type="button" data-bs-target="#NwrCarousel" data-bs-slide="prev">
				<span class="carousel-control-prev-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Previous</span>
			</button>

			<div class="carousel-indicators mb-0">
				<?php $j = 0;
					while (have_rows('slides')) : the_row();
					?>
				<button type="button" data-bs-target="#NwrCarousel" data-bs-slide-to="<?php echo $j; ?>"
					class="<?php echo ($j == 0 ? 'active' : ''); ?>" aria-current="true"
					aria-label="Slide <?php echo $j + 1; ?>"></button>
				<?php
						$j++;
					endwhile;
					?>

			</div>

			<button class="carousel-control-next" type="button" data-bs-target="#NwrCarousel" data-bs-slide="next">
				<span class="carousel-control-next-icon" aria-hidden="true"></span>
				<span class="visually-hidden">Next</span>
			</button>
		</div>

		<?php endif; ?>

	</div>

	<?php endif; ?>
</section>