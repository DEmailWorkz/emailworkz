<?php
/**
 * Complete WordPress Database Installation
 * This script creates all necessary WordPress tables and initializes the database
 */

define('WP_INSTALLING', true);

// Load WordPress
require_once('/var/www/html/wp-load.php');
require_once('/var/www/html/wp-admin/includes/upgrade.php');

// Create all WordPress tables using the built-in schema
echo "Creating WordPress database tables...\n";

// Get the WordPress schema
$schema = wp_get_db_schema('all');

// Execute dbDelta to create tables
$result = dbDelta($schema, false);

echo "Database tables created/updated:\n";
foreach ($result as $table => $msg) {
    echo "  $table: $msg\n";
}

// Insert basic WordPress options
$options = array(
    'siteurl' => 'http://localhost',
    'home' => 'http://localhost',
    'blogname' => 'EmailWorkz',
    'blogdescription' => 'Welcome to EmailWorkz',
    'users_can_register' => '0',
    'default_role' => 'subscriber',
    'admin_email' => 'admin@example.com',
    'mailserver_url' => 'localhost',
    'mailserver_login' => 'login@example.com',
    'mailserver_pass' => 'password',
    'mailserver_port' => '110',
    'large_size_w' => '1024',
    'large_size_h' => '1024',
    'medium_size_w' => '300',
    'medium_size_h' => '300',
    'medium_large_size_w' => '768',
    'medium_large_size_h' => '0',
    'thumbnail_size_w' => '150',
    'thumbnail_size_h' => '150',
    'thumbnail_crop' => '1',
    'permalink_structure' => '/%postname%/',
    'rewrite_rules' => '',
    'date_format' => 'F j, Y',
    'time_format' => 'g:i a',
    'start_of_week' => '1',
    'blog_public' => '1',
);

echo "\nInserting WordPress options...\n";
foreach ($options as $name => $value) {
    $option_id = get_option($name);
    if (empty($option_id)) {
        add_option($name, $value, '', 'yes');
        echo "  Added option: $name\n";
    }
}

// Create default admin user
echo "\nCreating administrator user...\n";
$user_id = wp_create_user('admin', 'admin123', 'admin@example.com');

if (is_wp_error($user_id)) {
    echo "Error creating user: " . $user_id->get_error_message() . "\n";
} else {
    // Set as administrator
    $user = new WP_User($user_id);
    $user->set_role('administrator');
    
    // Set display name
    wp_update_user(array(
        'ID' => $user_id,
        'display_name' => 'Administrator'
    ));
    
    echo "Administrator user created:\n";
    echo "  User ID: $user_id\n";
    echo "  Username: admin\n";
    echo "  Password: admin123\n";
}

// Create default pages and posts
echo "\nCreating default content...\n";

// Create a sample page
$page_id = wp_insert_post(array(
    'post_title' => 'Sample Page',
    'post_content' => 'This is a sample page for your WordPress site.',
    'post_status' => 'publish',
    'post_type' => 'page',
    'post_author' => $user_id,
));

if ($page_id) {
    echo "  Sample page created (ID: $page_id)\n";
    update_option('page_on_front', $page_id);
    update_option('show_on_front', 'page');
}

// Create default category
$cat_id = wp_create_category('Uncategorized');
if ($cat_id) {
    echo "  Default category created (ID: $cat_id)\n";
    update_option('default_category', $cat_id);
}

echo "\n✓ WordPress installation complete!\n";
echo "\nYou can now:\n";
echo "  1. Visit http://localhost\n";
echo "  2. Log in at http://localhost/wp-login.php\n";
echo "  3. Username: admin\n";
echo "  4. Password: admin123\n";
?>
