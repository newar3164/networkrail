<?php
$title = get_sub_field('title');
$sub_title = get_sub_field('sub_title');
$text_block = get_sub_field('text_block');
?>
<section class="search mt-5 mb-4 py-5 px-4 bg-gray">
	<div class="above-search-text text-xl mb-4 ms-lg-4">

		<?php if ($title) : ?>
		<h2 class="fw-bold"><?php echo acf_esc_html($title); ?> </h2>
		<?php endif; ?>
		<?php if ($sub_title) : ?>
		<h4 class="fw-bold"><?php echo acf_esc_html($sub_title); ?></h4>
		<?php endif; ?>
		<?php if ($text_block) : ?>
		<p class="text-xl"><?php echo acf_esc_html($text_block); ?></p>
		<?php endif; ?>


	</div>

	<form action="" class="search-form ms-lg-5" role="search">
		<div class="category-filter roles-filter">
			<?php
			$grades = get_terms(
				array(
					'taxonomy' => 'grade',
					'hide_empty' => false,
				)
			);

			?>

			<?php
			$i = 1;
			foreach ($grades as $grade) { ?>
			<div class="form-check ms-4 d-flex align-items-center mb-3" role="radiogroup"
				aria-label="<?php echo $grade->name; ?>">
				<input class="form-check-input" tabindex="0" type="radio" name="grade" id="grade<?php echo $i; ?>"
					value="<?php echo $grade->term_id; ?>">
				<label class="form-check-label ms-3" for="role<?php echo $i; ?>">
					<?php echo $grade->name; ?>
				</label>
			</div>
			<?php $i++; ?>
			<?php } ?>

		</div>

		<div class="postcode-form mt-4">
			<div class="row g-3">
				<div class="col-lg-9">
					<div class="row g-3 align-items-center">
						<div class="col-lg-5">
							<p class="mb-0">View roles near you</p>
						</div>
						<div class="col-lg-7">
							<div class="d-flex gap-2">
								<input type="text" class="form-control1 postcode" name="postcode" style="padding: 5px 17px"/>
								<button class="btn btn-outline-primary px-4 w-100" style="font-size: 1rem;">Search with postcode</button>
							</div>
						</div>
					</div>
				</div>

				<div class="col-lg-3 text-lg-end">
					<button class="btn btn-dark" id="clearForm" style="font-size: 1rem;">
						Clear all filters
					</button>
				</div>
			</div>
		</div>

		<div class="map-form">
			<div class="acf-map text-center" data-zoom="16">
				<?php echo update_map(); ?>
			</div>
		</div>

	</form>
</section>

<section id="nwrRoles" class="search-result-section mb-5">


	<div class="search-result">
		<?php echo load_roles(); ?>
	</div>



</section>


<style type="text/css">
.acf-map {
	width: 100%;
	height: 400px;
	border: #ccc solid 1px;
	margin: 20px 0;
}

.acfp-ma img {
	max-width: inherit !important;
}
.gm-style .gm-style-iw-c {
	width: 100%;
}
</style>
<script
	src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAAgQt-Qm55gSASzUERkmRp571nO8KYC5s&loading=async&callback=Function.prototype">
</script>
<script type="text/javascript">
(function($) {



})(jQuery);
</script>