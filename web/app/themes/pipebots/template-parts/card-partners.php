<?php $image = $args['image']; ?>

<div class="card row gap-20 partner-card">
	<?php 
	$size = 'logo';
	$link = get_field('link', $image['ID']); ?>	

	<a href="<?php echo $link; ?>" target="_blank" class="stretched-link" title="External link to <?php echo $image['alt']; ?>">
		<img src="<?php echo $image['sizes']['thumbnail']; ?>" alt="<?php echo $image['alt']; ?>" />
	</a>
</div>