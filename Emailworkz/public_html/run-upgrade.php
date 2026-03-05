<?php
define('WP_INSTALLING', true);
require '/var/www/html/wp-load.php';
require '/var/www/html/wp-admin/includes/upgrade.php';

echo "Running WordPress database upgrade...\n";
wp_upgrade();
echo "Database upgrade complete!\n";
?>
