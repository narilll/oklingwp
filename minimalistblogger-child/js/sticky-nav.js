/**
 * Přilepené menu (sticky navigation).
 *
 * Hlavička (.sheader) je v CSS `position: sticky` s negativním `top` o výšku
 * bloku s logem/názvem — ten tak odscrolluje z obrazovky a přilepená zůstane
 * jen lišta s menu (na mobilu lišta s hamburgerem).
 *
 * Tenhle skript dělá jedinou věc: měří výšku toho bloku a zapisuje ji do CSS
 * proměnné --mbc-sticky-offset. Nedá se to zadat napevno, protože výška závisí
 * na velikosti loga, délce názvu i podnázvu a na šířce okna.
 *
 * @package MinimalistBlogger_Child
 */
( function () {
	'use strict';

	var header = document.querySelector( '.sheader' );

	if ( ! header ) {
		return;
	}

	// Blok s logem a názvem. V child header.php má navíc .mbc-header-inner,
	// fallback na první .content-wrap kvůli případnému návratu k parent hlavičce.
	var branding = header.querySelector( '.mbc-header-inner' ) || header.querySelector( '.content-wrap' );

	if ( ! branding ) {
		return;
	}

	var lastValue = null;

	function update() {
		// POZOR: nestačí výška bloku. Měříme vzdálenost od horní hrany hlavičky
		// ke spodní hraně bloku s logem, aby se do offsetu započítaly i mezery
		// nad blokem — na mobilu má logo margin-top: 25px, který se z výšky
		// bloku vykolapsuje a lišta by se pak zastavila 25px pod okrajem.
		// Obě hodnoty se při scrollování hýbou spolu, takže rozdíl je stabilní.
		var offset = Math.round(
			branding.getBoundingClientRect().bottom - header.getBoundingClientRect().top
		);

		if ( offset < 0 || offset === lastValue ) {
			return;
		}

		lastValue = offset;
		document.documentElement.style.setProperty( '--mbc-sticky-offset', offset + 'px' );
	}

	update();

	// ResizeObserver pokryje i doměření po dotažení loga nebo změně fontu.
	if ( 'ResizeObserver' in window ) {
		new ResizeObserver( update ).observe( branding );
	} else {
		window.addEventListener( 'resize', update );
		window.addEventListener( 'load', update );
	}
}() );
