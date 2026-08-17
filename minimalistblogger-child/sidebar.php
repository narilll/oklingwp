<?php
/**
 * Pravý sloupec (child override) — záměrně prázdný.
 *
 * Obsah má být na celou šířku, widgety vpravo nechceme. Parent šablony volají
 * get_sidebar() ze single.php / page.php / index.php / archive.php / search.php
 * / 404.php; tento child soubor má v hierarchii přednost, takže se nevykreslí
 * nic. Oblast `sidebar-1` je navíc odregistrovaná ve functions.php
 * (mbc_unregister_right_sidebar), aby nestrašila v Vzhled → Widgety.
 *
 * Chceš pravý sloupec vrátit? Smaž tento soubor, odeber
 * mbc_unregister_right_sidebar z functions.php a override .featured-content
 * ze style.css.
 *
 * @package MinimalistBlogger_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

return;
