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
define( 'DB_NAME', 'lifegar1_main' );

/** Database username */
define( 'DB_USER', 'lifegar1_user' );

/** Database password */
define( 'DB_PASSWORD', 'tFTInvmsvtm1%1~4' );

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
define('AUTH_KEY',         '_hcoErXcFxE.~t<tB36#zhW0WPG(K+1L&5!WP-QC|X?![9BVASUq6,A.(/a(>TD;');
define('SECURE_AUTH_KEY',  'J?ll!p rSmWr9KR$|E-7=D{QT>|-Jl[/gXIARf>Z2}]?F8PDb322~&L=q)i7,Rfb');
define('LOGGED_IN_KEY',    'CHWqa+FsA+gCeE~Royr,+F+)|2SM@xafL`>Q:R@>;&9TFVU(zjNu.yxNYl<f9i5?');
define('NONCE_KEY',        '}->zh_-BHm$g,jq` DL9.:Z=5W1]|7Om=,m6=RC<|EB3>6,=-|U_>0C(bb#q))tv');
define('AUTH_SALT',        'u2`& ]2CBAdfzf3M&dpb,:u~V7J8(-1S:1FC/PA{giAjn(Qw@qMoRVn7}P}MJ${V');
define('SECURE_AUTH_SALT', '*qp2xog@s<]gY}Qr8J(0u2A>OG;YkU{zvyC%J<>%[`>LkHlMlm6,ik:ye{4E4|N>');
define('LOGGED_IN_SALT',   'E|J$vR>KY^NJU[0emUC)o}YLTObc0l-P-pXt3<~T`>x3=J.IkdhBU>f}+/SL?,cN');
define('NONCE_SALT',       'ujh3IQtP+x,Pm(u^Qen-VN/x)hfuI@]^0r9NY?,@dyH6q?80immFK9/V ^7_n@96');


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
$table_prefix = 'lfg_';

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
