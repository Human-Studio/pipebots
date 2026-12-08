<div class="container container-sm col gap-50">
	<?php if( have_rows('logos') ): while ( have_rows('logos') ) : the_row(); ?>
		<h2 class="align-center m-0">
			<?php echo get_sub_field('title'); ?>
		</h2>

		<div class="grid-3 gap-20">
			<?php $images = get_sub_field('gallery');

			if( $images ): foreach( $images as $image ): 
				get_template_part( 'template-parts/card', 'partners', array( 'image' => $image ) ); 
			endforeach; endif; ?>
		</div>
	<?php endwhile; endif; ?>
</div>