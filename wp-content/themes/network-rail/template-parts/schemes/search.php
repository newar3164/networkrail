<?php
$title = get_sub_field('title');
$sub_title = get_sub_field('sub_title');
$text_block = get_sub_field('text_block');
?>
<section class="search mt-5 mb-4">
	<div class="above-search-text text-xl mb-4">

		<?php if ($title) : ?>
		<h2 class="fw-normal"><?php echo acf_esc_html($title); ?> </h2>
		<?php endif; ?>
		<?php if ($sub_title) : ?>
		<h2 class="fw-bold"><?php echo acf_esc_html($sub_title); ?></h2>
		<?php endif; ?>
		<?php if ($text_block) : ?>
		<p class="text-xl"><?php echo acf_esc_html($text_block); ?></p>
		<?php endif; ?>


	</div>

	<form action="" class="search-form" role="search">
		<div class="input-group mb-3">
			<input type="text" class="form-control me-3" placeholder="Search for opportunities by keyword(s)"
				aria-label="Search for opportunities by keyword(s)" aria-describedby="submitForm">
			<button class="btn btn-outline-secondary fw-bold" type="submit" id="submitForm">Search</button>
		</div>

		<div class="search-filters">
			<div class="filters d-flex justify-content-between flex-wrap">
				<div class="filter-title-wrap d-flex justify-content-between align-items-center py-2 w-100">
					<div class="filter-title cursor-pointer fw-bold position-relative" aria-label="Filter Button" tabindex="0"
						role="button">
						Filter
						<span></span>
					</div>
					<div class="clear-all">
						<a href="#" id="clearForm" aria-label="clear form" aria-label="Clear All" role="button">Clear All</a>
					</div>
				</div>
				<div class="all-filters bg-white w-100">

					<div class="row gx-5 gx-xl-6 gx-xxl-8">
						<div class="col-lg-4">
							<h3 class="sub-filter-title pb-1 text-secondary border-bottom mb-3">Programme</h3>

							<div class="category-filter programme-filter">
								<span class="fw-bold text-lg d-block my-2">All</span>
								<?php
								$programmes = get_terms(
									array(
										'taxonomy' => 'programme',
										'hide_empty' => false,
									)
								);

								?>

								<?php
								$i = 1;
								foreach ($programmes as $programme) { ?>
								<div class="form-check" role="radiogroup" aria-label="<?php echo $programme->name; ?>">
									<input class="form-check-input" tabindex="0" type="radio" name="programme"
										id="programme<?php echo $i; ?>" value="<?php echo $programme->term_id; ?>">
									<label class="form-check-label" for="programme<?php echo $i; ?>">
										<?php echo $programme->name; ?>
									</label>
								</div>
								<?php $i++; ?>
								<?php } ?>

							</div>
						</div>

						<div class="col-lg-4">
							<h3 class="sub-filter-title pb-1 text-secondary border-bottom mb-3">Level</h3>

							<div class="category-filter">
								<span class="fw-bold text-lg d-block my-2">All</span>
								<?php
								$levels = get_terms(
									array(
										'taxonomy' => 'level',
										'hide_empty' => false,
									)
								);

								?>

								<?php
								$i = 1;
								foreach ($levels as $level) { ?>
								<div class="form-check" role="radiogroup" aria-label="<?php echo $level->name; ?>">
									<input class="form-check-input" tabindex="0" type="radio" name="level" id="level<?php echo $i; ?>"
										value="<?php echo $level->term_id; ?>" disabled>
									<label class="form-check-label" for="level<?php echo $i; ?>">
										<?php echo $level->name; ?>
									</label>
								</div>
								<?php $i++; ?>
								<?php } ?>

							</div>
						</div>

						<div class="col-lg-4">
							<h3 class="sub-filter-title pb-1 text-secondary border-bottom mb-3">Sector</h3>

							<div class="category-filter">
								<span class="fw-bold text-lg d-block my-2">All</span>
								<?php
								$sectors = get_terms(
									array(
										'taxonomy' => 'sector',
										'hide_empty' => false,
									)
								);

								?>

								<?php
								$i = 1;
								foreach ($sectors as $sector) { ?>
								<div class="form-check" role="radiogroup" aria-label="<?php echo $sector->name; ?>">
									<input class="form-check-input" tabindex="0" type="radio" name="sector" id="sector<?php echo $i; ?>"
										value="<?php echo $sector->term_id; ?>" disabled>
									<label class="form-check-label" for="sector<?php echo $i; ?>">
										<?php echo $sector->name; ?>
									</label>
								</div>
								<?php $i++; ?>
								<?php } ?>

							</div>
						</div>

					</div>

				</div>
			</div>
	</form>
</section>

<section class="search-result-section">
	<h2 class="mb-4" style="display: none;">Search results</h2>

	<div class="search-result">

	</div>

	<div class="text-center">
		<button class="btn btn-outline-secondary load-more-button" style="display: none;">Load More</button>
	</div>

</section>