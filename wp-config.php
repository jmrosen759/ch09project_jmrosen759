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
define( 'DB_NAME', 'wordpress' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3307' );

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
define( 'AUTH_KEY',         'FE[S/TH@_`y2Ul.<P%z;ORJVxqq9,z.,kp@t:mdEWI<-Kr:V-W)t[H.U&ZhAF9JV' );
define( 'SECURE_AUTH_KEY',  'mWiAyumVJQoa+Y}`1AU8_88C}hq%MI=!1Y]<#UZC)a7qc`?aJ)1~THbdewRaSNvq' );
define( 'LOGGED_IN_KEY',    'MV4 9yV4-;!zj,EJA8`zR!`:@~$PE*Rq)Lgg~,}<.U_V&>S?W()Lw3Ss=s!UO](M' );
define( 'NONCE_KEY',        '^zkya[@?Ni]!RNhv%%fcR}oe~-/a3CK7=!XsF#p<0k,@e0Hx-mGjHr-OG(m]&}*/' );
define( 'AUTH_SALT',        'JYpl3PAlk=colHAp]posQFhh`lcBUa^yb%cEJCWMzkm0sWV}Q~ow4p!P1nt[Rm=-' );
define( 'SECURE_AUTH_SALT', '4!3Hr9&)a2Q L$S=$}%ykO6+9e@x2|?5kY3j` &xQJ%9dR@1xP%5YEC[f<!z.QAa' );
define( 'LOGGED_IN_SALT',   'p-$+<6eow}t.F[Qf?3At`hRck:VXInssF,6T77[V2*]OQ?RyHr>pj&ED5=}&xW#^' );
define( 'NONCE_SALT',       '?^KyB/i_?)dh[`-}3YD^S;fEEw!_<s@PZF[wu4qgrp^l;iC$a/<esU9+I!.PlDc.' );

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
