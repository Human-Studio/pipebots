<?php
/*
Template Name: Home
*/

get_header(); ?>
					
<div style="background-image: url(<?php the_field('background'); ?>)">
	<div class="container container-lg text-white">
		<div class="container container-sm m-0 p-0">
			<?php the_field('intro'); ?>
		</div>
	</div>	
</div>

<section class="container container-lg col gap-50">
	<?php
	$args = array (
		'posts_per_page'  => '5',
		'post_type' => 'post',
		'orderby' => 'date',
		'order' => 'DESC',	
		'category_name' => 'featured',
	); ?>

	<div class="owl-carousel">
		<?php
		$gallery = new WP_Query( $args );

		while ($gallery -> have_posts()) : $gallery -> the_post(); ?>
			<div>
				<div>
					<p class="small-text m-0">
						<?php $categories = get_post_categories_excluding_featured();

						if ( ! empty( $categories ) ) {
							echo esc_html( $categories[0]->name );	
						} ?>
					</p>

					<h2 class="m-0">					
						<a class="stretched-link" href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
							<?php the_title(); ?>					
						</a>
					</h2>								
				</div>
		
				<?php if ( has_post_thumbnail() ) { the_post_thumbnail('home'); } ?>
			</div>
		<?php endwhile; $gallery->reset_postdata(); ?>
	</div>

	<?php if ( have_posts() ): while ( have_posts() ) : the_post(); ?>						
		<div class="embed">
			<?php echo get_field('video'); ?>
		</div>
	<?php endwhile; endif; ?>	
</section>
				
<?php get_footer(); ?>