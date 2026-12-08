<?php
/**
 * Category page (mockup «Раздел Штабелеры»): one universal template for every category of warehouse equipment.
 * Everything on the page is kept in the term meta "rk_page" (one flat array, UA fields "…_uk", RU twins "…_ru")
 * and edited on the category screen in the admin (tabs, like the product editor).
 * Logos «Нам довіряють» are common for all categories: Товари → «Нам довіряють».
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** All page data of a category. */
function rk_cat_page( $term ) {
	$d = get_term_meta( is_object( $term ) ? $term->term_id : (int) $term, 'rk_page', true );
	return is_array( $d ) ? $d : array();
}

/** Lucide icons the owner can choose from. */
function rk_cat_icons() {
	return array(
		''                 => '— без іконки —',
		'weight'           => 'Вага / вантажопідйомність',
		'arrow-up-down'    => 'Висота підйому',
		'move-vertical'    => 'Підйом',
		'battery-charging' => 'Акумулятор / електропривід',
		'zap'              => 'Електрика',
		'shield-check'     => 'Надійність, гарантія',
		'settings'         => 'Сервіс, запчастини',
		'wrench'           => 'Ремонт',
		'map-pin'          => 'Доставка, місто',
		'truck'            => 'Доставка',
		'package'          => 'Вантаж, склад',
		'warehouse'        => 'Склад',
		'clock'            => 'Час, швидкість',
		'badge-check'      => 'Якість',
		'ruler'            => 'Розміри',
		'gauge'            => 'Продуктивність',
		'hand-coins'       => 'Ціна, економія',
		'phone'            => 'Телефон',
	);
}

/** Russian address part of a category ("" — same as Ukrainian). */
function rk_cat_slug_ru( $term ) {
	$s = get_term_meta( $term->term_id, 'rk_slug_ru', true );
	return $s ? $s : $term->slug;
}

/** SEO values of a category: 'h1', 'title', 'desc'. */
function rk_cat_seo( $term, $what ) {
	$d    = rk_cat_page( $term );
	$name = rk_term_name( $term );
	if ( 'h1' === $what ) {
		$v = rk_tr( $d, 'h1' );
		return '' !== $v ? $v : $name;
	}
	$v = rk_tr( $d, 'meta_' . $what );
	if ( '' !== $v ) {
		return $v;
	}
	if ( 'title' === $what ) {
		return $name . rk_t( ' — купити в Україні, ціни | ROKLA24', ' — купить в Украине, цены | ROKLA24' );
	}
	$txt = rk_tr( $d, 'seo_x' );
	return $txt ? wp_trim_words( wp_strip_all_tags( $txt ), 26, '…' ) : '';
}

/**
 * Categories for the home slider «Асортимент складської техніки HELI» — straight from the catalog:
 * every category with «Показувати на головній» (on by default), in the order of its «Порядок на головній», then by name.
 * Each: [ 'term', 'name', 'url', 'img', 'alt' ]. Picture — «Картинка категорії», else the photo of its first product;
 * empty ALT in the Media Library → «<категорія> HELI».
 */
function rk_home_cats() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'rk_cat',
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	$out = array();
	foreach ( $terms as $t ) {
		$d = rk_cat_page( $t );
		if ( isset( $d['home_on'] ) && '0' === (string) $d['home_on'] ) {
			continue;
		}
		$tid = isset( $d['thumb'] ) ? (int) $d['thumb'] : 0;
		if ( ! $tid ) {
			$first = get_posts(
				array(
					'post_type'      => 'rk_item',
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'orderby'        => array(
						'menu_order' => 'ASC',
						'date'       => 'DESC',
					),
					'meta_key'       => '_thumbnail_id', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
						array(
							'taxonomy' => 'rk_cat',
							'terms'    => $t->term_id,
						),
					),
				)
			);
			$tid = $first ? (int) get_post_thumbnail_id( $first[0] ) : 0;
		}
		$name  = rk_term_name( $t );
		$out[] = array(
			'term'  => $t,
			'order' => isset( $d['home_order'] ) && '' !== (string) $d['home_order'] ? (int) $d['home_order'] : 100,
			'name'  => $name,
			'url'   => rk_cat_url( $t ),
			'img'   => $tid ? wp_get_attachment_image_url( $tid, 'medium_large' ) : '',
			'alt'   => rk_alt( $tid, $name . ' HELI' ),
		);
	}
	usort(
		$out,
		function ( $a, $b ) {
			return $a['order'] === $b['order'] ? strcmp( $a['name'], $b['name'] ) : $a['order'] - $b['order'];
		}
	);
	return $out;
}

/**
 * Products of «Новинки техніки HELI» on the home page: catalog products marked «Показувати в Новинках»
 * (order: «Порядок», then newest); none marked — the 6 newest products.
 */
