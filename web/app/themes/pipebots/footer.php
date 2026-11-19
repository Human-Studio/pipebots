		<footer style="background-image: url(<?php echo THEME_DIR; ?>/assets/img/footer-bg.png)">
			
			<div class="width p-50 p-20-sm">
				
				<div class="mb-20 clearfix">
						
					<?php if ( is_active_sidebar( 'footer-widgets' ) ) : ?>

						<?php dynamic_sidebar( 'footer-widgets' ); ?>

					<?php endif; ?>	

					<?php wp_nav_menu( array ( 'menu' => 'Footer Menu', 'container' => '', 'menu_class' => 'reset')); ?>

					<?php social_media(); ?>

				</div>
				
				<small>&copy; <?php echo date('Y'); ?> <?php bloginfo( 'name' ); ?></small>
		
			</div>
			
		</footer>
				
		<?php wp_footer(); ?> 

    </body>

</html>