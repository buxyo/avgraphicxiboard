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
define( 'DB_NAME', 'red' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '000000xz' );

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
define( 'AUTH_KEY',         'i=WHfMA.9u r]|4c7{=R3j*F8L+]axdgtAP^fF:Q}r(nh>!i.W`aB<$]8;G@0:_r' );
define( 'SECURE_AUTH_KEY',  'XYVG@7**8kNYt->LuNli_L&:lotv!mkgb=PYF$@5{WMRlZxlT;H`M+ pK3WCUUVc' );
define( 'LOGGED_IN_KEY',    ' 2.f|.`#AtYmQd<rKZe7xl6ifEyyHyu2^;Blm<H/z<O*U.B95NN`IVDOds[=IHSJ' );
define( 'NONCE_KEY',        'sJ{L2/PnmGscYR3`d(BWQI6R#Kw&C;m8Lb~>4lw>h,I%H^x+}p)AQ}P#srMojLzy' );
define( 'AUTH_SALT',        '8dZ[b^diTd@|zys@b@aiME8J{]?a+=3Z<!u>4qD>q=O[+P[8w6j)cb)b9y=`i:_q' );
define( 'SECURE_AUTH_SALT', '/VWq;4za`_F_v%bK/(r~(iJ=^k8xlU[UwmmtFyIo3g0!8F/ *=O8}Y^X$9x?>16T' );
define( 'LOGGED_IN_SALT',   '+Cd!_khF?.}9G;85&vk0/:}s2#*GEm:c_`pf=!%+()4x+T<n._i>s>+62$A/,mjH' );
define( 'NONCE_SALT',       'PX>RZ=@)m31;jLm#Hj%{2d1}AJz[m<.g4f9wOI^U?{fsSMPS2B6datYg~r*:fRUA' );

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


define('FS_METHOD', 'direct');
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
