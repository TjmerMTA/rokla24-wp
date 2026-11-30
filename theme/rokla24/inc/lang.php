<?php
/**
 * Two language versions: Ukrainian (main) and Russian.
 * Russian addresses: /ru/ (home), /ru/tovar/<russian-slug>/ (product). "?lang=ru" on any address also works.
 * Every editable text has a Ukrainian field and a Russian twin ("…_ru").
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Current language: 'uk' or 'ru'. */
function rk_lang() {
	global $wp;
	if ( isset( $wp->query_vars['rk_lang'] ) && 'ru' === $wp->query_vars['rk_lang'] ) {
		return 'ru';
	}
	$q = isset( $_GET['lang'] ) ? sanitize_key( wp_unslash( $_GET['lang'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	return 'ru' === $q ? 'ru' : 'uk';
}

/** Pick the Ukrainian or Russian wording of a fixed interface text. */
function rk_t( $uk, $ru ) {
	return 'ru' === rk_lang() ? $ru : $uk;
}

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'rk_lang';
	$vars[] = 'rk_item_ru';
	return $vars;
} );

add_action( 'init', function () {
	add_rewrite_rule( '^ru/?$', 'index.php?rk_lang=ru', 'top' );
	add_rewrite_rule( '^ru/tovar/([^/]+)/?$', 'index.php?rk_lang=ru&rk_item_ru=$matches[1]', 'top' );
	add_rewrite_rule( '^ru/katalog/([^/]+)/?$', 'index.php?rk_lang=ru&rk_cat_ru=$matches[1]', 'top' );
	// New rules → refresh the saved list once per theme version.
	if ( get_option( 'rk_rewrite_ver' ) !== RK_VER ) {
		update_option( 'rk_rewrite_ver', RK_VER );
		flush_rewrite_rules( false );
	}
}, 30 );

// /ru/tovar/<slug>/ → the product whose Russian slug (or main slug) matches.
add_filter( 'request', function ( $vars ) {
	if ( empty( $vars['rk_item_ru'] ) ) {
		return $vars;
	}
	$slug = sanitize_title( $vars['rk_item_ru'] );
	$ids  = get_posts(
		array(
			'post_type'      => 'rk_item',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_rk_slug_ru', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => $slug, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	$id   = $ids ? $ids[0] : 0;
	if ( ! $id ) {
		$p  = get_page_by_path( $slug, OBJECT, 'rk_item' );
		$id = $p ? $p->ID : 0;
	}
	if ( ! $id ) {
		return array(
			'rk_lang'  => 'ru',
			'error'    => '404',
		);
	}
	return array(
		'rk_lang'   => 'ru',
		'post_type' => 'rk_item',
		'p'         => $id,
	);
} );

// Old "?lang=ru" links on the home page lead to /ru/.
add_action( 'template_redirect', function () {
	if ( is_front_page() && isset( $_GET['lang'] ) && 'ru' === $_GET['lang'] && ! is_customize_preview() && get_option( 'permalink_structure' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		wp_safe_redirect( home_url( '/ru/' ), 301 );
		exit;
	}
} );

/** Address of a product in a language. */
function rk_item_url( $post, $lang = null ) {
	$post = get_post( $post );
	$lang = $lang ? $lang : rk_lang();
	if ( 'ru' !== $lang ) {
		return get_permalink( $post );
	}
	if ( ! get_option( 'permalink_structure' ) ) {
		return add_query_arg( 'lang', 'ru', get_permalink( $post ) );
	}
	$slug = get_post_meta( $post->ID, '_rk_slug_ru', true );
	return home_url( '/ru/tovar/' . ( $slug ? $slug : $post->post_name ) . '/' );
}

/** Same page in the given language (for the language switch and hreflang). */
function rk_lang_url( $lang ) {
	if ( is_singular( 'rk_item' ) ) {
		return rk_item_url( get_queried_object(), $lang );
	}
	$pretty = (bool) get_option( 'permalink_structure' );
	if ( is_front_page() || is_home() ) {
		if ( 'ru' === $lang ) {
			return $pretty ? home_url( '/ru/' ) : add_query_arg( 'lang', 'ru', home_url( '/' ) );
		}
		return home_url( '/' );
	}
	if ( is_tax( 'rk_cat' ) && $pretty ) {
		$t = get_queried_object();
		return 'ru' === $lang ? home_url( '/ru/katalog/' . rk_cat_slug_ru( $t ) . '/' ) : get_term_link( $t );
	}
	$url = remove_query_arg( 'lang' );
	return 'ru' === $lang ? add_query_arg( 'lang', 'ru', $url ) : $url;
}

/** Keep the language on links inside the site. */
function rk_url( $url ) {
	if ( 'ru' !== rk_lang() || '' === $url || '#' === $url[0] ) {
		return $url;
	}
	$home = home_url( '/' );
	if ( untrailingslashit( $url ) === untrailingslashit( $home ) && get_option( 'permalink_structure' ) ) {
		return home_url( '/ru/' );
	}
	if ( get_option( 'permalink_structure' ) && preg_match( '#^' . preg_quote( $home, '#' ) . 'katalog/([^/?]+)/?$#', $url, $m ) ) {
		$t = get_term_by( 'slug', $m[1], 'rk_cat' );
		if ( $t ) {
			return home_url( '/ru/katalog/' . rk_cat_slug_ru( $t ) . '/' );
		}
	}
	if ( 0 === strpos( $url, home_url() ) || '/' === $url[0] ) {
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
