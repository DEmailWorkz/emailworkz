<?php
// Temporary WordPress initialization script
// This file helps set up WordPress in Docker from scratch

// Load WordPress
require_once( dirname( __FILE__ ) . '/wp-load.php' );

// Check if WordPress is already set up
$blog_name = get_option( 'blogname' );

if ( empty( $blog_name ) ) {
    // WordPress not set up - redirect to setup
    echo "WordPress needs to be configured. Please access: http://your-domain/wp-admin/install.php";
    echo "\n\nOr you can configure it automatically. Redirecting...";
    wp_redirect( admin_url( 'install.php' ) );
    exit;
} else {
    echo "WordPress is already configured!";
    echo "\nBlog Name: " . esc_html( $blog_name );
}
?>
