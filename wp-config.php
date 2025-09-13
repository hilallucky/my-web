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
define( 'DB_NAME', 'wp_aksisekarang003' );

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
define( 'AUTH_KEY',         'IN8^`<}_.V|j 7/0L!0!Uba&qK!.@(y{>%={$Seje*O^383?;(xRz_6^IDlF^l ~' );
define( 'SECURE_AUTH_KEY',  '(R&Q,Uq%tT-Vj-BNQEZ1 BKc>BA;{mv@pq&b? %%+{CQbIk9rSEl_5y,:%vGc5d)' );
define( 'LOGGED_IN_KEY',    'SWDfm+Hr*I?K&TIC@.ckuff0x9)W=xj|kgPUAD84D]{4iGVp_w~+KeXc.Oz9S)B[' );
define( 'NONCE_KEY',        ':=&%IqxdO<}Vh$]1<hu*M3,FkhhT/yxNx+JD8BOi`^l5B]g1kY*q2/-[;h:;Rf1M' );
define( 'AUTH_SALT',        'ih;)K,!?29Iv6g%O0p<fDy.b9kpQlZ1-/qs9zupzT,RO%.m~Bp]kvtuUjK^5q4~n' );
define( 'SECURE_AUTH_SALT', '8xqm}0N3!y0/tiTx^/!v]iW$ NJ!JsCID(ka*wN/UO[nmu^K)^X0K^3J$fwve]Ue' );
define( 'LOGGED_IN_SALT',   '5cL+usJAD[d.V8@28&JKA$<.BV$vR2I%Q>enBS+!8>N$_6MtpG8!Kl#Es@NZ2+-N' );
define( 'NONCE_SALT',       '$Y25N2w{mdPIIBUy=; HD`?74?8z`G<WP|tqDc3(mUq]=nTQ&Mu?P]ZMSUj=op9k' );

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
