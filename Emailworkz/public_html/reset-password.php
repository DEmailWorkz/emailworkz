<?php
require '/var/www/html/wp-load.php';

$user_id = 1;
$password = 'admin123';

wp_set_password($password, $user_id);

echo "Password updated for user ID: $user_id\n";
echo "Username: admin\n";
echo "New password: admin123\n";
?>
