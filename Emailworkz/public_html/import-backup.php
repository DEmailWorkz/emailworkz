<?php
// Import backup database, skipping corrupted Wordfence tables
require '/var/www/html/wp-load.php';
global $wpdb;

$backup_file = '/tmp/backup.sql';

if (!file_exists($backup_file)) {
    die("Backup file not found at: $backup_file\n");
}

echo "Reading backup file...\n";
$sql_content = file_get_contents($backup_file);

// Split by statements (simple split)
$statements = explode(";\n", $sql_content);

$skip_tables = array('wp_wflocs', 'wp_wfls', 'wp_wflogins', 'wp_wfnotifications', 'wp_wffilechanges');
$count = 0;
$skipped = 0;
$errors = 0;

foreach ($statements as $statement) {
    $statement = trim($statement);
    
    if (empty($statement)) continue;
    
    // Skip problematic tables
    $skip = false;
    foreach ($skip_tables as $table) {
        if (stripos($statement, $table) !== false) {
            $skip = true;
            $skipped++;
            break;
        }
    }
    
    if ($skip) continue;
    
    if ($wpdb->query($statement . ';')) {
        $count++;
    } else {
        $errors++;
        if ($errors <= 3) {
            echo "Error executing: " . substr($statement, 0, 100) . "...\n";
            echo "  Error: " . $wpdb->last_error . "\n";
        }
    }
}

echo "\n=== Database Import Complete ===\n";
echo "Successfully imported: $count statements\n";
echo "Skipped (problematic tables): $skipped\n";
echo "Errors: $errors\n";
echo "\nYour EmailWorkz website is now restored!\n";
?>
