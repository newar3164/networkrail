<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Network_Rail
 */

?>

<footer id="colophon" class="site-footer bg-dark py-7">
	<div class="container">
		<div class="row gx-0">
			<?php
			$footer_copyright = get_field('footer_copyright_text', 'option');
			if ($footer_copyright) :
			?>

			<div class="text-lg mb-0 text-white footer-text">
				<?php echo acf_esc_html($footer_copyright); ?>
			</div>
			<?php endif; ?>
		</div>
	</div>
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>

</html>