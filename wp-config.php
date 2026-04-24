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
define( 'DB_NAME', 'Shop2' );

/** Database username */
define( 'DB_USER', 'admin' );

/** Database password */
define( 'DB_PASSWORD', '12345' );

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
define( 'AUTH_KEY',         'Frtm{cS)6!`8x=SiVxK2>:2gTHi|~/)U BHu=Xy5{s9{1},}>ZYEpVMa8eH1A DP' );
define( 'SECURE_AUTH_KEY',  'TgFt$Q^5K:UaJTRe&+sVl4Q>G2Ql:qX5C/aex7&-k8my-/Hd9e&moTCh`HZR3M:{' );
define( 'LOGGED_IN_KEY',    '28xKtj+&zEu~ ^}2/HlDWrF:=}@ey6*g,eA:f1Y+*b!J@HsW@Idr<5c0_08W(DBj' );
define( 'NONCE_KEY',        'Nu}.FsrFqx;aiLg`dwu1!ZkkDWe5rPu~*SwUm$=ay|6<`U-j,F+[K!qu|h<$%lUG' );
define( 'AUTH_SALT',        'Me?q)Xg^TR,C:7zcNGA=a657}vV:]af?KmlrU1O3z9<H^2#r~+|jQvn2fvPZP_P%' );
define( 'SECURE_AUTH_SALT', 'K&CZw,RY76}Rzt[bd<CCovbzt$LQI=/d^dfV69$-SIvlQg=o+Rr:y%IEvXly+uru' );
define( 'LOGGED_IN_SALT',   ')GC.rzjav932&GgGZ.h#r@/oJ#d{OhW41BJaw8z6=(?:TXZApM:cB#T2aDg`,O1*' );
define( 'NONCE_SALT',       'YGE+,(ss<n$y-+gAw6%R}u-:a~Z,QC*^j%tVH7|Gc.er<)-MChwc%5h+lTR0>ibd' );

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
