<?php

add_action('wp_enqueue_scripts', 'rare_load_scripts');
function rare_load_scripts() {
    wp_enqueue_style('bc', get_template_directory_uri() . '/style.css?v=' . time());
    wp_enqueue_script( 'bc-vendor-js', get_template_directory_uri() . '/assets/js/vendors.min.js', array('jquery'), time(), true);
    wp_enqueue_script( 'bc-custom-js', get_template_directory_uri() . '/assets/js/custom.min.js', array('bc-vendor-js'), time(), true);
}

add_theme_support( 'post-thumbnails' );
add_theme_support( 'menus' );

add_filter( 'excerpt_length', function($length) {
    return 10;
} );

function new_excerpt_more( $more ) {
    return '';
}
add_filter('excerpt_more', 'new_excerpt_more');


function create_post_types() {
    register_post_type( 'tour',
        array(
            'labels' => array(
                'name' => __( 'Tour' ),
                'singular_name' => __( 'Tour' )
            ),
            'public' => true,
            'has_archive' => true,
            'rewrite' => array('slug' => 'tour'),
            'menu_icon' => 'dashicons-admin-site'
        )
    );

    register_post_type( 'news',
        array(
            'labels' => array(
                'name' => __( 'News' ),
                'singular_name' => __( 'News' )
            ),
            'supports' => array( 'thumbnail', 'title', 'editor' ),
            'public' => true,
            'has_archive' => true,
            'rewrite' => array('slug' => 'news'),
            'menu_icon' => 'dashicons-media-text'
        )
    );

    // register_post_type( 'band',
    //     array(
    //         'labels' => array(
    //             'name' => __( 'Band' ),
    //             'singular_name' => __( 'Band' )
    //         ),
    //         'supports' => array( 'thumbnail', 'title', 'editor' ),
    //         'public' => true,
    //         'has_archive' => true,
    //         'rewrite' => array('slug' => 'band'),
    //     )
    // );

    register_post_type( 'studio',
        array(
            'labels' => array(
                'name' => __( 'Studio' ),
                'singular_name' => __( 'Studio' )
            ),
            'supports' => array( 'thumbnail', 'title' ),
            'public' => true,
            'has_archive' => 'discography/studio',
            'rewrite' => array('slug' => 'discography/studio'),
            'menu_icon'   => 'dashicons-album',
        )
    );

    register_post_type( 'live',
        array(
            'labels' => array(
                'name' => __( 'Live' ),
                'singular_name' => __( 'Live' )
            ),
            'supports' => array( 'thumbnail', 'title' ),
            'public' => true,
            'has_archive' => 'discography/live',
            'rewrite' => array('slug' => 'discography/live'),
            'menu_icon'   => 'dashicons-album',
        )
    );

    register_post_type( 'dvds',
        array(
            'labels' => array(
                'name' => __( 'DVDS' ),
                'singular_name' => __( 'DVD' )
            ),
            'supports' => array( 'thumbnail', 'title' ),
            'public' => true,
            'has_archive' => 'discography/dvds',
            'rewrite' => array('slug' => 'discography/dvds'),
            'menu_icon'   => 'dashicons-album',
        )
    );

    register_post_type( 'singles',
        array(
            'labels' => array(
                'name' => __( 'Singles' ),
                'singular_name' => __( 'Single' )
            ),
            'supports' => array( 'thumbnail', 'title' ),
            'public' => true,
            'has_archive' => 'discography/single',
            'rewrite' => array('slug' => 'discography/single'),
            'menu_icon'   => 'dashicons-album',
        )
    );

    register_post_type( 'lyrics',
        array(
            'labels' => array(
                'name' => __( 'Lyrics' ),
                'singular_name' => __( 'Lyrics' )
            ),
            'supports' => array( 'title', 'editor' ),
            'public' => true,
            'has_archive' => 'discography/lyrics',
            'rewrite' => array('slug' => 'lyrics'),
            'menu_icon'   => 'dashicons-album',
        )
    );

    register_post_type( 'videos',
        array(
            'labels' => array(
                'name' => __( 'Videos' ),
                'singular_name' => __( 'Video' )
            ),
            'supports' => array( 'title', 'thumbnail' ),
            'public' => true,
            'has_archive' => 'videos',
            'rewrite' => array('slug' => 'videos'),
            'menu_icon'   => 'dashicons-video-alt3',
        )
    );

    register_post_type( 'photos',
        array(
            'labels' => array(
                'name' => __( 'Photos' ),
                'singular_name' => __( 'Photo' )
            ),
            'supports' => array( 'title', 'thumbnail' ),
            'public' => true,
            'has_archive' => 'art/photos',
            'rewrite' => array('slug' => 'art/photos'),
            'menu_icon'   => 'dashicons-camera',
            'show_in_rest' => true,
            'rest_base'  => 'photos',
            'rest_controller_class' => 'WP_REST_Terms_Controller',
        )
    );

    register_post_type( 'posters',
        array(
            'labels' => array(
                'name' => __( 'Posters' ),
                'singular_name' => __( 'Poster' )
            ),
            'supports' => array( 'title', 'thumbnail' ),
            'public' => true,
            'has_archive' => 'art/posters',
            'rewrite' => array('slug' => 'art/posters'),
            'menu_icon'   => 'dashicons-camera',
        )
    );

    register_post_type( 'laminates',
        array(
            'labels' => array(
                'name' => __( 'Laminates' ),
                'singular_name' => __( 'Laminate' )
            ),
            'supports' => array( 'title', 'thumbnail' ),
            'public' => true,
            'has_archive' => 'art/laminates',
            'rewrite' => array('slug' => 'art/laminates'),
            'menu_icon'   => 'dashicons-camera',
        )
    );
}
add_action( 'init', 'create_post_types' );

