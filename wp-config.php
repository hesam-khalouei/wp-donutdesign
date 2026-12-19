<?php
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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          ':HoX9i2m.K+9~&AL5z4m&8yF;/H|N4c)]g`,6-t>rgg?5?!^|>BTuRt5q?}<&r26' );
define( 'SECURE_AUTH_KEY',   '&~$=DU7d!S&IA4].d$OQov&)6H3wuxH`={Gir@S/P7Q;w?%Uo!ZA]r4]`iyZX_h4' );
define( 'LOGGED_IN_KEY',     'PPuLPE%$+jg3_Z.*ik)Adq!o51KfFV?fsYX7!qd4SXCYIp7N}o7}M74pZEy@3eN?' );
define( 'NONCE_KEY',         'Ni$9&JM@&=T*lu%fKFB%&]cwsiN6h)7p[GL@)^[AF!JJ8EHy%>|TzrnoRvr*[6NA' );
define( 'AUTH_SALT',         'Ny=0}#btxQfhR*W`WtTwv7Bq>5xE#p>I**(]{y$m++k>rDL-B*,gZH2wue]!~)Xa' );
define( 'SECURE_AUTH_SALT',  '?mor)noq)&YYn2e7D=}S7gUK?EY;4#KF5Ux,86a2u.d#@u*$z;R0?Pst Z!.I[Oy' );
define( 'LOGGED_IN_SALT',    ',Io:}W^rQ5$T1WaNm`c$V8A),f,Y`Lh=kX@ze x2.4P]%*E-ZS@=TtY7HCuSaxTh' );
define( 'NONCE_SALT',        '6X rq9/<viNNTJdsgT?Wta/qR%7MW)X&x70Az;WpP|g^A$SE4mq#wKCqtJTb.vY7' );
define( 'WP_CACHE_KEY_SALT', '@Nem]uApaiXHqnt91fKQFp&Eo6S4*zF;c{x&4SXTM!Aq3J8>wh_jbDN:WDZ6VTrt' );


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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
