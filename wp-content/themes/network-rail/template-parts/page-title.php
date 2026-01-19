<?php

$taxonomy_names = wp_get_object_terms(get_the_ID(), 'grade',  array("fields" => "names"));

?>
<section class="page-title bg-primary text-white d-flex align-items-end">
	<div class="container mb-4 mb-md-5">
		<?php if (is_tax('programme')) : ?>
		<h1 class="mb-lg-0"><?php echo single_cat_title('', false); ?></h1>
        <?php elseif (is_singular('indeed-job') && $taxonomy_names[0]) : ?>
            <h1 class="mb-lg-0"><?php the_title(); ?><?php echo ' ' . $taxonomy_names[0]; ?></h1>
		<?php else : ?>
		<h1 class="mb-lg-0"><?php the_title(); ?></h1>
		<?php endif; ?>
	</div>
</section>

<section class="breadcrumb d-none d-sm-block">
	<div class="container py-3">
		<nav aria-label="breadcrumb">
			<ul class="d-flex flex-wrap mb-0">

				<li class="d-flex align-items-center pe-5 pe-xl-7 mb-0"><a
						href="https://www.networkrail.co.uk/" class="text-decoration-underline">
						Back to main site
					</a></li>
				
				<?php
				if (function_exists('yoast_breadcrumb')) {
					yoast_breadcrumb('<p id="breadcrumbs" class="mb-0">', '</p>');
				}
				?>
			</ul>

		</nav>
	</div>
</section>