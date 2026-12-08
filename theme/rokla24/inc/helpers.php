<?php
/**
 * Small helpers used by the templates.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Turn "img:file.jpg" into the theme picture URL. */
function rk_img_val( $val ) {
	if ( is_string( $val ) && 0 === strpos( $val, 'img:' ) ) {
		return RK_URI . '/assets/img/' . substr( $val, 4 );
	}
	return $val;
}

/** Value of an editable field in the current language (Customizer), falling back to the default. */
function rk_mod( $key ) {
	$d = rk_defaults();
	if ( 'ru' === rk_lang() ) {
		$ru = rk_defaults_ru();
		if ( array_key_exists( $key, $ru ) ) {
			return rk_img_val( get_theme_mod( 'rk_' . $key . '_ru', $ru[ $key ] ) );
		}
	}
	$def = isset( $d[ $key ] ) ? $d[ $key ] : '';
	return rk_img_val( get_theme_mod( 'rk_' . $key, $def ) );
}

/** Text with line breaks turned into <br>, escaped. */
function rk_br( $text ) {
	return nl2br( esc_html( $text ), false );
}

/** Picture URL: a file name from the theme's assets/img, or a full address (e.g. copied from the Media Library). */
function rk_img( $file ) {
	$file = trim( (string) $file );
	if ( preg_match( '#^(https?:)?//#', $file ) || ( '' !== $file && '/' === $file[0] ) ) {
		return $file;
	}
	return RK_URI . '/assets/img/' . $file;
}

/** Phone link (tel:). */
function rk_tel( $key = 'phone' ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', rk_mod( $key ) );
}

/** Lucide icon placeholder (drawn by the icon script). */
function rk_icon( $name ) {
	return '<i data-lucide="' . esc_attr( $name ) . '" aria-hidden="true"></i>';
}

/** Site link from a field: "/path/" → this site (keeping the language), "#id" → same page, full URL as is. */
function rk_href( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '#';
	}
	if ( '#' === $url[0] ) {
		return is_front_page() ? $url : rk_url( home_url( '/' ) ) . $url;
	}
	if ( '/' === $url[0] ) {
		return rk_url( home_url( $url ) );
	}
	return $url;
}

/**
 * Parse a list field: one line = "Name | link | extra | icon"; "- Name | link" is a child of the line above.
 *
 * @return array[] Each: [ 'title', 'url', 'extra', 'icon', 'children' => [] ].
 */
function rk_lines( $key ) {
	$out = array();
	foreach ( preg_split( '/\r\n|\r|\n/', (string) rk_mod( $key ) ) as $line ) {
		$line  = trim( $line );
		$child = ( '' !== $line && '-' === $line[0] );
		if ( $child ) {
			$line = trim( substr( $line, 1 ) );
		}
		$parts = array_map( 'trim', explode( '|', $line ) );
		if ( '' === $parts[0] ) {
			continue;
		}
		$item = array(
			'title'    => $parts[0],
			'url'      => isset( $parts[1] ) ? $parts[1] : '',
			'extra'    => isset( $parts[2] ) ? $parts[2] : '',
			'icon'     => isset( $parts[3] ) ? preg_replace( '/[^a-z0-9-]/', '', strtolower( $parts[3] ) ) : '',
			'children' => array(),
		);
		if ( $child && $out ) {
			$out[ count( $out ) - 1 ]['children'][] = $item;
		} else {
			$out[] = $item;
		}
	}
	return $out;
}

/** Print a list field as <li><a> items. */
function rk_list_links( $key ) {
	foreach ( rk_lines( $key ) as $it ) {
		echo '<li><a href="' . esc_url( rk_href( $it['url'] ) ) . '">' . esc_html( $it['title'] ) . '</a></li>';
	}
}

/** Parse the "cities" field: one line = "City | phone | map query". */
function rk_cities() {
	$out = array();
	foreach ( rk_lines( 'cities' ) as $it ) {
		$out[] = array(
			'city'  => $it['title'],
			'phone' => $it['url'],
			'q'     => '' !== $it['extra'] ? $it['extra'] : $it['title'],
		);
	}
	return $out;
}

/** Google Maps embed URL. */
function rk_map_url( $q ) {
	return 'https://maps.google.com/maps?q=' . rawurlencode( $q ) . '&z=12&hl=' . rk_lang() . '&output=embed';
}

/** The ROKLA24 word mark. */
function rk_logo_html() {
	return '<span class="mark">' . esc_html( rk_mod( 'logo_main' ) ) . '<em>' . esc_html( rk_mod( 'logo_accent' ) ) . '</em></span>';
}
