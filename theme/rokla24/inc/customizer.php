<?php
/**
 * Customizer: every text, link and picture of the header, home page and footer.
 * Each text has a Ukrainian field and, right below it, its Russian twin "(RU)".
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Section => [label, fields]. Field => [type, label]. */
function rk_customizer_map() {
	$list = 'Список: один рядок = Назва | посилання; рядок з «-» — підпункт';
	$m    = array(
		'rk_contacts' => array(
			'Шапка і контакти',
			array(
				'logo_main'        => array( 'text', 'Логотип: чорна частина' ),
				'logo_accent'      => array( 'text', 'Логотип: червона частина' ),
				'phone'            => array( 'text', 'Головний телефон для дзвінка (цифри)' ),
				'phone_label'      => array( 'text', 'Головний телефон, як його видно' ),
				'phone2'           => array( 'text', 'Другий телефон (цифри)' ),
				'phone2_label'     => array( 'text', 'Другий телефон, як його видно' ),
				'email'            => array( 'text', 'E-mail' ),
				'site_label'       => array( 'text', 'Адреса сайту в підвалі' ),
				'lead_email'       => array( 'text', 'E-mail для заявок (порожньо — e-mail адміністратора)' ),
				'callback_btn'     => array( 'text', 'Кнопка під телефоном' ),
				'search_ph'        => array( 'text', 'Пошук: підказка в полі' ),
				'meta_title'       => array( 'text', 'SEO: заголовок головної (Title)' ),
				'meta_description' => array( 'textarea', 'SEO: опис головної (Description)' ),
			),
		),
		'rk_menu'     => array(
			'Меню і каталог у шапці',
			array(
				'nav_main'     => array( 'textarea', 'Головне меню. ' . $list . '. «| mega» — відкриває каталог' ),
				'catalog_list' => array( 'textarea', 'Каталог (мега-меню): Назва | посилання | картинка. Рядки без підпунктів — плитки з картинкою; рядок з підпунктами «- Назва | посилання» — великий блок (4-та колонка — іконка Lucide, напр. boxes, forklift). Картинка — файл теми (mm-….webp) або повна адреса з Медіафайлів' ),
				'catalog_all'  => array( 'text', 'Каталог: посилання «Весь каталог»' ),
				'brands_title' => array( 'text', 'Каталог: заголовок брендів' ),
				'brands_list'  => array( 'textarea', 'Бренди: Назва | посилання | логотип' ),
			),
		),
		'rk_hero'     => array( 'Слайдер (перший екран)', array() ),
		'rk_features' => array( 'Чотири плитки під слайдером', array() ),
		'rk_heli'     => array(
			'Блок «Складська техніка HELI»',
			array(
				'heli_title'    => array( 'text', 'Заголовок' ),
				'heli_video'    => array( 'text', 'Відео YouTube: код або посилання' ),
				'heli_video_alt' => array( 'text', 'Відео: ALT картинки-превʼю' ),
				'heli_text'     => array( 'textarea', 'Текст під відео' ),
				'heli_b1_title' => array( 'text', 'Банер 1: заголовок' ),
				'heli_b1_btn'   => array( 'text', 'Банер 1: кнопка' ),
				'heli_b1_url'   => array( 'url', 'Банер 1: посилання' ),
				'heli_b1_img'   => array( 'image', 'Банер 1: картинка (800×380, WebP)' ),
				'heli_b1_alt'   => array( 'text', 'Банер 1: ALT картинки' ),
				'heli_b2_title' => array( 'text', 'Банер 2: заголовок' ),
				'heli_b2_btn'   => array( 'text', 'Банер 2: кнопка' ),
				'heli_b2_url'   => array( 'url', 'Банер 2: посилання' ),
				'heli_b2_img'   => array( 'image', 'Банер 2: картинка (800×380, WebP)' ),
				'heli_b2_alt'   => array( 'text', 'Банер 2: ALT картинки' ),
			),
		),
		'rk_as'       => array( 'Асортимент HELI', array( 'as_title' => array( 'text', 'Заголовок (самі категорії беруться з каталогу: Товари → Категорії → вкладка «Картинка і головна»)' ) ) ),
		'rk_cats'     => array(
			'Розділи каталогу (5 плиток)',
			array(
				'cat_more'  => array( 'text', 'Посилання «Читати далі»' ),
				'cat_hover' => array( 'text', 'Напис при наведенні' ),
			),
		),
		'rk_why'      => array(
			'Новинки, «Чому HELI», клієнти, відгуки',
			array(
				'news_title'    => array( 'text', 'Заголовок новинок (самі новинки — товари каталогу з позначкою «Показувати в Новинках»)' ),
				'news_buy'      => array( 'text', 'Новинки: кнопка «Купити»' ),
				'why_title'     => array( 'text', 'Заголовок «Чому ROKLA24»' ),
				'clients_title' => array( 'text', 'Заголовок клієнтів (логотипи — Зовнішній вигляд → Клієнти на головній)' ),
				'reviews_title' => array( 'text', 'Заголовок відгуків (самі відгуки — меню «Відгуки»)' ),
			),
		),
		'rk_nums'     => array(
			'Смуга з цифрами',
			array(
				'nums_bg'   => array( 'image', 'Фон смуги (2626×400, WebP, затемнення 70 % додається само)' ),
				'nums_bg_m' => array( 'image', 'Фон на телефоні (необовʼязково, вертикальне фото складу)' ),
				'nums_alt'  => array( 'text', 'ALT фону' ),
			),
		),
		'rk_service'  => array(
			'Сервіс і форма',
			array(
				'svc_title'  => array( 'text', 'Заголовок' ),
				'svc_img'    => array( 'image', 'Банер: картинка' ),
				'svc_alt'    => array( 'text', 'Банер: ALT картинки' ),
				'svc_banner' => array( 'textarea', 'Банер: текст' ),
				'svc_btn'    => array( 'text', 'Банер: кнопка' ),
				'svc_url'    => array( 'url', 'Банер: посилання' ),
				'svc_text'   => array( 'textarea', 'Текст (порожній рядок — новий абзац)' ),
				'form_title' => array( 'text', 'Форма: заголовок' ),
				'form_lead'  => array( 'text', 'Форма: підзаголовок' ),
				'form_ok'    => array( 'text', 'Форма: повідомлення після відправки' ),
			),
		),
		'rk_map'      => array(
			'Контакти і карта',
			array(
				'contacts_title' => array( 'text', 'Заголовок' ),
				'cities'         => array( 'textarea', 'Міста: один рядок = Місто | телефон | адреса для карти' ),
				'tel_word'       => array( 'text', 'Слово перед телефоном' ),
			),
		),
		'rk_footer'   => array(
			'Підвал',
			array(
				'footer_text'     => array( 'textarea', 'Текст під логотипом' ),
				'f_catalog_title' => array( 'text', 'Колонка 1: заголовок' ),
				'f_catalog'       => array( 'textarea', 'Колонка 1. ' . $list ),
				'f_clients_title' => array( 'text', 'Колонка 2: заголовок' ),
				'f_clients'       => array( 'textarea', 'Колонка 2. ' . $list ),
				'f_service_title' => array( 'text', 'Колонка 3: заголовок' ),
				'f_service'       => array( 'textarea', 'Колонка 3. ' . $list ),
				'f_rent_title'    => array( 'text', 'Колонка 3, низ: заголовок' ),
				'f_rent'          => array( 'textarea', 'Колонка 3, низ. ' . $list ),
				'f_dealer_title'  => array( 'text', 'Колонка 4: заголовок' ),
				'f_consult'       => array( 'text', 'Кнопка консультації' ),
				'f_cities'        => array( 'text', 'Нижній рядок: міста через |' ),
				'f_service_note'  => array( 'text', 'Нижній рядок: сервіс' ),
				'f_delivery'      => array( 'text', 'Нижній рядок: доставка' ),
				'soc_youtube'     => array( 'url', 'YouTube' ),
				'soc_facebook'    => array( 'url', 'Facebook' ),
				'soc_instagram'   => array( 'url', 'Instagram' ),
				'soc_linkedin'    => array( 'url', 'LinkedIn' ),
			),
		),
	);

	for ( $i = 1; $i <= 5; $i++ ) {
		$m['rk_hero'][1][ "hero_{$i}_title" ] = array( 'textarea', "Слайд {$i}: заголовок (порожньо — слайд прихований)" );
		$m['rk_hero'][1][ "hero_{$i}_text" ]  = array( 'textarea', "Слайд {$i}: текст" );
		$m['rk_hero'][1][ "hero_{$i}_btn" ]   = array( 'text', "Слайд {$i}: кнопка" );
		$m['rk_hero'][1][ "hero_{$i}_url" ]   = array( 'url', "Слайд {$i}: посилання" );
		$m['rk_hero'][1][ "hero_{$i}_img" ]   = array( 'image', "Слайд {$i}: картинка (1856×576, WebP)" );
		$m['rk_hero'][1][ "hero_{$i}_alt" ]   = array( 'text', "Слайд {$i}: ALT картинки" );
	}
	for ( $i = 1; $i <= 4; $i++ ) {
		$m['rk_features'][1][ "feat_{$i}_title" ] = array( 'text', "Плитка {$i}: заголовок" );
		$m['rk_features'][1][ "feat_{$i}_text" ]  = array( 'textarea', "Плитка {$i}: текст" );
		$m['rk_features'][1][ "feat_{$i}_url" ]   = array( 'url', "Плитка {$i}: посилання" );
	}
	for ( $i = 1; $i <= 5; $i++ ) {
		$m['rk_cats'][1][ "cat_{$i}_title" ] = array( 'text', "Плитка {$i}: назва" );
		$m['rk_cats'][1][ "cat_{$i}_text" ]  = array( 'textarea', "Плитка {$i}: текст" );
		$m['rk_cats'][1][ "cat_{$i}_url" ]   = array( 'url', "Плитка {$i}: посилання" );
		$m['rk_cats'][1][ "cat_{$i}_img" ]   = array( 'image', "Плитка {$i}: картинка" );
	}
	for ( $i = 1; $i <= 8; $i++ ) {
		$m['rk_why'][1][ "why_{$i}" ] = array( 'textarea', "Чому ROKLA24: пункт {$i}" . ( $i <= 4 ? ' (ліва колонка)' : ' (права колонка)' ) );
	}
	for ( $i = 1; $i <= 5; $i++ ) {
	}
	for ( $i = 1; $i <= 6; $i++ ) {
		$m['rk_nums'][1][ "num_{$i}_value" ] = array( 'text', "Цифра {$i}" );
		$m['rk_nums'][1][ "num_{$i}_label" ] = array( 'textarea', "Цифра {$i}: підпис" );
	}
	return apply_filters( 'rk_extra_customizer', $m );
}

