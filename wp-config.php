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
define( 'DB_NAME', 'project8' );

/** Database username */
define( 'DB_USER', 'admin' );

/** Database password */
define( 'DB_PASSWORD', '12345678' );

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
define( 'AUTH_KEY',         'fV|}x37#;t{B0*Pi)0!&UeXFp0m|II=z /OJ(K)fsWdlFf1t~]B@`n~iT]B4<B@V' );
define( 'SECURE_AUTH_KEY',  'QIol^D4ONoyH|~8U},tqGWa2j(TY)M(zx|ED^L{*dkXWQhJg#]{1&B1Q?`/vF}q-' );
define( 'LOGGED_IN_KEY',    '(qr BY~c4&mers4= J;jt<d0wa_d;?!$aA#.;xj %}aBWHt*#Lxy{uW|41avK@^E' );
define( 'NONCE_KEY',        '$X%7%--}+}=h@fWp2u=^V#cUVCJaIVRrpsAV}O,6$WMq$;=~a O4BNyL=gAE*J!>' );
define( 'AUTH_SALT',        'nAXfOu`8UJ.f~Kl!k+MY8[:8<-UA(d`c#Sdqn^}|2tV{DxM]nqhN+1,i-%d`wMCZ' );
define( 'SECURE_AUTH_SALT', 'kD1q+EWwxaZi,UwivU[tu4wML=aNgqWIP=hNh5&Mh5m94)7]e<PM[PZ[GQWXXJwu' );
define( 'LOGGED_IN_SALT',   'vJ{FDtpnr)#?,N]ppX&t;^=g`^j}}O5O}3P5X9fHVkaE>V_G#2t):Hk<%i5EK%?N' );
define( 'NONCE_SALT',       ' +Jh njenG l=6z`o:+AUWQVF(LG^<G*VK!Ik$jCDd__#VG:7!6.Y-Thhg])pr3:' );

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
