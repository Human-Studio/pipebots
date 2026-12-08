<div class="card col gap-20">
	<?php if (has_post_thumbnail()) { 					
		the_post_thumbnail( 'thumbnail', array( 'class' => 'img-landscape' ) ); 
	} ?>

	<h3 class="m-0">				
		<a class="stretched-link" href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">				
			<?php the_title(); ?>
		</a>
	</h3>
	
	<?php if (in_category('Events')) { ?>
		<span class='date'>
			<strong><?php echo date("j", strtotime(get_field("start_date"))); ?></strong>
			<?php echo date("M", strtotime(get_field("start_date"))); ?> 
		</span>
	<?php } ?>
</div>		