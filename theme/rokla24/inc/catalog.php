<?php
/**
 * Catalog without WooCommerce: products («Товари»), categories with characteristic sets,
 * product data helpers, copy action, Russian ALT for pictures, reviews with stars.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', function () {
	register_post_type(
		'rk_item',
		array(
			'labels'        => array(
				'name'               => 'Товари',
				'singular_name'      => 'Товар',
				'add_new'            => 'Додати товар',
				'add_new_item'       => 'Новий товар',
				'edit_item'          => 'Редагувати товар',
				'all_items'          => 'Усі товари',
				'search_items'       => 'Шукати товари',
				'not_found'          => 'Товарів немає',
				'not_found_in_trash' => 'У кошику товарів немає',
			),
			'public'        => true,
			'has_archive'   => false,
			'rewrite'       => array(
				'slug'       => 'tovar',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-cart',
			'menu_position' => 4,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'comments', 'page-attributes' ),
		)
	);
	register_taxonomy(
		'rk_cat',
		'rk_item',
		array(
			'labels'            => array(
				'name'          => 'Категорії',
				'singular_name' => 'Категорія',
				'add_new_item'  => 'Нова категорія',
				'edit_item'     => 'Редагувати категорію',
				'all_items'     => 'Усі категорії',
				'parent_item'   => 'Батьківська категорія',
			),
			'hierarchical'      => true,
			'public'            => true,
			'show_admin_column' => true,
			'rewrite'           => array(
				'slug'         => 'katalog',
				'with_front'   => false,
				'hierarchical' => false,
			),
		)
	);
} );

// Classic editor for products: the visual editor with pictures, tables, links — like Horoshop.
add_filter( 'use_block_editor_for_post_type', function ( $use, $type ) {
	return 'rk_item' === $type ? false : $use;
}, 20, 2 );

/** All product data (one array per product). */
function rk_item_data( $post_id ) {
	$d = get_post_meta( $post_id, '_rk_data', true );
	return is_array( $d ) ? $d : array();
}

/** One field in the current language: $key_uk / $key_ru, falling back to Ukrainian. */
function rk_tr( $arr, $key ) {
	$ru = isset( $arr[ $key . '_ru' ] ) ? trim( (string) $arr[ $key . '_ru' ] ) : '';
	$uk = isset( $arr[ $key . '_uk' ] ) ? trim( (string) $arr[ $key . '_uk' ] ) : '';
	return ( 'ru' === rk_lang() && '' !== $ru ) ? $ru : $uk;
}

/** Product name in the current language. */
function rk_item_title( $post ) {
	$post = get_post( $post );
	$d    = rk_item_data( $post->ID );
	if ( 'ru' === rk_lang() && ! empty( $d['title_ru'] ) ) {
		return $d['title_ru'];
	}
	return get_the_title( $post );
}

/** SEO values with sensible defaults: 'h1', 'title', 'desc'. */
function rk_item_seo( $post, $what ) {
	$post = get_post( $post );
	$d    = rk_item_data( $post->ID );
	$seo  = isset( $d['seo'] ) && is_array( $d['seo'] ) ? $d['seo'] : array();
	$val  = rk_tr( $seo, $what );
	if ( '' !== $val ) {
		return $val;
	}
	$name = rk_item_title( $post );
	if ( 'h1' === $what ) {
		return $name;
	}
	if ( 'title' === $what ) {
		return $name . rk_t( ' — ціна, характеристики | ROKLA24', ' — цена, характеристики | ROKLA24' );
	}
	$desc = 'ru' === rk_lang() && ! empty( $d['desc_ru'] ) ? $d['desc_ru'] : $post->post_content;
	return wp_trim_words( wp_strip_all_tags( strip_shortcodes( $desc ) ), 25, '…' );
}

/**
 * Picture ALT in the current language (Media Library: «Альтернативний текст» — UA, «ALT (RU)» — RU).
 * On the Russian version an empty RU ALT gives the fallback (it is in the page language), only then the UA one.
 */
function rk_alt( $id, $fallback = '' ) {
	$id = (int) $id;
	if ( 'ru' === rk_lang() ) {
		$alt = $id ? trim( (string) get_post_meta( $id, '_rk_alt_ru', true ) ) : '';
		if ( '' !== $alt ) {
			return $alt;
		}
		if ( '' !== $fallback ) {
			return $fallback;
		}
	}
	$alt = $id ? trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) : '';
	return '' !== $alt ? $alt : $fallback;
}

