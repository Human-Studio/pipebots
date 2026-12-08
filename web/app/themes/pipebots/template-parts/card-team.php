<div class="card row gap-20">
	<?php if (has_post_thumbnail()) { 
		the_post_thumbnail( 'thumbnail', array( 'class' => 'img-square' ) ); 
	} ?>

	<div>
		<?php if( get_field('pipebots_role') ): ?>
			<p class="small-text mb-10"><?php the_field('pipebots_role'); ?></p>
		<?php endif; ?>
		
		<h3 class="mb-5">				
			<a class="stretched-link" href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
				<?php the_title(); ?>
			</a>
		</h3>

		<p class="small-text bold"><?php the_field('university'); ?></p>
	</div>
</div>