add_action( 'customize_register', function ( $wp_customize ) {
	$defaults = rk_defaults();
	$ru       = rk_defaults_ru();
	$wp_customize->add_panel(
		'rk_home',
		array(
			'title'       => 'ROKLA24: шапка, головна, підвал',
			'description' => 'Кожен текст має українське поле і під ним російське (RU). Російську версію сайту видно за адресою /?lang=ru.',
			'priority'    => 20,
		)
	);
	$sanitize = array(
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'url'      => 'rk_sanitize_link',
		'image'    => 'esc_url_raw',
	);
	$prio     = 0;
	foreach ( rk_customizer_map() as $section => $def ) {
		$wp_customize->add_section(
			$section,
			array(
				'title'    => $def[0],
				'panel'    => 'rk_home',
				'priority' => ++$prio,
			)
		);
		foreach ( $def[1] as $key => $field ) {
			list( $type, $label ) = $field;
			$variants             = array( array( $key, $label, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' ) );
			if ( array_key_exists( $key, $ru ) ) {
				$variants[0][1] = $label . ' (UA)';
				$variants[]     = array( $key . '_ru', $label . ' (RU)', $ru[ $key ] );
			}
			foreach ( $variants as $v ) {
				list( $id, $lab, $default ) = $v;
				$wp_customize->add_setting(
					'rk_' . $id,
					array(
						'default'           => rk_img_val( $default ),
						'sanitize_callback' => $sanitize[ $type ],
					)
				);
				if ( 'image' === $type ) {
					$wp_customize->add_control(
						new WP_Customize_Image_Control(
							$wp_customize,
							'rk_' . $id,
							array(
								'label'   => $lab,
								'section' => $section,
							)
						)
					);
				} else {
					$wp_customize->add_control(
						'rk_' . $id,
						array(
							'label'   => $lab,
							'section' => $section,
							'type'    => 'url' === $type ? 'text' : $type,
						)
					);
				}
			}
		}
	}
} );

/** Links: full URLs, site paths like /servis/, or on-page anchors like #form. */
function rk_sanitize_link( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( '#' === $value[0] ) {
		return '#' . preg_replace( '/[^A-Za-z0-9_-]/', '', substr( $value, 1 ) );
	}
	if ( '/' === $value[0] && ( ! isset( $value[1] ) || '/' !== $value[1] ) ) {
		return '/' . ltrim( preg_replace( '#[^A-Za-z0-9/_.\-?=&%]#', '', $value ), '/' );
	}
	return esc_url_raw( $value );
}
