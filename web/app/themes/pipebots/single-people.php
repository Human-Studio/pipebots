<?php get_header();				

if ( have_posts() ): while ( have_posts() ) : the_post(); ?>		

	<div style="background-image: url(<?php the_field('background', 6); ?>)">
		<div class="container container-sm grid-2 gap-50 text-white">
			<?php if ( has_post_thumbnail() ) { 
				the_post_thumbnail('thumbnail', array('style' => 'max-width: 425px; width: 100%; height: auto;')); 
			} ?>

			<div>
				<h1 class="h2">
					<?php the_title(); ?>
				</h1>

				<p class="bold">
					<?php the_field('role'); ?>
					<br>
					<?php the_field('university'); ?>
				</p>

				<?php if(get_field('url')) { ?>
					<p class="mb-10">
						<i class="fas fa-external-link-square-alt"></i> 
						<a href="<?php the_field('url');?>" target="_blank">
							More info
						</a>
					</p>
				<?php } 

				if(get_field('email')) { ?>
					<p>
						<i class="fas fa-envelope"></i> 
						<a href="mailto:<?php the_field('email');?>">
							<?php the_field('email');?>
						</a>
					</p>
				<?php } ?>

				<?php 
				if( get_field('themes')): 			
				$posts = get_field('themes'); ?>
					<h3 class="mb-10">Themes</h3>

					<ul class="reset">
						<?php foreach( $posts as $post): setup_postdata($post); ?>
							<li>
								<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
									<p class="mb-5">
										<?php the_title(); ?>
									</p>
								</a>
							</li>	
						<?php endforeach; ?>
					</ul>
					<?php wp_reset_postdata(); ?>
				<?php endif; ?>
			</div>
		</div>	
	</div>	

	<article class="container container-sm">
		<?php if(get_field('subtitle')) { 
			echo '<h2>' . get_field('subtitle') . '</h2>'; 
		} 

		the_content(); ?> 
	</article>					

<?php endwhile; endif; 
			
get_footer(); ?>