<article class="inset-width p-100 p-50-md p-20-sm">

	<?php

	if( have_rows('logos') ):

	    while ( have_rows('logos') ) : the_row();
			
			$images = get_sub_field('gallery');
			$size = 'logo'; 

			echo '<h2 class="align-center">' . get_sub_field('title') . '</h2>';

			echo '<ul class="inset-width mb-50 reset row center">';

				if( $images ):

				    foreach( $images as $image ): 
				        
				        $link = get_field('link', $image['ID']); ?>	

				        <li class="col-33 col-50-md align-center p-50 p-20-sm"> 
				        	<a href="<?php echo $link; ?>" target="_blank">
								<img src="<?php echo $image['sizes']['thumbnail']; ?>" alt="<?php echo $image['alt']; ?>" />
				        	</a>
				        </li> 
           		
				  	<?php endforeach;
				
				endif; 

			echo '</ul>';

		endwhile;

	endif; ?>

</article>