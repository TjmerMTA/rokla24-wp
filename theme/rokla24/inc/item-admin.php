<?php
/**
 * Product editor in the admin: one box with tabs (like Horoshop) + a box for the Russian description.
 * Everything is stored in the post meta "_rk_data" (array); price and Russian slug also separately.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'add_meta_boxes_rk_item', function () {
	add_meta_box( 'rk_item_box', 'Дані товару', 'rk_item_box', 'rk_item', 'normal', 'high' );
	add_meta_box( 'rk_item_desc_ru', 'Опис (RU)', 'rk_item_desc_ru_box', 'rk_item', 'normal', 'default' );
} );

// Hint above the main editor.
add_action( 'edit_form_after_title', function ( $post ) {
	if ( 'rk_item' === $post->post_type ) {
		echo '<p class="description" style="margin:8px 0 -4px">Назва вище і опис нижче — українською. Російська назва — у вкладці «Основне», російський опис — у блоці «Опис (RU)».</p>';
	}
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen || 'rk_item' !== $screen->post_type || ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'rk-admin', RK_URI . '/assets/css/admin.css', array(), RK_VER );
	wp_enqueue_script( 'rk-admin', RK_URI . '/assets/js/admin.js', array( 'jquery', 'jquery-ui-sortable' ), RK_VER, true );
	wp_localize_script( 'rk-admin', 'RKA', array( 'sets' => rk_spec_sets() ) );
} );

/** Text input helper. */
function rk_in( $name, $val, $ph = '', $cls = '' ) {
	return '<input type="text" class="' . esc_attr( $cls ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $val ) . '" placeholder="' . esc_attr( $ph ) . '">';
}
/** Textarea helper. */
function rk_ta( $name, $val, $ph = '', $rows = 3 ) {
	return '<textarea name="' . esc_attr( $name ) . '" rows="' . (int) $rows . '" placeholder="' . esc_attr( $ph ) . '">' . esc_textarea( $val ) . '</textarea>';
}
/** Pair of UA / RU inputs. */
function rk_pair( $label, $name, $d, $type = 'in', $help = '' ) {
	$uk = isset( $d[ $name . '_uk' ] ) ? $d[ $name . '_uk' ] : '';
	$ru = isset( $d[ $name . '_ru' ] ) ? $d[ $name . '_ru' ] : '';
	$f  = 'in' === $type ? 'rk_in' : 'rk_ta';
	echo '<div class="rk-row"><label>' . esc_html( $label ) . '</label><div class="rk-pair"><span class="rk-l">UA</span>' . $f( "rk[{$name}_uk]", $uk ) . '<span class="rk-l">RU</span>' . $f( "rk[{$name}_ru]", $ru ) . '</div>' . ( $help ? '<p class="description">' . esc_html( $help ) . '</p>' : '' ) . '</div>'; // phpcs:ignore
}

/**
 * Repeater table.
 *
 * @param string $name  Field name.
 * @param array  $cols  key => [label, 'in'|'ta'].
 * @param array  $rows  Saved rows.
 * @param string $add   Add button text.
 */
