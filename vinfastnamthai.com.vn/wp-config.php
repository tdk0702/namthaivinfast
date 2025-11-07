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
define( 'DB_NAME', 'VFNamThai' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         '96_h<r@1%Ay6Iucwbs8g^^|Um;PcCO%B.tjnoJAf#{hSU [K~vh_0ldNdSxTMp=l' );
define( 'SECURE_AUTH_KEY',  'g)yMXMd!rAPW!`:py*kdGJ(-f:B)b2oKX15WNFXg}zD(Z:>Ot}-(98q5az+7T]LX' );
define( 'LOGGED_IN_KEY',    'IAy9EPR#f=l`goxq+QA`c]a!hi>=<G|K$F`xwfx`4eQt3Rmsh#~!:^PIb4 <pV!O' );
define( 'NONCE_KEY',        'NH2L1cb}a]#6tZjS361lQX7Q^d[NCE6pG0e b#1Pp=(V{Ak%gV_kP0OV-.m/3If4' );
define( 'AUTH_SALT',        'YR]P+%Yz=tYkwR^*on{f<S87*(Qc`vB$fuN}Dx=-$Yu9uittP.AQuE~WR]Vsw9{2' );
define( 'SECURE_AUTH_SALT', '?8c3sYD-TaoU64n|gU Sk}b.sy4=)eOlJ#D:h|$^nMG:VdV]M[FP4lY$;-@?YpiZ' );
define( 'LOGGED_IN_SALT',   'X_6BX)Zh<ipD,q[H4?vlj^|z6l_~kZ)p7M!@Z0*W}QAYdFhhVd4z>}UL$)`x9&J6' );
define( 'NONCE_SALT',       '~cy,fA:it>1&>i>mB0^tpd_+xem_~Xf+,.CU<}!W@Y;epFP:YQ1zHo-m#TGjBMlT' );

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
