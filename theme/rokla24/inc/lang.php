<?php
/**
 * Two language versions: Ukrainian (main, "/") and Russian ("/?lang=ru").
 * Every editable text has a Ukrainian field and a Russian twin ("…_ru") in the Customizer.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Current language: 'uk' or 'ru'. */
function rk_lang() {
	static $lang = null;
	if ( null === $lang ) {
		$q    = isset( $_GET['lang'] ) ? sanitize_key( wp_unslash( $_GET['lang'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$lang = ( 'ru' === $q ) ? 'ru' : 'uk';
	}
	return $lang;
}

/** Pick the Ukrainian or Russian wording of a fixed interface text. */
function rk_t( $uk, $ru ) {
	return 'ru' === rk_lang() ? $ru : $uk;
}

/** Same address in the other (or given) language. */
function rk_lang_url( $lang ) {
	$url = remove_query_arg( 'lang' );
	return 'ru' === $lang ? add_query_arg( 'lang', 'ru', $url ) : $url;
}

/** Keep the language on links inside the site. */
function rk_url( $url ) {
	if ( 'ru' !== rk_lang() || '' === $url || '#' === $url[0] ) {
		return $url;
	}
	$home = home_url();
	if ( 0 === strpos( $url, $home ) || '/' === $url[0] ) {
		return add_query_arg( 'lang', 'ru', $url );
	}
	return $url;
}

add_filter( 'language_attributes', function ( $out ) {
	if ( is_admin() ) {
		return $out;
	}
	return preg_replace( '/lang="[^"]*"/', 'lang="' . ( 'ru' === rk_lang() ? 'ru' : 'uk' ) . '"', $out );
} );