function rk_repeater( $name, $cols, $rows, $add, $extra_btn = '' ) {
	$row_html = function ( $i, $r ) use ( $name, $cols ) {
		$h = '<tr class="rk-r"><td class="rk-drag" title="Перетягніть">⋮⋮</td>';
		foreach ( $cols as $k => $c ) {
			$v = isset( $r[ $k ] ) ? $r[ $k ] : '';
			$n = "rk[{$name}][{$i}][{$k}]";
			if ( 'img' === $c[1] ) {
				$f = rk_pick( $n, $v );
			} elseif ( 'sel' === $c[1] ) {
				$f = rk_sel( $n, $v, $c[2] );
			} elseif ( 'qt' === $c[1] ) {
				$f = '<textarea class="rk-qt" name="' . esc_attr( $n ) . '" rows="4" placeholder="' . esc_attr( $c[0] ) . '">' . esc_textarea( $v ) . '</textarea>';
			} elseif ( 'ta' === $c[1] ) {
				$f = rk_ta( $n, $v, $c[0], 2 );
			} else {
				$f = rk_in( $n, $v, $c[0] );
			}
			$h .= '<td class="rk-c-' . esc_attr( $c[1] ) . '">' . $f . '</td>';
		}
		return $h . '<td><button type="button" class="button-link rk-del" title="Видалити">✕</button></td></tr>';
	};
	echo '<table class="rk-rep widefat" data-name="' . esc_attr( $name ) . '"><thead><tr><th></th>';
	foreach ( $cols as $c ) {
		echo '<th>' . esc_html( $c[0] ) . '</th>';
	}
	echo '<th></th></tr></thead><tbody>';
	foreach ( array_values( $rows ) as $i => $r ) {
		echo $row_html( $i, $r ); // phpcs:ignore
	}
	echo '</tbody></table>';
	echo '<script type="text/template" class="rk-tpl">' . $row_html( '__i__', array() ) . '</script>'; // phpcs:ignore
	echo '<p><button type="button" class="button rk-add">' . esc_html( $add ) . '</button> ' . $extra_btn . ' <span class="rk-count"></span></p>'; // phpcs:ignore
}