function rk_news_items() {
	$args  = array(
		'post_type'      => 'rk_item',
		'posts_per_page' => 12,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
	);
	$items = get_posts( $args + array( 'meta_key' => '_rk_new' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
	if ( ! $items ) {
		$args['posts_per_page'] = 6;
		$args['orderby']        = 'date';
		$items                  = get_posts( $args );
	}
	return $items;
}

/** Price «920 000» (no decimals when whole). */
function rk_price_fmt( $n ) {
	$n = (float) $n;
	return number_format( $n, ( floor( $n ) == $n ) ? 0 : 2, ',', ' ' ); // phpcs:ignore Universal.Operators.StrictComparisons.LooseEqual
}

/** Card values of a product for the catalog grid. */
function rk_card( $post ) {
	$post = get_post( $post );
	$d    = rk_item_data( $post->ID );
	$spec = function ( $needle ) use ( $d ) {
		foreach ( isset( $d['specs'] ) ? (array) $d['specs'] : array() as $s ) {
			if ( isset( $s['n_uk'] ) && false !== mb_stripos( $s['n_uk'], $needle ) ) {
				return rk_tr( $s, 'v' );
			}
		}
		return '';
	};
	$kind  = rk_tr( $d, 'kind' );
	$model = trim( ( isset( $d['brand'] ) ? $d['brand'] : '' ) . ' ' . ( isset( $d['model'] ) ? $d['model'] : '' ) );
	$badge = rk_tr( $d, 'badge' );
	$cls   = 'hot';
	if ( '' === $badge ) {
		$av    = isset( $d['avail'] ) ? $d['avail'] : 'in';
		$badge = 'in' === $av ? rk_t( 'В наявності', 'В наличии' ) : ( 'order' === $av ? rk_t( 'Під замовлення', 'Под заказ' ) : '' );
		$cls   = 'in' === $av ? 'in' : 'order';
	}
	$cap  = ! empty( $d['card_cap'] ) ? $d['card_cap'] : $spec( 'Вантажопідйомн' );
	$lift = ! empty( $d['card_lift'] ) ? $d['card_lift'] : $spec( 'Висота підйому' );
	return array(
		'kind'  => $kind,
		'name'  => ( '' !== $kind && '' !== $model ) ? $model : rk_item_title( $post ),
		'badge' => $badge,
		'cls'   => $cls,
		'cap'   => $cap,
		'lift'  => $lift,
	);
}

// Every product of the category on one page, no pagination.
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() && $q->is_main_query() && $q->is_tax( 'rk_cat' ) ) {
		$q->set( 'posts_per_page', -1 );
		$q->set( 'include_children', true );
	}
} );

/* ---------- Russian address of a category: /ru/katalog/<russian-slug>/ ---------- */

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'rk_cat_ru';
	return $vars;
} );

