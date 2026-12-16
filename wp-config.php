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
define( 'DB_NAME', 'wppcs_jabooda_com' );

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
define( 'AUTH_KEY',         '&34TSUOv/L<^sTl;/;.F_@r~<&Jm~O2NB0X,xjb{_yYmx7Y]lX[0Jr.AZ2bG;27*' );
define( 'SECURE_AUTH_KEY',  '+yKTCH>Wk7yh:!nT[|:H0w2[G,81ysp5R4(^a5A1D<NNt&rTS&F)X^7;0HLx_mZ[' );
define( 'LOGGED_IN_KEY',    '*U;y,T>%>cw97}Dj2[FHp95Y-Og?UoH?09Bn+TD}_WAW?a9CRw2$R{DvaRQm;;Y!' );
define( 'NONCE_KEY',        'C-Fo3-uGf$v>Slhx(dR*wlU%+P:rJe~&qGcUll!>;nkc#K_Fn ##cfC>c.ORw?2J' );
define( 'AUTH_SALT',        '_SX[:w+z8:z%VH1E7uj5aj-DG$P8sYpM[)57ZrJ]VUjh](>Kta`R*hMt8<zhME=H' );
define( 'SECURE_AUTH_SALT', '/o^;Q;][Hz.~mSf}>!+57|dLCh*B^EvOUrT1E<_ITEAq0yD|{7UHrbKLl2]*!(EJ' );
define( 'LOGGED_IN_SALT',   'v/&6]V]=d8cuwAMrm#>F0PKtTr[/BzQN-X;l6pw{-wz(&^*E<?h{|xwrgC8nCOrn' );
define( 'NONCE_SALT',       'lz~D/#HP@sws-%Qo6D%,4f7Z$K;<:qd9xm)Z_ {ft%7*3jsW`|&}iBOo&)h0>rv+' );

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
$table_prefix = 'wppcs_';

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
