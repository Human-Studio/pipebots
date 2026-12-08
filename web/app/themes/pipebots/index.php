<?php get_header(); ?>
						
<main>
	<div style="background-image: url(<?php the_field('background', 6); ?>)">
		<div class="container container-lg align-center text-white">
			<h1 class="m-0">
				<?php echo single_cat_title(); ?>
			</h1>
		</div>
	</div>
		
	<div class="container container-lg">
		<div class="grid-3 gap-20">
			<?php if ( have_posts() ): while ( have_posts() ) : the_post(); 
				get_template_part( 'template-parts/card', 'post' );				
			endwhile; endif; ?>
		</div>
	</div>
</main>
				
<?php get_footer(); ?>