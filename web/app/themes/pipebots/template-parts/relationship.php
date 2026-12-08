<?php if( get_field('team')):
	$posts = get_field('team'); ?>
	<div class="container container-lg col gap-50">
		<h2 class="align-center m-0">
			<?php echo get_the_title(); ?> team 
		</h2>

		<div class="grid-3 gap-20">
			<?php foreach( $posts as $post): setup_postdata($post); 
				get_template_part( 'template-parts/card', 'team' );
			endforeach; ?>
		</div>
	</div>
<?php wp_reset_postdata(); endif; ?>