function rk_item_box( $post ) {
	$d = rk_item_data( $post->ID );
	$g = function ( $k, $def = '' ) use ( $d ) {
		return isset( $d[ $k ] ) ? $d[ $k ] : $def;
	};
	wp_nonce_field( 'rk_item', 'rk_item_nonce' );
	$tabs = array(
		'main'  => 'Основне',
		'photo' => 'Фото',
		'specs' => 'Характеристики',
		'media' => 'Відео і файли',
		'faq'   => 'Питання',
		'cond'  => 'Доставка, оплата, гарантія',
		'seo'   => 'SEO',
	);
	echo '<div class="rk-tabs">';
	foreach ( $tabs as $k => $t ) {
		echo '<button type="button" data-tab="' . esc_attr( $k ) . '"' . ( 'main' === $k ? ' class="on"' : '' ) . '>' . esc_html( $t ) . '</button>';
	}
	echo '</div>';

	// Main.
	echo '<div class="rk-pane on" data-pane="main">';
	echo '<div class="rk-row"><label>Назва (RU)</label>' . rk_in( 'rk[title_ru]', $g( 'title_ru' ), 'Рокла гидравлическая …', 'rk-wide' ) . '</div>'; // phpcs:ignore
	echo '<div class="rk-grid3">';
	echo '<div class="rk-row"><label>Ціна, грн</label>' . rk_in( 'rk[price]', $g( 'price' ), '12900' ) . '<p class="description">Порожньо — «Ціну уточнюйте».</p></div>'; // phpcs:ignore
	echo '<div class="rk-row"><label>Стара ціна, грн</label>' . rk_in( 'rk[price_old]', $g( 'price_old' ), '' ) . '</div>'; // phpcs:ignore
	$av = $g( 'avail', 'in' );
	echo '<div class="rk-row"><label>Наявність</label><select name="rk[avail]">';
	foreach ( array( 'in' => 'В наявності', 'order' => 'Під замовлення', 'out' => 'Немає в наявності' ) as $k => $t ) {
		echo '<option value="' . esc_attr( $k ) . '"' . selected( $av, $k, false ) . '>' . esc_html( $t ) . '</option>';
	}
	echo '</select></div></div>';
	echo '<div class="rk-grid3">';
	echo '<div class="rk-row"><label>Бренд</label>' . rk_in( 'rk[brand]', $g( 'brand' ), 'NIULI' ) . '</div>'; // phpcs:ignore
	echo '<div class="rk-row"><label>Модель</label>' . rk_in( 'rk[model]', $g( 'model' ), 'CBY-AC30' ) . '</div>'; // phpcs:ignore
	echo '<div class="rk-row"><label>Коротко для картки в каруселі</label>' . rk_in( 'rk[short]', $g( 'short' ), '(1.5 – 2.0 т)' ) . '</div>'; // phpcs:ignore
	echo '</div>';
	echo '<h4>Картка в каталозі категорії</h4>';
	rk_pair( 'Тип (рядок над моделлю, напр. «Електроштабелер»; порожньо — повна назва)', 'kind', $d );
	rk_pair( 'Плашка (напр. «Хіт продажів»; порожньо — «В наявності» / «Під замовлення»)', 'badge', $d );
	echo '<div class="rk-grid3">';
	echo '<div class="rk-row"><label>Вантажопідйомність у картці</label>' . rk_in( 'rk[card_cap]', $g( 'card_cap' ), '1500 кг (порожньо — з характеристик)' ) . '</div>'; // phpcs:ignore
	echo '<div class="rk-row"><label>Висота підйому в картці</label>' . rk_in( 'rk[card_lift]', $g( 'card_lift' ), '3,5 м (порожньо — з характеристик)' ) . '</div>'; // phpcs:ignore
	echo '</div>';
	echo '<h4>Блок «Новинки техніки HELI» на головній</h4>';
	echo '<div class="rk-grid3">';
	echo '<div class="rk-row"><label><input type="checkbox" name="rk[is_new]" value="1"' . checked( $g( 'is_new' ), '1', false ) . '> Показувати в «Новинках» на головній</label><p class="description">Порядок — поле «Порядок» праворуч. Якщо не позначено жодного товару — показуються 6 останніх.</p></div>'; // phpcs:ignore
	echo '<div class="rk-row"><label>Серія (рядок під назвою, без слова «Серія»)</label>' . rk_in( 'rk[series]', $g( 'series' ), 'H4 CPD35-A3LiH4-M (порожньо — модель)' ) . '</div>'; // phpcs:ignore
	echo '<div class="rk-row"><label>Мітка праворуч угорі</label>' . rk_in( 'rk[tag]', $g( 'tag' ), 'LI-ION / DIESEL / LPG' ) . '<p class="description">«LI-ION» — зелена рамка, інші — сіра.</p></div>'; // phpcs:ignore
	echo '</div>';
	echo '<p class="description">У картці новинки: плашка (або «В наявності»), фото, тип і назва (поле «Тип» вище, порожньо — назва товару), серія, вантажопідйомність і висота підйому з полів вище, ціна, кнопка «Купити» (форма замовлення з назвою моделі). ALT фото — з Медіафайлів (UA і RU), порожньо — «тип + серія».</p>';
	echo '<h4>Переваги біля ціни (до 4)</h4>';
	rk_repeater(
		'adv',
		array(
			't_uk' => array( 'Заголовок UA', 'in' ),
			'd_uk' => array( 'Текст UA', 'in' ),
			't_ru' => array( 'Заголовок RU', 'in' ),
			'd_ru' => array( 'Текст RU', 'in' ),
		),
		$g( 'adv', array() ),
		'+ Перевага'
	);
	echo '</div>';

	// Photos.
	$gal = array_filter( array_map( 'absint', (array) $g( 'gallery', array() ) ) );
	echo '<div class="rk-pane" data-pane="photo"><p class="description">Перше фото — головне. Перетягуйте, щоб змінити порядок. ALT українською і російською — у вікні вибору фото (поля «Альтернативний текст» і «ALT (RU)»), або натисніть ✎ на фото.</p><ul class="rk-gal">';
	foreach ( $gal as $id ) {
		$src = wp_get_attachment_image_url( $id, 'thumbnail' );
		if ( $src ) {
			echo '<li data-id="' . (int) $id . '"><img src="' . esc_url( $src ) . '" alt=""><input type="hidden" name="rk[gallery][]" value="' . (int) $id . '"><button type="button" class="rk-x" title="Прибрати">✕</button><button type="button" class="rk-ed" title="ALT і підпис">✎</button></li>';
		}
	}
	echo '</ul><p><button type="button" class="button button-primary rk-gal-add">+ Додати фото</button></p></div>';

	// Characteristics.
	echo '<div class="rk-pane" data-pane="specs"><p class="description">Таблиця будь-якої довжини: рядки додаються, видаляються і перетягуються. Порожні рядки не показуються на сайті.</p>';
	rk_repeater(
		'specs',
		array(
			'n_uk' => array( 'Назва UA', 'in' ),
			'v_uk' => array( 'Значення UA', 'in' ),
			'n_ru' => array( 'Назва RU', 'in' ),
			'v_ru' => array( 'Значення RU', 'in' ),
		),
		$g( 'specs', array() ),
		'+ Характеристика',
		'<button type="button" class="button rk-set">Підставити набір категорії</button>'
	);
	echo '</div>';

	// Video and files.
	echo '<div class="rk-pane" data-pane="media"><div class="rk-row"><label>Відео YouTube (по одному посиланню в рядку)</label>' . rk_ta( 'rk[videos]', $g( 'videos' ), 'https://www.youtube.com/watch?v=…', 3 ) . '</div><h4>Файли (PDF: інструкції, каталоги, сертифікати)</h4><ul class="rk-files">'; // phpcs:ignore
	foreach ( (array) $g( 'files', array() ) as $i => $f ) {
		$fid = isset( $f['id'] ) ? absint( $f['id'] ) : 0;
		if ( ! $fid ) {
			continue;
		}
		echo '<li><span class="dashicons dashicons-media-document"></span><input type="hidden" name="rk[files][' . (int) $i . '][id]" value="' . (int) $fid . '"><code>' . esc_html( basename( (string) get_attached_file( $fid ) ) ) . '</code>' . rk_in( 'rk[files][' . (int) $i . '][t_uk]', isset( $f['t_uk'] ) ? $f['t_uk'] : '', 'Назва UA' ) . rk_in( 'rk[files][' . (int) $i . '][t_ru]', isset( $f['t_ru'] ) ? $f['t_ru'] : '', 'Назва RU' ) . '<button type="button" class="button-link rk-del">✕</button></li>'; // phpcs:ignore
	}
	echo '</ul><p><button type="button" class="button rk-file-add">+ Додати файл</button></p></div>';

	// FAQ.
	echo '<div class="rk-pane" data-pane="faq">';
	rk_repeater(
		'faq',
		array(
			'q_uk' => array( 'Питання UA', 'in' ),
			'a_uk' => array( 'Відповідь UA', 'ta' ),
			'q_ru' => array( 'Питання RU', 'in' ),
			'a_ru' => array( 'Відповідь RU', 'ta' ),
		),
		$g( 'faq', array() ),
		'+ Питання'
	);
	echo '</div>';

	// Conditions.
	echo '<div class="rk-pane" data-pane="cond"><p class="description">Порожньо — береться загальний текст з «Зовнішній вигляд → Налаштувати → ROKLA24 → Картка товару». Заповніть, щоб змінити умови лише для цього товару.</p>';
	rk_pair( 'Доставка', 'delivery', $d, 'ta' );
	rk_pair( 'Оплата', 'payment', $d, 'ta' );
	rk_pair( 'Гарантія', 'warranty', $d, 'ta' );
	echo '</div>';

	// SEO.
	$seo = (array) $g( 'seo', array() );
	echo '<div class="rk-pane" data-pane="seo"><p class="description">Порожньо — заповнюється автоматично з назви та опису.</p>';
	rk_pair( 'H1', 'h1', $seo );
	rk_pair( 'HTML Title', 'title', $seo );
	rk_pair( 'META Description', 'desc', $seo, 'ta' );
	echo '<div class="rk-row"><label>URL</label><div class="rk-pair"><span class="rk-l">UA</span><code>' . esc_html( home_url( '/tovar/' ) ) . '</code><em>' . esc_html( $post->post_name ? $post->post_name : '(з назви — змінюється кнопкою «Змінити» під назвою)' ) . '</em></div><div class="rk-pair"><span class="rk-l">RU</span><code>' . esc_html( home_url( '/ru/tovar/' ) ) . '</code>' . rk_in( 'rk_slug_ru', get_post_meta( $post->ID, '_rk_slug_ru', true ), 'rokla-gidravlicheskaya-niuli-cby-ac30' ) . '</div></div>'; // phpcs:ignore
	echo '<div class="rk-row"><label>«Дивіться також»: ID товарів через кому</label>' . rk_in( 'rk[related]', $g( 'related' ), 'порожньо — товари з тієї ж категорії' ) . '</div></div>'; // phpcs:ignore
}

