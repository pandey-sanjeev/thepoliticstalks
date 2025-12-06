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
define( 'DB_NAME', 'Thepoliticstalks' );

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
define( 'AUTH_KEY',         'a8,)PY-J6(Fi[cGpAc#&zO~A~1}g0#yTeK&I?b+l{}]p~OT!Daa~cg+LGUW03LtD' );
define( 'SECURE_AUTH_KEY',  '#wD`7D)AmB7,F}cXqRoK@KWh%*FZgz{OEkw/Xs>_tW9]>|K?GfW5,gu-2f9qIhB9' );
define( 'LOGGED_IN_KEY',    'N#Z?L&]R>c(Zmh+a<cnDW;Og_E~w7|=xhR}.QJC5L`&!S*1;kY5}0v~~Nob=<k`6' );
define( 'NONCE_KEY',        'wiACd(bNM]*wO)B`CtB.]gkU.J&xLW/a[ww@zyt2sG(U{~> b1;;lA3t_Y`ZNH6{' );
define( 'AUTH_SALT',        'Pl9l2,/M4,<jvciJ@5=9z+l;*5TrlP&8.1u9MtMhCe`[cK)m>(n;wog$~|/jEUz(' );
define( 'SECURE_AUTH_SALT', '4__XwA0stJ1!Sk_Er|(7ku7m9z.X@a2E:6.)JPK6DA&61Gjt$*,T%:$afVK8L&,X' );
define( 'LOGGED_IN_SALT',   'lR?hMMpZiSN-TC15N))APYjYq>R |k(@tC<W6]g/x|{B]j8jpA4eKH-BKA`1C)8o' );
define( 'NONCE_SALT',       'UbU_D#Mgv/wZybgH,ZmdrE_brb7W:czX>e]&xBj|62]sM=DQW`M=<emn1[nvK 6E' );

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
