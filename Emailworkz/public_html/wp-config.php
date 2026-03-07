<?php
define('WP_AUTO_UPDATE_CORE', 'minor');// This setting is required to make sure that WordPress updates can be properly managed in WordPress Toolkit. Remove this line if this WordPress website is not managed by WordPress Toolkit anymore.
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the
 * installation. You don't have to use the web site, you can
 * copy this file to "wp-config.php" and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * MySQL settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://codex.wordpress.org/Editing_wp-config.php
 *
 * @package WordPress
 */

// ** MySQL settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', getenv('DB_NAME') ?: 'emailwor_emailworkznew' );

/** MySQL database username */
define( 'DB_USER', getenv('DB_USER') ?: 'emailwor_emusern' );

/** MySQL database password */
define( 'DB_PASSWORD', getenv('DB_PASSWORD') ?: 'OgSG[)Za9J1~' );

/** MySQL hostname */
define( 'DB_HOST', getenv('DB_HOST') ?: 'mysql' );

/** Database Charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The Database Collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication Unique Keys and Salts.
 *
 * Change these to different unique phrases!
 * You can generate these using the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}
 * You can change these at any point in time to invalidate all existing cookies. This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'emailworkz_auth_key_2026_unique_key_01' );
define( 'SECURE_AUTH_KEY',  'emailworkz_secure_auth_key_2026_unique_02' );
define( 'LOGGED_IN_KEY',    'emailworkz_logged_in_key_2026_unique_key_03' );
define( 'NONCE_KEY',        'emailworkz_nonce_key_2026_unique_key_04' );
define( 'AUTH_SALT',        'emailworkz_auth_salt_2026_unique_key_05' );
define( 'SECURE_AUTH_SALT', 'emailworkz_secure_auth_salt_2026_unique_06' );
define( 'LOGGED_IN_SALT',   'emailworkz_logged_in_salt_2026_unique_07' );
define( 'NONCE_SALT',       'emailworkz_nonce_salt_2026_unique_key_08' );

/**#@-*/

/**
 * WordPress Database Table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the Codex.
 *
 * @link https://codex.wordpress.org/Debugging_in_WordPress
 */
define( 'WP_DEBUG', true );
define( 'WP_DEBUG_LOG', true );
define( 'WP_DEBUG_DISPLAY', false );
define( 'WP_DISABLE_FATAL_ERROR_HANDLER', false );
error_reporting(E_ERROR);

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __FILE__ ) . '/' );
}

// Dynamically set WP_HOME and WP_SITEURL
if ( ! defined( 'WP_HOME' ) ) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    define( 'WP_HOME', $protocol . $_SERVER['HTTP_HOST'] );
}
if ( ! defined( 'WP_SITEURL' ) ) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
    define( 'WP_SITEURL', $protocol . $_SERVER['HTTP_HOST'] );
}

/** Sets up WordPress vars and included files. */
require_once( ABSPATH . 'wp-settings.php' );
