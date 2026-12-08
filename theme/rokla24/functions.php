<?php
/**
 * ROKLA24 theme — warehouse equipment shop (home page, header, footer; UA + RU).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RK_VER', '1.4.0' );
define( 'RK_DIR', get_template_directory() );
define( 'RK_URI', get_template_directory_uri() );

require RK_DIR . '/inc/lang.php';
require RK_DIR . '/inc/defaults.php';
require RK_DIR . '/inc/helpers.php';
require RK_DIR . '/inc/customizer.php';
require RK_DIR . '/inc/post-types.php';
require RK_DIR . '/inc/form.php';
require RK_DIR . '/inc/seed.php';
require RK_DIR . '/inc/catalog.php';
require RK_DIR . '/inc/item-admin.php';
require RK_DIR . '/inc/category.php';
require RK_DIR . '/inc/catalog-seed.php';
require RK_DIR . '/inc/category-seed.php';
require RK_DIR . '/inc/seed-0812.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'rk-fonts',
		'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&family=Roboto+Condensed:ital,wght@0,500;0,700;0,800;1,800;1,900&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'rk-main', RK_URI . '/assets/css/main.css', array( 'rk-fonts' ), RK_VER );
	wp_enqueue_script( 'lucide', 'https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js', array(), '0.460.0', true );
	wp_enqueue_script( 'rk-main', RK_URI . '/assets/js/main.js', array( 'lucide' ), RK_VER, true );
	if ( is_singular( 'rk_item' ) ) {
		wp_enqueue_style( 'rk-item', RK_URI . '/assets/css/item.css', array( 'rk-main' ), RK_VER );
		wp_enqueue_script( 'rk-item', RK_URI . '/assets/js/item.js', array( 'rk-main' ), RK_VER, true );
	}
	if ( is_tax( 'rk_cat' ) ) {
		wp_enqueue_style( 'rk-cat', RK_URI . '/assets/css/cat.css', array( 'rk-main' ), RK_VER );
		wp_enqueue_script( 'rk-cat', RK_URI . '/assets/js/cat.js', array( 'rk-main' ), RK_VER, true );
	}
	wp_localize_script(
		'rk-main',
		'RK',
		array(
			'ajax'  => add_query_arg( 'lang', rk_lang(), admin_url( 'admin-ajax.php' ) ),
			'nonce' => wp_create_nonce( 'rk_lead' ),
			'lang'  => rk_lang(),
			'i18n'  => array(
				'name'  => rk_t( "Вкажіть ім'я.", 'Укажите имя.' ),
				'phone' => rk_t( 'Вкажіть телефон, наприклад +38 095 123 4567.', 'Укажите телефон, например +38 095 123 4567.' ),
				'fail'  => rk_t( 'Не вдалося відправити. Зателефонуйте нам, будь ласка.', 'Не удалось отправить. Позвоните нам, пожалуйста.' ),
				'net'   => rk_t( "Немає з'єднання. Спробуйте ще раз або зателефонуйте.", 'Нет соединения. Попробуйте ещё раз или позвоните.' ),
				'ok'    => rk_t( 'Дякуємо!', 'Спасибо!' ),
				'slide' => rk_t( 'Слайд', 'Слайд' ),
				'order' => rk_t( 'Залиште номер — менеджер передзвонить, підтвердить ціну, наявність і доставку.', 'Оставьте номер — менеджер перезвонит, подтвердит цену, наличие и доставку.' ),
			),
		)
	);
} );

add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	$desc = '';
	if ( is_front_page() || is_home() ) {
		$desc = rk_mod( 'meta_description' );
	} elseif ( is_singular( 'rk_item' ) ) {
		$desc = rk_item_seo( get_queried_object(), 'desc' );
	}
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	if ( is_front_page() || is_home() || is_singular( 'rk_item' ) || is_tax( 'rk_cat' ) ) {
		// Two language versions of the page.
		$uk = rk_lang_url( 'uk' );
		$ru = rk_lang_url( 'ru' );
		echo '<link rel="canonical" href="' . esc_url( 'ru' === rk_lang() ? $ru : $uk ) . '">' . "\n";
		echo '<link rel="alternate" hreflang="uk" href="' . esc_url( $uk ) . '">' . "\n";
		echo '<link rel="alternate" hreflang="ru" href="' . esc_url( $ru ) . '">' . "\n";
		echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( $uk ) . '">' . "\n";
	}
}, 1 );

// Our canonical replaces the WordPress one on product pages.
add_action( 'wp', function () {
	if ( is_singular( 'rk_item' ) ) {
		remove_action( 'wp_head', 'rel_canonical' );
	}
} );

add_filter( 'document_title_parts', function ( $parts ) {
	if ( is_front_page() ) {
		$t = rk_mod( 'meta_title' );
		if ( $t ) {
			return array( 'title' => $t );
		}
	}
	if ( is_singular( 'rk_item' ) ) {
		return array( 'title' => rk_item_seo( get_queried_object(), 'title' ) );
	}
	return $parts;
} );
