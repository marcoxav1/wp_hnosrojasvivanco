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
define( 'DB_NAME', 'wp_hnosrojas' );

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
define( 'AUTH_KEY',         '*J7<]rk@D<M}sK*1I1iBZ8fP!R$)n^FQz3Owl0y vPr9zp]SBlhV<[(,b!IlAsl|' );
define( 'SECURE_AUTH_KEY',  'Azy!3#RxfXYYnwCb;54Zp~h2:+]XFc7{yF(}9RVB9?s[?0@M9iSFaqL,<zbYu0<:' );
define( 'LOGGED_IN_KEY',    'aj,-t5?MB$ u*Y{+VVs|v383pR79J#>CeA(fvi(R}29zuI0g==Ay:/:ui[4)z2#=' );
define( 'NONCE_KEY',        'qrE/ho-a[ lz.+(D>6JV8C-kUrm&J- H_t|`r>a^gdaI1Hl|[Nd3:O~VIn{y.R=L' );
define( 'AUTH_SALT',        '-CHlQN,X%x/z+#9eGO8ymFdciCpT6%HRqX[51N=:]i-XIg}|o1km%]kj?18,hVru' );
define( 'SECURE_AUTH_SALT', '}tsH3L:0q&LmDX!>uKf`vp0A]Z~Sz]97_1skYrzB@y+uht _FZtrMLb=V%3cmy:]' );
define( 'LOGGED_IN_SALT',   'f*D/i,M:r_J6j0j3U@PwctGDyDyo+3Etajxn`+O<)n{8!.DpA7o!O{D~f+}C{?EX' );
define( 'NONCE_SALT',       ' mt|mh-[!Xl@!-/^ 4uL8fqGIBkLH7YP}7-v;lZ%-Ry6N`;)|i43 ?fU2pe=Rz&/' );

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
$table_prefix = 'mxrv_';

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
