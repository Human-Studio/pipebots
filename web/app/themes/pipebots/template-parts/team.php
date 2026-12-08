<div class="container container-lg col gap-50">
	<?php
	// Get all the categories
	$categories = get_terms( 'roles' );

	// Loop through all the returned terms
	foreach ( $categories as $category ):

		// set up a new query for each category, pulling in related posts.
		$people = new WP_Query(
			array(
				'post_type' => 'people',
				'showposts' => -1,
				'tax_query' => array(
					array(
						'taxonomy'  => 'roles',
						'terms'     => array( $category->slug ),
						'field'     => 'slug'
					)
				),		
				'meta_key' => 'surname',
				'orderby' => 'menu_order meta_value',
				'order' => 'ASC'
			)
		); ?>

		<h2 class="m-0 align-center">
			<?php echo $category->name; ?>
		</h2>

		<div class="grid-3 gap-20">
			<?php while ($people->have_posts()) : $people->the_post(); 
				get_template_part( 'template-parts/card', 'team' );
			endwhile; ?>	
		</div>	

	<?php wp_reset_postdata(); endforeach; ?>
</div>