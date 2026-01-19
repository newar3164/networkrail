<?php
$title = get_sub_field('title');
$levels = get_sub_field('select_roles');
$routes = get_sub_field('select_routes');
$link = get_sub_field('link');

if($levels) {
	$tax_query[] = array(
		'taxonomy' => 'grade',
		'field' => 'id',
		'terms' => $levels,
		'operator' => 'IN'
	);
	$number_of_roles = 6;
} elseif($routes) {
	$tax_query[] = array(
		'taxonomy' => 'region',
		'field' => 'id',
		'terms' => $routes,
		'operator' => 'IN'
	);
	$number_of_roles = -1;
} else {
	$tax_query = false;
	$number_of_roles = 6;
}
?>

<section class="schemes my-5">

	<?php
	if ($levels || $routes):
		$args = array(
			'post_type' => 'scheme',
			'posts_per_page' => $number_of_roles,
			'post_status' => 'publish',
			'order' => 'ASC',
			'orderby' => 'title',
			'tax_query' => array(
				'relation' => 'OR',
				$tax_query
			),
		);

		$schemes_query = new WP_Query($args);

		if ($schemes_query->have_posts()) : ?>
	<?php if ($title) : ?>
	<h2 class="mb-5"><?php echo acf_esc_html($title); ?> </h2>
	<?php endif; ?>

	<div class="row ">
		<?php
					while ($schemes_query->have_posts()) {
						$schemes_query->the_post();

						get_template_part('template-parts/search/content', 'scheme');

					}
				?>
	</div>

	<?php
				if ($link) :
					$link_url = $link['url'];
					$link_title = $link['title'];
					$link_target = $link['target'] ? $link['target'] : '_self';
				?>
	<div class="text-center mt-4 mb-5">
		<a class="btn btn-secondary" href="<?php echo esc_url($link_url); ?>"
			target="<?php echo esc_attr($link_target); ?>"><?php echo esc_html($link_title); ?></a>
	</div>

	<?php endif; ?>

	<?php else: ?>

	<?php if($routes): ?>
	<h2 class="mb-4 pt-3">Roles on this route </h2>
	<p class="text-xl">No roles are available on this route at this time.
		<a  href="https://networkrailcandidate.ambertrack.global/ryisignallers/CandidateLogin.aspx?logout=true" target="_blank">Register your interest</a> to be notified when we open new roles.
	</p>
	<?php else: ?>
	<h2 class="mb-4 pt-3">Available roles </h2>
	<p class="text-xl">No roles are available in this discipline at this time.
		<a href="https://networkrailcandidate.ambertrack.global/ryisignallers/CandidateLogin.aspx?logout=true" target="_blank">Register your interest</a> to be notified when we open new roles
	</p>
	<?php endif; ?>

	<p><a class="btn btn-secondary mb-2 me-2" target="_blank" href="https://networkrailcandidate.ambertrack.global/ryisignallers/CandidateLogin.aspx?logout=true">Register your interest</a>
	<a class="btn btn-primary mb-2" href="<?php echo home_url(); ?>/role-search/">View all open roles</a></p>

	<?php endif; ?>
	<?php
		wp_reset_postdata(); ?>
	<?php endif; ?>
</section>