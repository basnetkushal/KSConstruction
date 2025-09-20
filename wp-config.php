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
define( 'DB_NAME', 'konstructive_db' );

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
define( 'AUTH_KEY',         '>rw^Mn&wj=9FY^=-=a2A+nLJxubOXcpdQerozG%4ulk^d*+*w>;k2$}PYx{BNb5y' );
define( 'SECURE_AUTH_KEY',  'FtVX<Yk-.$KHdIhy$T{5srJb6D$lii0P.1Xf1nZ)kuT<SiS<NHRJjAm-K:nH5E H' );
define( 'LOGGED_IN_KEY',    'YYshi T-7+RLuG{{urAhrLH3~0#OKjcweQtN@r/ />sWs_E,0mCcf iH]kcb[c^ ' );
define( 'NONCE_KEY',        'Jsj!F3.(xwL0[M!5I?S/+Q#%j04D1l>diY@?`&aF~>[v/QN:`_DA5L5=Hz;B?]je' );
define( 'AUTH_SALT',        'NsY[L&^^ClWL}$y?Xh>N1|fmh{:q`ZjJh&O%D=^_7;b_>@92k{|Wv+Q6r,q7oI!,' );
define( 'SECURE_AUTH_SALT', '&4G2cQ12MC Icw*Io#$IQcH;.F(/i?*eJ!p{5O{-7Fst^$j2<?7vsx60YrEFMqcW' );
define( 'LOGGED_IN_SALT',   'zwhZwMvI:Y%0}83U2gYXv1Slr:W@Dq!{rZxwdaX7|7nuewIoa`TumrybU4n$H;-m' );
define( 'NONCE_SALT',       '&RiZC@/xDI0&1wGv4PNcuu@31-?[@c7*t;4ZY+)k[+-e~v%-crKb$,DFr8&{MCFa' );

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
