<?php
/**
 * Content types: new products, reviews, form enquiries.
 * Titles and texts are Ukrainian; the Russian version sits in the "(RU)" fields below them.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Meta fields per post type: key => label. Keys ending in "_text" are multi-line. */
function rk_meta_fields() {
	return array(
		'rk_product' => array(
			'title_ru' => 'Назва (RU)',
			'series'   => 'Серія / модель',
			'weight'   => 'Вантажопідйомність (напр. 3 000 кг)',
			'height'   => 'Висота підйому (напр. 3 000 мм)',
			'badge'    => 'Червона плашка (напр. «Новинка», порожньо — без плашки)',
			'badge_ru' => 'Червона плашка (RU)',
			'liion'    => 'Зелена плашка «LI ION» (так / порожньо)',
			'link'     => 'Посилання «Детальніше»',
		),
		'rk_review'  => array(
			'title_ru' => 'Назва компанії (RU)',
			'person'   => "Автор (посада, ім'я)",
			'person_ru' => 'Автор (RU, порожньо — як UA)',
			'date'     => 'Дата (як показати, напр. 18/02/2023)',
			'ru_text'  => 'Текст відгуку (RU)',
		),
		'rk_lead'    => array(
			'name'  => "Ім'я",
			'phone' => 'Телефон',
			'city'  => 'Місто',
			'email' => 'E-mail',
			'page'  => 'Сторінка',
		),
	);
}

add_action( 'init', function () {
	register_post_type(
		'rk_product',
		array(
			'labels'        => array(
				'name'          => 'Новинки',
				'singular_name' => 'Новинка',
				'add_new'       => 'Додати новинку',
				'add_new_item'  => 'Нова новинка',
				'edit_item'     => 'Редагувати новинку',
				'all_items'     => 'Усі новинки',
			),
			'public'        => false,
			// Old hand-made «Новинки»: since 02.12 the home block shows catalog products («Товари» → «Показувати в Новинках»).
			'show_ui'       => false,
			'menu_icon'     => 'dashicons-products',
			'menu_position' => 21,
			'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
		)
	);
	register_post_type(
		'rk_review',
		array(
			'labels'        => array(
				'name'          => 'Відгуки',
				'singular_name' => 'Відгук',
				'add_new'       => 'Додати відгук',
				'add_new_item'  => 'Новий відгук',
				'edit_item'     => 'Редагувати відгук',
				'all_items'     => 'Усі відгуки',
			),
			'public'        => false,
			'show_ui'       => true,
			'menu_icon'     => 'dashicons-format-quote',
			'menu_position' => 22,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		)
	);
	register_post_type(
		'rk_lead',
		array(
			'labels'        => array(
				'name'          => 'Заявки',
				'singular_name' => 'Заявка',
				'edit_item'     => 'Заявка',
				'all_items'     => 'Усі заявки',
			),
			'public'        => false,
			'show_ui'       => true,
			'menu_icon'     => 'dashicons-email-alt',
			'menu_position' => 3,
			'supports'      => array( 'title', 'editor' ),
			'capabilities'  => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'  => true,
		)
	);
} );

// Block editor off for these simple types: classic screen is easier for the owner.
add_filter( 'use_block_editor_for_post_type', function ( $use, $type ) {
	return in_array( $type, array( 'rk_product', 'rk_review', 'rk_lead' ), true ) ? false : $use;
}, 10, 2 );

add_action( 'add_meta_boxes', function () {
	foreach ( array_keys( rk_meta_fields() ) as $type ) {
		add_meta_box( 'rk_meta', 'Дані', 'rk_meta_box', $type, 'normal', 'high' );
	}
} );

