<?php
/**
 * Product card (one template for every product), by the client's mockup «Страница товара».
 * Left and right columns are independent stacks; every block takes the height of its content;
 * empty blocks and tabs are not printed. On phones — one column in reading order.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
the_post();

$pid   = get_the_ID();
$d     = rk_item_data( $pid );
$name  = rk_item_title( $pid );
$h1    = rk_item_seo( $pid, 'h1' );
$cat   = rk_item_cat( $pid );
$brand = isset( $d['brand'] ) ? trim( $d['brand'] ) : '';

// Gallery: saved photos, else the product picture.
$gal = array_values( array_filter( array_map( 'absint', isset( $d['gallery'] ) ? (array) $d['gallery'] : array() ) ) );
if ( ! $gal && has_post_thumbnail() ) {
	$gal = array( get_post_thumbnail_id() );
}

// Title with the brand in red (as in the mockup).
$h1_html = esc_html( $h1 );
if ( $brand && false !== mb_stripos( $h1, $brand ) ) {
	$pos     = mb_stripos( $h1, $brand );
	$h1_html = esc_html( mb_substr( $h1, 0, $pos ) ) . '<em>' . esc_html( mb_substr( $h1, $pos, mb_strlen( $brand ) ) ) . '</em>' . esc_html( mb_substr( $h1, $pos + mb_strlen( $brand ) ) );
}

$price  = isset( $d['price'] ) && '' !== $d['price'] ? (float) $d['price'] : 0;
$old    = isset( $d['price_old'] ) && '' !== $d['price_old'] ? (float) $d['price_old'] : 0;
$avail  = isset( $d['avail'] ) ? $d['avail'] : 'in';
$avails = array(
	'in'    => array( rk_t( 'В наявності', 'В наличии' ), 'in' ),
	'order' => array( rk_t( 'Під замовлення', 'Под заказ' ), 'order' ),
	'out'   => array( rk_t( 'Немає в наявності', 'Нет в наличии' ), 'out' ),
);
$fmt    = function ( $n ) {
	return number_format( $n, ( floor( $n ) == $n ) ? 0 : 2, ',', ' ' ); // phpcs:ignore Universal.Operators.StrictComparisons.LooseEqual
};

$specs = array();
foreach ( isset( $d['specs'] ) ? (array) $d['specs'] : array() as $s ) {
	$n = rk_tr( $s, 'n' );
	$v = rk_tr( $s, 'v' );
	if ( '' !== $n && '' !== $v ) {
		$specs[] = array( $n, $v );
	}
}
$faq = array();
foreach ( isset( $d['faq'] ) ? (array) $d['faq'] : array() as $q ) {
	if ( '' !== rk_tr( $q, 'q' ) ) {
		$faq[] = array( rk_tr( $q, 'q' ), rk_tr( $q, 'a' ) );
	}
}
$adv = array();
foreach ( isset( $d['adv'] ) ? (array) $d['adv'] : array() as $a ) {
	if ( '' !== rk_tr( $a, 't' ) ) {
		$adv[] = array( rk_tr( $a, 't' ), rk_tr( $a, 'd' ) );
	}
}
$videos = array_values( array_filter( array_map( 'rk_yt_id', preg_split( '/\s+/', isset( $d['videos'] ) ? (string) $d['videos'] : '' ) ) ) );
$files  = array();
foreach ( isset( $d['files'] ) ? (array) $d['files'] : array() as $f ) {
	$url = ! empty( $f['id'] ) ? wp_get_attachment_url( $f['id'] ) : '';
	if ( $url ) {
		$t       = rk_tr( $f, 't' );
		$path    = get_attached_file( $f['id'] );
		$files[] = array( $url, '' !== $t ? $t : basename( (string) $path ), $path && file_exists( $path ) ? size_format( filesize( $path ) ) : '', strtoupper( pathinfo( (string) $path, PATHINFO_EXTENSION ) ) );
	}
}
$desc = 'ru' === rk_lang() && ! empty( $d['desc_ru'] ) ? $d['desc_ru'] : get_the_content();
$desc = trim( $desc ) ? apply_filters( 'the_content', $desc ) : ''; // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound

$conds = array(
	'delivery' => array( rk_t( 'Доставка', 'Доставка' ), 'truck', rk_item_cond( $d, 'delivery' ) ),
	'payment'  => array( rk_t( 'Оплата', 'Оплата' ), 'wallet', rk_item_cond( $d, 'payment' ) ),
	'warranty' => array( rk_t( 'Гарантія', 'Гарантия' ), 'shield-check', rk_item_cond( $d, 'warranty' ) ),
);
$conds = array_filter(
	$conds,
	function ( $c ) {
		return '' !== trim( $c[2] );
	}
);

$reviews = get_comments(
	array(
		'post_id' => $pid,
		'status'  => 'approve',
		'type'    => 'comment',
		'orderby' => 'comment_date_gmt',
		'order'   => 'DESC',
	)
);

// Related: chosen ids, else the same category, else the newest.
$rel_ids = array_filter( array_map( 'absint', explode( ',', isset( $d['related'] ) ? $d['related'] : '' ) ) );
$rel_q   = array(
	'post_type'      => 'rk_item',
	'posts_per_page' => 12,
	'post__not_in'   => array( $pid ),
	'orderby'        => 'menu_order date',
	'order'          => 'ASC',
);
if ( $rel_ids ) {
	$rel_q['post__in'] = $rel_ids;
	$rel_q['orderby']  = 'post__in';
} elseif ( $cat ) {
	$rel_q['tax_query'] = array( array( 'taxonomy' => 'rk_cat', 'terms' => $cat->term_id ) ); // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
}
$related = get_posts( $rel_q );
if ( count( $related ) < 5 && ! $rel_ids ) {
	// Too few in the category — add other products after them.
	unset( $rel_q['tax_query'] );
	$rel_q['post__not_in']   = array_merge( array( $pid ), wp_list_pluck( $related, 'ID' ) );
	$rel_q['posts_per_page'] = 12 - count( $related );
	$related                 = array_merge( $related, get_posts( $rel_q ) );
}

$tel = preg_replace( '/[^0-9+]/', '', rk_mod( 'card_phone' ) );
?>
<main class="item-page">
  <div class="wrap">
    <nav class="crumbs" aria-label="<?php echo esc_attr( rk_t( 'Навігація', 'Навигация' ) ); ?>">
      <a href="<?php echo esc_url( rk_url( home_url( '/' ) ) ); ?>"><?php echo esc_html( rk_t( 'Головна', 'Главная' ) ); ?></a>
<?php if ( $cat ) : ?>
      <?php echo rk_icon( 'chevron-right' ); // phpcs:ignore ?><a href="<?php echo esc_url( rk_cat_url( $cat ) ); ?>"><?php echo esc_html( rk_term_name( $cat ) ); ?></a>
<?php endif; ?>
      <?php echo rk_icon( 'chevron-right' ); // phpcs:ignore ?><span aria-current="page"><?php echo $h1_html; // phpcs:ignore ?></span>
    </nav>

    <div class="item-grid" id="itemGrid">
      <div class="col col-l">
<?php if ( $gal ) : ?>
        <section class="box gallery" id="gallery">
          <button class="g-main" aria-label="<?php echo esc_attr( rk_t( 'Збільшити фото', 'Увеличить фото' ) ); ?>">
            <img src="<?php echo esc_url( wp_get_attachment_image_url( $gal[0], 'full' ) ); ?>" alt="<?php echo esc_attr( rk_alt( $gal[0], $name ) ); ?>" fetchpriority="high">
          </button>
	<?php if ( count( $gal ) > 1 ) : ?>
          <div class="g-thumbs">
		<?php foreach ( $gal as $k => $id ) : ?>
            <button class="g-th<?php echo 0 === $k ? ' on' : ''; ?>" data-full="<?php echo esc_url( wp_get_attachment_image_url( $id, 'full' ) ); ?>" data-alt="<?php echo esc_attr( rk_alt( $id, $name ) ); ?>" aria-label="<?php echo esc_attr( rk_t( 'Фото', 'Фото' ) . ' ' . ( $k + 1 ) ); ?>"><img src="<?php echo esc_url( wp_get_attachment_image_url( $id, 'medium' ) ); ?>" alt="<?php echo esc_attr( rk_alt( $id, $name ) . ' — ' . rk_t( 'фото', 'фото' ) . ' ' . ( $k + 1 ) ); ?>" loading="lazy"></button>
		<?php endforeach; ?>
          </div>
	<?php endif; ?>
        </section>
<?php endif; ?>

<?php if ( $specs ) : ?>
        <section class="block specs" data-move>
          <h2 class="b-title"><?php echo esc_html( rk_t( 'Характеристики', 'Характеристики' ) ); ?></h2>
          <table class="spec-table<?php echo count( $specs ) > 12 ? ' folded' : ''; ?>">
	<?php foreach ( $specs as $k => $s ) : ?>
            <tr<?php echo $k >= 12 ? ' class="more"' : ''; ?>><th scope="row"><?php echo esc_html( $s[0] ); ?></th><td><?php echo esc_html( $s[1] ); ?></td></tr>
	<?php endforeach; ?>
          </table>
	<?php if ( count( $specs ) > 12 ) : ?>
          <button class="link-more" data-unfold data-less="<?php echo esc_attr( rk_t( 'Згорнути', 'Свернуть' ) ); ?>"><span><?php echo esc_html( rk_t( 'Усі характеристики', 'Все характеристики' ) . ' (' . count( $specs ) . ')' ); ?></span><?php echo rk_icon( 'chevron-down' ); // phpcs:ignore ?></button>
	<?php endif; ?>
        </section>
<?php endif; ?>

<?php if ( $faq ) : ?>
        <section class="block faq" data-move>
          <h2 class="b-title"><?php echo esc_html( rk_t( 'Часті питання', 'Частые вопросы' ) ); ?></h2>
	<?php foreach ( $faq as $q ) : ?>
          <div class="qa">
            <button aria-expanded="false"><span><?php echo esc_html( $q[0] ); ?></span><i class="pm" aria-hidden="true"></i></button>
            <div class="ans"><div><?php echo wpautop( esc_html( $q[1] ) ); // phpcs:ignore ?></div></div>
          </div>
	<?php endforeach; ?>
        </section>
<?php endif; ?>
      </div>

      <div class="col col-r">
        <section class="box buy">
          <h1 class="i-title"><?php echo $h1_html; // phpcs:ignore ?></h1>
          <div class="price-row">
<?php if ( $price ) : ?>
            <div class="price"><?php if ( $old && $old > $price ) : ?><s><?php echo esc_html( $fmt( $old ) ); ?></s><?php endif; ?><b><?php echo esc_html( $fmt( $price ) ); ?></b> <?php echo esc_html( rk_t( 'грн', 'грн' ) ); ?> <small><?php echo esc_html( rk_mod( 'card_price_note' ) ); ?></small></div>
<?php else : ?>
            <div class="price ask"><?php echo esc_html( rk_t( 'Ціну уточнюйте', 'Цену уточняйте' ) ); ?></div>
<?php endif; ?>
            <span class="avail <?php echo esc_attr( $avails[ $avail ][1] ); ?>"><?php echo rk_icon( 'in' === $avail ? 'check' : ( 'order' === $avail ? 'clock' : 'x' ) ); // phpcs:ignore ?><?php echo esc_html( $avails[ $avail ][0] ); ?></span>
          </div>
          <div class="buy-btns">
            <button class="b-order" data-callback data-product="<?php echo esc_attr( $name ); ?>"><?php echo rk_icon( 'shopping-cart' ); // phpcs:ignore ?><?php echo esc_html( rk_t( 'Замовити', 'Заказать' ) ); ?></button>
<?php if ( rk_mod( 'telegram' ) ) : ?>
            <a class="b-tg" href="<?php echo esc_url( rk_mod( 'telegram' ) ); ?>" target="_blank" rel="noopener"><?php echo rk_icon( 'send' ); // phpcs:ignore ?>Telegram</a>
<?php endif; ?>
<?php if ( $tel ) : ?>
            <a class="b-tel" href="tel:<?php echo esc_attr( $tel ); ?>"><?php echo rk_icon( 'phone' ); // phpcs:ignore ?><?php echo esc_html( rk_mod( 'card_phone' ) ); ?></a>
<?php endif; ?>
          </div>
<?php if ( $adv ) : ?>
          <ul class="adv">
	<?php foreach ( $adv as $a ) : ?>
            <li><?php echo rk_icon( 'circle-check' ); // phpcs:ignore ?><div><b><?php echo esc_html( $a[0] ); ?></b><?php echo $a[1] ? '<span>' . esc_html( $a[1] ) . '</span>' : ''; ?></div></li>
	<?php endforeach; ?>
          </ul>
<?php endif; ?>
<?php if ( $conds ) : ?>
          <div class="conds n<?php echo count( $conds ); ?>">
	<?php foreach ( $conds as $c ) : ?>
            <div class="cond"><h3><?php echo rk_icon( $c[1] ); // phpcs:ignore ?><?php echo esc_html( $c[0] ); ?></h3><p><?php echo rk_br( $c[2] ); // phpcs:ignore ?></p></div>
	<?php endforeach; ?>
          </div>
<?php endif; ?>
        </section>

<?php if ( $desc || $videos || $files ) : ?>
        <section class="box tabs" data-move id="tabs">
          <div class="tab-heads" role="tablist">
	<?php
	$first = true;
	foreach ( array(
		'desc'  => array( rk_t( 'Опис', 'Описание' ), (bool) $desc ),
		'video' => array( rk_t( 'Відео', 'Видео' ), (bool) $videos ),
		'files' => array( rk_t( 'Файли', 'Файлы' ), (bool) $files ),
	) as $k => $t ) :
		if ( ! $t[1] ) {
			continue;
		}
		?>
            <button role="tab" data-tab="<?php echo esc_attr( $k ); ?>" aria-selected="<?php echo $first ? 'true' : 'false'; ?>"<?php echo $first ? ' class="on"' : ''; ?>><?php echo esc_html( $t[0] ); ?></button>
		<?php
		$first = false;
	endforeach;
	?>
          </div>
	<?php $first = true; ?>
	<?php if ( $desc ) : ?>
          <div class="tab-pane on" data-pane="desc" role="tabpanel">
            <div class="desc clamp"><?php echo $desc; // phpcs:ignore -- post content, filtered by WordPress. ?></div>
            <button class="link-more" data-expand data-less="<?php echo esc_attr( rk_t( 'Згорнути', 'Свернуть' ) ); ?>" hidden><span><?php echo esc_html( rk_t( 'Розгорнути', 'Развернуть' ) ); ?></span><?php echo rk_icon( 'chevron-down' ); // phpcs:ignore ?></button>
          </div>
		<?php $first = false; ?>
	<?php endif; ?>
	<?php if ( $videos ) : ?>
          <div class="tab-pane<?php echo $first ? ' on' : ''; ?>" data-pane="video" role="tabpanel">
		<?php foreach ( $videos as $v ) : ?>
            <button class="yt" data-yt="<?php echo esc_attr( $v ); ?>" aria-label="<?php echo esc_attr( rk_t( 'Дивитися відео', 'Смотреть видео' ) ); ?>"><img src="https://i.ytimg.com/vi/<?php echo esc_attr( $v ); ?>/hqdefault.jpg" alt="<?php echo esc_attr( rk_t( 'Відео: ', 'Видео: ' ) . $name ); ?>" loading="lazy"><span class="play"><svg viewBox="0 0 68 48" width="60" height="42"><path d="M66.5 7.7A8.5 8.5 0 0 0 60.5 1.7C55.2.3 34 .3 34 .3s-21.2 0-26.5 1.4A8.5 8.5 0 0 0 1.5 7.7C.1 13 .1 24 .1 24s0 11 1.4 16.3a8.5 8.5 0 0 0 6 6C12.8 47.7 34 47.7 34 47.7s21.2 0 26.5-1.4a8.5 8.5 0 0 0 6-6C67.9 35 67.9 24 67.9 24s0-11-1.4-16.3z" fill="#f00"/><path d="M45 24 27 14v20" fill="#fff"/></svg></span></button>
		<?php endforeach; ?>
          </div>
		<?php $first = false; ?>
	<?php endif; ?>
	<?php if ( $files ) : ?>
          <div class="tab-pane<?php echo $first ? ' on' : ''; ?>" data-pane="files" role="tabpanel">
            <ul class="files">
		<?php foreach ( $files as $f ) : ?>
              <li><a href="<?php echo esc_url( $f[0] ); ?>" target="_blank" rel="noopener"><span class="ext"><?php echo esc_html( $f[3] ? $f[3] : 'FILE' ); ?></span><span><b><?php echo esc_html( $f[1] ); ?></b><?php echo $f[2] ? '<small>' . esc_html( $f[2] ) . '</small>' : ''; ?></span><?php echo rk_icon( 'download' ); // phpcs:ignore ?></a></li>
		<?php endforeach; ?>
            </ul>
          </div>
	<?php endif; ?>
        </section>
<?php endif; ?>

        <section class="box reviews-box" data-move id="reviews">
          <h2 class="b-title"><?php echo esc_html( rk_t( 'Відгуки', 'Отзывы' ) ); ?><?php echo $reviews ? ' <small>(' . count( $reviews ) . ')</small>' : ''; ?></h2>
<?php foreach ( $reviews as $r ) : ?>
<?php $stars = (int) get_comment_meta( $r->comment_ID, 'rk_rating', true ); ?>
          <div class="review">
            <div class="r-head"><b><?php echo esc_html( $r->comment_author ); ?></b><span class="stars s<?php echo (int) $stars; ?>" aria-label="<?php echo esc_attr( $stars . '/5' ); ?>"></span><time><?php echo esc_html( mysql2date( 'd.m.Y', $r->comment_date ) ); ?></time></div>
            <?php echo wpautop( esc_html( $r->comment_content ) ); // phpcs:ignore ?>
          </div>
<?php endforeach; ?>
          <form class="review-form" novalidate>
            <input name="name" placeholder="<?php echo esc_attr( rk_t( "Ім'я", 'Имя' ) ); ?>" aria-label="<?php echo esc_attr( rk_t( "Ім'я", 'Имя' ) ); ?>" required autocomplete="name">
            <input name="email" type="email" placeholder="<?php echo esc_attr( rk_t( 'Електронна пошта', 'Электронная почта' ) ); ?>" aria-label="E-mail" required autocomplete="email">
            <textarea name="text" placeholder="<?php echo esc_attr( rk_t( 'Ваш відгук', 'Ваш отзыв' ) ); ?>" aria-label="<?php echo esc_attr( rk_t( 'Ваш відгук', 'Ваш отзыв' ) ); ?>" required></textarea>
            <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
            <input type="hidden" name="post_id" value="<?php echo (int) $pid; ?>">
            <div class="rf-bottom">
              <fieldset class="rate" aria-label="<?php echo esc_attr( rk_t( 'Оцінка', 'Оценка' ) ); ?>">
<?php for ( $s = 5; $s >= 1; $s-- ) : ?>
                <input type="radio" id="rate<?php echo (int) $s; ?>" name="rating" value="<?php echo (int) $s; ?>"<?php checked( 5, $s ); ?>><label for="rate<?php echo (int) $s; ?>" title="<?php echo (int) $s; ?>">★</label>
<?php endfor; ?>
              </fieldset>
              <button class="send" type="submit"><?php echo esc_html( rk_t( 'Надіслати', 'Отправить' ) ); ?></button>
            </div>
            <div class="ok" role="status"></div><div class="err" role="alert"></div>
          </form>
        </section>
      </div>
    </div>
    <div class="item-wide" id="itemWide"></div>

<?php if ( $related ) : ?>
    <section class="related">
      <h2 class="b-title"><?php echo esc_html( rk_mod( 'card_related' ) ); ?></h2>
      <div class="car" data-car>
        <button class="arr prev" aria-label="<?php echo esc_attr( rk_t( 'Назад', 'Назад' ) ); ?>"><?php echo rk_icon( 'chevron-left' ); // phpcs:ignore ?></button>
        <div class="track">
	<?php
	foreach ( $related as $rp ) :
		$rd = rk_item_data( $rp->ID );
		?>
          <a class="rel" href="<?php echo esc_url( rk_item_url( $rp ) ); ?>">
            <span class="rel-top"><?php if ( ! empty( $rd['brand'] ) ) : ?><span class="rel-brand"><?php echo esc_html( $rd['brand'] ); ?></span><?php endif; ?><?php if ( ! empty( $rd['model'] ) ) : ?><b class="rel-model"><?php echo esc_html( $rd['model'] ); ?></b><?php endif; ?><?php if ( ! empty( $rd['short'] ) ) : ?><span class="rel-short"><?php echo esc_html( $rd['short'] ); ?></span><?php endif; ?></span>
			<?php if ( has_post_thumbnail( $rp ) ) : ?><img src="<?php echo esc_url( get_the_post_thumbnail_url( $rp, 'medium' ) ); ?>" alt="<?php echo esc_attr( rk_alt( get_post_thumbnail_id( $rp ), rk_item_title( $rp ) ) ); ?>" loading="lazy"><?php endif; ?>
            <span class="rel-name"><?php echo esc_html( rk_item_title( $rp ) ); ?></span>
          </a>
	<?php endforeach; ?>
        </div>
        <button class="arr next" aria-label="<?php echo esc_attr( rk_t( 'Далі', 'Далее' ) ); ?>"><?php echo rk_icon( 'chevron-right' ); // phpcs:ignore ?></button>
      </div>
    </section>
<?php endif; ?>
  </div>
</main>

<div class="lightbox" id="lightbox" hidden>
  <button class="lb-x" aria-label="<?php echo esc_attr( rk_t( 'Закрити', 'Закрыть' ) ); ?>"><?php echo rk_icon( 'x' ); // phpcs:ignore ?></button>
  <button class="lb-prev" aria-label="<?php echo esc_attr( rk_t( 'Попереднє фото', 'Предыдущее фото' ) ); ?>"><?php echo rk_icon( 'chevron-left' ); // phpcs:ignore ?></button>
  <img alt="<?php echo esc_attr( $name ); ?>">
  <button class="lb-next" aria-label="<?php echo esc_attr( rk_t( 'Наступне фото', 'Следующее фото' ) ); ?>"><?php echo rk_icon( 'chevron-right' ); // phpcs:ignore ?></button>
</div>
<?php
get_footer();
