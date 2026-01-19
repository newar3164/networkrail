<?php
$entry_requirement = get_field('entry_requirement');
?>
<?php if ($entry_requirement) : ?>
<div class="entry-requirement">
	<h3 class="pb-2">Entry Requirement</h3>
	<?php echo acf_esc_html($entry_requirement); ?>
</div>
<?php endif; ?>