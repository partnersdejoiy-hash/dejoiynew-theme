<?php
define( 'WP_CACHE', true );

/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u101086720_bfHNh' );

/** Database username */
define( 'DB_USER', 'u101086720_je4Dn' );

/** Database password */
define( 'DB_PASSWORD', 'e7717YWHKW' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          '_3m5zqk7oN6:bz-9H.Bhmt1$X1*.$bGWDv`lx+!^?,[#05WN>?MzMk<FFX$ $iI<' );
define( 'SECURE_AUTH_KEY',   'vJ.:[C*6oX3o~@`6BaM&^m``FqU>1R2_`6@4fPW(iHDZB}j-kQvjzwh6d.t/i.I>' );
define( 'LOGGED_IN_KEY',     'L~O[$Jk!1.gkI/0?.4jou.=N`?_%cm*[5$C!/=bBcCwVro{>92Avn}1?H9HP]S&s' );
define( 'NONCE_KEY',         'm#7aL^ih0fYzOym7`DYOfrV]Zj<pGCP^U.kVp0v0FFPxenmMDO MyjTWNA1N.:gi' );
define( 'AUTH_SALT',         '(_Qs`]a?,K5K<f*j0~K$,[sfYwn&%dUHfQdBA`6Ds(PTwsh;a tm8n4CY q{mp,0' );
define( 'SECURE_AUTH_SALT',  'S=,n}vD{4y]`eVOkB4 M4ERJ}WoZx%O6xE1%bz2/R/&hbm%O)2XQ2yf4|8!kC45F' );
define( 'LOGGED_IN_SALT',    'F))=8RW/!y^i;@4I;H]Q?8f%.3cS@v]Wu31wvCwZ}8?CF@)heP!*>=wmHSf&8AfK' );
define( 'NONCE_SALT',        '=xoI2ciO(Ss/YbLA{cZ:$?UN@fv,~n#k*LmV[zb=)T?fQ>YZ`EaQh0P# xyIH%q{' );
define( 'WP_CACHE_KEY_SALT', '>Vk>kj[7MRS8[!romqq/fOpxIo[CZOa&|^o9Anq*[,Z#b0^x2;vbX#q;`Nt0!D:G' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '48a9a066add2789c741e69c37ee05d1a' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
