<div class="col-50 col-100-sm" style="position: relative;">
	
	<span class='p-30 p-20-sm date'>

		<strong><?php echo date("j", strtotime(get_field("start_date"))); ?></strong>

		<?php echo date("M", strtotime(get_field("start_date"))); ?> 

	</span>	

	<?php if ( has_post_thumbnail() ) { the_post_thumbnail('thumbnail'); } ?>

</div>

<div class="p-50 p-20-sm col-50 col-100-sm">
	
	<h1><?php the_title(); ?><br></h1>	

	<ul class="fa-ul">
						
		<?php if(get_field('start_date')) { ?>
							
			<li>
							
				<span class="fa-li"><i class="fas fa-calendar-alt"></i> </span>
								
				<?php 
						
				if(get_field('start_date')) {
					echo date("M j", strtotime(get_field("start_date")));
				}	
																	
				if(get_field('end_date')) { 
					echo (' - ') . date("M j", strtotime(get_field("end_date")));
				} 
												
				if(get_field('start_date')) {
					echo date(" Y", strtotime(get_field("start_date")));
				} ?>
								
			</li>
						
		<?php } ?>
						
		<?php if(get_field('start_time')) { ?>
								
			<li><span class="fa-li"><i class="fas fa-clock"></i></span> 

				<?php 
				
				if(get_field('start_time')) {

					the_field('start_time'); 
				}

				if(get_field('end_time')) {

					echo ' - ';

					the_field('end_time');

				} ?>

			</li>
								
		<?php } ?>
						
		<?php if(get_field('location')) { ?>
									
			<li><span class="fa-li"><i class="fas fa-map-marker"></i></span> <?php the_field('location'); ?></li>
									
		<?php } ?>			

		<?php if(get_field('url')) { ?>
									
			<li ><span class="fa-li"><i class="fas fa-external-link-square-alt"></i></span> <a href="<?php the_field('url'); ?>" target="_blank">More info</a></li>
									
		<?php } ?>

	</ul>		

	<?php get_template_part('template-parts/share') ?>

</div>