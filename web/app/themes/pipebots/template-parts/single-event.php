<h1><?php the_title(); ?></h1>	

<ul class="no-style mb-10">
	<?php if(get_field('start_date')) { ?>
		<li>		
			<i class="fas fa-calendar-alt"></i> 
							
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

		<li>
			<i class="fas fa-clock"></i>

			<?php if(get_field('start_time')) {
				the_field('start_time'); 
			}

			if(get_field('end_time')) {
				echo ' - ';
				the_field('end_time');
			} ?>

		</li>
							
	<?php } ?>
					
	<?php if(get_field('location')) { ?>			
		<li>
			<i class="fas fa-map-marker"></i>
			<?php the_field('location'); ?>
		</li>					
	<?php } ?>			

	<?php if(get_field('url')) { ?>					
		<li >
			<i class="fas fa-external-link-square-alt"></i>

			<a href="<?php the_field('url'); ?>" target="_blank">
				More info
			</a>
		</li>					
	<?php } ?>
</ul>