/** Product category in the current language (Russian name is kept in term meta). */
function rk_term_name( $term ) {
	if ( 'ru' === rk_lang() ) {
		$ru = get_term_meta( $term->term_id, 'rk_name_ru', true );
		if ( $ru ) {
			return $ru;
		}
	}
	return $term->name;
}

/** Main category of a product (first one). */
function rk_item_cat( $post_id ) {
	$terms = get_the_terms( $post_id, 'rk_cat' );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null;
}

/** Category address in the current language. */
function rk_cat_url( $term ) {
	if ( 'ru' === rk_lang() && get_option( 'permalink_structure' ) ) {
		return home_url( '/ru/katalog/' . rk_cat_slug_ru( $term ) . '/' );
	}
	return rk_url( get_term_link( $term ) );
}

/** Shared conditions (delivery, payment, warranty): the product's own text, else the common one. */
function rk_item_cond( $d, $key ) {
	$own = rk_tr( $d, $key );
	return '' !== $own ? $own : rk_mod( 'card_' . $key );
}

/** YouTube id from a link or bare id. */
function rk_yt_id( $s ) {
	$s = trim( (string) $s );
	if ( preg_match( '~(?:v=|youtu\.be/|embed/|shorts/)([A-Za-z0-9_-]{11})~', $s, $m ) ) {
		return $m[1];
	}
	return preg_match( '/^[A-Za-z0-9_-]{11}$/', $s ) ? $s : '';
}

// Admin list and catalog pages: the owner's order (field «Порядок»), then newest.
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! $q->is_main_query() ) {
		return;
	}
	if ( ( is_admin() && 'rk_item' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) || ( ! is_admin() && $q->is_tax( 'rk_cat' ) ) ) {
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
} );

/* ---------- Russian ALT and title for every picture (Media Library) ---------- */

add_filter( 'attachment_fields_to_edit', function ( $fields, $post ) {
	if ( 0 !== strpos( (string) $post->post_mime_type, 'image/' ) ) {
		return $fields;
	}
	$fields['rk_alt_ru'] = array(
		'label' => 'ALT (RU)',
		'input' => 'text',
		'value' => get_post_meta( $post->ID, '_rk_alt_ru', true ),
		'helps' => 'Опис картинки для російської версії. Український — у полі «Альтернативний текст».',
	);
	return $fields;
}, 10, 2 );

add_filter( 'attachment_fields_to_save', function ( $post, $att ) {
	if ( isset( $att['rk_alt_ru'] ) ) {
		update_post_meta( $post['ID'], '_rk_alt_ru', sanitize_text_field( $att['rk_alt_ru'] ) );
	}
	return $post;
}, 10, 2 );

// Pictures inside descriptions get the Russian ALT on the Russian version.
add_filter( 'wp_content_img_tag', function ( $tag, $context, $id ) {
	if ( 'ru' !== rk_lang() || ! $id ) {
		return $tag;
	}
	$ru = get_post_meta( $id, '_rk_alt_ru', true );
	if ( ! $ru ) {
		return $tag;
	}
	if ( preg_match( '/\salt="[^"]*"/', $tag ) ) {
		return preg_replace( '/\salt="[^"]*"/', ' alt="' . esc_attr( $ru ) . '"', $tag, 1 );
	}
	return str_replace( '<img ', '<img alt="' . esc_attr( $ru ) . '" ', $tag );
}, 10, 3 );

/* ---------- Category: Russian name and characteristic set ---------- */

