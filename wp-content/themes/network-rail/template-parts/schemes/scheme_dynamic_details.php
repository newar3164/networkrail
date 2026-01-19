<?php
$title = get_sub_field('title');
$grey_background = get_sub_field('grey_background');
$apply_link = get_field('apply_job_url');
$show_confirmation = get_field('hide_confirmation_popup');
$show_map = get_field('hide_map');
$button_type = get_field('button_type');
$salary = get_sub_field('salary');
$start_date = get_sub_field('start_date');
$register_interest_text = get_sub_field('register_interest_text');
?>

<section class="text-and-image my-4 bg-gray p-4 px-lg-5 mb-5 border border-3 <?php echo ($button_type == 'applynow' ? 'border-primary' : 'border-secondary'); ?>">

	<div class="row gx-5 gx-xl-7">

		<div class="col-lg-12">
		
			<div class="icon-wrap mb-4">
				<?php if($button_type == 'applynow'): ?>
					<img width="116" height="117" src="<?php echo home_url(); ?>/wp-content/uploads/2023/08/Icons-for-microsite-06.svg" class="img-fluid" alt="Icon of People" decoding="async">
				<?php else: ?>
					<img width="116" height="116" src="<?php echo home_url(); ?>/wp-content/uploads/2024/02/People.png" class="img-fluid" alt="chevron" decoding="async">
				<?php endif ;?>
				</div>

			<?php if ($title) : ?>
			<h3 class="mb-5"> <?php echo acf_esc_html($title); ?></h3>
			<?php else : ?>
			<h3 class="mb-5"> <?php the_title(); ?></h3>
			<?php endif; ?>

			<?php if($button_type == 'applynow'): ?>

			<?php
			$taxonomy = 'location';
			$locations = get_the_terms($post->ID, $taxonomy);

			if ($locations) :
			?>
			<p class="mb-2"> <span class="fw-bold">Locations:</span>

				<?php 
				$adds = [];
				foreach ($locations as $index => $location) :
				
				$adds[] = trim($location->name);

						

						?>


				<?php endforeach; echo implode(", ", $adds); ?>
			</p>
			<?php endif; ?>

			<?php if ($salary) : ?>
			<p class="mb-2"><span class="fw-bold">Salary:</span> <?php echo acf_esc_html($salary); ?></p>
			<?php endif; ?>

			<?php else: ?>

				<?php if($register_interest_text): ?>

						<?php echo acf_esc_html($register_interest_text); ?>
						
				<?php endif; ?>

			<?php endif; ?>

			<?php if ($start_date) : ?>
			<p class="mb-2"><span class="fw-bold">Start date:</span> <?php echo acf_esc_html($start_date); ?></p>
			<?php endif; ?>

		

		</div>
	</div>

	<?php //if ($apply_link) : ?>
	<div class="row mt-4 mb-4">
		<div class="col-lg-12 text-end">
			<a class="btn <?php echo ($button_type == 'applynow' ? 'btn-primary' : 'btn-secondary'); ?> text-xl rounded-pill px-4" 
			   href="<?php echo ($button_type == 'applynow' ? esc_url($apply_link) : 'https://networkrailcandidate.ambertrack.global/ryiearlycareers/CandidateLogin.aspx'); ?>" 
			   target="_blank"
				<?php echo ($show_map && $show_confirmation ? 'data-bs-toggle="modal" data-bs-target="#confirmationModal"' : ''); ?>>
				<?php echo ($button_type == 'applynow' ? 'Apply Now' : 'Register Interest'); ?>
			</a>
		</div>
	</div>
	<?php //endif; ?>
</section>