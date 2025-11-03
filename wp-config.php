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
define( 'DB_NAME', 'wp_geniwaratech' );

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
define( 'AUTH_KEY',         '4.v]vy_R0FFj<Iqgb!%GpqnllWT-N:HEd6tRj65Fo1`<f%1u.f|;;Dxv `s>t:r-' );
define( 'SECURE_AUTH_KEY',  'kcg]1@?Q}41WtJi3$=IWGtAue$Pj*4R<Mot~=)FYkx!s6$(s#Nb~Y5G(?,:k(0^*' );
define( 'LOGGED_IN_KEY',    'mB0aWO#]~.f1fsU/,hqe.B%)xOLw.fTGkOg~=52{~de_|XmO$(B9ZsBRpKgU#Tn$' );
define( 'NONCE_KEY',        '&Vl&#J&*iF{~y}ULn-t2fz8VS3bn6dxd4lv_jXUq:h81!gTZS/l}~+0{kw>B:@bH' );
define( 'AUTH_SALT',        '}QUES`%&>pdO0K{5SpT%LZqtIcU%t`i_JrUdce{ `5xxE=TwZZmcA7Q=od$_4~!w' );
define( 'SECURE_AUTH_SALT', '!T&vHv)yO!Tn%I~`r2uU3A@~OH*|Jljxp?w6VL:`EwS>&ZYdVYA0+K|jA_OrE{Az' );
define( 'LOGGED_IN_SALT',   '};%Wega&4]W*)0qR#hMS.}H-T2fK;q<1&G<0(|Ve[a 4nZf?$AH!S}Vev95,sb~h' );
define( 'NONCE_SALT',       'KJUIB1z HwCP5]ytEd,>}Q9,@6se;@n5$<G@_9]<8mgbx&Kubxmh:OWsI|Z{x9XG' );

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
