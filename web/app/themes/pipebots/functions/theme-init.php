<?php





// Assign category and tags to pages

function add_taxonomies_to_pages() {
	
	register_taxonomy_for_object_type( 'post_tag', 'page' );
	register_taxonomy_for_object_type( 'category', 'page' );
	
}

add_action( 'init', 'add_taxonomies_to_pages' );





// Enable featured images

add_theme_support( 'post-thumbnails' );





// Custom image size example (name, width, height, crop)

add_image_size( 'people', 250, 250, true );

add_image_size( 'logo', 9999, 100, false );

add_image_size( 'home', 1000, 500, true );


// Enable custom menus

function register_my_menus() {
  register_nav_menus(
    array(
      'header' => __( 'Header Menu' ),
      'footer' => __( 'Footer Menu' ),
      'social' => __( 'Social Media' )
    )
  );
}

add_action( 'init', 'register_my_menus' );





// Wrap oEmbeds in a div (so we can make them responsive)

add_filter( 'embed_oembed_html', 'oembed_filter', 10, 4 ) ;

function oembed_filter($html, $url, $attr, $post_ID) {
	
	$return = '<div class="embed">'.$html.'</div>';
	return $return;

}





// Excerpt length

function new_excerpt_length($length) {
	
    return 40;
    
}

add_filter('excerpt_length', 'new_excerpt_length');





// Read more link after excerpt

function new_excerpt_more( $more ) {
	
	return ' (<a class="read-more" href="'. get_permalink( get_the_ID() ) . '">' . __('Read More') . '</a>)';
	
}

add_filter( 'excerpt_more', 'new_excerpt_more' );





// Child pages menu

function child_pages_list() {
   
    global $post;
    
    if($post->post_parent){
        $ancestors = array_reverse(get_post_ancestors($post->ID));
        return $ancestors[0];
    }
    
    return $post->ID;
    
}





// Check if page has children

function has_children() {

	global $post;

	return count( get_posts( array('post_parent' => $post->ID, 'post_type' => $post->post_type) ) );

}






// Post nav 

function post_nav(){

	echo '<ul class="posts reset row">';

	$next_post = get_next_post(); 
	$prev_post = get_previous_post(); 
	
	if (!empty( $prev_post )):
		
		$prevThumbnail = get_the_post_thumbnail_url( $prev_post->ID );

		echo '<li class="col-50 bg-img" style="background-image: url(' . $prevThumbnail . ')"><a href="' . get_the_permalink($prev_post) . '"><div class="gradient"></div><h3><i class="fas fa-angle-double-left"></i> ' . $prev_post->post_title . '</h3></a></li>';	
		else: echo '<li class="empty col-50"></li>';

	endif;	

	if (!empty( $next_post )):

		$nextThumbnail = get_the_post_thumbnail_url( $next_post->ID );

		echo '<li class="col-50 bg-img" style="text-align:right; background-image: url(' . $nextThumbnail . ')"><a href="' . get_the_permalink($next_post) . '"><div class="gradient"></div><h3>' . $next_post->post_title . ' <i class="fas fa-angle-double-right"></i></h3></a></li>';	

		else: echo '<li class="empty col-50"></li>';

	endif;

	echo '</ul>';	

}





// Regster sidebar & footer widgets

