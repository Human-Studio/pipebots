<div class="width p-50 p-20-sm">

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
	    );

	?>

	<h3><?php echo $category->name; ?></h3>

	<ul class="reset p-5 mb-50 row mt-50">

		<?php 

		while ($people->have_posts()) : $people->the_post(); 

		$image = wp_get_attachment_image_src( get_post_thumbnail_id($post->ID), 'people' ); ?>
		
	        <li class="card-33 row">

				<div style="min-width:100px">
					<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
						<img width="125" src="<?php echo $image[0]; ?>" style="margin-right:10px;">
					</a>
				</div>

				<div style="flex:2;">
					<a style="display:block" href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
						
						<?php if( get_field('pipebots_role') ): ?>
							<h4 class="mb-10"><?php the_field('pipebots_role'); ?></h4>
						<?php endif; ?>
						
						<h3 class="mb-10"><?php the_title(); ?></h3>
						<h4><?php the_field('university'); ?></h4>

					</a>
				</div>

			</li>	

		<?php endwhile; ?>	

	</ul>	

<?php wp_reset_postdata(); endforeach; ?>

</div>