<?php
/**
 * Demo content for the client's edits of 02.12 (once, option "rk_seeded_0812"), on a new site and on an updated one:
 * - catalog categories of the mega menu (with Russian names / addresses, pictures, order in the home slider);
 * - products of the «Новинки» mockup (price, capacity, lift height, «LI-ION» / «DIESEL»);
 * - the client's three reviews with photos and UA / RU ALT (the old demo reviews go to the bin);
 * - logos «Наші постійні клієнти» moved from the Customizer to the Media Library list (with UA / RU ALT).
 * Runs after the older seeds (catalog, category pages), so their categories and products already exist.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	if ( get_option( 'rk_seeded_0812' ) || ! get_option( 'rk_seeded_cat' ) || ! function_exists( 'rk_seed_pic' ) ) {
		return;
	}
	update_option( 'rk_seeded_0812', RK_VER, false );
	foreach ( array( 'rk_seed_0812_cats', 'rk_seed_0812_news', 'rk_seed_0812_reviews', 'rk_seed_0812_clients' ) as $fn ) {
		if ( function_exists( $fn ) ) {
			$fn();
		}
	}
}, 50 );

/** Term id by slug (0 if missing). */
function rk_seed_term_id( $slug ) {
	$t = get_term_by( 'slug', $slug, 'rk_cat' );
	return $t ? (int) $t->term_id : 0;
}

/** Categories of the mega menu: create the missing ones, set parents, pictures and the order of the home slider. */
function rk_seed_0812_cats() {
	// slug => [UA name, RU name, RU address, parent slug, picture, order in the home slider].
	$cats = array(
		'navantazhuvachi'               => array( 'Вилкові навантажувачі', 'Вилочные погрузчики', 'vilochnye-pogruzchiki', '', '', 10 ),
		'elektrychni-navantazhuvachi'   => array( 'Електричні навантажувачі', 'Электрические погрузчики', 'elektricheskie-pogruzchiki', 'navantazhuvachi', 'p2.jpg', 20 ),
		'dyzelni-navantazhuvachi'       => array( 'Дизельні навантажувачі', 'Дизельные погрузчики', 'dizelnye-pogruzchiki', 'navantazhuvachi', 'p1.jpg', 30 ),
		'gazobenzynovi-navantazhuvachi' => array( 'Газобензинові навантажувачі', 'Газобензиновые погрузчики', 'gazobenzinovye-pogruzchiki', 'navantazhuvachi', 'm6.jpg', 40 ),
		'shtabelery'                    => array( 'Штабелери', 'Штабелеры', 'shtabelery', '', 'mm-shtabelery.webp', 50 ),
		'elektrychni-shtabelery'        => array( 'Електричні штабелери', 'Электрические штабелеры', 'elektricheskie-shtabelery', 'shtabelery', '', 60 ),
		'gidravlichni-shtabelery'       => array( 'Гідравлічні штабелери', 'Гидравлические штабелеры', 'gidravlicheskie-shtabelery', 'shtabelery', '', 70 ),
		'napivelektrychni-shtabelery'   => array( 'Напівелектричні штабелери', 'Полуэлектрические штабелеры', 'poluelektricheskie-shtabelery', 'shtabelery', 'm2.jpg', 80 ),
		'gidravlichni-vizky'            => array( 'Гідравлічні візки', 'Гидравлические тележки', 'gidravlicheskie-telezhki', '', '', 90 ),
		'elektrychni-vizky'             => array( 'Електричні візки', 'Электрические тележки', 'elektricheskie-telezhki', '', '', 100 ),
		'vysokopidiomni-rokly'          => array( 'Високопідйомні рокли', 'Высокоподъемные роклы', 'vysokopodemnye-rokly', '', 'mm-vysokopidiomni-rokly.webp', 110 ),
		'dvokolisni-vizky'              => array( 'Двоколісні візки', 'Двухколесные тележки', 'dvukhkolesnye-telezhki', '', 'mm-dvokolisni-vizky.webp', 120 ),
		'platformni-vizky'              => array( 'Платформні візки', 'Платформенные тележки', 'platformennye-telezhki', '', 'mm-platformni-vizky.webp', 130 ),
		'gidravlichni-stoly'            => array( 'Гідравлічні столи', 'Гидравлические столы', 'gidravlicheskie-stoly', '', 'm3.jpg', 140 ),
		'pidiomni-stoly'                => array( 'Підйомні столи', 'Подъемные столы', 'podemnye-stoly', '', 'mm-gidravlichni-stoly.webp', 150 ),
		'pidiomnyky'                    => array( 'Підйомники', 'Подъемники', 'podemniki', '', 'm7.jpg', 160 ),
		'kolesa-i-roliky'               => array( 'Колеса і ролики для візків (рокл)', 'Колеса и ролики для тележек (рокл)', 'kolesa-i-roliki', '', 'm8.jpg', 170 ),
	);
	// A new category starts from the blocks of «Гідравлічні візки» (service, «see also», form), without its SEO texts.
	$base = rk_cat_page( rk_seed_term_id( 'gidravlichni-vizky' ) );
	foreach ( array( 'h1_uk', 'h1_ru', 'meta_title_uk', 'meta_title_ru', 'meta_desc_uk', 'meta_desc_ru', 'thumb' ) as $k ) {
		unset( $base[ $k ] );
	}
	foreach ( $cats as $slug => $c ) {
		$id = rk_seed_term_id( $slug );
		$new = ! $id;
		if ( $new ) {
			$t = wp_insert_term( $c[0], 'rk_cat', array( 'slug' => $slug ) );
			if ( is_wp_error( $t ) ) {
				continue;
			}
			$id = (int) $t['term_id'];
			update_term_meta( $id, 'rk_name_ru', $c[1] );
			update_term_meta( $id, 'rk_slug_ru', $c[2] );
		}
		$d = $new ? $base : rk_cat_page( $id );
		if ( $new ) {
			$d['hero_t_uk'] = $c[0];
			$d['hero_t_ru'] = $c[1];
		}
		if ( $c[4] && empty( $d['thumb'] ) ) {
			$d['thumb'] = rk_seed_pic( $c[4], $c[0] . ' HELI', $c[1] . ' HELI' );
		}
		$d['home_on']    = '1';
		$d['home_order'] = $c[5];
		update_term_meta( $id, 'rk_page', $d );
	}
	// Parents: stackers under «Штабелери», forklifts by drive under «Вилкові навантажувачі».
	foreach ( $cats as $slug => $c ) {
		$parent = $c[3] ? rk_seed_term_id( $c[3] ) : 0;
		$id     = rk_seed_term_id( $slug );
		if ( $id && $parent ) {
			wp_update_term( $id, 'rk_cat', array( 'parent' => $parent ) );
		}
	}
}