function rk_item_desc_ru_box( $post ) {
	$d = rk_item_data( $post->ID );
	wp_editor(
		isset( $d['desc_ru'] ) ? $d['desc_ru'] : '',
		'rk_desc_ru',
		array(
			'textarea_name' => 'rk_desc_ru',
			'textarea_rows' => 14,
			'media_buttons' => true,
		)
	);
}

add_action( 'save_post_rk_item', function ( $post_id ) {
	if ( ! isset( $_POST['rk_item_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rk_item_nonce'] ) ), 'rk_item' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$in    = isset( $_POST['rk'] ) && is_array( $_POST['rk'] ) ? wp_unslash( $_POST['rk'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized below.
	$txt   = function ( $v ) {
		return sanitize_text_field( (string) $v );
	};
	$area  = function ( $v ) {
		return sanitize_textarea_field( (string) $v );
	};
	$rows  = function ( $list, $keys, $multi = array() ) use ( $txt, $area ) {
		$out = array();
		foreach ( (array) $list as $r ) {
			$row = array();
			$any = false;
			foreach ( $keys as $k ) {
				$v         = isset( $r[ $k ] ) ? ( in_array( $k, $multi, true ) ? $area( $r[ $k ] ) : $txt( $r[ $k ] ) ) : '';
				$row[ $k ] = $v;
				$any       = $any || '' !== $v;
			}
			if ( $any ) {
				$out[] = $row;
			}
		}
		return $out;
	};
	$d                = array();
	$d['title_ru']    = $txt( isset( $in['title_ru'] ) ? $in['title_ru'] : '' );
	$d['price']       = preg_replace( '/[^0-9.]/', '', (string) ( isset( $in['price'] ) ? $in['price'] : '' ) );
	$d['price_old']   = preg_replace( '/[^0-9.]/', '', (string) ( isset( $in['price_old'] ) ? $in['price_old'] : '' ) );
	$d['avail']       = isset( $in['avail'] ) && in_array( $in['avail'], array( 'in', 'order', 'out' ), true ) ? $in['avail'] : 'in';
	$d['is_new']      = ! empty( $in['is_new'] ) ? '1' : '';
	foreach ( array( 'brand', 'model', 'short', 'related', 'card_cap', 'card_lift', 'kind_uk', 'kind_ru', 'badge_uk', 'badge_ru', 'series', 'tag' ) as $k ) {
		$d[ $k ] = $txt( isset( $in[ $k ] ) ? $in[ $k ] : '' );
	}
	$d['adv']     = array_slice( $rows( isset( $in['adv'] ) ? $in['adv'] : array(), array( 't_uk', 'd_uk', 't_ru', 'd_ru' ) ), 0, 4 );
	$d['gallery'] = array_values( array_filter( array_map( 'absint', isset( $in['gallery'] ) ? (array) $in['gallery'] : array() ) ) );
	$d['specs']   = $rows( isset( $in['specs'] ) ? $in['specs'] : array(), array( 'n_uk', 'v_uk', 'n_ru', 'v_ru' ) );
	$d['videos']  = $area( isset( $in['videos'] ) ? $in['videos'] : '' );
	$d['files']   = array();
	foreach ( isset( $in['files'] ) ? (array) $in['files'] : array() as $f ) {
		$fid = isset( $f['id'] ) ? absint( $f['id'] ) : 0;
		if ( $fid && 'attachment' === get_post_type( $fid ) ) {
			$d['files'][] = array(
				'id'   => $fid,
				't_uk' => $txt( isset( $f['t_uk'] ) ? $f['t_uk'] : '' ),
				't_ru' => $txt( isset( $f['t_ru'] ) ? $f['t_ru'] : '' ),
			);
		}
	}
	$d['faq'] = $rows( isset( $in['faq'] ) ? $in['faq'] : array(), array( 'q_uk', 'a_uk', 'q_ru', 'a_ru' ), array( 'a_uk', 'a_ru' ) );
	foreach ( array( 'delivery', 'payment', 'warranty' ) as $k ) {
		foreach ( array( 'uk', 'ru' ) as $l ) {
			$d[ "{$k}_{$l}" ] = $area( isset( $in[ "{$k}_{$l}" ] ) ? $in[ "{$k}_{$l}" ] : '' );
		}
	}
	$d['seo'] = array();
	foreach ( array( 'h1', 'title', 'desc' ) as $k ) {
		foreach ( array( 'uk', 'ru' ) as $l ) {
			$d['seo'][ "{$k}_{$l}" ] = ( 'desc' === $k ? $area( isset( $in[ "{$k}_{$l}" ] ) ? $in[ "{$k}_{$l}" ] : '' ) : $txt( isset( $in[ "{$k}_{$l}" ] ) ? $in[ "{$k}_{$l}" ] : '' ) );
		}
	}
	$d['desc_ru'] = isset( $_POST['rk_desc_ru'] ) ? wp_kses_post( wp_unslash( $_POST['rk_desc_ru'] ) ) : '';
	update_post_meta( $post_id, '_rk_data', $d );
	update_post_meta( $post_id, '_rk_price', $d['price'] );
	if ( $d['is_new'] ) {
		update_post_meta( $post_id, '_rk_new', '1' ); // separate key: the home page asks the database for it.
	} else {
		delete_post_meta( $post_id, '_rk_new' );
	}
	$slug_ru = isset( $_POST['rk_slug_ru'] ) ? sanitize_title( wp_unslash( $_POST['rk_slug_ru'] ) ) : '';
	if ( '' === $slug_ru && '' !== $d['title_ru'] ) {
		$slug_ru = rk_translit( $d['title_ru'], 'ru' );
	}
	update_post_meta( $post_id, '_rk_slug_ru', $slug_ru );
	// The first gallery photo is the product picture everywhere (lists, carousels).
	if ( $d['gallery'] ) {
		set_post_thumbnail( $post_id, $d['gallery'][0] );
	}
} );

/** Latin address from a Ukrainian or Russian name. */
function rk_translit( $s, $lang = '' ) {
	$map = array(
		'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'h', 'ґ' => 'g', 'д' => 'd', 'е' => 'e', 'є' => 'ye', 'ж' => 'zh', 'з' => 'z',
		'и' => 'y', 'і' => 'i', 'ї' => 'yi', 'й' => 'i', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o', 'п' => 'p',
		'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'kh', 'ц' => 'ts', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'shch',
		'ь' => '', 'ю' => 'yu', 'я' => 'ya', 'ʼ' => '', "'" => '', 'ё' => 'e', 'ы' => 'y', 'э' => 'e', 'ъ' => '',
	);
	$s = mb_strtolower( (string) $s );
	if ( 'ru' === $lang || ( '' === $lang && preg_match( '/[ыэёъ]/u', $s ) ) ) {
		$map['г'] = 'g';
		$map['и'] = 'i';
	}
	return sanitize_title( strtr( $s, $map ) );
}

// Latin addresses for products instead of %D0%… codes.
add_filter( 'wp_insert_post_data', function ( $data ) {
	if ( 'rk_item' === $data['post_type'] && '' !== $data['post_title'] && ( '' === $data['post_name'] || false !== strpos( $data['post_name'], '%' ) ) && 'auto-draft' !== $data['post_status'] ) {
		$data['post_name'] = rk_translit( $data['post_title'] );
	}
	return $data;
} );
