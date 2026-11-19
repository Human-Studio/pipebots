<div class="width p-50 p-20-sm">

	<?php

	if( get_field('team')):

	$posts = get_field('team'); ?>

	<?php echo '<h2 class="align-center mb-50">' . get_the_title() . ' team </h2>'; ?>

		<ul class="reset row">

			<?php

			foreach( $posts as $post): setup_postdata($post);

				$image = wp_get_attachment_image_src( get_post_thumbnail_id($post->ID), 'thumbnail' ); ?>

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

			<?php endforeach; ?>

		</ul>

		<?php wp_reset_postdata();

	endif; ?>

</div>