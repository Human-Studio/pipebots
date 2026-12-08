		<footer style="background-image: url(<?php echo THEME_DIR; ?>/assets/img/footer-bg.png)">
			<div class="container container-lg col gap-20">
				<?php if ( is_active_sidebar( 'footer-widgets' ) ) :
					dynamic_sidebar( 'footer-widgets' );
				endif; ?>
				
				<div>
					<?php wp_nav_menu( array ( 'menu' => 'Footer Menu', 'container' => '', 'menu_class' => 'reset'));

					social_media(); ?>
				</div>

				<small>&copy; <?php echo date('Y'); ?> <?php bloginfo( 'name' ); ?></small>
		</footer>
				
		<?php wp_footer(); ?> 

    </body>
</html>