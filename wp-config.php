<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'giftharbour_local_20261130_080249' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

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
define( 'AUTH_KEY',         ',HkQbb@|ro9S4U.x&1+,Bf>a&+3B[!fYq4~}.%jw$,9B`JoVxW/D/35?-o~c6!u)' );
define( 'SECURE_AUTH_KEY',  'lVPBX0xUWvk8474XO5~H}|qxCzd>&s=m4oep0ZnimE,3%ty#r6bE@zP9c)L??{Q2' );
define( 'LOGGED_IN_KEY',    'w>b{#rKPMK9tLs61Si&ut{n8$Q*ZrL+}i|IH,mBlpxooPFV^D([JqU=AODVN5oh;' );
define( 'NONCE_KEY',        'UNybhG`lfn_o(Ke8u,9X/:i,S&Odz&`P 8D4?VX{$[E@&ouy[H,)?scmm$7tiYa9' );
define( 'AUTH_SALT',        '#qAAhy+ J_6uE5C5K%K@Z[}XRTl&$hlKMie=)U-NaE{XRV/6E) SXfXo|yRYz(bH' );
define( 'SECURE_AUTH_SALT', '&mCD=%W=lt]V1UC#4y9NBj3W:PuIy$WxA9PClv/Nx,.4 a ~h%/(tt`@^T?22R9y' );
define( 'LOGGED_IN_SALT',   '8jZSC0-.V(A2md#R2C>Yb=@ors fi;o_(9d=t<YwUSmsDu2QK*-RmEP7%+7)*g>s' );
define( 'NONCE_SALT',       '?e51[S0U`@<J/aj5U.eY?%2(+`YE0B?Qp?ZHG|4DsNJlzGy6HPu5k<K}<SK&0oWM' );

/**#@-*/

/**
 * WordPress database table prefix.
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
 * visit the documentation.
 *
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
