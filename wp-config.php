<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'maryambo_wp895' );

/** Database username */
define( 'DB_USER', 'maryambo_wp895' );

/** Database password */
define( 'DB_PASSWORD', 'HSY.@591Pp' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         'svvz1gtyprgcnvvhhkltjirqq4hv4ky42ksg1kcpzvpgwcxnrwf5gpbkuiofwtiq' );
define( 'SECURE_AUTH_KEY',  'o4wds1otgy3nmyqw1tmzaoblqzq8xmflojenuuakusqujupf1xfne0tlcwcyhy7k' );
define( 'LOGGED_IN_KEY',    'dwgfhp1iqhodrfn8yyc0lode0yjxa9aewvcjikt2faw5hr1lpzhd6p9lsmqphgwi' );
define( 'NONCE_KEY',        'hwdryfepddjag1bfeuqzj3odcpdefwldh1hi3ynwaj8rwprclpuvw6m9my4n0rzl' );
define( 'AUTH_SALT',        'pllabjpf5jxb7nda9bib81cr6yhiag5yhiubppjvgsmi1ulfwxqo2tfldf549hjj' );
define( 'SECURE_AUTH_SALT', 'nnv4iju6fwcfzwzjoovdq77qubdwxxswljf54gihjmbjmvltm6fyzsdzk4nsz4en' );
define( 'LOGGED_IN_SALT',   'gqqsjkkpzea2qznko6ncrzss6k9woknc3cq0ezmkh7veionkpnxdghvgmklmraml' );
define( 'NONCE_SALT',       'od3ofkgd7hvruqinnfscndo9hscmci8zjquozgpi9asmexqtxchvvcwhuicvzsgq' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'wpyo_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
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
