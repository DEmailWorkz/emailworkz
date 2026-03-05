<?php
// Direct WordPress database installation
$host = 'mysql';
$user = 'emailwor_emusern';
$pass = 'OgSG[)Za9J1~';
$db = 'emailwor_emailworkznew';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error . "\n");
}

// Manually create WordPress tables
$tables = array(
    // wp_users
    "CREATE TABLE IF NOT EXISTS wp_users (
      ID bigint(20) unsigned NOT NULL auto_increment,
      user_login varchar(60) NOT NULL default '',
      user_pass varchar(255) NOT NULL default '',
      user_email varchar(100) NOT NULL default '',
      user_url varchar(100) NOT NULL default '',
      user_registered datetime NOT NULL default CURRENT_TIMESTAMP,
      user_activation_key varchar(255) NOT NULL default '',
      user_status int(11) NOT NULL default '0',
      display_name varchar(250) NOT NULL default '',
      PRIMARY KEY (ID)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // wp_options
    "CREATE TABLE IF NOT EXISTS wp_options (
      option_id bigint(20) unsigned NOT NULL auto_increment,
      option_name varchar(191) NOT NULL default '',
      option_value longtext NOT NULL,
      autoload varchar(20) NOT NULL default 'yes',
      PRIMARY KEY (option_id),
      UNIQUE KEY option_name (option_name)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // wp_posts
    "CREATE TABLE IF NOT EXISTS wp_posts (
      ID bigint(20) unsigned NOT NULL auto_increment,
      post_author bigint(20) unsigned NOT NULL default '0',
      post_date datetime NOT NULL default CURRENT_TIMESTAMP,
      post_date_gmt datetime NOT NULL default CURRENT_TIMESTAMP,
      post_content longtext NOT NULL,
      post_title text NOT NULL,
      post_excerpt text NOT NULL,
      post_status varchar(20) NOT NULL default 'publish',
      comment_status varchar(20) NOT NULL default 'open',
      ping_status varchar(20) NOT NULL default 'open',
      post_password varchar(255) NOT NULL default '',
      post_name varchar(200) NOT NULL default '',
      to_ping text NOT NULL,
      pinged text NOT NULL,
      post_modified datetime NOT NULL default CURRENT_TIMESTAMP,
      post_modified_gmt datetime NOT NULL default CURRENT_TIMESTAMP,
      post_content_filtered longtext NOT NULL,
      post_parent bigint(20) unsigned NOT NULL default '0',
      guid varchar(255) NOT NULL default '',
      menu_order int(11) NOT NULL default '0',
      post_type varchar(20) NOT NULL default 'post',
      post_mime_type varchar(100) NOT NULL default '',
      comment_count bigint(20) NOT NULL default '0',
      PRIMARY KEY (ID)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // wp_postmeta
    "CREATE TABLE IF NOT EXISTS wp_postmeta (
      meta_id bigint(20) unsigned NOT NULL auto_increment,
      post_id bigint(20) unsigned NOT NULL default '0',
      meta_key varchar(255) default NULL,
      meta_value longtext,
      PRIMARY KEY (meta_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // wp_comments
    "CREATE TABLE IF NOT EXISTS wp_comments (
      comment_ID bigint(20) unsigned NOT NULL auto_increment,
      comment_post_ID bigint(20) unsigned NOT NULL default '0',
      comment_author tinytext NOT NULL,
      comment_author_email varchar(100) NOT NULL default '',
      comment_author_url varchar(200) NOT NULL default '',
      comment_author_IP varchar(100) NOT NULL default '',
      comment_date datetime NOT NULL default CURRENT_TIMESTAMP,
      comment_date_gmt datetime NOT NULL default CURRENT_TIMESTAMP,
      comment_content text NOT NULL,
      comment_karma int(11) NOT NULL default '0',
      comment_approved varchar(20) NOT NULL default '1',
      comment_agent varchar(255) NOT NULL default '',
      comment_type varchar(20) NOT NULL default 'comment',
      comment_parent bigint(20) unsigned NOT NULL default '0',
      user_id bigint(20) unsigned NOT NULL default '0',
      PRIMARY KEY (comment_ID)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // wp_commentmeta
    "CREATE TABLE IF NOT EXISTS wp_commentmeta (
      meta_id bigint(20) unsigned NOT NULL auto_increment,
      comment_id bigint(20) unsigned NOT NULL default '0',
      meta_key varchar(255) default NULL,
      meta_value longtext,
      PRIMARY KEY (meta_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // wp_terms
    "CREATE TABLE IF NOT EXISTS wp_terms (
      term_id bigint(20) unsigned NOT NULL auto_increment,
      name varchar(200) NOT NULL default '',
      slug varchar(200) NOT NULL default '',
      term_group bigint(10) NOT NULL default '0',
      PRIMARY KEY (term_id),
      UNIQUE KEY slug (slug(191))
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // wp_termmeta
    "CREATE TABLE IF NOT EXISTS wp_termmeta (
      meta_id bigint(20) unsigned NOT NULL auto_increment,
      term_id bigint(20) unsigned NOT NULL default '0',
      meta_key varchar(255) default NULL,
      meta_value longtext,
      PRIMARY KEY (meta_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // wp_term_taxonomy
    "CREATE TABLE IF NOT EXISTS wp_term_taxonomy (
      term_taxonomy_id bigint(20) unsigned NOT NULL auto_increment,
      term_id bigint(20) unsigned NOT NULL default '0',
      taxonomy varchar(32) NOT NULL default '',
      description longtext NOT NULL,
      parent bigint(20) unsigned NOT NULL default '0',
      count bigint(20) NOT NULL default '0',
      PRIMARY KEY (term_taxonomy_id),
      UNIQUE KEY term_id_taxonomy (term_id,taxonomy)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // wp_term_relationships
    "CREATE TABLE IF NOT EXISTS wp_term_relationships (
      object_id bigint(20) unsigned NOT NULL default '0',
      term_taxonomy_id bigint(20) unsigned NOT NULL default '0',
      term_order int(11) NOT NULL default '0',
      PRIMARY KEY (object_id,term_taxonomy_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // wp_links
    "CREATE TABLE IF NOT EXISTS wp_links (
      link_id bigint(20) unsigned NOT NULL auto_increment,
      link_url varchar(255) NOT NULL default '',
      link_name varchar(255) NOT NULL default '',
      link_image varchar(255) NOT NULL default '',
      link_target varchar(25) NOT NULL default '',
      link_description varchar(255) NOT NULL default '',
      link_visible varchar(20) NOT NULL default 'Y',
      link_owner int(11) unsigned NOT NULL default '1',
      link_rating int(11) NOT NULL default '0',
      link_updated datetime NOT NULL default CURRENT_TIMESTAMP,
      link_rel varchar(255) NOT NULL default '',
      link_notes mediumtext NOT NULL,
      link_rss varchar(255) NOT NULL default '',
      PRIMARY KEY (link_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    // wp_usermeta
    "CREATE TABLE IF NOT EXISTS wp_usermeta (
      umeta_id bigint(20) unsigned NOT NULL auto_increment,
      user_id bigint(20) unsigned NOT NULL default '0',
      meta_key varchar(255) default NULL,
      meta_value longtext,
      PRIMARY KEY (umeta_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
);

foreach ($tables as $table) {
    if (!$conn->query($table)) {
        echo "Error creating table: " . $conn->error . "\n";
    } else {
        echo "OK\n";
    }
}

// Insert default options
$options = array(
    array('siteurl', 'http://localhost'),
    array('home', 'http://localhost'),
    array('blogname', 'EmailWorkz'),
    array('blogdescription', 'WordPress Site'),
    array('admin_email', 'admin@example.com'),
    array('users_can_register', '0'),
    array('default_role', 'subscriber'),
    array('post_max_size', '1073741824'),
    array('large_size_w', '1024'),
    array('large_size_h', '1024'),
    array('medium_size_w', '300'),
    array('medium_size_h', '300'),
    array('thumbnail_size_w', '150'),
    array('thumbnail_size_h', '150'),
    array('date_format', 'F j, Y'),
    array('time_format', 'g:i a'),
    array('timezone_string', 'UTC')
);

foreach ($options as $option) {
    $name = $conn->real_escape_string($option[0]);
    $value = $conn->real_escape_string($option[1]);
    $conn->query("INSERT IGNORE INTO wp_options (option_name, option_value, autoload) VALUES ('$name', '$value', 'yes')");
}

// Create admin user
$user_login = 'admin';
$user_email = 'admin@example.com';
$user_pass = wp_hash_password('admin123');

$user_login = $conn->real_escape_string($user_login);
$user_email = $conn->real_escape_string($user_email);

$result = $conn->query("INSERT INTO wp_users (user_login, user_pass, user_email, user_url, user_registered, user_activation_key, user_status, display_name) VALUES ('$user_login', '$user_pass', '$user_email', '', NOW(), '', 0, 'Administrator')");

if ($result) {
    $user_id = $conn->insert_id;
    echo "Admin user created with ID: $user_id\n";
    
    // Add admin capability
    $conn->query("INSERT INTO wp_usermeta (user_id, meta_key, meta_value) VALUES ($user_id, 'wp_capabilities', 'a:1:{s:13:\"administrator\";b:1;}')");
    $conn->query("INSERT INTO wp_usermeta (user_id, meta_key, meta_value) VALUES ($user_id, 'wp_user_level', '10')");
    
    echo "WordPress installation complete!\n";
    echo "Username: admin\n";
    echo "Password: admin123\n";
    echo "Login at: http://localhost/wp-login.php\n";
} else {
    echo "Error creating admin user: " . $conn->error . "\n";
}

function wp_hash_password($password) {
    // Simple password hashing - in production use proper bcrypt
    require_once('/var/www/html/wp-includes/class-phpass.php');
    $wp_hasher = new PasswordHash(8, true);
    return $wp_hasher->HashPassword(trim($password));
}

$conn->close();
?>
