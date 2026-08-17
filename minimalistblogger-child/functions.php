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

	// --- Přilepené menu ---
	$wp_customize->add_section( 'mbc_navigation', array(
		'title'    => __( 'Menu', 'minimalistblogger-child' ),
		'priority' => 36,
	) );

	$wp_customize->add_setting( 'mbc_sticky_nav', array(
		'default'           => true,
		'sanitize_callback' => 'wp_validate_boolean',
		'transport'         => 'refresh',
	) );

	$wp_customize->add_control( 'mbc_sticky_nav', array(
		'label'       => __( 'Přilepit menu při scrollování', 'minimalistblogger-child' ),
		'description' => __( 'Blok s logem odscrolluje pryč a lišta s menu zůstane přilepená u horního okraje obrazovky. Na mobilu se přilepí lišta s hamburgerem.', 'minimalistblogger-child' ),
		'section'     => 'mbc_navigation',
		'type'        => 'checkbox',
	) );
}
add_action( 'customize_register', 'mbc_customize_register' );

/* ---------------------------------------------------------------------------
 * Přilepené menu (sticky navigation)
 * --------------------------------------------------------------------------
 * Parent šablona to neumí (v její verzi je "Sticky Header & Navigation" jen
 * položka v seznamu Pro funkcí). Řešíme tedy v childu:
 *   - hlavička je `position: sticky` s negativním `top` o výšku bloku s logem,
 *     takže logo odscrolluje a zůstane jen lišta s menu (viz style.css),
 *   - výšku toho bloku měří js/sticky-nav.js a zapisuje do CSS proměnné,
 *   - zapnutí/vypnutí je v Přizpůsobit → Menu.
 * Vypnuté = na stránku nejde ani třída, ani skript.
 * ------------------------------------------------------------------------- */

/**
 * Je přilepené menu zapnuté?
 *
 * @return bool
 */
function mbc_is_sticky_nav_enabled() {
	return (bool) get_theme_mod( 'mbc_sticky_nav', true );
}

/**
 * Přidá tělu třídu, na kterou se váže CSS přilepení.
 *
 * @param string[] $classes Třídy body.
 * @return string[]
 */
function mbc_sticky_nav_body_class( $classes ) {
	if ( mbc_is_sticky_nav_enabled() ) {
		$classes[] = 'mbc-sticky-nav';
	}

	return $classes;
}
add_filter( 'body_class', 'mbc_sticky_nav_body_class' );

/**
 * Načte skript, který doměřuje výšku bloku s logem.
 */
function mbc_enqueue_sticky_nav_script() {
	if ( ! mbc_is_sticky_nav_enabled() ) {
		return;
	}

	wp_enqueue_script(
		'mbc-sticky-nav',
		get_stylesheet_directory_uri() . '/js/sticky-nav.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true // ve footeru, hlavička už je v DOM
	);
}
add_action( 'wp_enqueue_scripts', 'mbc_enqueue_sticky_nav_script' );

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

/* ---------------------------------------------------------------------------
 * Widget oblast pod obsahem (nad patičkou, celá šířka)
 * --------------------------------------------------------------------------
 * Vypisuje se v child footer.php ještě UVNITŘ #content > .content-wrap, takže
 * sedí pod textem příspěvku/výpisu a nad patičkou. Určeno pro widget Štítky.
 * Markup zrcadlí parent `sidebar-1`, aby platily parent styly .swidget /
 * .widget-title.
 * ------------------------------------------------------------------------- */
function mbc_register_content_bottom_widgets() {
	register_sidebar( array(
		'name'          => __( 'Pod obsahem – nad patičkou (celá šířka)', 'minimalistblogger-child' ),
		'id'            => 'content-bottom-fullwidth',
		'description'   => __( 'Widget na celou šířku pod textem příspěvku/výpisu, nad patičkou. Určeno pro widget Štítky.', 'minimalistblogger-child' ),
		'before_widget' => '<section id="%1$s" class="fbox swidgets-wrap widget content-bottom-widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<div class="swidget"><div class="sidebar-title-border"><h3 class="widget-title">',
		'after_title'   => '</h3></div></div>',
	) );
}
add_action( 'widgets_init', 'mbc_register_content_bottom_widgets' );

/**
 * Zkrotí velikosti písma ve widgetu Štítky.
 *
 * Core škáluje písmo podle počtu příspěvků (8–22 pt). Při malém webu, kde má
 * každý štítek 1–2 příspěvky, je ten rozdíl skoro 3× a mrak vypadá rozbitě.
 * Zúžíme rozsah — rozdíl je pořád vidět, ale drží se to v řádku textu.
 * Chceš původní výrazné škálování? Smaž tento filtr.
 *
 * @param array $args Argumenty pro wp_tag_cloud().
 * @return array
 */
function mbc_tag_cloud_args( $args ) {
	$args['smallest'] = 13;
	$args['largest']  = 18;
	$args['unit']     = 'px';

	return $args;
}
add_filter( 'widget_tag_cloud_args', 'mbc_tag_cloud_args' );

/* ---------------------------------------------------------------------------
 * Pravý sloupec (sidebar) vypnutý
 * --------------------------------------------------------------------------
 * Obsah jde na celou šířku, widgety vpravo nechceme. Odregistrováním oblasti
 * `sidebar-1` přestane parent sidebar.php vykreslovat <aside id="secondary">
 * (má na začátku `if ( ! is_active_sidebar( 'sidebar-1' ) ) return;`), a to
 * naráz ve všech šablonách — není třeba kopírovat single/page/index/archive.
 *
 * Priorita 11 je nutná: child functions.php se načítá PŘED parentem, takže při
 * výchozí prioritě 10 by tento callback běžel dřív než parent registrace.
 * Šířku obsahu řeší .featured-content v style.css. Viz i child sidebar.php.
 * ------------------------------------------------------------------------- */
function mbc_unregister_right_sidebar() {
	unregister_sidebar( 'sidebar-1' );
}
add_action( 'widgets_init', 'mbc_unregister_right_sidebar', 11 );
