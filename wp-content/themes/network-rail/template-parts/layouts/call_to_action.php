<?php
$title = get_sub_field('title');
$text = get_sub_field('text');
$link = get_sub_field('button');
$bgcolour = get_sub_field('is_grey_background');
$layout = get_sub_field('layout');

?>
<section class="call-to-action <?php echo ($bgcolour ? 'bg-gray p-4 p-lg-5' : ''); ?> my-5">

	<div class="row g-4 g-lg-5 justify-content-center align-items-center">
		<div class=" <?php echo ($layout == 'centered' ? 'col-auto' : 'col-lg-6'); ?> 
		<?php echo ($layout == 'centered' && empty($text) ? 'text-lg-end ' : '' ); ?>">
			<?php if ($title) : ?>
			<h2 class="mb-0 fw-normal"><?php echo acf_esc_html($title); ?></h2>
			<?php endif; ?>

			<?php if($text): ?> 
				<p class="text-xl pt-3"><?php echo acf_esc_html($text); ?></p>
			<?php endif; ?>
		</div>
		<div class=" <?php echo ($layout == 'centered' ? 'col-auto' : 'text-lg-end col-lg-6'); ?>">
			<?php
			if ($link) :
				$link_url = $link['url'];
				$link_title = $link['title'];
				$link_target = $link['target'] ? $link['target'] : '_self';
			?>
			<a class="btn btn-primary" href="<?php echo esc_url($link_url); ?>"
				target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
			<?php endif; ?>
		</div>
	</div>

</section>