if( function_exists('acf_add_options_page') ) {
    acf_add_options_page(array(
        'page_title'    => 'Theme General Settings',
        'menu_title'    => 'Theme Settings',
        'menu_slug'     => 'theme-general-settings',
        'capability'    => 'edit_posts',
        'redirect'      => false
    ));
}

function responsive_images( $image_id, $image_size, $max_width ) {
    // Check if the image ID is not blank
    if ( $image_id != '' ) {
        // Set the default src image size
        $image_src = wp_get_attachment_image_url( $image_id, $image_size );
        // Set the srcset with various image sizes
        $image_srcset = wp_get_attachment_image_srcset( $image_id, $image_size );
        // Generate the markup for the responsive image
        echo 'src="' . $image_src . '" srcset="' . $image_srcset . '" sizes="(max-width: ' . $max_width . ') 100vw, ' . $max_width . '"';
    }
}

function getVideoID($url) {
    preg_match("/^(?:http(?:s)?:\/\/)?(?:www\.)?(?:m\.)?(?:youtu\.be\/|youtube\.com\/(?:(?:watch)?\?(?:.*&)?v(?:i)?=|(?:embed|v|vi|user)\/))([^\?&\"'>]+)/", $url, $matches);
    return $matches[1];
}

function get_ajax_posts() {
    $id = $_POST['post'];
    $new_post = get_post($id);

    $new_thumbnail = get_the_post_thumbnail_url($new_post->ID);
    $year = date('Y', strtotime(get_field('art_date', $new_post->ID)));

    global $post; 
    $post = get_post( $id, OBJECT );
    setup_postdata( $post );

    $previous_post = get_previous_post()->ID;
    $next_post = get_next_post()->ID;

    wp_reset_postdata();
    

    $new_post->thumb = $new_thumbnail;
    $new_post->year = $year;
    $new_post->previous_post = $previous_post;
    $new_post->next_post = $next_post;

    $json = json_encode($new_post);

    echo $json;

    exit;
}

// Fire AJAX action for both logged in and non-logged in users
add_action('wp_ajax_get_ajax_posts', 'get_ajax_posts');
add_action('wp_ajax_nopriv_get_ajax_posts', 'get_ajax_posts');

# Correct SSL Bug
function correct_url_ssl($url)
{
  if( function_exists('is_ssl') && is_ssl() )
  {
    return str_replace('http://', 'https://', $url);
  }
  return $url;
}
add_filter('wp_get_attachment_url', 'correct_url_ssl');
