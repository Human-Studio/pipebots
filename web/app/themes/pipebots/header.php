<!DOCTYPE html>

<html lang="en">
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">  
					
		<link rel="apple-touch-icon" sizes="180x180" href="<?php echo THEME_DIR; ?>/assets/img/apple-touch-icon.png">
		<link rel="icon" type="image/png" sizes="32x32" href="<?php echo THEME_DIR; ?>/assets/img/favicon-32x32.png">
		<link rel="icon" type="image/png" sizes="16x16" href="<?php echo THEME_DIR; ?>/assets/img/favicon-16x16.png">
		<link rel="manifest" href="<?php echo THEME_DIR; ?>/assets/img/site.webmanifest">
		<link rel="mask-icon" href="<?php echo THEME_DIR; ?>/assets/img/safari-pinned-tab.svg" color="#5bbad5">
		<link rel="shortcut icon" href="<?php echo THEME_DIR; ?>/assets/img/favicon.ico">
		
		<title><?php wp_title( '|', true, 'right' ); ?><?php bloginfo( 'name' ); ?></title>  

		<!-- Global site tag (gtag.js) - Google Analytics -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=UA-40270559-13"></script>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag(){dataLayer.push(arguments);}
			gtag('js', new Date());

			gtag('config', 'UA-40270559-13');
		</script>

		<?php wp_head(); ?>  
	</head>
		
	<body <?php body_class(); ?>>
		<header>
			<div class="row container container-lg wrap gap-50">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" title="<?php echo esc_attr( get_bloginfo( 'name', 'display' ) ); ?>" rel="home">
					<img src="<?php echo THEME_DIR; ?>/assets/img/pipebots.png" width='225'>
				</a>
				
				<a class="menu-link" href="#menu"></a>

				<?php wp_nav_menu( array ( 'menu' => 'Header Menu', 'container' => '', 'menu_class' => 'wrap reset menu' )); ?>
			</div>
		</header>