<?php
/**
 * MinimalistBlogger Child theme functions.
 *
 * @package MinimalistBlogger_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

/**
 * Načte styly: Google Fonts -> parent style.css -> child style.css.
 * Child styl závisí na parent stylu, aby měl přednost (správné pořadí v <head>).
 */
function mbc_enqueue_styles() {
	// 1) Fonty (Google Fonts). Uprav rodinu/váhy podle potřeby v style.css.
	wp_enqueue_style(
		'mbc-google-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Source+Serif+4:ital,wght@0,400;0,600;1,400&display=swap',
		array(),
		null
	);

	// 2) Parent style.css.
	wp_enqueue_style(
		'minimalistblogger-parent-style',
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme( get_template() )->get( 'Version' )
	);

	// 3) Child style.css. Závislé na: vlastních fontech, parent style.css a parent
	//    google-fonts handle (parent k němu přidává inline `body { font-family: Lato }`,
	//    takže náš styl musí být v pořadí AŽ za ním, aby přepsal fonty).
	wp_enqueue_style(
		'minimalistblogger-child-style',
		get_stylesheet_directory_uri() . '/style.css',
		array( 'mbc-google-fonts', 'minimalistblogger-parent-style', 'minimalistblogger-google-fonts' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'mbc_enqueue_styles', 20 );
