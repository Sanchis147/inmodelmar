<?php
/**
 * The base configuration for WordPress
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - FreeSQLDatabase ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'sql7796752' );

/** Database username */
define( 'DB_USER', 'sql7796752' );

/** Database password */
define( 'DB_PASSWORD', 'ar4228xE1e' );

/** Database hostname */
define( 'DB_HOST', 'sql7.freesqldatabase.com:3306' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 */
define( 'AUTH_KEY',         'pon_una_frase_unica_aqui' );
define( 'SECURE_AUTH_KEY',  'pon_una_frase_unica_aqui' );
define( 'LOGGED_IN_KEY',    'pon_una_frase_unica_aqui' );
define( 'NONCE_KEY',        'pon_una_frase_unica_aqui' );
define( 'AUTH_SALT',        'pon_una_frase_unica_aqui' );
define( 'SECURE_AUTH_SALT', 'pon_una_frase_unica_aqui' );
define( 'LOGGED_IN_SALT',   'pon_una_frase_unica_aqui' );
define( 'NONCE_SALT',       'pon_una_frase_unica_aqui' );

/**#@-*/

/**
 * WordPress database table prefix.
 */
$table_prefix = 'wp_';

/**
 * WordPress debugging mode.
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */

/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
