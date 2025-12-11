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
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          'X-3-[+tVETf$gR~ZQVx)v@UJ-^)7z~7K,TEb%$8s&jRCv{g!L;@>Ucw2xsMe+X-B' );
define( 'SECURE_AUTH_KEY',   'Fcg[NKA@lG-T`>;F<]h5qgIGNT#J221G7nQRbyJzI)Ipi1-*}P2^p>No~J+Jq!qA' );
define( 'LOGGED_IN_KEY',     '3y82b4NodT@`Q$/2Es{(Uu9u6]fKpSbsl-io0]y?kjq5ja+Nf}XVwVjMS.}Q$*S)' );
define( 'NONCE_KEY',         '&XEYibY^LaB-Wq$o[Cl8Le5<f/r%l/F4W={Pe`Y:sYwBkp`TyqKm~._a8n}mm36*' );
define( 'AUTH_SALT',         'OrM{rx1uKhv|<x4LC2-F58rjEyOy6XnS?8evu99`9yhl^13:@*.LU=[$W!a@z[0]' );
define( 'SECURE_AUTH_SALT',  '&78h4Gw3uV2)eRFZPQg:B~vIO#Pp6vcXhveD3 M&n5b4Tp@OmQH P8{y7Jw^Eqc%' );
define( 'LOGGED_IN_SALT',    '8?:?u8t~t`ig{+`yT-#- 0NCW B{1CAW)3<5,9kJ 4mO!vz%!l*XGiq:d4YDCm<`' );
define( 'NONCE_SALT',        '9~2-AUzD;.Q6ycwX#7z(O W.RxX,hcyR!#zWN`tIib*D>l$q+eCT=k}je]>h#T^(' );
define( 'WP_CACHE_KEY_SALT', 'd{Ye)-<(;6J5zg2h~dV~4C0W;=tsy*{TA#vk=WnI6;>T6F<H{TqSv$,HZqVHdl0(' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