function rk_meta_box( $post ) {
	$fields = rk_meta_fields();
	wp_nonce_field( 'rk_meta', 'rk_meta_nonce' );
	echo '<table class="form-table">';
	foreach ( $fields[ $post->post_type ] as $key => $label ) {
		$val = get_post_meta( $post->ID, '_rk_' . $key, true );
		if ( 'ru_text' === $key ) {
			printf(
				'<tr><th><label for="rk_%1$s">%2$s</label></th><td><textarea class="large-text" rows="6" id="rk_%1$s" name="rk_meta[%1$s]">%3$s</textarea></td></tr>',
				esc_attr( $key ),
				esc_html( $label ),
				esc_textarea( $val )
			);
			continue;
		}
		printf(
			'<tr><th><label for="rk_%1$s">%2$s</label></th><td><input type="text" class="regular-text" id="rk_%1$s" name="rk_meta[%1$s]" value="%3$s"></td></tr>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( $val )
		);
	}
	echo '</table>';
	if ( 'rk_product' === $post->post_type ) {
		echo '<p class="description">Фото товару — «Зображення запису» праворуч. Порядок на сайті — поле «Порядок».</p>';
	}
	if ( 'rk_review' === $post->post_type ) {
		echo '<p class="description">Заголовок — назва компанії, текст — сам відгук, «Зображення запису» — фото під відгуком (ALT UA і RU — у Медіафайлах; порожньо — «Відгук клієнта … про складську техніку ROKLA24»).</p>';
	}
}

add_action( 'save_post', function ( $post_id ) {
	if ( ! isset( $_POST['rk_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rk_meta_nonce'] ) ), 'rk_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$type   = get_post_type( $post_id );
	$fields = rk_meta_fields();
	if ( ! isset( $fields[ $type ] ) || empty( $_POST['rk_meta'] ) || ! is_array( $_POST['rk_meta'] ) ) {
		return;
	}
	$in = wp_unslash( $_POST['rk_meta'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitized per field.
	foreach ( array_keys( $fields[ $type ] ) as $key ) {
		$val = isset( $in[ $key ] ) ? (string) $in[ $key ] : '';
		if ( 'link' === $key ) {
			$val = rk_sanitize_link( $val );
		} elseif ( 'ru_text' === $key ) {
			$val = sanitize_textarea_field( $val );
		} else {
			$val = sanitize_text_field( $val );
		}
		update_post_meta( $post_id, '_rk_' . $key, $val );
	}
} );

/** Lead list columns. */
add_filter( 'manage_rk_lead_posts_columns', function ( $cols ) {
	return array(
		'cb'        => $cols['cb'],
		'title'     => 'Заявка',
		'rk_phone' => 'Телефон',
		'rk_city'  => 'Місто',
		'rk_email' => 'E-mail',
		'date'      => 'Дата',
	);
} );
add_action( 'manage_rk_lead_posts_custom_column', function ( $col, $post_id ) {
	if ( 0 === strpos( $col, 'rk_' ) ) {
		echo esc_html( get_post_meta( $post_id, '_' . $col, true ) );
	}
}, 10, 2 );

/** Unread enquiries count in the admin menu. */
add_action( 'admin_menu', function () {
	global $menu;
	$count = (int) wp_count_posts( 'rk_lead' )->pending;
	if ( ! $count || ! is_array( $menu ) ) {
		return;
	}
	foreach ( $menu as $i => $item ) {
		if ( isset( $item[2] ) && 'edit.php?post_type=rk_lead' === $item[2] ) {
			$menu[ $i ][0] .= ' <span class="awaiting-mod"><span class="pending-count">' . $count . '</span></span>'; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
		}
	}
}, 99 );

/** Opening a pending enquiry marks it as read. */
add_action( 'load-post.php', function () {
	$id = isset( $_GET['post'] ) ? absint( $_GET['post'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $id && 'rk_lead' === get_post_type( $id ) && 'pending' === get_post_status( $id ) && current_user_can( 'edit_post', $id ) ) {
		wp_update_post(
			array(
				'ID'          => $id,
				'post_status' => 'private',
			)
		);
	}
} );

/** Get a meta value. */
function rk_meta( $post_id, $key ) {
	return get_post_meta( $post_id, '_rk_' . $key, true );
}

/** Title of a product or review in the current language. */
function rk_ptitle( $post ) {
	if ( 'ru' === rk_lang() ) {
		$ru = rk_meta( $post->ID, 'title_ru' );
		if ( '' !== $ru ) {
			return $ru;
		}
	}
	return get_the_title( $post );
}

/** Review text in the current language. */
function rk_ptext( $post ) {
	if ( 'ru' === rk_lang() ) {
		$ru = rk_meta( $post->ID, 'ru_text' );
		if ( '' !== $ru ) {
			return $ru;
		}
	}
	return $post->post_content;
}
