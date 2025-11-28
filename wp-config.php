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
define( 'DB_NAME', 'Adloria' );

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
define( 'AUTH_KEY',         '{.YD!}ils9Klt65}*_ajGB]![>Din/xU^-=syl1Bd7DB-5Z0?=SWG<AKs}D)a2Ur' );
define( 'SECURE_AUTH_KEY',  'zwyvxW#]a*T|Ax~&G5T^Qb16br=iRKMg~-T0Q|fgD3$g_)J ligcC_k~?M:-k~&c' );
define( 'LOGGED_IN_KEY',    'i}|v;o} t(~{8l}nQ=Y<$PaH8Qig 5zKuIu7mH cv0P7}aOR4_;x!YN/5)VN,Ax]' );
define( 'NONCE_KEY',        'zD376dUb!f,^X3)i>=B>w.Mv-5T,j$2gEkPn-] _@H*%_Xrt76x3v!$:aZ0<yB}n' );
define( 'AUTH_SALT',        'QIRjw~rTSsKY!>>v|GPb5@8&}I;({?8M!(cYIne+5n!~Q-!F/<r2go=aEAWJl8,}' );
define( 'SECURE_AUTH_SALT', 'Vrowkar_(`t9Mh{P`$Me18#Xh!N~DP^@Sp%N4E!eK>3_3G$Mpd`gvk]lW4h3)/Pn' );
define( 'LOGGED_IN_SALT',   'yMi;LJO-u8K%*u7gXaer{qp(UWk22g42?TN0:k9X5H~a  DXzT6Jew^P=|}<$.0G' );
define( 'NONCE_SALT',       '%?[=[:m://a Lla2@~VsOU|B>,P{6uawFTteSf@-Mp+Wf<_y3LyU0,s*E=YX|/NX' );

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