function rk_term_fields( $term = null ) {
	$name_ru = $term ? get_term_meta( $term->term_id, 'rk_name_ru', true ) : '';
	$set     = $term ? get_term_meta( $term->term_id, 'rk_spec_set', true ) : '';
	$rows    = array(
		array( 'rk_name_ru', 'Назва (RU)', '<input type="text" name="rk_name_ru" id="rk_name_ru" value="' . esc_attr( $name_ru ) . '">', '' ),
		array( 'rk_spec_set', 'Набір характеристик', '<textarea name="rk_spec_set" id="rk_spec_set" rows="10" class="large-text">' . esc_textarea( $set ) . '</textarea>', 'Один рядок = «Назва UA | Назва RU». У товарі кнопка «Підставити набір категорії» додасть ці рядки в таблицю характеристик.' ),
	);
	wp_nonce_field( 'rk_term', 'rk_term_nonce' );
	foreach ( $rows as $r ) {
		if ( $term ) {
			echo '<tr class="form-field"><th><label for="' . esc_attr( $r[0] ) . '">' . esc_html( $r[1] ) . '</label></th><td>' . $r[2] . ( $r[3] ? '<p class="description">' . esc_html( $r[3] ) . '</p>' : '' ) . '</td></tr>'; // phpcs:ignore
		} else {
			echo '<div class="form-field"><label for="' . esc_attr( $r[0] ) . '">' . esc_html( $r[1] ) . '</label>' . $r[2] . ( $r[3] ? '<p>' . esc_html( $r[3] ) . '</p>' : '' ) . '</div>'; // phpcs:ignore
		}
	}
}
add_action( 'rk_cat_add_form_fields', function () {
	rk_term_fields();
} );
add_action( 'rk_cat_edit_form_fields', function ( $term ) {
	rk_term_fields( $term );
} );
$rk_save_term = function ( $term_id ) {
	if ( ! isset( $_POST['rk_term_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rk_term_nonce'] ) ), 'rk_term' ) || ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	if ( isset( $_POST['rk_name_ru'] ) ) {
		update_term_meta( $term_id, 'rk_name_ru', sanitize_text_field( wp_unslash( $_POST['rk_name_ru'] ) ) );
	}
	if ( isset( $_POST['rk_spec_set'] ) ) {
		update_term_meta( $term_id, 'rk_spec_set', sanitize_textarea_field( wp_unslash( $_POST['rk_spec_set'] ) ) );
	}
};
add_action( 'created_rk_cat', $rk_save_term );
add_action( 'edited_rk_cat', $rk_save_term );

/** Characteristic sets of all categories: term_id => [[uk, ru], …]. */
function rk_spec_sets() {
	$out   = array();
	$terms = get_terms(
		array(
			'taxonomy'   => 'rk_cat',
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $terms ) ) {
		return $out;
	}
	foreach ( $terms as $t ) {
		$rows = array();
		foreach ( preg_split( '/\r\n|\r|\n/', (string) get_term_meta( $t->term_id, 'rk_spec_set', true ) ) as $line ) {
			$p = array_map( 'trim', explode( '|', $line ) );
			if ( '' !== $p[0] ) {
				$rows[] = array( $p[0], isset( $p[1] ) ? $p[1] : '' );
			}
		}
		if ( $rows ) {
			$out[ $t->term_id ] = $rows;
		}
	}
	return $out;
}

/* ---------- Copy a product (row action «Копіювати») ---------- */

add_filter( 'post_row_actions', function ( $actions, $post ) {
	if ( 'rk_item' === $post->post_type && current_user_can( 'edit_posts' ) ) {
		$url               = wp_nonce_url( admin_url( 'admin.php?action=rk_copy&post=' . $post->ID ), 'rk_copy_' . $post->ID );
		$actions['rk_copy'] = '<a href="' . esc_url( $url ) . '">Копіювати</a>';
	}
	return $actions;
}, 10, 2 );

add_action( 'admin_action_rk_copy', function () {
	$id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0;
	check_admin_referer( 'rk_copy_' . $id );
	$src = get_post( $id );
	if ( ! $src || 'rk_item' !== $src->post_type || ! current_user_can( 'edit_post', $id ) ) {
		wp_die( 'Товар не знайдено.' );
	}
	$new = wp_insert_post(
		array(
			'post_type'    => 'rk_item',
			'post_status'  => 'draft',
			'post_title'   => $src->post_title . ' (копія)',
			'post_content' => $src->post_content,
			'post_excerpt' => $src->post_excerpt,
			'menu_order'   => $src->menu_order,
		),
		true
	);
	if ( is_wp_error( $new ) ) {
		wp_die( esc_html( $new->get_error_message() ) );
	}
	$d = rk_item_data( $id );
	if ( isset( $d['seo'] ) ) {
		$d['seo'] = array(); // SEO texts must be unique — the copy starts empty.
	}
	update_post_meta( $new, '_rk_data', $d );
	update_post_meta( $new, '_rk_price', get_post_meta( $id, '_rk_price', true ) );
	$thumb = get_post_thumbnail_id( $id );
	if ( $thumb ) {
		set_post_thumbnail( $new, $thumb );
	}
	wp_set_object_terms( $new, wp_get_object_terms( $id, 'rk_cat', array( 'fields' => 'ids' ) ), 'rk_cat' );
	wp_safe_redirect( admin_url( 'post.php?action=edit&post=' . $new ) );
	exit;
} );