add_filter( 'request', function ( $vars ) {
	if ( empty( $vars['rk_cat_ru'] ) ) {
		return $vars;
	}
	$slug  = sanitize_title( $vars['rk_cat_ru'] );
	$terms = get_terms(
		array(
			'taxonomy'   => 'rk_cat',
			'hide_empty' => false,
			'number'     => 1,
			'meta_key'   => 'rk_slug_ru', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value' => $slug, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	$term  = ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : get_term_by( 'slug', $slug, 'rk_cat' );
	if ( ! $term ) {
		return array(
			'rk_lang' => 'ru',
			'error'   => '404',
		);
	}
	return array(
		'rk_lang' => 'ru',
		'rk_cat'  => $term->slug,
	);
} );

/* ---------- SEO: title, description, breadcrumbs markup ---------- */

add_filter( 'document_title_parts', function ( $parts ) {
	if ( is_tax( 'rk_cat' ) ) {
		return array( 'title' => rk_cat_seo( get_queried_object(), 'title' ) );
	}
	return $parts;
}, 20 );

add_action( 'wp_head', function () {
	if ( ! is_tax( 'rk_cat' ) ) {
		return;
	}
	$term = get_queried_object();
	$desc = rk_cat_seo( $term, 'desc' );
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	$crumbs = array(
		array( rk_t( 'Головна', 'Главная' ), rk_url( home_url( '/' ) ) ),
	);
	foreach ( array_reverse( get_ancestors( $term->term_id, 'rk_cat', 'taxonomy' ) ) as $pid ) {
		$p        = get_term( $pid, 'rk_cat' );
		$crumbs[] = array( rk_term_name( $p ), rk_cat_url( $p ) );
	}
	$crumbs[] = array( rk_term_name( $term ), rk_cat_url( $term ) );
	$list     = array();
	foreach ( $crumbs as $i => $c ) {
		$list[] = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'name'     => $c[0],
			'item'     => $c[1],
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode(
		array(
			'@context'        => 'https://schema.org',
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $list,
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
	) . '</script>' . "\n";
	// Montserrat for the big block titles of the mockup.
	echo '<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;700;800&display=swap">' . "\n";
}, 2 );

/* ---------- Sitemap: Russian addresses of categories and products (wp-sitemap.xml) ---------- */

add_action( 'init', function () {
	if ( ! function_exists( 'wp_register_sitemap_provider' ) || ! class_exists( 'WP_Sitemaps_Provider' ) ) {
		return;
	}
	if ( ! class_exists( 'RK_Sitemap_RU' ) ) {
		/** Russian versions of catalog pages. */
		class RK_Sitemap_RU extends WP_Sitemaps_Provider {
			public function __construct() {
				$this->name        = 'ru';
				$this->object_type = 'ru';
			}
			public function get_url_list( $page_num, $object_subtype = '' ) {
				if ( $page_num > 1 || ! get_option( 'permalink_structure' ) ) {
					return array();
				}
				$urls = array( array( 'loc' => home_url( '/ru/' ) ) );
				$cats = get_terms(
					array(
						'taxonomy'   => 'rk_cat',
						'hide_empty' => false,
					)
				);
				foreach ( is_wp_error( $cats ) ? array() : $cats as $t ) {
					$urls[] = array( 'loc' => home_url( '/ru/katalog/' . rk_cat_slug_ru( $t ) . '/' ) );
				}
				foreach ( get_posts(
					array(
						'post_type'   => 'rk_item',
						'numberposts' => 2000,
						'fields'      => 'ids',
					)
				) as $id ) {
					$urls[] = array( 'loc' => rk_item_url( $id, 'ru' ) );
				}
				return $urls;
			}
			public function get_max_num_pages( $object_subtype = '' ) {
				return 1;
			}
		}
	}
	wp_register_sitemap_provider( 'ru', new RK_Sitemap_RU() );
}, 20 );

// Hidden types never go to the sitemap.
add_filter( 'wp_sitemaps_post_types', function ( $types ) {
	unset( $types['attachment'] );
	return $types;
} );

/* ---------- Admin: page editor on the category screen ---------- */

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	$screen = get_current_screen();
	$ok     = $screen && (
		( 'rk_cat' === $screen->taxonomy && in_array( $hook, array( 'term.php', 'edit-tags.php' ), true ) ) ||
		in_array( $screen->id, array( 'rk_item_page_rk-trust', 'appearance_page_rk-clients' ), true )
	);
	if ( ! $ok ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_editor();
	wp_enqueue_style( 'rk-admin', RK_URI . '/assets/css/admin.css', array(), RK_VER );
	wp_enqueue_script( 'rk-admin', RK_URI . '/assets/js/admin.js', array( 'jquery', 'jquery-ui-sortable', 'quicktags' ), RK_VER, true );
	wp_localize_script( 'rk-admin', 'RKA', array( 'sets' => array() ) );
} );

/** Picture picker (stores the Media Library id; ALT UA/RU are edited in the Media Library window). */
function rk_pick( $name, $id ) {
	$id  = absint( $id );
	$src = $id ? wp_get_attachment_image_url( $id, 'thumbnail' ) : '';
	return '<div class="rk-pick' . ( $src ? ' has' : '' ) . '"><input type="hidden" name="' . esc_attr( $name ) . '" value="' . ( $id ? $id : '' ) . '"><span class="rk-pv">' . ( $src ? '<img src="' . esc_url( $src ) . '" alt="">' : '' ) . '</span><button type="button" class="button rk-pick-b">Фото</button><button type="button" class="button-link rk-pick-ed" title="ALT (UA і RU)">ALT</button><button type="button" class="button-link rk-pick-x" title="Прибрати">✕</button></div>';
}

/** Select helper. */
function rk_sel( $name, $val, $opts ) {
	$h = '<select name="' . esc_attr( $name ) . '">';
	foreach ( $opts as $k => $t ) {
		$h .= '<option value="' . esc_attr( $k ) . '"' . selected( (string) $val, (string) $k, false ) . '>' . esc_html( $t ) . '</option>';
	}
	return $h . '</select>';
}

/** Other categories for «Дивіться також» and «Взяти блоки з категорії». */
function rk_cat_options( $exclude = 0, $empty = '' ) {
	$out   = $empty ? array( '' => $empty ) : array();
	$terms = get_terms(
		array(
			'taxonomy'   => 'rk_cat',
			'hide_empty' => false,
		)
	);
	foreach ( is_wp_error( $terms ) ? array() : $terms as $t ) {
		if ( (int) $t->term_id !== (int) $exclude ) {
			$out[ $t->term_id ] = $t->name;
		}
	}
	return $out;
}

// New category: start from the blocks of another one.
add_action( 'rk_cat_add_form_fields', function () {
	echo '<div class="form-field"><label for="rk_copy_from">Взяти блоки сторінки з категорії</label>' . rk_sel( 'rk_copy_from', '', rk_cat_options( 0, '— порожня сторінка —' ) ) . '<p>Банер, блоки 1–3, форма, факти і питання скопіюються — потім їх можна змінити. SEO-поля не копіюються.</p></div>'; // phpcs:ignore
}, 20 );

add_action( 'created_rk_cat', function ( $term_id ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- the WordPress add-term form checks its own nonce.
	$from = isset( $_POST['rk_copy_from'] ) ? absint( $_POST['rk_copy_from'] ) : 0;
	if ( ! $from || ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	$d = rk_cat_page( $from );
	foreach ( array( 'h1_uk', 'h1_ru', 'meta_title_uk', 'meta_title_ru', 'meta_desc_uk', 'meta_desc_ru' ) as $k ) {
		unset( $d[ $k ] );
	}
	update_term_meta( $term_id, 'rk_page', $d );
}, 20 );

// The page editor sits under the standard category fields.
add_action( 'rk_cat_edit_form', function ( $term ) {
	$d = rk_cat_page( $term );
	$g = function ( $k, $def = '' ) use ( $d ) {
		return isset( $d[ $k ] ) ? $d[ $k ] : $def;
	};
	$icons = rk_cat_icons();
	wp_nonce_field( 'rk_cat_page', 'rk_cat_page_nonce' );
	echo '<div id="rk_cat_box" class="postbox rk-box"><h2 class="rk-box-h">Сторінка категорії</h2>';
	echo '<p class="description rk-box-d">Усе, що видно на сторінці категорії. Порожній блок на сайті не показується. Українською — поле UA, російською — RU (порожньо — береться UA). ALT фото — кнопка «ALT» біля фото.</p>';
	$tabs = array(
		'top'   => 'Банер',
		'b123'  => 'Блоки 1–3',
		'seo4'  => 'SEO-блок і форма',
		'facts' => 'Інформаційні блоки',
		'faq'   => 'Часті запитання',
		'seo'   => 'SEO',
		'home'  => 'Картинка і головна',
	);
	echo '<div class="rk-tabs">';
	foreach ( $tabs as $k => $t ) {
		echo '<button type="button" data-tab="' . esc_attr( $k ) . '"' . ( 'top' === $k ? ' class="on"' : '' ) . '>' . esc_html( $t ) . '</button>';
	}
	echo '</div>';

	// Banner (the advantages strip under it was removed at the client's request, 30.11).
	echo '<div class="rk-pane on" data-pane="top">';
	echo '<div class="rk-row"><label>Фото банера (широке, ~1920×400)</label>' . rk_pick( 'rk[hero_img]', $g( 'hero_img' ) ) . '</div>'; // phpcs:ignore
	rk_pair( 'Заголовок на банері', 'hero_t', $d );
	rk_pair( 'Кнопка на банері (відкриває «Передзвоніть мені»; порожньо — без кнопки)', 'hero_btn', $d );
	echo '</div>';

	// Blocks 1–3.
	echo '<div class="rk-pane" data-pane="b123"><p class="description">Три горизонтальні блоки однакового розміру між товарами. «Після товару №» — після якого товару в сітці показати блок (6 = після двох рядів по 3). 0 — після всіх товарів. Якщо товарів менше — блок стане після останнього.</p>';
	$pos = function ( $k, $def ) use ( $g ) {
		return '<div class="rk-grid3"><div class="rk-row"><label><input type="checkbox" name="rk[' . $k . '_on]" value="1"' . checked( $g( $k . '_on', '1' ), '1', false ) . '> Показувати</label></div><div class="rk-row"><label>Після товару №</label><input type="number" min="0" max="500" name="rk[' . $k . '_after]" value="' . esc_attr( $g( $k . '_after', $def ) ) . '"></div></div>';
	};
	echo '<fieldset class="rk-fs"><legend>Блок 1 — переваги</legend>' . $pos( 'b1', 6 ) . '<div class="rk-row"><label>Фото зліва</label>' . rk_pick( 'rk[b1_img]', $g( 'b1_img' ) ) . '</div>'; // phpcs:ignore
	rk_pair( 'Заголовок', 'b1_t', $d );
	rk_pair( 'Пункти з галочками (по одному в рядку)', 'b1_list', $d, 'ta' );
	rk_pair( 'Червона частина: великий текст', 'b1_big', $d );
	rk_pair( 'Червона частина: підзаголовок', 'b1_sub', $d );
	rk_pair( 'Червона частина: підпис', 'b1_note', $d, 'ta' );
	echo '<div class="rk-row"><label>Іконка червоної частини</label>' . rk_sel( 'rk[b1_ic]', $g( 'b1_ic', 'battery-charging' ), $icons ) . '</div></fieldset>'; // phpcs:ignore

	echo '<fieldset class="rk-fs"><legend>Блок 2 — сервіс</legend>' . $pos( 'b2', 12 ) . '<div class="rk-row"><label>Фото зліва</label>' . rk_pick( 'rk[b2_img]', $g( 'b2_img' ) ) . '</div>'; // phpcs:ignore
	rk_pair( 'Заголовок', 'b2_t', $d );
	rk_pair( 'Текст', 'b2_x', $d, 'ta' );
	rk_pair( 'Кнопка', 'b2_btn', $d );
	echo '<div class="rk-grid3"><div class="rk-row"><label>Посилання кнопки</label>' . rk_in( 'rk[b2_link]', $g( 'b2_link' ), '/servis/' ) . '</div><div class="rk-row"><label>Іконка</label>' . rk_sel( 'rk[b2_ic]', $g( 'b2_ic', 'wrench' ), $icons ) . '</div></div></fieldset>'; // phpcs:ignore

	echo '<fieldset class="rk-fs"><legend>Блок 3 — «Дивіться також» (перелінковка категорій)</legend>' . $pos( 'b3', 18 ) . '<div class="rk-row"><label>Фото зліва</label>' . rk_pick( 'rk[b3_img]', $g( 'b3_img' ) ) . '</div>'; // phpcs:ignore
	rk_pair( 'Заголовок', 'b3_t', $d );
	rk_pair( 'Підзаголовок', 'b3_s', $d );
	echo '<h4>Категорії в каруселі (порядок — перетягуванням). Картинка категорії — у полі «Картинка для «Дивіться також»» цієї категорії.</h4>';
	$rows = array();
	foreach ( (array) $g( 'b3_cats', array() ) as $cid ) {
		$rows[] = array( 'c' => $cid );
	}
	rk_repeater( 'b3_cats', array( 'c' => array( 'Категорія', 'sel', rk_cat_options( $term->term_id, '— оберіть —' ) ) ), $rows, '+ Категорія' );
	echo '</fieldset></div>';

	// Commercial SEO block 4 and the form.
	echo '<div class="rk-pane" data-pane="seo4">';
	rk_pair( 'Заголовок блоку (H2)', 'seo_t', $d );
	echo '<div class="rk-row"><label>Фото</label>' . rk_pick( 'rk[seo_img]', $g( 'seo_img' ) ) . '</div>'; // phpcs:ignore
	echo '<h4>Пункти на фото (текст HTML, до 4)</h4>';
	rk_repeater(
		'seo_pts',
		array(
			'ic'   => array( 'Іконка', 'sel', $icons ),
			't_uk' => array( 'Заголовок UA', 'in' ),
			'd_uk' => array( 'Текст UA', 'in' ),
			't_ru' => array( 'Заголовок RU', 'in' ),
			'd_ru' => array( 'Текст RU', 'in' ),
		),
		$g( 'seo_pts', array() ),
		'+ Пункт'
	);
	echo '<h4>SEO-текст UA (підзаголовки H2/H3, фото з ALT, посилання на інші сторінки сайту)</h4>';
	wp_editor(
		$g( 'seo_x_uk' ),
		'rk_seo_x_uk',
		array(
			'textarea_name' => 'rk_seo_x_uk',
			'textarea_rows' => 10,
			'media_buttons' => true,
		)
	);
	echo '<h4>SEO-текст RU</h4>';
	wp_editor(
		$g( 'seo_x_ru' ),
		'rk_seo_x_ru',
		array(
			'textarea_name' => 'rk_seo_x_ru',
			'textarea_rows' => 10,
			'media_buttons' => true,
		)
	);
	echo '<fieldset class="rk-fs"><legend>Форма «Отримайте комерційну пропозицію»</legend><div class="rk-row"><label><input type="checkbox" name="rk[form_on]" value="1"' . checked( $g( 'form_on', '1' ), '1', false ) . '> Показувати форму</label></div>'; // phpcs:ignore
	rk_pair( 'Заголовок форми', 'form_t', $d );
	rk_pair( 'Текст під заголовком', 'form_l', $d, 'ta' );
	echo '<div class="rk-grid3"><div class="rk-row"><label>Список «Вантажопідйомність (кг)» — по рядку</label>' . rk_ta( 'rk[form_cap]', $g( 'form_cap' ), "1000\n1500\n2000", 5 ) . '</div><div class="rk-row"><label>Список «Висота підйому (мм)» — по рядку</label>' . rk_ta( 'rk[form_lift]', $g( 'form_lift' ), "1600\n2500\n3500", 5 ) . '</div><div class="rk-row"><label>Список «Місто доставки» UA / RU — по рядку</label>' . rk_ta( 'rk[form_city_uk]', $g( 'form_city_uk' ), "Київ\nХарків", 2 ) . rk_ta( 'rk[form_city_ru]', $g( 'form_city_ru' ), "Киев\nХарьков", 2 ) . '</div></div><p class="description">Порожній список — поле не показується. Заявки приходять у «Заявки» і на пошту.</p></fieldset>'; // phpcs:ignore
	echo '<div class="rk-row"><label><input type="checkbox" name="rk[trust_on]" value="1"' . checked( $g( 'trust_on', '1' ), '1', false ) . '> Показувати «Нам довіряють» (логотипи спільні для всіх категорій: Товари → «Нам довіряють»)</label></div>';
	echo '</div>';

	// Facts.
	echo '<div class="rk-pane" data-pane="facts">';
	rk_pair( 'Заголовок розділу (H2)', 'facts_t', $d );
	echo '<p class="description">Кожен рядок — блок «текст + фото»; фото по черзі праворуч і ліворуч. Рядок <b>без фото</b> додається карткою до попереднього блоку (як три картки біля одного фото в макеті). У тексті можна виділяти і ставити посилання кнопками над полем.</p>';
	rk_repeater(
		'facts',
		array(
			'img'  => array( 'Фото', 'img' ),
			't_uk' => array( 'Заголовок UA (H3)', 'in' ),
			'x_uk' => array( 'Текст UA', 'qt' ),
			't_ru' => array( 'Заголовок RU (H3)', 'in' ),
			'x_ru' => array( 'Текст RU', 'qt' ),
		),
		$g( 'facts', array() ),
		'+ Блок'
	);
	echo '</div>';

	// FAQ.
	echo '<div class="rk-pane" data-pane="faq">';
	rk_pair( 'Заголовок (H2)', 'faq_t', $d );
	echo '<div class="rk-row"><label>Фото під заголовком</label>' . rk_pick( 'rk[faq_img]', $g( 'faq_img' ) ) . '</div>'; // phpcs:ignore
	rk_repeater(
		'faq',
		array(
			'q_uk' => array( 'Питання UA', 'in' ),
			'a_uk' => array( 'Відповідь UA', 'qt' ),
			'q_ru' => array( 'Питання RU', 'in' ),
			'a_ru' => array( 'Відповідь RU', 'qt' ),
		),
		$g( 'faq', array() ),
		'+ Питання'
	);
	echo '</div>';

	// SEO.
	echo '<div class="rk-pane" data-pane="seo"><p class="description">Порожньо — заповнюється автоматично з назви та SEO-тексту. Canonical, hreflang (uk / ru), Sitemap.xml і мікророзмітка хлібних крихт додаються самі.</p>';
	rk_pair( 'H1', 'h1', $d );
	rk_pair( 'HTML Title', 'meta_title', $d );
	rk_pair( 'META Description', 'meta_desc', $d, 'ta' );
	echo '<div class="rk-row"><label>URL</label><div class="rk-pair"><span class="rk-l">UA</span><code>' . esc_html( home_url( '/katalog/' ) ) . '</code><em>' . esc_html( $term->slug ) . ' — поле «Слаг» вище</em></div><div class="rk-pair"><span class="rk-l">RU</span><code>' . esc_html( home_url( '/ru/katalog/' ) ) . '</code>' . rk_in( 'rk_slug_ru', get_term_meta( $term->term_id, 'rk_slug_ru', true ), $term->slug ) . '</div></div>'; // phpcs:ignore
	echo '</div>';

	// Picture of the category and the home slider «Асортимент складської техніки HELI».
	echo '<div class="rk-pane" data-pane="home"><p class="description">Слайдер «Асортимент складської техніки HELI» на головній бере категорії з каталогу сам. Тут — картинка категорії (вона ж у «Дивіться також» інших категорій), чи показувати категорію в слайдері і її місце. Порожня картинка — береться фото першого товару категорії. ALT картинки (UA і RU) — кнопка «ALT»; якщо ALT порожній, на сайті буде «Назва категорії HELI».</p>';
	echo '<div class="rk-row"><label>Картинка категорії (бажано товар на білому фоні, ~600×480)</label>' . rk_pick( 'rk[thumb]', $g( 'thumb' ) ) . '</div>'; // phpcs:ignore
	echo '<div class="rk-grid3"><div class="rk-row"><label><input type="checkbox" name="rk[home_on]" value="1"' . checked( $g( 'home_on', '1' ), '1', false ) . '> Показувати в слайдері на головній</label></div><div class="rk-row"><label>Порядок у слайдері (менше — лівіше)</label><input type="number" min="0" max="999" name="rk[home_order]" value="' . esc_attr( $g( 'home_order', '' ) ) . '" placeholder="100"></div></div>'; // phpcs:ignore
	echo '</div>';
	echo '</div>';
} );

// Save the page editor.
add_action( 'edited_rk_cat', function ( $term_id ) {
	if ( ! isset( $_POST['rk_cat_page_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rk_cat_page_nonce'] ) ), 'rk_cat_page' ) || ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	$in   = isset( $_POST['rk'] ) && is_array( $_POST['rk'] ) ? wp_unslash( $_POST['rk'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized below.
	$v    = function ( $k ) use ( $in ) {
		return isset( $in[ $k ] ) ? $in[ $k ] : '';
	};
	$html = function ( $s ) {
		return wp_kses(
			(string) $s,
			array(
				'a'      => array(
					'href'   => true,
					'title'  => true,
					'target' => true,
					'rel'    => true,
				),
				'strong' => array(),
				'b'      => array(),
				'em'     => array(),
				'i'      => array(),
				'br'     => array(),
				'ul'     => array(),
				'ol'     => array(),
				'li'     => array(),
				'p'      => array(),
			)
		);
	};
	$icons = rk_cat_icons();
	$ic    = function ( $s ) use ( $icons ) {
		return isset( $icons[ $s ] ) ? $s : '';
	};
	$rows = function ( $list, $spec ) {
		$out = array();
		foreach ( (array) $list as $r ) {
			$row = array();
			$any = false;
			foreach ( $spec as $k => $fn ) {
				$row[ $k ] = $fn( isset( $r[ $k ] ) ? $r[ $k ] : '' );
				$any       = $any || ( '' !== $row[ $k ] && 0 !== $row[ $k ] && 'ic' !== $k );
			}
			if ( $any ) {
				$out[] = $row;
			}
		}
		return $out;
	};
	$txt  = function ( $s ) {
		return sanitize_text_field( (string) $s );
	};
	$area = function ( $s ) {
		return sanitize_textarea_field( (string) $s );
	};
	$d = array();
	foreach ( array( 'hero_t', 'hero_btn', 'b1_t', 'b1_big', 'b1_sub', 'b2_t', 'b2_btn', 'b3_t', 'b3_s', 'seo_t', 'form_t', 'facts_t', 'faq_t', 'h1', 'meta_title' ) as $k ) {
		$d[ $k . '_uk' ] = $txt( $v( $k . '_uk' ) );
		$d[ $k . '_ru' ] = $txt( $v( $k . '_ru' ) );
	}
	foreach ( array( 'b1_list', 'b1_note', 'b2_x', 'form_l', 'meta_desc' ) as $k ) {
		$d[ $k . '_uk' ] = $area( $v( $k . '_uk' ) );
		$d[ $k . '_ru' ] = $area( $v( $k . '_ru' ) );
	}
	foreach ( array( 'hero_img', 'b1_img', 'b2_img', 'b3_img', 'seo_img', 'faq_img', 'thumb' ) as $k ) {
		$d[ $k ] = absint( $v( $k ) );
	}
	foreach ( array( 'b1', 'b2', 'b3' ) as $k ) {
		$d[ $k . '_on' ]    = '1' === (string) $v( $k . '_on' ) ? '1' : '0';
		$d[ $k . '_after' ] = min( 500, absint( $v( $k . '_after' ) ) );
	}
	$d['form_on']  = '1' === (string) $v( 'form_on' ) ? '1' : '0';
	$d['home_on']  = '1' === (string) $v( 'home_on' ) ? '1' : '0';
	$d['home_order'] = '' === trim( (string) $v( 'home_order' ) ) ? '' : min( 999, absint( $v( 'home_order' ) ) );
	$d['trust_on'] = '1' === (string) $v( 'trust_on' ) ? '1' : '0';
	$d['b1_ic']    = $ic( $v( 'b1_ic' ) );
	$d['b2_ic']    = $ic( $v( 'b2_ic' ) );
	$d['b2_link']  = rk_sanitize_link( $v( 'b2_link' ) );
	foreach ( array( 'form_cap', 'form_lift', 'form_city_uk', 'form_city_ru' ) as $k ) {
		$d[ $k ] = $area( $v( $k ) );
	}
	$d['b3_cats'] = array();
	foreach ( (array) $v( 'b3_cats' ) as $r ) {
		$cid = isset( $r['c'] ) ? absint( $r['c'] ) : 0;
		if ( $cid && $cid !== (int) $term_id && term_exists( $cid, 'rk_cat' ) && ! in_array( $cid, $d['b3_cats'], true ) ) {
			$d['b3_cats'][] = $cid;
		}
	}
	$pts        = array(
		'ic'   => $ic,
		't_uk' => $txt,
		'd_uk' => $txt,
		't_ru' => $txt,
		'd_ru' => $txt,
	);
	$d['seo_pts'] = array_slice( $rows( $v( 'seo_pts' ), $pts ), 0, 4 );
	$d['facts']   = $rows(
		$v( 'facts' ),
		array(
			'img'  => 'absint',
			't_uk' => $txt,
			'x_uk' => $html,
			't_ru' => $txt,
			'x_ru' => $html,
		)
	);
	$d['faq']     = $rows(
		$v( 'faq' ),
		array(
			'q_uk' => $txt,
			'a_uk' => $html,
			'q_ru' => $txt,
			'a_ru' => $html,
		)
	);
	$d['seo_x_uk'] = isset( $_POST['rk_seo_x_uk'] ) ? wp_kses_post( wp_unslash( $_POST['rk_seo_x_uk'] ) ) : '';
	$d['seo_x_ru'] = isset( $_POST['rk_seo_x_ru'] ) ? wp_kses_post( wp_unslash( $_POST['rk_seo_x_ru'] ) ) : '';
	update_term_meta( $term_id, 'rk_page', $d );
	$slug_ru = isset( $_POST['rk_slug_ru'] ) ? sanitize_title( wp_unslash( $_POST['rk_slug_ru'] ) ) : '';
	if ( '' === $slug_ru ) {
		$ru      = get_term_meta( $term_id, 'rk_name_ru', true );
		$slug_ru = $ru ? rk_translit( $ru, 'ru' ) : '';
	}
	update_term_meta( $term_id, 'rk_slug_ru', $slug_ru );
} );

/* ---------- Common logos «Нам довіряють» ---------- */

function rk_trust_logos() {
	$l = get_option( 'rk_trust', array() );
	return is_array( $l ) ? $l : array();
}

add_action( 'admin_menu', function () {
	add_submenu_page( 'edit.php?post_type=rk_item', 'Нам довіряють', 'Нам довіряють', 'manage_categories', 'rk-trust', 'rk_trust_page' );
} );

function rk_trust_page() {
	rk_logos_page( 'rk_trust', 'trust', 'Нам довіряють', 'Логотипи клієнтів на сторінках категорій (каруселлю в один ряд). Порядок — перетягуванням. ALT логотипа українською і російською — кнопка «ALT».' );
}

/* ---------- Logos «Наші постійні клієнти» on the home page (client remarks 02.12, point 7) ---------- */

/** Rows [ img, name, name_ru, link ] of the home carousel. */
function rk_client_logos() {
	$l = get_option( 'rk_clients', array() );
	return is_array( $l ) ? $l : array();
}

add_action( 'admin_menu', function () {
	add_theme_page( 'Клієнти на головній', 'Клієнти на головній', 'edit_theme_options', 'rk-clients', 'rk_clients_page' );
} );

function rk_clients_page() {
	rk_logos_page( 'rk_clients', 'clients', 'Наші постійні клієнти (головна)', 'Логотипи каруселі «Наші постійні клієнти» на головній: додавайте, міняйте, видаляйте рядки, порядок — перетягуванням. ALT логотипа (UA і RU) — кнопка «ALT» біля картинки; якщо ALT порожній, на сайті буде «Логотип клієнта <назва> — партнер ROKLA24». Логотип бажано PNG / WebP на білому або прозорому фоні.', true );
}

/** One admin page with a sortable list of logos saved in option $opt. */
function rk_logos_page( $opt, $name, $title, $intro, $ru = false ) {
	$cap = 'rk_clients' === $opt ? 'edit_theme_options' : 'manage_categories';
	if ( isset( $_POST[ $opt . '_nonce' ] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ $opt . '_nonce' ] ) ), $opt ) && current_user_can( $cap ) ) {
		$out = array();
		$in  = isset( $_POST['rk'][ $name ] ) ? (array) wp_unslash( $_POST['rk'][ $name ] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized below.
		foreach ( $in as $r ) {
			$img = isset( $r['img'] ) ? absint( $r['img'] ) : 0;
			if ( $img ) {
				$row = array(
					'img'  => $img,
					'name' => isset( $r['name'] ) ? sanitize_text_field( $r['name'] ) : '',
					'link' => isset( $r['link'] ) ? rk_sanitize_link( $r['link'] ) : '',
				);
				if ( $ru ) {
					$row['name_ru'] = isset( $r['name_ru'] ) ? sanitize_text_field( $r['name_ru'] ) : '';
				}
				$out[] = $row;
			}
		}
		update_option( $opt, $out, false );
		echo '<div class="notice notice-success"><p>Збережено.</p></div>';
	}
	$rows = get_option( $opt, array() );
	$cols = array(
		'img'  => array( 'Логотип', 'img' ),
		'name' => array( 'Назва компанії', 'in' ),
	);
	if ( $ru ) {
		$cols['name_ru'] = array( 'Назва (RU, порожньо — як UA)', 'in' );
	}
	$cols['link'] = array( 'Посилання (необов’язково)', 'in' );
	echo '<div class="wrap"><h1>' . esc_html( $title ) . '</h1><p>' . esc_html( $intro ) . '</p><form method="post"><div id="rk_' . esc_attr( $name ) . '_box" class="rk-box">';
	wp_nonce_field( $opt, $opt . '_nonce' );
	rk_repeater( $name, $cols, is_array( $rows ) ? $rows : array(), '+ Логотип' );
	echo '</div>';
	submit_button( 'Зберегти' );
	echo '</form></div>';
}
