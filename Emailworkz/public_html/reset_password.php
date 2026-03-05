<?php
// Load WordPress
require('/var/www/html/wp-load.php');

// Reset password for emailworkz user
$user_id = username_exists('emailworkz');
if ($user_id) {
    wp_set_password('admin123', $user_id);
    echo "Password reset successfully to: admin123";
} else {
    echo "User not found";
}
?>
