<p class="share row gap-10 align-center">Share
	
	<!-- TWITTER -->
	<a href="http://twitter.com/home/?status=<?php bloginfo( 'name' ); ?>: <?php the_title(); ?> - <?php the_permalink(); ?>" onclick="javascript:window.open(this.href,'', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=600,width=600');return false;" title="Tweet this!"><i class="fab fa-twitter"></i></a>
					
	<!-- FACEBOOK -->
	<a href="http://www.facebook.com/sharer.php?u=<?php the_permalink();?>&amp;t=<?php the_title(); ?>" onclick="javascript:window.open(this.href,'', 'menubar=no,toolbar=no,resizable=yes,scrollbars=yes,height=600,width=600');return false;" title="Share on Facebook."><i class="fab fa-facebook"></i></a>
										
	<!-- EMAIL -->
	<a class="email" title="Email a friend" href="#" onclick="javascript:window.location='mailto:?subject=<?php bloginfo( 'name' ); ?> | <?php the_title(); ?>&body=<?php the_title(); ?>: ' + window.location;"><i class="fas fa-envelope"></i></a>
	
</p>