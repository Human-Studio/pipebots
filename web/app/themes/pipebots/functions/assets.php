<?php
	
// Load scripts and styles	
function load_assets() {  
	
	// Styles
    wp_register_style( 'mainStyles',  get_stylesheet_directory_uri() . '/style.css', array(), filemtime( get_stylesheet_directory() . '/style.css') );  
    wp_enqueue_style( 'mainStyles' );
          
    wp_register_style( 'googleFonts', 'https://fonts.googleapis.com/css?family=Space+Mono:400,400i,700,700i|Work+Sans:400,700' );
    wp_enqueue_style( 'googleFonts');
	   
	wp_register_style( 'fontAwesome', 'https://use.fontawesome.com/releases/v5.7.2/css/all.css' );
    wp_enqueue_style( 'fontAwesome');		

    // Scripts
    wp_register_script( 'owl-carousel', THEME_DIR . '/assets/js/owl.carousel.min.js', array( 'jquery' ), '', true );
    wp_enqueue_script( 'owl-carousel' );

	wp_register_script( 'theme-scripts', THEME_DIR . '/assets/js/theme.scripts.js', '', '', true );
    wp_enqueue_script( 'theme-scripts' );

}

add_action( 'wp_enqueue_scripts', 'load_assets' );