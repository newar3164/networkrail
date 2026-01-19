<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package Network_Rail
 */

get_header();
?>

<main id="primary" class="site-main">

	<section class="error-404 not-found my-5 my-lg-6">
		<div class="container">
			<header class="page-header">
				<h1 class="page-title-404 mb-5"><?php esc_html_e('Oops! That page can&rsquo;t be found.', 'network-rail'); ?></h1>
			</header><!-- .page-header -->

			<div class="page-content">
				<p>
					<?php _e('It looks like nothing was found at this location. Please <a href="/" title="back to homepage">click here</a> to go back to homepage?', 'network-rail'); ?>
				</p>


			</div><!-- .page-content -->
		</div>
	</section><!-- .error-404 -->

</main><!-- #main -->

<?php
get_footer();
