<?php
/*
Template Name: Home
*/

get_header(); 
						
	if ( have_posts() ): while ( have_posts() ) : the_post(); ?>

		<div class="intro bg-img-header p-50 p-20-sm" style="background-image: url(<?php the_field('background'); ?>)">
			
			<div class="width">
		
				<?php the_field('intro'); ?>
				
			</div>	
			
		</div>

	<?php endwhile; endif; ?>

	<section class="p-10 home">

		<?php
				
		$args = array (
			'posts_per_page'  => '5',
			'post_type' => 'post',
			'orderby' => 'date',
			'order' => 'DESC',	
			'category_name' => 'Events',
			'category__not_in' => '7',
			'meta_key' => 'start_date',
			'orderby' => 'meta_value',
			'order' => 'ASC',			
		);
		
		$events = new WP_Query( $args );

		// If there are upcoming events, load in slick and events div

		if ($events -> have_posts()) : 

		?>

		<div class="grid width">

			<div class="_1 slick-slider">

				<?php
						
				$args = array (
					'posts_per_page'  => '5',
					'post_type' => 'post',
					'category_name' => 'featured'
				);
				
				$gallery = new WP_Query( $args );

				while ($gallery -> have_posts()) : $gallery -> the_post(); 

				?>
					
					<div>

						<div class="content p-20 blue-bg">

							<?php exclude_post_categories("8"); ?>

							<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
								
								<h1><?php the_title(); ?></h1>
																
							</a>

						</div>

						<div class="image">
							
							<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">

								<?php if ( has_post_thumbnail() ) { the_post_thumbnail('home'); } ?>
							
							</a>

						</div>

					</div>
	                
				<?php endwhile; $gallery->reset_postdata(); ?>

			</div>
				
			<ul class="_2 reset p-20 red-bg">

				Upcoming events<br><br>

				<?php

				while ($events -> have_posts()) : $events -> the_post(); 						

				$image = wp_get_attachment_image_src( get_post_thumbnail_id($post->ID), 'thumbnail' ); ?>
				
		        	<li>
							
						<span class="small-text"><?php echo date("j", strtotime(get_field("start_date"))); ?>

						<?php echo date("M", strtotime(get_field("start_date"))); ?> </span>

						<br>
						
						<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">

							<h3><?php the_title(); ?></h3>

						</a>

		            </li>				       		
		            
				<?php endwhile; ?>

			</ul>	

		<?php // If there are no upcoming events, just load in slick

		else: ?>
		
			<div class="slick-slider width">

				<?php
						
				$args = array (
					'posts_per_page'  => '5',
					'post_type' => 'post',
					'category_name' => 'featured'
				);
				
				$gallery = new WP_Query( $args );

				while ($gallery -> have_posts()) : $gallery -> the_post(); ?>
					
					<div>

						<div class="content p-20 blue-bg">

							<?php exclude_post_categories("8"); ?>

							<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
								
								<h2><?php the_title(); ?></h2>
																
							</a>

						</div>

						<div class="image">
							
							<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">

								<?php if ( has_post_thumbnail() ) { the_post_thumbnail('home'); } ?>
							
							</a>

						</div>

					</div>
		            
				<?php endwhile; $gallery->reset_postdata(); ?>

			</div>

		<?php endif; ?>			
		
		<?php if ( have_posts() ): while ( have_posts() ) : the_post(); ?>						

			<div class="home embed" style="margin-top:10px">
					
				<?php echo get_field('video'); ?>
				
			</div>
		
		<?php endwhile; endif; ?>	

	</section>
						
<?php get_footer(); ?>