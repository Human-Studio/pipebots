<div class="col-50 col-100-sm">

	<?php if ( has_post_thumbnail() ) { the_post_thumbnail('thumbnail'); } ?>

</div>

<div class="col-50 col-100-sm p-50 p-20-sm">

	<h2><?php the_title(); ?></h2>

	<h3><?php the_field('role'); ?><br><?php the_field('university'); ?></h3>	

	<?php if(get_field('url')) { ?>

		<h4 style="margin:0"><i class="fas fa-external-link-square-alt"></i> <a href="<?php the_field('url');?>" target="_blank">More info</a></h4>

	<?php } 

	if(get_field('email')) { ?>

		<h4><i class="fas fa-envelope"></i> <a href="mailto:<?php the_field('email');?>"><?php the_field('email');?></a></h4>				

	<?php } ?>

	<?php 

	if( get_field('themes')): 			

	$posts = get_field('themes'); ?>
	    
	    <h3 style="margin:0">Themes</h3>

	    <ul class="reset">

		    <?php foreach( $posts as $post): setup_postdata($post); ?>

		    	<li>

					<a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>">
						
						<h4 style="margin:0;"><?php the_title(); ?></h4>
														
					</a>

		        </li>	

		    <?php endforeach; ?>

	    </ul>

	    <?php wp_reset_postdata(); ?>

	<?php endif; ?>

</div>