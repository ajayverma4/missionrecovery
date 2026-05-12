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
define( 'DB_NAME', 'missionrecovery' );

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
define( 'AUTH_KEY',         'ane[`Peip}wa@iQ6ozl>s9H$cp}n7Y;vq4@{C_!BbH:S>{PaX<gVHp,8NUC(nG1j' );
define( 'SECURE_AUTH_KEY',  ':Z.N7`F,%42bSc`|`pnPg;!+dRt-n/V,#jVBErYII,iYi>?hzF1Nb=S TR6%]p10' );
define( 'LOGGED_IN_KEY',    'K>V,Kd&DQs+u%kT`|tvX3l3p01vP=A=sZ@nz._jSm)cjVj|W]5rMtX]_fz5im)yJ' );
define( 'NONCE_KEY',        'f1z02rZ$Qq7cc^ym3zQ;a><2&uNV:tS4Bb%jukt K3O4V$ER<6a^$L%V@f<Wv$}Y' );
define( 'AUTH_SALT',        '9j7?b,IS7XT#kwrjVT9 -9d6U?JFdgx@$T+v3~ls4#WG>w0}>t<#+T^x/5FL2(b:' );
define( 'SECURE_AUTH_SALT', 'FcV`0~3Fe?B9P6TKX.[0?%cjGPMOlfH*rda=eK.I@$_1x}hqVd[.oN7g8Vx<Oy*)' );
define( 'LOGGED_IN_SALT',   '#A2^6T<SZ;3+bh^lSp vk?$tm%qViP1fk;lik8NVs~=]^df1rc@*!)!^*6tEldF(' );
define( 'NONCE_SALT',       'F*Jjus<|Qwp)(ls7+=o1 }Y,hrx02h3EZJ-VXS{:6@uG#Z4Z,60zO[oPb8vi6_M9' );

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
$table_prefix = 'aso_';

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
