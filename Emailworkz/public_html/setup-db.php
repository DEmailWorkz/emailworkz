<?php
/**
 * WordPress Database Setup Script
 * This initializes WordPress tables in an empty database
 */

// Set up WordPress environment
define('WP_USE_THEMES', false);
require('./wp-load.php');

// Check if WordPress is already set up
global $wpdb;

$tables = $wpdb->get_results("SHOW TABLES LIKE '{$wpdb->prefix}%'");

if (empty($tables)) {
    echo "WordPress database is empty. Initializing...\n";
    
    // Import WordPress core database structure
    if (function_exists('wp_install')) {
        wp_install(
            'emailworkz',           // blog title
            'admin',                // admin username
            'admin@emailworkz.co',  // admin email
            true,                   // public
            '',                     // deprec
            'Admin123456'           // admin password
        );
        echo "✓ WordPress installed successfully!\n";
        echo "Admin user: admin\n";
        echo "Admin password: Admin123456\n";
        echo "Please change the password after first login.\n";
    }
} else {
    echo "✓ WordPress is already set up with " . count($tables) . " tables.\n";
}

echo "\nDatabase Info:\n";
echo "Host: " . DB_HOST . "\n";
echo "Database: " . DB_NAME . "\n";
echo "User: " . DB_USER . "\n";
?>