/* ---------- Reviews: WordPress comments with a 1–5 star rating, published after moderation ---------- */

add_action( 'wp_ajax_rk_review', 'rk_handle_review' );
add_action( 'wp_ajax_nopriv_rk_review', 'rk_handle_review' );

function rk_handle_review() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- checked right below.
	if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'rk_lead' ) ) {
		wp_send_json_error( array( 'message' => rk_t( 'Сторінка застаріла, оновіть її.', 'Страница устарела, обновите её.' ) ), 403 );
	}
	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_success( array( 'message' => rk_t( 'Дякуємо!', 'Спасибо!' ) ) );
	}
	$post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
	$name    = isset( $_POST['name'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['name'] ) ), 0, 80 ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$text    = isset( $_POST['text'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['text'] ) ), 0, 3000 ) : '';
	$rating  = isset( $_POST['rating'] ) ? max( 1, min( 5, absint( $_POST['rating'] ) ) ) : 5;
	// phpcs:enable
	if ( ! $post_id || 'rk_item' !== get_post_type( $post_id ) || 'publish' !== get_post_status( $post_id ) ) {
		wp_send_json_error( array( 'message' => rk_t( 'Товар не знайдено.', 'Товар не найден.' ) ), 404 );
	}
	if ( '' === $name || '' === $text || ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => rk_t( "Вкажіть ім'я, e-mail і текст відгуку.", 'Укажите имя, e-mail и текст отзыва.' ) ), 422 );
	}
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'rk_rv_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) {
		wp_send_json_error( array( 'message' => rk_t( 'Забагато відгуків. Спробуйте пізніше.', 'Слишком много отзывов. Попробуйте позже.' ) ), 429 );
	}
	set_transient( $key, $n + 1, 10 * MINUTE_IN_SECONDS );
	$cid = wp_insert_comment(
		array(
			'comment_post_ID'      => $post_id,
			'comment_author'       => $name,
			'comment_author_email' => $email,
			'comment_author_IP'    => $ip,
			'comment_content'      => $text,
			'comment_approved'     => 0,
			'comment_type'         => 'comment',
		)
	);
	if ( ! $cid ) {
		wp_send_json_error( array( 'message' => rk_t( 'Не вдалося зберегти відгук.', 'Не удалось сохранить отзыв.' ) ), 500 );
	}
	update_comment_meta( $cid, 'rk_rating', $rating );
	update_comment_meta( $cid, 'rk_lang', rk_lang() );
	wp_notify_moderator( $cid );
	wp_send_json_success( array( 'message' => rk_t( 'Дякуємо! Відгук зʼявиться після перевірки.', 'Спасибо! Отзыв появится после проверки.' ) ) );
}

// Star rating column in the admin comment list.
add_filter( 'comment_text', function ( $text, $comment ) {
	if ( is_admin() && $comment ) {
		$r = (int) get_comment_meta( $comment->comment_ID, 'rk_rating', true );
		if ( $r ) {
			$text = '<strong style="color:#f5a400">' . str_repeat( '★', $r ) . str_repeat( '☆', 5 - $r ) . '</strong><br>' . $text;
		}
	}
	return $text;
}, 10, 2 );

/* ---------- Common card conditions in the Customizer ---------- */

add_filter( 'rk_extra_customizer', function ( $m ) {
	$m['rk_card'] = array(
		'Картка товару: загальні умови',
		array(
			'card_phone'       => array( 'text', 'Телефон у картці (як видно)' ),
			'telegram'         => array( 'url', 'Telegram (посилання)' ),
			'card_delivery'    => array( 'textarea', 'Доставка (для всіх товарів; у товарі можна замінити своїм текстом)' ),
			'card_payment'     => array( 'textarea', 'Оплата (для всіх товарів)' ),
			'card_warranty'    => array( 'textarea', 'Гарантія (для всіх товарів; порожньо — блок не показується)' ),
			'card_price_note'  => array( 'text', 'Підпис після ціни' ),
			'card_related'     => array( 'text', 'Заголовок «Дивіться також»' ),
		),
	);
	return $m;
} );
