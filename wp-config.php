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
define( 'DB_NAME', 'xevicart' );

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
define( 'AUTH_KEY',         'v0Utkw<Rn=3N.2p.]5[Y!49?cR{SQup(t+b(D<0`j!kr`}%SPc7A$vRRC6hbaqaD' );
define( 'SECURE_AUTH_KEY',  'gAecLc5P!}Io}v+!~wQ5$sq|NWq@}[!8g[7j-?,xb~C+gfO_e+z7%9B#h(r_]Ld ' );
define( 'LOGGED_IN_KEY',    'UXL?tcKUHWD<-H-_k<(Y1O^QdaP2gO)P4ux/<9Q {}pJrb^ZRKXUu_V^!MW.;Cz#' );
define( 'NONCE_KEY',        'd*.lGl^Z6H*&o#Mvn>9k=C-Rdlg]atvK)goK9+nEH? +.e:B@6R2tEUP4CkwD&T3' );
define( 'AUTH_SALT',        'JWQ<=H,z,yJ0ie*g+)=|md:t=+Lx1+WKRPTZF9MhN^>1C_4;L =fkXmZP5Yglb,J' );
define( 'SECURE_AUTH_SALT', ',7@%;{8eH s}C -FSx(jC3/T ntFTa0yH$Cwc}kz?Z!H`8xwBZr=TI)A&*#<l-.F' );
define( 'LOGGED_IN_SALT',   'hN^V=4U*_gU~I .>dUv@eO:A7D@pxnM!V]=jIAqcVPUN_N9P~afg&MU>O6,aJ@Ke' );
define( 'NONCE_SALT',       '*`G HQ~}=5I`|i{/KZV`GrFi&1hs~-mOgmww?{}+MR/w8%Y`?y8`rIb&XM:0(gVl' );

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
