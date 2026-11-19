<?php get_header(); ?>
						
		<section>
			
			<div class="intro p-50 align-center bg-img-header" style="background-image: url(<?php the_field('background', 6); ?>)">
				
				<h1 style="margin:0"><?php the_title(); ?></h1>
				
			</div>
			
			<?php 

			// Page gallery
			
			get_template_part('template-parts/gallery');			

 			// Check if the page has standard content

			if ( $post->post_content!=="" ) { ?>

				<article class="inset-width p-100 p-50-md p-20-sm">

					<?php 
				

					if ( have_posts() ): while ( have_posts() ) : the_post(); 						
					
						the_content();

					endwhile; else: 
				
						echo '<p>Sorry, no posts were found.</p>';
				
					endif;  ?>
				
				</article>	

 			<?php } 	

			// Partners page (logos) 

			if (is_page('Partners')) { 
							
				get_template_part('template-parts/partners');

			} 	

			// Team page

			if (is_page('Team')) { 
							
				get_template_part('template-parts/team');

			} 

			// Display acf relationship pages on themes (team members) 
			
			get_template_part('template-parts/relationship'); 

			// Display child pages (themes)

			get_template_part('template-parts/child-list'); 

			?>

		</section>
				
<?php get_footer(); ?>