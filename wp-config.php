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
define( 'DB_NAME', 'live_NXZ46' );

/** Database username */
define( 'DB_USER', 'live_user_NXZ46' );

/** Database password */
define( 'DB_PASSWORD', 'u2n4tgO8Cn0b7ndSzXYxuuJTC8nQdE5EgW' );

/** Database hostname */
define( 'DB_HOST', 'mysql.10web.site' );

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
define( 'AUTH_KEY',          'f]6qUSyl4.s@#&#mr[Gd1sPYH5Bmw{u_NYwy1I`4P4IcX=[$(}e!xFDBu%dFz&SB' );
define( 'SECURE_AUTH_KEY',   '``ln&X2$(HG>342NyU[c0r2>h#`Oi31~=L4fa;uBnJ[7hEm0}@YE-[uRbHR&H(KR' );
define( 'LOGGED_IN_KEY',     'TZRk40dBGKk)[%N]J*6%p5Q2f4+5V6u}Pk<`%(!Wavu>}tM<ND^&<1h,l&+=w340' );
define( 'NONCE_KEY',         '>!~@RlGbz/e8gH/tqa~I,h?Oym<-v9Um`JVt-SI+GH.l4lML~s[y`pa!qMh/FCvx' );
define( 'AUTH_SALT',         'S/C`ekyF^bfxD^Vp)z[V`[eCMqCrzwS~[(e?aJ:us&n}en8zM[`tHMwZ=2)MxG>[' );
define( 'SECURE_AUTH_SALT',  '1XIvw*2bR1Or;wi2Pz;s.m93g#Yft68P:;1{mZ& %wp+ )3bG](.oV:5cQ=4%UMX' );
define( 'LOGGED_IN_SALT',    '!k*QMH-Y9;kjBMj #+J;#hiQHZ9ta%#,D#P5*v[#@ B^#/vE=a]TKG]#9=Yak+(w' );
define( 'NONCE_SALT',        'D@8(TjWx8zh%|@Q4:5L0L#t&t[&v<Yw3N_  |Vw+gb]eYlFP!W-~Bv(Gnd##A`PQ' );
define( 'WP_CACHE_KEY_SALT', 'HJvf?jSX]5!v?Md`d~79+U!RS}&[MBKKJ}2_eMJ$Rg[8r4(rD&/.Z!{Ecqt1BolH' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
define( 'WP_DEBUG', false );


/* Add any custom values between this line and the "stop editing" line. */



define( 'WP_MEMORY_LIMIT', '256M' );
define( 'WP_REDIS_HOST', '10.44.10.10' );
define( 'WP_REDIS_PREFIX', 'TENWEBLXC-1190224-object-cache-' );
define( 'WP_REDIS_PASSWORD', ["redis_user_1190224","Pu5kXhtel0F03iG69SkslYVbmQxvXHRhCw"] );
define( 'WP_REDIS_MAXTTL', '360' );
define( 'WP_REDIS_IGNORED_GROUPS', ["comment","counts","plugins","wc_session_id"] );
define( 'WP_REDIS_GLOBAL_GROUPS', ["users","userlogins","useremail","userslugs","usermeta","user_meta","site-transient","site-options","site-lookup","site-details","blog-lookup","blog-details","blog-id-cache","rss","global-posts","global-cache-test"] );
define( 'WP_REDIS_TIMEOUT', '5' );
define( 'WP_REDIS_READ_TIMEOUT', '5' );
define( 'TENWEB_OBJECT_CACHE', '1' );
define( 'TENWEB_CACHE', '1' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
