<?php
/**
 * Home page (by the client's mockups "Главная 1" and "Главная 2").
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();

$feat_svg = array(
	1 => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><circle cx="26" cy="26" r="17"/><path d="M15 22a12 12 0 0 1 9-8"/><path d="M38.5 38.5 56 56" stroke-width="5"/></svg>',
	2 => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M10 54 34 30"/><path d="M40 8a10 10 0 0 0-8 14l-4 4 10 10 4-4a10 10 0 0 0 14-8l-6 2-6-6 2-6z"/><path d="M8 12l6-4 26 26-4 4L10 18z"/><path d="M36 40l14 14a4 4 0 0 0 6-6L42 34"/></svg>',
	3 => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linejoin="round"><circle cx="32" cy="32" r="25"/><circle cx="32" cy="32" r="17"/><circle cx="32" cy="32" r="7"/><path d="M32 7v8M32 49v8M7 32h8M49 32h8"/></svg>',
	4 => '<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M14 22c-4 4-3 12 6 22s18 12 22 8l4-4-8-8-5 4c-3-1-9-7-10-10l4-5-8-8z"/><circle cx="44" cy="18" r="12"/><path d="M44 11v8M44 24v.5"/></svg>',
);

$video = trim( (string) rk_mod( 'heli_video' ) );
if ( preg_match( '~(?:v=|youtu\.be/|embed/|shorts/)([A-Za-z0-9_-]{11})~', $video, $mm ) ) {
	$video = $mm[1];
}
$video = preg_match( '/^[A-Za-z0-9_-]{11}$/', $video ) ? $video : '';
?>
<main id="top">

<section class="hero" id="hero" aria-roledescription="carousel">
<?php
$n = 0;
for ( $i = 1; $i <= 5; $i++ ) :
	$title = rk_mod( "hero_{$i}_title" );
	if ( '' === trim( $title ) ) {
		continue;
	}
	$img = rk_mod( "hero_{$i}_img" );
	?>
  <div class="slide<?php echo 0 === $n ? ' on' : ''; ?>" role="group" aria-label="<?php echo esc_attr( ( $n + 1 ) ); ?>">
    <img class="bg" src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( '' !== trim( rk_mod( "hero_{$i}_alt" ) ) ? rk_mod( "hero_{$i}_alt" ) : wp_strip_all_tags( $title ) ); ?>" width="1856" height="576"<?php echo 0 === $n ? ' fetchpriority="high"' : ' loading="lazy"'; ?>>
    <div class="wrap txt">
      <?php echo 0 === $n ? '<h1>' : '<h2>'; ?><?php echo rk_br( $title ); // phpcs:ignore ?><?php echo 0 === $n ? '</h1>' : '</h2>'; ?>
      <p><?php echo esc_html( rk_mod( "hero_{$i}_text" ) ); ?></p>
	<?php if ( rk_mod( "hero_{$i}_btn" ) ) : ?>
      <a class="btn-red" href="<?php echo esc_url( rk_href( rk_mod( "hero_{$i}_url" ) ) ); ?>"><?php echo esc_html( rk_mod( "hero_{$i}_btn" ) ); ?></a>
	<?php endif; ?>
    </div>
  </div>
	<?php
	++$n;
endfor;
?>
  <button class="arr prev" aria-label="<?php echo esc_attr( rk_t( 'Попередній слайд', 'Предыдущий слайд' ) ); ?>"><?php echo rk_icon( 'chevron-left' ); // phpcs:ignore ?></button>
  <button class="arr next" aria-label="<?php echo esc_attr( rk_t( 'Наступний слайд', 'Следующий слайд' ) ); ?>"><?php echo rk_icon( 'chevron-right' ); // phpcs:ignore ?></button>
  <div class="dashes"></div>
</section>

<section class="features">
  <div class="wrap feat-grid">
<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
    <a class="feat" href="<?php echo esc_url( rk_href( rk_mod( "feat_{$i}_url" ) ) ); ?>"<?php echo '#form' === rk_mod( "feat_{$i}_url" ) ? ' data-callback' : ''; ?>>
      <span class="fi"><?php echo $feat_svg[ $i ]; // phpcs:ignore -- static markup. ?></span>
      <span><b><?php echo esc_html( rk_mod( "feat_{$i}_title" ) ); ?></b><small><?php echo esc_html( rk_mod( "feat_{$i}_text" ) ); ?></small></span>
    </a>
<?php endfor; ?>
  </div>
</section>

<section class="heli grey">
  <div class="wrap">
    <h2 class="title"><?php echo esc_html( rk_mod( 'heli_title' ) ); ?></h2>
    <div class="heli-grid">
      <div class="heli-left">
<?php if ( $video ) : ?>
        <button class="yt" data-yt="<?php echo esc_attr( $video ); ?>" aria-label="<?php echo esc_attr( rk_t( 'Дивитися відео', 'Смотреть видео' ) ); ?>">
          <img src="https://i.ytimg.com/vi/<?php echo esc_attr( $video ); ?>/hqdefault.jpg" alt="<?php echo esc_attr( rk_mod( 'heli_video_alt' ) ); ?>" loading="lazy">
          <span class="play"><svg viewBox="0 0 68 48" width="68" height="48"><path d="M66.5 7.7A8.5 8.5 0 0 0 60.5 1.7C55.2.3 34 .3 34 .3s-21.2 0-26.5 1.4A8.5 8.5 0 0 0 1.5 7.7C.1 13 .1 24 .1 24s0 11 1.4 16.3a8.5 8.5 0 0 0 6 6C12.8 47.7 34 47.7 34 47.7s21.2 0 26.5-1.4a8.5 8.5 0 0 0 6-6C67.9 35 67.9 24 67.9 24s0-11-1.4-16.3z" fill="#f00"/><path d="M45 24 27 14v20" fill="#fff"/></svg></span>
        </button>
<?php endif; ?>
        <p class="heli-text"><?php echo esc_html( rk_mod( 'heli_text' ) ); ?></p>
      </div>
      <div class="heli-right">
<?php foreach ( array( 'b1', 'b2' ) as $b ) : ?>
        <a class="banner" href="<?php echo esc_url( rk_href( rk_mod( "heli_{$b}_url" ) ) ); ?>">
          <img src="<?php echo esc_url( rk_mod( "heli_{$b}_img" ) ); ?>" alt="<?php echo esc_attr( rk_mod( "heli_{$b}_alt" ) ); ?>" width="800" height="380" loading="lazy">
          <span class="b-txt"><h3><?php echo esc_html( rk_mod( "heli_{$b}_title" ) ); ?></h3><span class="btn-line"><?php echo esc_html( rk_mod( "heli_{$b}_btn" ) ); ?></span></span>
        </a>
<?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php
// «Асортимент складської техніки HELI»: categories straight from the catalog (client remarks 02.12, point 4).
$as_cats = rk_home_cats();
if ( $as_cats ) :
	?>
<section class="assort">
  <div class="wrap">
    <h2 class="title"><?php echo esc_html( rk_mod( 'as_title' ) ); ?></h2>
    <div class="car as-car" data-car>
      <button class="arr prev" aria-label="<?php echo esc_attr( rk_t( 'Назад', 'Назад' ) ); ?>"><?php echo rk_icon( 'chevron-left' ); // phpcs:ignore ?></button>
      <div class="track">
	<?php foreach ( $as_cats as $c ) : ?>
        <a class="as-item" href="<?php echo esc_url( $c['url'] ); ?>"><span class="as-pic"><?php if ( $c['img'] ) : ?><img src="<?php echo esc_url( $c['img'] ); ?>" alt="<?php echo esc_attr( $c['alt'] ); ?>" loading="lazy"><?php endif; ?></span><span class="as-n"><?php echo esc_html( $c['name'] ); ?></span></a>
	<?php endforeach; ?>
      </div>
      <button class="arr next" aria-label="<?php echo esc_attr( rk_t( 'Далі', 'Далее' ) ); ?>"><?php echo rk_icon( 'chevron-right' ); // phpcs:ignore ?></button>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="cats" id="catalog">
  <div class="wrap cat-grid">
<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
<?php
	$t = rk_mod( "cat_{$i}_title" );
	if ( '' === trim( $t ) ) {
		continue;
	}
	$u = rk_href( rk_mod( "cat_{$i}_url" ) );
	?>
    <article class="cat<?php echo $i <= 2 ? ' big' : ''; ?>">
      <h3><a href="<?php echo esc_url( $u ); ?>"><?php echo esc_html( $t ); ?></a></h3>
      <a class="cat-img" href="<?php echo esc_url( $u ); ?>" tabindex="-1"><img src="<?php echo esc_url( rk_mod( "cat_{$i}_img" ) ); ?>" alt="<?php echo esc_attr( $t ); ?>" loading="lazy"><span class="hov"><span><?php echo esc_html( rk_mod( 'cat_hover' ) ); ?></span></span></a>
      <p><?php echo esc_html( rk_mod( "cat_{$i}_text" ) ); ?></p>
      <a class="more" href="<?php echo esc_url( $u ); ?>"><?php echo esc_html( rk_mod( 'cat_more' ) ); ?></a>
    </article>
<?php endfor; ?>
  </div>
</section>

<?php
// «Новинки техніки HELI»: products straight from the catalog (client remarks 02.12, point 5).
$news = rk_news_items();
// Thin line icons, stroke #777: weight with «KG» and a two-way vertical arrow.
$ico_kg = '<svg class="ic" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"><circle cx="12" cy="5.2" r="2.2"/><path d="M7.2 8.6h9.6l3 12.2H4.2z"/><text x="12" y="18.1" text-anchor="middle" font-family="Arial,sans-serif" font-size="5.6" font-weight="700" fill="currentColor" stroke="none">KG</text></svg>';
$ico_up = '<svg class="ic" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.5v19M8.2 6.3 12 2.5l3.8 3.8M8.2 17.7 12 21.5l3.8-3.8"/></svg>';
?>
<section class="news grey">
  <div class="wrap">
<?php if ( $news ) : ?>
    <h2 class="title"><?php echo esc_html( rk_mod( 'news_title' ) ); ?></h2>
    <div class="car nw-car" data-car>
      <button class="arr prev" aria-label="<?php echo esc_attr( rk_t( 'Назад', 'Назад' ) ); ?>"><?php echo rk_icon( 'chevron-left' ); // phpcs:ignore ?></button>
      <div class="track">
	<?php
	foreach ( $news as $p ) :
		$d      = rk_item_data( $p->ID );
		$c      = rk_card( $p );
		$name   = '' !== $c['kind'] ? $c['kind'] : rk_item_title( $p );
		$series = ! empty( $d['series'] ) ? $d['series'] : ( isset( $d['model'] ) ? $d['model'] : '' );
		$ser    = '' !== $series ? rk_t( 'Серія', 'Серия' ) . ' ' . $series : '';
		$tag    = isset( $d['tag'] ) ? trim( $d['tag'] ) : '';
		$link   = rk_item_url( $p );
		$tid    = (int) get_post_thumbnail_id( $p );
		$img    = $tid ? wp_get_attachment_image_url( $tid, 'medium_large' ) : '';
		$model  = trim( $name . ' ' . $ser );
		?>
        <article class="nw">
          <div class="badges"><?php if ( $c['badge'] ) : ?><span class="badge <?php echo esc_attr( $c['cls'] ); ?>"><?php echo esc_html( $c['badge'] ); ?></span><?php endif; ?><?php if ( '' !== $tag ) : ?><span class="tag<?php echo false !== stripos( $tag, 'li' ) ? ' li' : ''; ?>"><?php echo esc_html( $tag ); ?></span><?php endif; ?></div>
          <a class="nw-pic" href="<?php echo esc_url( $link ); ?>" tabindex="-1"><?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( rk_alt( $tid, $model ) ); ?>" loading="lazy"><?php endif; ?></a>
          <h3><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $name ); ?></a></h3>
		<?php if ( '' !== $ser ) : ?><div class="ser"><?php echo esc_html( $ser ); ?></div><?php endif; ?>
          <div class="spec">
		<?php if ( $c['cap'] ) : ?><span title="<?php echo esc_attr( rk_t( 'Вантажопідйомність', 'Грузоподъемность' ) ); ?>"><?php echo $ico_kg; // phpcs:ignore ?><?php echo esc_html( $c['cap'] ); ?></span><?php endif; ?>
		<?php if ( $c['lift'] ) : ?><span title="<?php echo esc_attr( rk_t( 'Висота підйому', 'Высота подъема' ) ); ?>"><?php echo $ico_up; // phpcs:ignore ?><?php echo esc_html( $c['lift'] ); ?></span><?php endif; ?>
          </div>
          <div class="nw-price"><?php echo '' !== (string) ( isset( $d['price'] ) ? $d['price'] : '' ) ? esc_html( rk_price_fmt( $d['price'] ) ) . ' <small>' . esc_html( rk_t( 'грн', 'грн' ) ) . '</small>' : '<span class="ask">' . esc_html( rk_t( 'Ціну уточнюйте', 'Цену уточняйте' ) ) . '</span>'; ?></div>
          <button class="nw-buy" type="button" data-callback data-product="<?php echo esc_attr( $model ); ?>"><?php echo esc_html( rk_mod( 'news_buy' ) ); ?></button>
        </article>
	<?php endforeach; ?>
      </div>
      <button class="arr next" aria-label="<?php echo esc_attr( rk_t( 'Далі', 'Далее' ) ); ?>"><?php echo rk_icon( 'chevron-right' ); // phpcs:ignore ?></button>
    </div>
<?php endif; ?>

    <h2 class="title why-t"><?php echo esc_html( rk_mod( 'why_title' ) ); ?></h2>
    <ul class="why">
<?php
for ( $i = 1; $i <= 8; $i++ ) :
	$t = rk_mod( "why_{$i}" );
	if ( '' !== trim( $t ) ) :
		?>
      <li><?php echo esc_html( $t ); ?></li>
		<?php
	endif;
endfor;
?>
    </ul>
  </div>

  <div class="clients">
    <div class="wrap">
      <h2 class="title"><?php echo esc_html( rk_mod( 'clients_title' ) ); ?></h2>
<?php
$clients = rk_client_logos();
if ( $clients ) :
	?>
      <div class="car cl-car" data-car data-auto="3500">
        <button class="arr prev" aria-label="<?php echo esc_attr( rk_t( 'Назад', 'Назад' ) ); ?>"><?php echo rk_icon( 'chevron-left' ); // phpcs:ignore ?></button>
        <div class="track">
	<?php
	foreach ( $clients as $cl ) :
		$cname = 'ru' === rk_lang() && ! empty( $cl['name_ru'] ) ? $cl['name_ru'] : ( isset( $cl['name'] ) ? $cl['name'] : '' );
		$src   = wp_get_attachment_image_url( (int) $cl['img'], 'medium' );
		if ( ! $src ) {
			continue;
		}
		$alt  = rk_alt( (int) $cl['img'], rk_t( 'Логотип клієнта ', 'Логотип клиента ' ) . $cname . ' — ' . rk_t( 'партнер ROKLA24', 'партнер ROKLA24' ) );
		$logo = '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy">';
		?>
          <div class="lg"><?php echo ! empty( $cl['link'] ) ? '<a href="' . esc_url( rk_href( $cl['link'] ) ) . '" target="_blank" rel="noopener">' . $logo . '</a>' : $logo; // phpcs:ignore ?></div>
	<?php endforeach; ?>
        </div>
        <button class="arr next" aria-label="<?php echo esc_attr( rk_t( 'Далі', 'Далее' ) ); ?>"><?php echo rk_icon( 'chevron-right' ); // phpcs:ignore ?></button>
      </div>
<?php endif; ?>
    </div>
  </div>
</section>

<?php
$reviews = get_posts(
	array(
		'post_type'      => 'rk_review',
		'posts_per_page' => 8,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
	)
);
if ( $reviews ) :
	?>
<section class="reviews">
  <div class="wrap">
    <h2 class="title"><?php echo esc_html( rk_mod( 'reviews_title' ) ); ?></h2>
    <div class="car rv-car" data-car>
      <button class="arr prev" aria-label="<?php echo esc_attr( rk_t( 'Назад', 'Назад' ) ); ?>"><?php echo rk_icon( 'chevron-left' ); // phpcs:ignore ?></button>
      <div class="track">
	<?php
	foreach ( $reviews as $r ) :
		$tid    = (int) get_post_thumbnail_id( $r );
		$img    = $tid ? wp_get_attachment_image_url( $tid, 'medium_large' ) : '';
		$rname  = rk_ptitle( $r );
		$person = 'ru' === rk_lang() && rk_meta( $r->ID, 'person_ru' ) ? rk_meta( $r->ID, 'person_ru' ) : rk_meta( $r->ID, 'person' );
		?>
        <article class="rv">
          <h3><?php echo esc_html( $rname ); ?></h3>
		<?php if ( $person ) : ?><div class="who"><?php echo esc_html( $person ); ?></div><?php endif; ?>
          <div class="date"><?php echo esc_html( rk_meta( $r->ID, 'date' ) ); ?></div>
          <div class="rv-text"><?php echo wpautop( esc_html( rk_ptext( $r ) ) ); // phpcs:ignore ?></div>
		<?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( rk_alt( $tid, rk_t( 'Відгук клієнта ', 'Отзыв клиента ' ) . $rname . rk_t( ' про складську техніку ROKLA24', ' о складской технике ROKLA24' ) ) ); ?>" loading="lazy"><?php endif; ?>
        </article>
	<?php endforeach; ?>
      </div>
      <button class="arr next" aria-label="<?php echo esc_attr( rk_t( 'Далі', 'Далее' ) ); ?>"><?php echo rk_icon( 'chevron-right' ); // phpcs:ignore ?></button>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="nums">
  <picture class="nums-bg">
	<?php if ( '' !== trim( (string) rk_mod( 'nums_bg_m' ) ) ) : ?><source media="(max-width:767px)" srcset="<?php echo esc_url( rk_mod( 'nums_bg_m' ) ); ?>"><?php endif; ?>
    <img src="<?php echo esc_url( rk_mod( 'nums_bg' ) ); ?>" alt="<?php echo esc_attr( rk_mod( 'nums_alt' ) ); ?>" width="2626" height="400" loading="lazy">
  </picture>
  <div class="wrap num-row">
<?php
for ( $i = 1; $i <= 6; $i++ ) :
	$v = rk_mod( "num_{$i}_value" );
	if ( '' === trim( $v ) ) {
		continue;
	}
	?>
    <div class="num"><b<?php echo 1 === $i ? ' class="brand"' : ''; ?>><?php echo 1 === $i && 'ROKLA24' === $v ? 'ROKLA<em>24</em>' : esc_html( $v ); ?></b><span><?php echo rk_br( rk_mod( "num_{$i}_label" ) ); // phpcs:ignore ?></span></div>
<?php endfor; ?>
  </div>
</section>

<section class="service" id="service">
  <div class="wrap svc-grid">
    <div>
      <h2 class="h2"><?php echo esc_html( rk_mod( 'svc_title' ) ); ?></h2>
      <a class="svc-banner" href="<?php echo esc_url( rk_href( rk_mod( 'svc_url' ) ) ); ?>">
        <img src="<?php echo esc_url( rk_mod( 'svc_img' ) ); ?>" alt="<?php echo esc_attr( rk_mod( 'svc_alt' ) ); ?>" loading="lazy">
        <span class="b-txt"><b><?php echo rk_br( rk_mod( 'svc_banner' ) ); // phpcs:ignore ?></b><span class="btn-line"><?php echo esc_html( rk_mod( 'svc_btn' ) ); ?></span></span>
      </a>
      <div class="svc-text"><?php echo wpautop( esc_html( rk_mod( 'svc_text' ) ) ); // phpcs:ignore ?></div>
    </div>
    <div class="form" id="form">
      <h2 class="h2"><?php echo esc_html( rk_mod( 'form_title' ) ); ?></h2>
      <p class="lead"><?php echo esc_html( rk_mod( 'form_lead' ) ); ?></p>
      <form class="lead-form" novalidate>
        <input name="name" placeholder="<?php echo esc_attr( rk_t( "Ім'я", 'Имя' ) ); ?>" aria-label="<?php echo esc_attr( rk_t( "Ім'я", 'Имя' ) ); ?>" required autocomplete="name">
        <input name="phone" type="tel" placeholder="<?php echo esc_attr( rk_t( 'Телефон', 'Телефон' ) ); ?>" aria-label="<?php echo esc_attr( rk_t( 'Телефон', 'Телефон' ) ); ?>" required autocomplete="tel">
        <input name="city" placeholder="<?php echo esc_attr( rk_t( 'Місто', 'Город' ) ); ?>" aria-label="<?php echo esc_attr( rk_t( 'Місто', 'Город' ) ); ?>" autocomplete="address-level2">
        <input name="email" type="email" placeholder="E-mail" aria-label="E-mail" autocomplete="email">
        <textarea name="msg" placeholder="<?php echo esc_attr( rk_t( 'Ваше питання', 'Ваш вопрос' ) ); ?>" aria-label="<?php echo esc_attr( rk_t( 'Ваше питання', 'Ваш вопрос' ) ); ?>"></textarea>
        <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
        <button class="btn-red send" type="submit"><?php echo esc_html( rk_t( 'Відправити', 'Отправить' ) ); ?></button>
        <div class="ok" role="status"></div>
        <div class="err" role="alert"></div>
      </form>
    </div>
  </div>
</section>

<?php $cities = rk_cities(); ?>
<section class="contacts grey" id="contacts">
  <div class="wrap">
    <h2 class="h2"><?php echo esc_html( rk_mod( 'contacts_title' ) ); ?></h2>
<?php if ( $cities ) : ?>
    <div class="cities" role="tablist">
	<?php foreach ( $cities as $k => $c ) : ?>
      <button class="city<?php echo 0 === $k ? ' on' : ''; ?>" role="tab" aria-selected="<?php echo 0 === $k ? 'true' : 'false'; ?>" data-q="<?php echo esc_attr( $c['q'] ); ?>"><b><?php echo esc_html( $c['city'] ); ?></b><?php echo $c['phone'] ? esc_html( rk_mod( 'tel_word' ) . ' ' . $c['phone'] ) : ''; ?></button>
	<?php endforeach; ?>
    </div>
    <div class="map"><iframe id="map" title="<?php echo esc_attr( rk_t( 'Карта', 'Карта' ) ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" data-hl="<?php echo esc_attr( rk_lang() ); ?>" src="<?php echo esc_url( rk_map_url( $cities[0]['q'] ) ); ?>"></iframe></div>
<?php endif; ?>
  </div>
</section>

</main>
<?php
get_footer();
