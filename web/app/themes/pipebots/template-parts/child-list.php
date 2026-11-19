<?php 

$args = array(
	'showposts' => '-1',
	'post_type' => 'page',
	'orderby' => 'title',
	'order' => 'ASC',
	'post_parent' => child_pages_list(),
);

$theme_query = new WP_Query( $args );

if ($theme_query -> have_posts()): ?>
	
	<h2 class="align-center">Explore themes</h2>

	<ul class="reset width row p-10">

		<?php while ($theme_query -> have_posts()) : $theme_query -> the_post(); ?>

		<?php $image = wp_get_attachment_image_src( get_post_thumbnail_id($post->ID), 'thumbnail' ); ?>

			<li class="bg-img card-50 row _3" style="background:#eee">

				<div style="flex:1;">
					<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
						<img width="250" src="<?php echo $image[0]; ?>">
					</a>
				</div>
				
				<div style="flex:2;">
					<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
						<h3 style="padding:20px;"><?php the_title(); ?></h3>
					</a>
				</div>

		    </li>		

		<?php endwhile; wp_reset_query(); ?>

	</ul>

<?php endif; ?>