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
	<div class="container container-lg col gap-50">
		<h2 class="m-0 align-center">Explore themes</h2>

		<div class="grid-3 gap-20">
			<?php while ($theme_query -> have_posts()) : $theme_query -> the_post(); 
				get_template_part( 'template-parts/card', 'post' );
			endwhile; wp_reset_query(); ?>
		</div>
	</div>
<?php endif; ?>