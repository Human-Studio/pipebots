<?php get_header(); ?>
						
		<section class="clearfix">
			
			<div class="intro p-50 align-center bg-img-header" style="background-image: url(<?php the_field('background', 6); ?>)">
				
				<h1 style="margin:0"><?php echo single_cat_title(); ?></h1>
				
			</div>

			<ul class="reset posts row width p-10">

				<?php 

				if ( have_posts() ): while ( have_posts() ) : the_post(); 		
				
				$image = wp_get_attachment_image_src( get_post_thumbnail_id($post->ID), 'thumbnail' ); ?>
						
		        	<li class="bg-img card-25 card-50-md" style="background-image: url('<?php echo $image['0']; ?>')">

						<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
							
							<div class="gradient"></div>

							<h3><?php the_title(); ?></h3>

							<?php if (in_category('Events')) { ?>

								<span class='p-30 p-20-sm date'>
													
									<strong><?php echo date("j", strtotime(get_field("start_date"))); ?></strong>

									<?php echo date("M", strtotime(get_field("start_date"))); ?> 

								</span>

							<?php } ?>
																
						</a>

	                </li>				       		
			                					
				<?php endwhile; endif; ?>

			</ul>
	
		</section>
				
<?php get_footer(); ?>