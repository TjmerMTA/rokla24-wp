<?php
/**
 * First run: fill the site with the demo content (new products, reviews) once.
 * Runs only while the option "rk_seeded" is absent; deleting the content later does not bring it back.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	if ( get_option( 'rk_seeded' ) ) {
		return;
	}
	update_option( 'rk_seeded', RK_VER, false );
	rk_seed();
}, 20 );

/** Copy a theme picture into the Media Library, return attachment id. */
function rk_seed_image( $file, $title ) {
	static $cache = array();
	if ( isset( $cache[ $file ] ) ) {
		return $cache[ $file ];
	}
	$path = RK_DIR . '/assets/img/' . $file;
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	$up = wp_upload_bits( $file, null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $up['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $up['file'] );
	$id   = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$up['file']
	);
	if ( $id && ! is_wp_error( $id ) ) {
		$size = @getimagesize( $up['file'] ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		wp_update_attachment_metadata(
			$id,
			array(
				'width'  => $size ? $size[0] : 0,
				'height' => $size ? $size[1] : 0,
				'file'   => _wp_relative_upload_path( $up['file'] ),
				'sizes'  => array(),
			)
		);
		update_post_meta( $id, '_wp_attachment_image_alt', $title );
	}
	$cache[ $file ] = (int) $id;
	return $cache[ $file ];
}

function rk_seed() {
	$li_uk = 'Електронавантажувач HELI з літій-іонною батареєю';
	$li_ru = 'Электропогрузчик HELI с литий-ионной батареей';
	// uk title, ru title, picture, series, capacity, lift height, badge uk, badge ru, li-ion, link.
	$products = array(
		array( $li_uk . ' (Li-ion)', $li_ru . ' (Li-ion)', 'p5.jpg', 'Серія G CPD85-100', '8 500 - 10 000 кг', '3 000 - 6 000 мм', '', '', 'так', '/katalog/navantazhuvachi/elektrychni/' ),
		array( $li_uk, $li_ru, 'p2.jpg', 'Серія G3 CPDSQ15-20', '1 500 - 2 000 кг', '2 000 - 6 500 мм', 'Новинка', 'Новинка', 'так', '/katalog/navantazhuvachi/elektrychni/' ),
		array( $li_uk, $li_ru, 'p3.jpg', 'Серія H4 CPD15-38', '1 500 - 3 800 кг', '3 000 - 7 000 мм', 'Новинка', 'Новинка', 'так', '/katalog/navantazhuvachi/elektrychni/' ),
		array( 'Дизельний позашляховий навантажувач HELI', 'Дизельный внедорожный погрузчик HELI', 'p1.jpg', 'Серія G3 CPCD35-KU1Y2G3', '3 500 кг', '3 000 мм', 'В наявності', 'В наличии', '', '/katalog/navantazhuvachi/dyzelni/' ),
		array( 'Електронавантажувач HELI', 'Электропогрузчик HELI', 'p4.jpg', 'Серія H4 CPD15-38', '1 500 - 3 800 кг', '3 000 - 7 000 мм', 'Новинка', 'Новинка', '', '/katalog/navantazhuvachi/elektrychni/' ),
		array( 'Електроштабелер HELI з літій-іонною батареєю (Li-ion)', 'Электроштабелер HELI с литий-ионной батареей (Li-ion)', 'p6.jpg', 'Серія CDD16-20A2FLiH', '1 600 - 2 000 кг', '3 000 мм', 'Новинка', 'Новинка', 'так', '/katalog/elektrychni-shtabelery/' ),
	);
	foreach ( $products as $i => $p ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'rk_product',
				'post_status' => 'publish',
				'post_title'  => $p[0],
				'menu_order'  => $i + 1,
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		set_post_thumbnail( $id, rk_seed_image( $p[2], $p[0] ) );
		$meta = array(
			'title_ru' => $p[1],
			'series'   => $p[3],
			'weight'   => $p[4],
			'height'   => $p[5],
			'badge'    => $p[6],
			'badge_ru' => $p[7],
			'liion'    => $p[8],
			'link'     => $p[9],
		);
		foreach ( $meta as $k => $v ) {
			update_post_meta( $id, '_rk_' . $k, $v );
		}
	}

	// uk company, ru company, person, date, picture, uk text, ru text.
	$r1 = array(
		'ТОВ "ЛАЙФСЕ ЛЛ"',
		'ООО "ЛАЙФСЕ ЛЛ"',
		'Язиджи Ісмет',
		'18/02/2023',
		'r1.jpg',
		"Купували самохідний штабелер у цієї компанії. Залишились задоволені можливістю подивитися модель до оплати рахунку та обрати з 2 запропонованих варіантів.\n\nДоставили через 2 дні після оплати рахунку, все чітко, злагоджено, організовано!\n\nДякуємо за співпрацю і звʼязок!",
		"Покупали самоходный штабелер у этой компании. Остались довольны возможностью посмотреть модель к моменту оплаты счета и выбрать из 2 предложенных вариантов.\n\nДоставили через 2 дня после оплаты счета, все четко, слаженно, организовано!\n\nСпасибо за сотрудничество и связь!",
	);
	$reviews = array(
		$r1,
		array(
			'Завод металевих виробів',
			'Завод металлических изделий',
			'Кузнірський Андрій',
			'20/02/2022',
			'r2.jpg',
			"Дякуємо за роботу!\n\nПочали співпрацювати з компанією ще у 2016 році і досі не змінюємо постачальника техніки на завод.\n\nЗадоволені якістю, термінами постачання та сервісом.",
			"Спасибо за работу!\n\nНачали сотрудничать с компанией еще в 2016 году и до сих пор не меняем поставщика техники на завод.\n\nУдовлетворены качеством, сроками снабжения и сервисом.",
		),
		array(
			'ТОВ "НОША"',
			'ООО "НОША"',
			'Гнатенко Сергій',
			'20/07/2018',
			'r3.jpg',
			"Купили роклу в цій компанії для розвантаження машин, оплатили рахунок. Роклу доставили транспортною компанією в Ужгород через два дні, як і обіцяли. Візок чудовий, гідровузол — те, що потрібно.\n\nДякуємо, що проконсультували!",
			"Купили роклу в этой компании для разгрузки машин, оплатили счет. Роклу доставили транспортной компанией в Ужгород через два дня, как и обещали. Тележка отличная, гидроузел — то, что нужно.\n\nСпасибо, что проконсультировали!",
		),
		$r1,
	);
	foreach ( $reviews as $i => $r ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'rk_review',
				'post_status'  => 'publish',
				'post_title'   => $r[0],
				'post_content' => $r[5],
				'menu_order'   => $i + 1,
			)
		);
		if ( ! $id || is_wp_error( $id ) ) {
			continue;
		}
		set_post_thumbnail( $id, rk_seed_image( $r[4], 'Відгук: ' . $r[0] ) );
		update_post_meta( $id, '_rk_title_ru', $r[1] );
		update_post_meta( $id, '_rk_person', $r[2] );
		update_post_meta( $id, '_rk_date', $r[3] );
		update_post_meta( $id, '_rk_ru_text', $r[6] );
	}

	if ( in_array( get_option( 'blogname' ), array( 'My WordPress Website', 'WordPress', '' ), true ) ) {
		update_option( 'blogname', 'ROKLA24' );
		update_option( 'blogdescription', 'Складська техніка та рішення для складу' );
	}
}
