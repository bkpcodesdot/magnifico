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
define( 'DB_NAME', 'magnifico' );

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
define( 'AUTH_KEY',         '8Sbgn07{!k)vP]TWvenmi:BJJXU<q(*P}*oR2)7Cp*:5=wi]1eZhZ,k084{w7t.p' );
define( 'SECURE_AUTH_KEY',  '2Ngl6v7n>,DQl%O1~FjU>}jy~WIuDJ=U_$(cx[(eDcd:=<csp6^K+ytJ:K;yVCpE' );
define( 'LOGGED_IN_KEY',    ';WIuzaAdxcqtxH1k@k^^+&QuYu&|HgrrPRq>v gf{@F}&2ZXjY_iWQqI#j%wrEY,' );
define( 'NONCE_KEY',        '59vf/(,u{;v#1]A.7P[ EWqS0T*6!VtP=&F@NJ!0-.s9fa$;|Njjv~)7(F(PH~d[' );
define( 'AUTH_SALT',        '`%14Fc8i-u[WawGX(=V0TG`3cPL;r yT**/sUDGANnK9?],DhKmxpS}0Z :p^?-u' );
define( 'SECURE_AUTH_SALT', '?dFY^U@@I@& tf~2+9dy=Lvhb/b[`aRrbe*VOChB7|@U(zUaRvgXd,:]E;Fb~b>$' );
define( 'LOGGED_IN_SALT',   'q/1H0Pmy{ )SCC1RsNe$SOGtFJ}!ss@ubD;xN{8es;Wp%#HJCY0sR{Xwy9#X&)=^' );
define( 'NONCE_SALT',       '0yd_,`~uyxSurAfATnL=[/O],O_v<6@kyw6 Htza.4]*lg=H+AsK5}ue^&umji<@' );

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
