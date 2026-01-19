<?php
$type = get_sub_field('embed_or_file');
$video = get_sub_field('text');
$image = get_sub_field('image');
?>
<section class="full-width-block my-5">
		<?php if(get_sub_field('embed_or_file') == 'embed') {
            echo '<div class="ratio ratio-16x9">' . get_sub_field('video') . '</div>';
        } else {
            $file = get_sub_field('file');
            echo '<div class="ratio ratio-16x9"><video width="' . $file['width'] . '" height="' . $file['height'] . '" poster="' . get_sub_field('poster') . '" controls>
  <source src="' . $file['url'] . '" type="' . $file['mime_type'] . '">
Your browser does not support the video tag.
</video></div>';
        } ?>
</section>