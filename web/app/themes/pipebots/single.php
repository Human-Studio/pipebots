<?php get_header();				

if ( have_posts() ): while ( have_posts() ) : the_post(); ?>		

	<div style="background-image: url(<?php the_field('background', 6); ?>)">
		<div class="container container-sm col gap-10 align-center w-full text-white">
			<?php if (in_category ('Events')) {				
				get_template_part('template-parts/single-event'); 
			} else { ?>
					<h1><?php the_title(); ?></h1>

					<small>
						Posted on <?php the_time('l, F jS, Y'); ?>
						
						<?php if(get_field('news_source_name')) { ?>					
							<br> Source: <a href="<?php the_field('news_source_url'); ?>" target="_blank"><?php the_field('news_source_name'); ?></a>
						<?php } ?>

	 				</small>
			<?php } ?>	 

			<?php get_template_part('template-parts/share'); ?>
		</div>	
	</div>	

	<article class="container container-sm">
		<?php if(get_field('subtitle')) { 
			echo '<h2>' . get_field('subtitle') . '</h2>';
		} 

		the_content(); ?> 
	</article>					

<?php endwhile; endif; ?>

<?php $category = get_the_category();

	$query = new WP_Query([
		'posts_per_page' => 3,
		'post__not_in'   => array( get_the_ID() ),
		'cat'     => $category[0]->term_id,
	]);

	if ( $query->have_posts() ) : ?>
		<div class="container container-lg col gap-50">
			<h2 class="align-center m-0">
				<?php echo esc_html( 'More ' . $category[0]->name ); ?>
			</h2>
			
			<div class="grid-3 gap-20">
				<?php while ( $query->have_posts() ) : $query->the_post(); 
					get_template_part( 'template-parts/card', 'post' );
				endwhile; ?>				
			</div>
		</div>
	<?php endif;

wp_reset_postdata();  
		
get_footer(); ?>