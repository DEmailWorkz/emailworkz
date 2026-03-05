<?php
// Temporary setup script - run WordPress installation
// Place this in public_html/ as setup.php temporarily

// Prevent WordPress from checking if tables exist
define( 'WP_INSTALLING', true );

// Load WordPress
require_once( __DIR__ . '/wp-load.php' );
require_once( __DIR__ . '/wp-admin/includes/upgrade.php' );

// Create tables
dbDelta( wp_get_db_schema( 'all' ) );

// Create default site options
$wpdb->insert( $wpdb->options, array(
    'option_name' => 'siteurl',
    'option_value' => 'http://localhost',
    'autoload' => 'yes'
), array( '%s', '%s', '%s' ) );

$wpdb->insert( $wpdb->options, array(
    'option_name' => 'home',
    'option_value' => 'http://localhost',
    'autoload' => 'yes'
), array( '%s', '%s', '%s' ) );

$wpdb->insert( $wpdb->options, array(
    'option_name' => 'blogname',
    'option_value' => 'EmailWorkz',
    'autoload' => 'yes'
), array( '%s', '%s', '%s' ) );

$wpdb->insert( $wpdb->options, array(
    'option_name' => 'blogdescription',
    'option_value' => 'WordPress Site',
    'autoload' => 'yes'
), array( '%s', '%s', '%s' ) );

// Create admin user
$user_id = wp_create_user( 'admin', wp_generate_password( 24, true ), 'admin@example.com' );

if ( is_wp_error( $user_id ) ) {
    echo 'Error creating user: ' . $user_id->get_error_message();
} else {
    // Set user as administrator
    $user = new WP_User( $user_id );
    $user->set_role( 'administrator' );
    
    echo 'WordPress installation complete!<br>';
    echo 'Admin User ID: ' . $user_id . '<br>';
    echo 'Username: admin<br>';
    echo 'Password: (auto-generated, check email)<br>';
    echo '<a href="http://localhost/wp-login.php">Go to Login</a>';
}
?>
