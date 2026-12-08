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

/** Products of the «Новинки техніки HELI» mockup + the Li-ion stacker, all marked «Показувати в Новинках». */
function rk_seed_0812_news() {
	$li_uk = 'Електронавантажувач HELI з літій-іонною батареєю';
	$li_ru = 'Электропогрузчик HELI с литий-ионной батареей';
	$di_uk = 'Дизельний всюдихідний (позашляховий) навантажувач HELI';
	$di_ru = 'Дизельный вседорожный (внедорожный) погрузчик HELI';
	// [category, kind UA, kind RU, series, price, capacity kg, lift mm, tag, picture, engine UA, engine RU].
	$news = array(
		array( 'elektrychni-navantazhuvachi', $li_uk, $li_ru, 'H4 CPD35-A3LiH4-M', '920000', 3500, 3300, 'LI-ION', 'p3.jpg', 'Електродвигун AC, Li-ion 80 В', 'Электродвигатель AC, Li-ion 80 В' ),
		array( 'elektrychni-navantazhuvachi', $li_uk, $li_ru, 'H4 CPD30-A3LiH4-M', '850000', 3000, 3300, 'LI-ION', 'p4.jpg', 'Електродвигун AC, Li-ion 80 В', 'Электродвигатель AC, Li-ion 80 В' ),
		array( 'dyzelni-navantazhuvachi', $di_uk, $di_ru, 'G3 CPCD30-KU1Y2G3', '780000', 3000, 3000, 'DIESEL', 'p1.jpg', 'Дизель, повний привід 4WD', 'Дизель, полный привод 4WD' ),
		array( 'elektrychni-navantazhuvachi', $li_uk, $li_ru, 'G2 CPD16SQ-GE2LI', '680000', 1600, 4700, 'LI-ION', 'p2.jpg', 'Електродвигун AC, Li-ion 48 В', 'Электродвигатель AC, Li-ion 48 В' ),
	);
	$num = function ( $n ) {
		return number_format( $n, 0, '', ' ' );
	};
	foreach ( $news as $i => $n ) {
		$model = $n[3];
		if ( get_posts( array( 'post_type' => 'rk_item', 'title' => $n[1] . ' ' . $model, 'post_status' => 'any', 'fields' => 'ids' ) ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'rk_item',
				'post_status'  => 'publish',
				'post_title'   => $n[1] . ' ' . $model,
				'post_name'    => sanitize_title( 'heli-' . $model ),
				'post_content' => '<p>' . esc_html( $n[1] ) . ' серії ' . esc_html( $model ) . ': вантажопідйомність ' . $num( $n[5] ) . ' кг, висота підйому ' . $num( $n[6] ) . ' мм. Офіційна гарантія, сервіс і запчастини від ROKLA24.</p>',
				'menu_order'   => $i + 1,
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		$pic = rk_seed_pic( $n[8], $n[1] . ' Серія ' . $model, $n[2] . ' Серия ' . $model );
		$d   = array(
			'title_ru'  => $n[2] . ' ' . $model,
			'price'     => $n[4],
			'price_old' => '',
			'avail'     => 'in',
			'brand'     => 'HELI',
			'model'     => $model,
			'short'     => '(' . number_format( $n[5] / 1000, 1, '.', '' ) . ' т)',
			'kind_uk'   => $n[1],
			'kind_ru'   => $n[2],
			'card_cap'  => $num( $n[5] ) . ' кг',
			'card_lift' => $num( $n[6] ) . ' мм',
			'series'    => $model,
			'tag'       => $n[7],
			'is_new'    => '1',
			'gallery'   => array_filter( array( $pic ) ),
			'specs'     => rk_seed_specs(
				array(
					array( 'Вантажопідйомність', 'Грузоподъемность', $num( $n[5] ) . ' кг' ),
					array( 'Висота підйому', 'Высота подъема', $num( $n[6] ) . ' мм' ),
					array( 'Двигун', 'Двигатель', $n[9], $n[10] ),
				)
			),
			'desc_ru'   => '<p>' . esc_html( $n[2] ) . ' серии ' . esc_html( $model ) . ': грузоподъемность ' . $num( $n[5] ) . ' кг, высота подъема ' . $num( $n[6] ) . ' мм. Официальная гарантия, сервис и запчасти от ROKLA24.</p>',
		);
		update_post_meta( $id, '_rk_data', $d );
		update_post_meta( $id, '_rk_price', $d['price'] );
		update_post_meta( $id, '_rk_slug_ru', sanitize_title( 'heli-' . $model ) );
		update_post_meta( $id, '_rk_new', '1' );
		if ( $pic ) {
			set_post_thumbnail( $id, $pic );
		}
		$cats = array_filter( array( rk_seed_term_id( $n[0] ), rk_seed_term_id( 'navantazhuvachi' ) ) );
		wp_set_object_terms( $id, array_values( $cats ), 'rk_cat' );
	}
	// The Li-ion stacker of the demo catalog joins them as the 5th card.
	$st = get_page_by_path( 'elektroshtabeler-heli-cdd16-20a2flih', OBJECT, 'rk_item' );
	if ( $st ) {
		$d = rk_item_data( $st->ID );
		$d['kind_uk']   = 'Електроштабелер HELI з літій-іонною батареєю';
		$d['kind_ru']   = 'Электроштабелер HELI с литий-ионной батареей';
		$d['series']    = 'CDD16-20A2FLiH';
		$d['tag']       = 'LI-ION';
		$d['card_cap']  = '1 600 кг';
		$d['card_lift'] = '3 000 мм';
		$d['is_new']    = '1';
		update_post_meta( $st->ID, '_rk_data', $d );
		update_post_meta( $st->ID, '_rk_new', '1' );
		wp_update_post( array( 'ID' => $st->ID, 'menu_order' => 5 ) );
	}
}

/** The client's three reviews (texts, authors, dates, photos, ALT word for word); the old demo reviews go to the bin. */
function rk_seed_0812_reviews() {
	$old = get_posts(
		array(
			'post_type'      => 'rk_review',
			'posts_per_page' => -1,
			'post_status'    => 'any',
		)
	);
	$demo = array( 'ТОВ "ЛАЙФСЕ ЛЛ"', 'Завод металевих виробів', 'ТОВ "НОША"' );
	foreach ( $old as $p ) {
		if ( in_array( $p->post_title, $demo, true ) ) {
			wp_trash_post( $p->ID );
		}
	}
	// UA company, RU company, UA author, RU author, date, photo, ALT UA, ALT RU, text UA, text RU.
	$reviews = array(
		array(
			'ТОВ «Дерев’яний уголь»',
			'ООО «Деревянный уголь»',
			'Директор Бублицький І.О.',
			'Директор Бублицкий И.О.',
			'06/02/2023',
			'elektroshtabeler-na-skladi-rokla24.webp',
			'Електроштабелер на складі — відгук клієнта ТОВ «Дерев’яний уголь» для ROKLA24',
			'Электроштабелер на складе — отзыв клиента ООО «Деревянный уголь» для ROKLA24',
			'Купили гідравлічний штабелер у лютому 2023 року, а в липні того ж року почав капати гідровузол. Зателефонували — майстер приїхав через 2 дні та замінив усе за 20 хвилин! Все відремонтували безкоштовно, витрат нуль! Дякуємо за оперативність, жодних зауважень. Процвітання вам!',
			'Купили гидравлический штабелер в феврале 2023 года, а в июле того же года начал капать гидроузел. Позвонили по телефону — мастер приехал через 2 дня и заменил всё за 20 минут! Всё отремонтировали бесплатно, затрат ноль! Спасибо за оперативность, никаких замечаний. Процветания вам!',
		),
		array(
			'ТОВ «ОККО-ХОЛДИНГ»',
			'ООО «ОККО-ХОЛДИНГ»',
			'Директор РАССКАЗОВ Дмитро',
			'Директор РАССКАЗОВ Дмитрий',
			'10/06/2023',
			'vylochnyj-navantazhuvach-hyster-rokla24.webp',
			'Вилочний навантажувач Hyster під час розвантаження — відгук ТОВ «ОККО-ХОЛДИНГ» для ROKLA24',
			'Вилочный погрузчик Hyster при разгрузке — отзыв ООО «ОККО-ХОЛДИНГ» для ROKLA24',
			'Шукали надійного самохідного навантажувача на виробництво. Менеджер цієї компанії запропонував чудовий варіант і допоміг з підбором. Приїхали на склад оглянути техніку — нам усе показали та провели тест-драйв. Надали розстрочку платежу. Будемо співпрацювати й надалі.',
			'Искали надежный самоходный погрузчик на производство. Менеджер этой компании предложил отличный вариант и помог с подбором. Приехали на склад осмотреть технику — нам всё показали и провели тест-драйв. Предоставили рассрочку платежа. Будем сотрудничать и в будущем.',
		),
		array(
			'ТОВ «КОСМЕТІК-Сервіс»',
			'ООО «КОСМЕТИК-Сервис»',
			'ЛЕБЕДЧИК Надія',
			'ЛЕБЕДЧИК Надежда',
			'10/09/2022',
			'rychtrak-na-skladi-rokla24.webp',
			'Ричтрак на складі між стелажами — відгук ТОВ «КОСМЕТІК-Сервіс» для ROKLA24',
			'Ричтрак на складе между стеллажами — отзыв ООО «КОСМЕТИК-Сервис» для ROKLA24',
			'Придбали складську техніку для нашого складу. Дуже задоволені її виконанням, все надійно. Шкода лише, що не замовили раніше. Боялися, що техніка буде незручною в управлінні та занадто важкою для наших завдань, але на практиці вона виявилася дуже легкою в роботі. Дякуємо менеджеру, що переконав у покупці!',
			'Приобрели складскую технику для нашего склада. Очень довольны её исполнением, всё надежно. Жаль только, что не заказали раньше. Боялись, что техника будет неудобной в управлении и слишком тяжелой для наших задач, но на практике она оказалась очень легкой в работе. Спасибо менеджеру, что убедил в покупке!',
		),
	);
	foreach ( $reviews as $i => $r ) {
		if ( get_posts( array( 'post_type' => 'rk_review', 'title' => $r[0], 'post_status' => 'any', 'fields' => 'ids' ) ) ) {
			continue;
		}
		$id = wp_insert_post(
			array(
				'post_type'    => 'rk_review',
				'post_status'  => 'publish',
				'post_title'   => $r[0],
				'post_content' => $r[8],
				'menu_order'   => $i + 1,
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		$pic = rk_seed_pic( $r[5], $r[6], $r[7] );
		if ( $pic ) {
			set_post_thumbnail( $id, $pic );
		}
		foreach ( array(
			'title_ru'  => $r[1],
			'person'    => $r[2],
			'person_ru' => $r[3],
			'date'      => $r[4],
			'ru_text'   => $r[9],
		) as $k => $v ) {
			update_post_meta( $id, '_rk_' . $k, $v );
		}
	}
}

/** Logos «Наші постійні клієнти» (were 5 Customizer pictures) → list «Зовнішній вигляд → Клієнти на головній». */
function rk_seed_0812_clients() {
	if ( get_option( 'rk_clients' ) ) {
		return;
	}
	// file, UA name, RU name.
	$logos = array(
		array( 'client1.jpg', 'АТБ', 'АТБ' ),
		array( 'client2.jpg', 'COMFY', 'COMFY' ),
		array( 'client3.jpg', 'Дарниця', 'Дарница' ),
		array( 'client4.jpg', 'Епіцентр', 'Эпицентр' ),
		array( 'client5.jpg', 'Галичина', 'Галичина' ),
		array( 'st-l1.png', 'Nestlé', 'Nestlé' ),
		array( 'st-l3.png', 'Coca-Cola', 'Coca-Cola' ),
		array( 'st-l4.png', 'L’Oréal', 'L’Oréal' ),
		array( 'st-l5.png', 'Нова пошта', 'Новая почта' ),
	);
	$out = array();
	foreach ( $logos as $l ) {
		$id = rk_seed_pic( $l[0], 'Логотип клієнта ' . $l[1] . ' — партнер ROKLA24', 'Логотип клиента ' . $l[2] . ' — партнер ROKLA24' );
		if ( $id ) {
			$out[] = array(
				'img'     => $id,
				'name'    => $l[1],
				'name_ru' => $l[2] === $l[1] ? '' : $l[2],
				'link'    => '',
			);
		}
	}
	update_option( 'rk_clients', $out, false );
}
