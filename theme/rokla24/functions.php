<?php
/**
 * ROKLA24 theme — warehouse equipment shop (home page, header, footer; UA + RU).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RK_VER', '1.0.0' );
define( 'RK_DIR', get_template_directory() );
define( 'RK_URI', get_template_directory_uri() );

require RK_DIR . '/inc/lang.php';
require RK_DIR . '/inc/defaults.php';
require RK_DIR . '/inc/helpers.php';
require RK_DIR . '/inc/customizer.php';
require RK_DIR . '/inc/post-types.php';
require RK_DIR . '/inc/form.php';
require RK_DIR . '/inc/seed.php';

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
			),
		)
	);
} );

add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
	echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
	if ( is_front_page() || is_home() ) {
		$desc = rk_mod( 'meta_description' );
		if ( $desc ) {
			echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
		}
		// Two language versions of the home page.
		$uk = home_url( '/' );
		$ru = add_query_arg( 'lang', 'ru', home_url( '/' ) );
		echo '<link rel="canonical" href="' . esc_url( 'ru' === rk_lang() ? $ru : $uk ) . '">' . "\n";
		echo '<link rel="alternate" hreflang="uk" href="' . esc_url( $uk ) . '">' . "\n";
		echo '<link rel="alternate" hreflang="ru" href="' . esc_url( $ru ) . '">' . "\n";
		echo '<link rel="alternate" hreflang="x-default" href="' . esc_url( $uk ) . '">' . "\n";
	}
}, 1 );

// WordPress prints its own canonical on singular pages only; the home page gets ours above.
add_filter( 'document_title_parts', function ( $parts ) {
	if ( is_front_page() ) {
		$t = rk_mod( 'meta_title' );
		if ( $t ) {
			return array( 'title' => $t );
		}
	}
	return $parts;
} );
