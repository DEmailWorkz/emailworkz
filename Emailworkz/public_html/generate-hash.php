<?php
// Generate proper WordPress password hash
require '/var/www/html/wp-includes/class-phpass.php';
$wp_hasher = new PasswordHash(8, true);
$hash = $wp_hasher->HashPassword('admin123');
echo $hash;
?>