function register_widgets() {
	register_sidebar( array(
		'name' => __( 'Sidebar Widgets' ),
		'id' => 'sidebar-widgets',
		'description' => __( 'Appears on the side of posts and pages' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget' => '</div>',
		'before_title' => '<h4>',
		'after_title' => '</h4>',
	) );
	
	register_sidebar( array(
		'name' => __( 'Footer Widgets' ),
		'id' => 'footer-widgets',
		'description' => __( 'Appears in the footer' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget' => '</div>',
		'before_title' => '<p>',
		'after_title' => '</p>',
	) );

	
}

add_action( 'widgets_init', 'register_widgets' );





// Register post type

function people_post_type() {
   
    // Labels
    	
    $singular = 'Person';
	$plural = 'People';
	$labels = array(
		'name' => $plural,
		'singular_name' => $singular,
		'menu_name' => $plural,
		'add_new' => ("Add New $singular"),
		'add_new_item' => __("Add New $singular"),
		'edit_item' => __("Edit $singular"),
		'new_item' => __("New $singular"),
		'view_item' => __("View $singular"),
		'search_items' => __("Search $plural"),
		'not_found' =>  __("No $plural Found"),
		'not_found_in_trash' => __("No $plural Found in Trash"),
		'parent_item_colon' => ''
	);
	
	// Register post type
	
	register_post_type( str_replace(' ', '-', strtolower($plural)) , array(
		'labels' => $labels,
		'public' => true,
		'has_archive' => false,
		'menu_icon' => 'dashicons-groups',
		'supports' => array('title', 'thumbnail', 'editor', 'custom-fields', 'page-attributes')
	) );
	
}

add_action( 'init', 'people_post_type', 0 );





// Register custom taxonomy

function custom_taxonomy() {
	
	// Labels
	
	$singular = 'Role';
	$plural = 'Roles';
	$labels = array(
		'name' => $plural,
		'singular_name' => $singular,
		'search_items' =>  __("Search $singular"),
		'all_items' => __("All $singular"),
		'parent_item' => __("Parent $singular"),
		'parent_item_colon' => __("Parent $singular:"),
		'edit_item' => __("Edit $singular"),
		'update_item' => __("Update $singular"),
		'add_new_item' => __("Add New $singular"),
		'new_item_name' => __("New $singular Name"),
	);
	
	// Register and attach to 'people' post type
	
	register_taxonomy( str_replace(' ', '-', strtolower($plural)), 'people', array(
		'labels' => $labels,
		'public' => true,
		'show_ui' => true,
		'show_admin_column' => true,
		'show_in_nav_menus' => true,
		'hierarchical' => true,
		'query_var' => true,
		'rewrite' => false,
	) );
}

add_action( 'init', 'custom_taxonomy', 0 );





// Alter the output of the default gallery (for use in the footer image widget)

add_filter('post_gallery', 'my_post_gallery', 10, 2);
function my_post_gallery($output, $attr) {
    global $post;

    if (isset($attr['orderby'])) {
        $attr['orderby'] = sanitize_sql_orderby($attr['orderby']);
        if (!$attr['orderby'])
            unset($attr['orderby']);
    }

    extract(shortcode_atts(array(
        'order' => 'ASC',
        'orderby' => 'menu_order ID',
        'id' => $post->ID,
        'itemtag' => 'dl',
        'icontag' => 'dt',
        'captiontag' => 'dd',
        'columns' => 3,
        'size' => 'thumbnail',
        'include' => '',
        'exclude' => ''
    ), $attr));

    $id = intval($id);
    if ('RAND' == $order) $orderby = 'none';

    if (!empty($include)) {
        $include = preg_replace('/[^0-9,]+/', '', $include);
        $_attachments = get_posts(array('include' => $include, 'post_status' => 'inherit', 'post_type' => 'attachment', 'post_mime_type' => 'image', 'order' => $order, 'orderby' => $orderby));

        $attachments = array();
        foreach ($_attachments as $key => $val) {
            $attachments[$val->ID] = $_attachments[$key];
        }
    }

    if (empty($attachments)) return '';

    // Output

    // Now you loop through each attachment
    foreach ($attachments as $id => $attachment) {
        
        // Fetch the image & url acf
        
        global $post;
        
        $img = wp_get_attachment_image_src($id, 'thumbnail');
		$link = get_field('link', $id);
		
		if ($link): 
		
	        $output .= "<a href='$link' target='_blank'>";
	        $output .= "<img src='{$img[0]}'>";        
	        $output .= "</a>";
        
        else :
        
	        $output .= "<img src='{$img[0]}'>";        
        
        endif;        
        
    }

    return $output;
}





// Social media links from acf options page

function social_media($text = false) {
	
	// Get the fields	
	$mail = get_field('email_address','option');	
	$twitter = get_field('twitter','option');
	$facebook = get_field('facebook','option');
	$linkedin = get_field('linkedin','option');
	$instagram = get_field('instagram','option');
	$vimeo = get_field('vimeo','option');
	$youtube = get_field('youtube','option');
	
	// Create the array		
	$mailli = array('class'=>'fas fa-envelope', 'link'=> 'mailto:' . $mail, 'text'=>'Send us an Email');
	$twitterli = array('class'=>'fab fa-twitter', 'link'=> $twitter, 'text'=>'Follow us on Twitter');
	$facebookli = array('class'=>'fab fa-facebook', 'link'=> $facebook, 'text'=>'Like us on Facebook');
	$linkedinli = array('class'=>'fab fa-linkedin', 'link'=> $linkedin, 'text'=>'Follow us on LinkedIn');
	$instagramli = array('class'=>'fab fa-instagram', 'link'=> $instagram, 'text'=>'Follow us on Instagram');
	$vimeoli = array('class'=>'fab fa-vimeo', 'link'=> $vimeo, 'text'=>'Watch us on Vimeo');
	$youtubeli = array('class'=>'fab fa-youtube', 'link'=> $youtube, 'text'=>'Watch us on YouTube');
	
	// If field is not empty, add it to the array	
	$sociallinks = array();
		if($mail != '') {
			$sociallinks[] = $mailli;
		}
		if($twitter != '') {
			$sociallinks[] = $twitterli;
		}
		if($facebook != '') {
			$sociallinks[] = $facebookli;
		}
		if($linkedin != '') {
			$sociallinks[] = $linkedinli;
		}	
		if($instagram != '') {
			$sociallinks[] = $instagramli;
		}
		if($vimeo != '') {
			$sociallinks[] = $vimeoli;
		}
		if($youtube != '') {
			$sociallinks[] = $youtubeli;
		}
		
	    if ($text === true) {

	    	$output = "<ul class='social'>";
	    
	    } else {
		
			$output = "<ul class='social'>";
		    
	    }

			// Run your loop to get the links
			foreach($sociallinks as $social ) {
				
            	$output .= "<li>";
	            $output .= "<a href='$social[link]' target='_blank'>";
            	$output .= "<i class='$social[class]' style='margin-right: 10px;'></i>";
				$output .= "</a>";
				$output .= "</li>";
           }     
       
       $output .= "</ul>";
		
    echo $output;

}




// Exclude category from listing using id 

function exclude_post_categories($excl='', $spacer=' ') {
  
  global $post;
  
  $categories = get_the_category($post->ID);

  if (!empty($categories)) {

    $exclude = $excl;
    $exclude = explode(",", $exclude);
    $thecount = count(get_the_category()) - count($exclude);

    foreach ($categories as $cat) {

      $html = '';

      if (!in_array($cat->cat_ID, $exclude)) {

        $html .= '<a href="' . get_category_link($cat->cat_ID) . '" ';
        $html .= 'title="' . $cat->cat_name . '">' . $cat->cat_name . '</a>';

        if ($thecount > 0) {

          $html .= $spacer;

        }

        $thecount--;

        echo $html;

      }

    }

  }

}



/**
 * Modify YouTube Embeds to Disable Cookies.
 * 
 * @link https://www.wpexplorer.com/wordpress-youtube-embeds-nocookie/
 */
add_filter( 'embed_oembed_html', function( $html, $url, $attr, $post_id ) {
    if ( str_contains( $url, 'youtube.com' ) || str_contains( $url, 'youtu.be' ) ) {
		$html = str_replace( 'youtube.com', 'youtube-nocookie.com', $html );        
		$html = str_replace( 'youtu.be', 'youtube-nocookie.com', $html );
        $html = preg_replace( '@embed/([^"&]*)@', 'embed/$1&showinfo=0&modestbranding=1&autohide=1&rel=0', $html );
	}
	return $html;
}, 10, 4 );