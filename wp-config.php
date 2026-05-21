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
define( 'AUTH_KEY',          'i~o]Dsk 8jRx OwHNJ,oG&[8 Zzc9Y?#dCptk5`qZ>Kdrcq7l k1l rH0YNDyl0X' );
define( 'SECURE_AUTH_KEY',   'oLJx)t`@H_+N8;oq[pxqK30<U=/o`>Ef@# :.=^C8Z~*!?OkeYWDo?}Un$u(oXC$' );
define( 'LOGGED_IN_KEY',     'Vp7AT_$km0@Bk}VCY6E27yT6iyN+Ma.$kZqzV<e:)*<gHhj~7TLQ!O;%h-.Q{vU:' );
define( 'NONCE_KEY',         '#tz+!<3,~%)wt2,$zPi-V7a.-`*gnO1kTz]af!$Q/s?A]Ax@nf!qf-c^W}>>[/[P' );
define( 'AUTH_SALT',         '4~hw!<nQ{$yd@Q{df6n0#s#Q+rq[D/rn1+D9<q(dPw)3oBR@vGgq04%Q,y/?&;DQ' );
define( 'SECURE_AUTH_SALT',  'Yp?HMK**[W%_VkBi`!)MjGGe7{46p2hGnkv`;$KQMvxypt[Sp_L#tg>0KJIBi=Za' );
define( 'LOGGED_IN_SALT',    'O?L`%)Zd>ep&8e(`uRd>`h1,uU>R?71Q.9+{J+|8;Q7>vz#>^p&O#.Lw8fbA0Q:_' );
define( 'NONCE_SALT',        'Xl:):Ya);pgApw4L31a/=}X2l?vPa|?-vm4acnz9|<vDF4$$Kh_}2 H@V]iUf,YS' );
define( 'WP_CACHE_KEY_SALT', 'oo~,3n;(bsFu[jV.aYl_;wdptH62Oa*m#Xn;niw}H8H=}vA <{K(>D3l$|><H+nw' );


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
