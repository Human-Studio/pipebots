<?php

// Define theme dir
define("THEME_DIR", get_template_directory_uri());

// Define functions dir
$includes_path = TEMPLATEPATH . '/functions/';

// Scripts & Styles
require_once $includes_path . 'assets.php';

// Theme features
require_once $includes_path . 'theme-init.php';

// Clean up
function cleanup_theme () {
	remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
    remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10);

    add_filter('the_generator', '__return_false');

    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
}

add_action('after_setup_theme', 'cleanup_theme');


// Hide WP version strings from scripts and styles
function remove_wp_version_strings( $src ) {
	
     global $wp_version;
     parse_str(parse_url($src, PHP_URL_QUERY), $query);
     if ( !empty($query['ver']) && $query['ver'] === $wp_version ) {
          $src = remove_query_arg('ver', $src);
     }
     return $src;
}
add_filter( 'script_loader_src', 'remove_wp_version_strings' );
add_filter( 'style_loader_src', 'remove_wp_version_strings' );


// Hide Audio Playlist and Video playlist from Media Uploader
add_filter( 'media_library_show_audio_playlist', function() { return false; });
add_filter( 'media_library_show_video_playlist', function() { return false; });


// Add ACF options page
if( function_exists('acf_add_options_page') ) {
	acf_add_options_page();
}


// Exclude 'Past Events (id 7)' category from index
function exclude_category_home( $query ) {
    if ( $query->is_home ) {
        $query->set( 'cat', '-7' );
    }
    return $query;
}
add_filter( 'pre_get_posts', 'exclude_category_home' );


// Disable comments everywhere

// Remove comments from dash
function remove_menus() {
    remove_menu_page( 'edit-comments.php' );    
}
add_action( 'admin_menu', 'remove_menus' );


add_action('admin_init', function () {
    // Redirect any user trying to access comments page
    global $pagenow;
     
    if ($pagenow === 'edit-comments.php') {
        wp_safe_redirect(admin_url());
        exit;
    }
 
    // Remove comments metabox from dashboard
    remove_meta_box('dashboard_recent_comments', 'dashboard', 'normal');
 
    // Disable support for comments and trackbacks in post types
    foreach (get_post_types() as $post_type) {
        if (post_type_supports($post_type, 'comments')) {
            remove_post_type_support($post_type, 'comments');
            remove_post_type_support($post_type, 'trackbacks');
        }
    }
});
 

// Close comments on the front-end
add_filter('comments_open', '__return_false', 20, 2);
add_filter('pings_open', '__return_false', 20, 2);
 

// Hide existing comments
add_filter('comments_array', '__return_empty_array', 10, 2);
 

// Remove comments page in menu
add_action('admin_menu', function () {
    remove_menu_page('edit-comments.php');
});
 

// Remove comments links from admin bar
add_action('init', function () {
    if (is_admin_bar_showing()) {
        remove_action('admin_bar_menu', 'wp_admin_bar_comments_menu', 60);
    }
});


// Disable Comments on Media Pages
function filter_media_comment_status( $open, $post_id ) {
    $post = get_post( $post_id );
    if( $post->post_type == 'attachment' ) {
        return false;
    }
    return $open;
}
add_filter( 'comments_open', 'filter_media_comment_status', 10 , 2 );


function add_cors_http_header(){
    // Allow from a specific origin
    if (isset($_SERVER['HTTP_ORIGIN']) && $_SERVER['HTTP_ORIGIN'] == 'https://pipebots.ac.uk') {
        header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
        header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
        header("Access-Control-Allow-Headers: X-Requested-With, Content-Type, Authorization");
    }
}
add_action('init', 'add_cors_http_header');