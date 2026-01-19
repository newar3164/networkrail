<?php
$popup_content = get_sub_field('popup_content');
$image = get_sub_field('cta_image');
$title = get_sub_field('cta_title');
$text = get_sub_field('cta_text');
?>

<section class="popup-cta">
	<div class="image-wrap position-relative <?php echo ($popup_content ? 'cursor-pointer' : ''); ?>"
		data-bs-toggle="modal" data-bs-target="#matchMeModal">
		<?php
		$size = 'full';
		if ($image) {
			echo wp_get_attachment_image($image, $size, '', array('class' => 'img-fluid w-100'));
		}
		?>

		<?php if ($title || $text) : ?>
		<div class=" cta-content row align-items-end text-light">
			<div class="col-10">
				<?php if ($title) : ?>
				<h2><?php echo acf_esc_html($title); ?></h2>
				<?php endif; ?>
				<?php if ($text) : ?>
				<p class="mb-0"><?php echo acf_esc_html($text); ?></p>
				<?php endif; ?>
			</div>
			<div class="col-2 text-end">
				<svg style="fill: #fff" width="3.2rem" height="3.2rem" class="" alt="" viewBox="5 -40 31 41" version="1.1"
					xmlns="http://www.w3.org/2000/svg">
					<path transform="scale(0.037, -0.037)" glyph-name="arrow_right"
						d="M576.956 724.207c-7.373-7.373-7.373-14.746-7.373-22.118s0-14.746 7.373-22.118l190.839-190.839h-609.792c-22.118 0-36.864-14.746-36.864-36.864s14.746-36.864 36.864-36.864h609.792l-190.839-190.839c-7.373-7.373-7.373-14.746-7.373-22.118s0-14.746 7.373-22.118c14.746-14.746 36.864-14.746 51.61 0l249.822 249.822c7.373 7.373 7.373 14.746 7.373 22.118s0 14.746-7.373 22.118l-249.822 249.822c-14.746 14.746-36.864 14.746-51.61 0z">
					</path>
				</svg>
			</div>
		</div>
		<?php endif; ?>
	</div>

	<?php if ($popup_content) : ?>

	<!-- Modal -->
	<div class="modal fade" id="matchMeModal" tabindex="-1" aria-labelledby="matchMeModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header border-0">
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body px-4">
					<?php echo $popup_content; ?>
				</div>
			</div>
		</div>
	</div>
	<?php endif; ?>

</section>