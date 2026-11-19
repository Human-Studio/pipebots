<?php get_header();				

if ( have_posts() ): while ( have_posts() ) : the_post(); ?>		

	<div class="intro bg-img-header" style="background-image: url(<?php the_field('background', 6); ?>)">

		<div class="inset-width header row">

			<?php

			if (is_singular('people')) {

				get_template_part('template-parts/single-person');

			}

			elseif (in_category ('Events')) {				

				get_template_part('template-parts/single-event'); 

			}

			else {

			?>
				
 				<div class="p-50 p-20-sm">

					<h1><?php the_title(); ?></h1>

					<small>

						Posted on <?php the_time('l, F jS, Y'); ?>

						<br>
						
						<?php if(get_field('news_source_name')) { ?>					

							Source: <a href="<?php the_field('news_source_url'); ?>" target="_blank"><?php the_field('news_source_name'); ?></a>

						<?php } ?>

	 					<?php get_template_part('template-parts/share'); ?>

	 				</small>

	 			</div>

			<?php } ?>

		</div>	

	</div>	

	<article class="p-100 p-20-sm inset-width">
		
		<?php 

		if(get_field('subtitle')) { 

			echo '<h2>' . get_field('subtitle') . '</h2>';

		} 

		the_content();

		?> 

	</article>					

<?php 

endwhile; endif;

if (!is_singular('people')) { 			

	post_nav(); 

} 
				
get_footer(); ?>