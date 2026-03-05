<?php

function oasis_css_and_js(){ 
    // wp_deregister_script('jquery');

    wp_enqueue_style( 'bootstrap-css', get_template_directory_uri().'/assets/css/bootstrap.min.css' );
    wp_enqueue_style( 'style-css', get_template_directory_uri().'/assets/css/style.css' );
    wp_enqueue_style( 'screen-css', get_template_directory_uri().'/assets/css/screen.css' );
    wp_enqueue_style( 'responsive-css', get_template_directory_uri().'/assets/css/responsive.css' );
    wp_enqueue_style( 'slimnav-css', get_template_directory_uri().'/assets/css/slimNav_sk78.css' );
    wp_enqueue_style( 'all-css', 'https://use.fontawesome.com/releases/v5.0.9/css/all.css' );
    wp_enqueue_style( 'owl-carousel-css', get_template_directory_uri().'/assets/css/owl.carousel.css' );
    wp_enqueue_style( 'owl-theme-css', get_template_directory_uri().'/assets/css/owl.theme.css' );
    wp_enqueue_style( 'other-css', get_template_directory_uri().'/assets/css/other.css' );

    // wp_enqueue_script( 'jquery', 'http://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js', array(), '1.0.0', false );
    wp_enqueue_script( 'bootstrap-js', get_template_directory_uri() . '/assets/js/bootstrap.min.js', array('jquery'), '1.0.0', true );
    wp_enqueue_script( 'slimnav-js', get_template_directory_uri() . '/assets/js/jquery.slimNav_sk78.min.js', array('jquery'), '1.0.0', true );
    wp_enqueue_script( 'owl-js', get_template_directory_uri() . '/assets/js/owl.carousel.min.js', array('jquery'), '1.0.0', true );
    wp_enqueue_script( 'custom-js', get_template_directory_uri() . '/assets/js/custom.js', array('jquery'), '1.0.0', true );
}
add_action('wp_enqueue_scripts', 'oasis_css_and_js');