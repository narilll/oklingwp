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
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600;700&display=swap',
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

/* ---------------------------------------------------------------------------
 * Slider v záhlaví (MetaSlider)
 * --------------------------------------------------------------------------
 * Fotky se spravují v pluginu MetaSlider (přidávání/mazání/pořadí).
 * Tady je jen propojení: v Přizpůsobit → "Slider v záhlaví" zadáš ID slideru
 * a child header.php pak místo klasického obrázku záhlaví vykreslí slider.
 * Necháš-li ID prázdné, použije se původní obrázek záhlaví (fallback).
 * ------------------------------------------------------------------------- */

/**
 * Vrátí nastavené ID MetaSlideru pro záhlaví (0 = nenastaveno).
 *
 * @return int
 */
function mbc_get_header_slider_id() {
	return absint( get_theme_mod( 'mbc_header_slider_id', 0 ) );
}

/**
 * Registruje v Customizeru sekci a pole pro ID slideru v záhlaví.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function mbc_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'mbc_header_slider', array(
		'title'    => __( 'Slider v záhlaví', 'minimalistblogger-child' ),
		'priority' => 35,
	) );

	$wp_customize->add_setting( 'mbc_header_slider_id', array(
		'default'           => 0,
		'sanitize_callback' => 'absint',
		'transport'         => 'refresh',
	) );

	$wp_customize->add_control( 'mbc_header_slider_id', array(
		'label'       => __( 'MetaSlider ID', 'minimalistblogger-child' ),
		'description' => __( 'ID slideru z MetaSlideru (MetaSlider → vyber slider → číslo v adrese ?id=…). Prázdné = klasický obrázek záhlaví.', 'minimalistblogger-child' ),
		'section'     => 'mbc_header_slider',
		'type'        => 'number',
		'input_attrs' => array( 'min' => 0, 'step' => 1 ),
	) );
}
add_action( 'customize_register', 'mbc_customize_register' );

/* ---------------------------------------------------------------------------
 * Full-width widget oblasti v patičce (nad a pod 3 sloupci)
 * --------------------------------------------------------------------------
 * Dvě nové oblasti pro widgety na celou šířku patičky. Vlož do nich např.
 * widget "Text"/"Block: Odstavec". Spravuje se v Vzhled → Widgety.
 * Markup je sjednocený s parent footer widgety (section.fbox.widget).
 * ------------------------------------------------------------------------- */
function mbc_register_footer_fullwidth_widgets() {
	register_sidebar( array(
		'name'          => __( 'Patička – nad sloupci (celá šířka)', 'minimalistblogger-child' ),
		'id'            => 'footer-fullwidth-top',
		'description'   => __( 'Widget na celou šířku NAD třemi sloupci v patičce.', 'minimalistblogger-child' ),
		'before_widget' => '<section id="%1$s" class="fbox widget footer-fullwidth-widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<div class="swidget"><h3 class="widget-title">',
		'after_title'   => '</h3></div>',
	) );

	register_sidebar( array(
		'name'          => __( 'Patička – pod sloupci (celá šířka)', 'minimalistblogger-child' ),
		'id'            => 'footer-fullwidth-bottom',
		'description'   => __( 'Widget na celou šířku POD třemi sloupci v patičce.', 'minimalistblogger-child' ),
		'before_widget' => '<section id="%1$s" class="fbox widget footer-fullwidth-widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<div class="swidget"><h3 class="widget-title">',
		'after_title'   => '</h3></div>',
	) );
}
add_action( 'widgets_init', 'mbc_register_footer_fullwidth_widgets' );
