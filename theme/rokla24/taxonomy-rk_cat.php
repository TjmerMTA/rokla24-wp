<?php
/**
 * Category page (mockup «Раздел Штабелеры»): banner, all products (1 / 2 / 3 in a row) with full-width blocks 1–3
 * between them, full-width commercial SEO block with the form, «Нам довіряють», information blocks, FAQ.
 * Every block comes from the category screen in the admin; an empty block is not shown.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$term = get_queried_object();
$d    = rk_cat_page( $term );
$g    = function ( $k, $def = '' ) use ( $d ) {
	return isset( $d[ $k ] ) && '' !== $d[ $k ] ? $d[ $k ] : $def;
};
$img  = function ( $id, $size = 'large' ) {
	return $id ? wp_get_attachment_image_url( (int) $id, $size ) : '';
};
$lines = function ( $s ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $s ) ), 'strlen' ) );
};
$name = rk_term_name( $term );

// Products of the category (owner's order).
$items = array();
while ( have_posts() ) {
	the_post();
	$items[] = get_post();
}
wp_reset_postdata();

// Blocks 1–3 and where they go.
$blocks = array();
foreach ( array( 'b1', 'b2', 'b3' ) as $k ) {
	if ( '1' !== $g( $k . '_on', '1' ) || '' === rk_tr( $d, $k . '_t' ) ) {
		continue;
	}
	$after = (int) $g( $k . '_after', 0 );
	if ( $after <= 0 || $after > count( $items ) ) {
		$after = count( $items );
	}
	$blocks[ $after ][] = $k;
}

/**
 * One horizontal block (1 — advantages, 2 — service, 3 — see also): a band across the whole screen on a grey
 * background, the content inside the page width; the photo runs out to the left edge of the screen.
 */
$hblock = function ( $k ) use ( $d, $g, $img, $lines ) {
	$pic = $img( $g( $k . '_img' ), 'medium_large' );
	echo '<section class="hb hb-' . esc_attr( $k ) . '"><div class="wrap hb-in">';
	echo '<div class="hb-pic">' . ( $pic ? '<img src="' . esc_url( $pic ) . '" alt="' . esc_attr( rk_alt( (int) $g( $k . '_img' ), rk_tr( $d, $k . '_t' ) ) ) . '" loading="lazy">' : '' ) . '</div>';
	if ( 'b1' === $k ) {
		echo '<div class="hb-main"><h2 class="hb-t">' . esc_html( rk_tr( $d, 'b1_t' ) ) . '</h2><ul class="ticks">';
		foreach ( $lines( rk_tr( $d, 'b1_list' ) ) as $li ) {
			echo '<li>' . rk_icon( 'check' ) . esc_html( $li ) . '</li>'; // phpcs:ignore
		}
		echo '</ul></div>';
		if ( '' !== rk_tr( $d, 'b1_big' ) || '' !== rk_tr( $d, 'b1_sub' ) ) {
			echo '<div class="hb-red">' . ( $g( 'b1_ic' ) ? '<span class="hb-ic">' . rk_icon( $g( 'b1_ic' ) ) . '</span>' : '' ) . '<div class="hb-red-t"><b>' . esc_html( rk_tr( $d, 'b1_big' ) ) . '</b><span>' . esc_html( rk_tr( $d, 'b1_sub' ) ) . '</span>' . ( '' !== rk_tr( $d, 'b1_note' ) ? '<small>' . rk_br( rk_tr( $d, 'b1_note' ) ) . '</small>' : '' ) . '</div></div>'; // phpcs:ignore
		}
	} elseif ( 'b2' === $k ) {
		echo '<div class="hb-main hb-svc">' . ( $g( 'b2_ic' ) ? '<span class="hb-ic">' . rk_icon( $g( 'b2_ic' ) ) . '</span>' : '' ) . '<div><h2 class="hb-t">' . esc_html( rk_tr( $d, 'b2_t' ) ) . '</h2><p>' . rk_br( rk_tr( $d, 'b2_x' ) ) . '</p></div></div>'; // phpcs:ignore
		if ( '' !== rk_tr( $d, 'b2_btn' ) ) {
			echo '<div class="hb-act"><a class="hb-btn" href="' . esc_url( rk_href( $g( 'b2_link', '/servis/' ) ) ) . '">' . esc_html( rk_tr( $d, 'b2_btn' ) ) . rk_icon( 'chevron-right' ) . '</a></div>'; // phpcs:ignore
		}
	} else {
		echo '<div class="hb-main hb-see"><div class="hb-head"><h2 class="hb-t">' . esc_html( rk_tr( $d, 'b3_t' ) ) . '</h2>' . ( '' !== rk_tr( $d, 'b3_s' ) ? '<span>' . esc_html( rk_tr( $d, 'b3_s' ) ) . '</span>' : '' ) . '</div>';
		echo '<div class="car see-car" data-car><button class="arr prev" type="button" aria-label="' . esc_attr( rk_t( 'Назад', 'Назад' ) ) . '">' . rk_icon( 'chevron-left' ) . '</button><div class="track">'; // phpcs:ignore
		foreach ( (array) $g( 'b3_cats', array() ) as $cid ) {
			$t = get_term( (int) $cid, 'rk_cat' );
			if ( ! $t || is_wp_error( $t ) ) {
				continue;
			}
			$tp  = rk_cat_page( $t );
			$tid = isset( $tp['thumb'] ) ? (int) $tp['thumb'] : 0;
			echo '<a class="see" href="' . esc_url( rk_cat_url( $t ) ) . '">' . ( $tid ? '<img src="' . esc_url( $img( $tid, 'medium' ) ) . '" alt="' . esc_attr( rk_alt( $tid, rk_term_name( $t ) ) ) . '" loading="lazy">' : '<span class="see-ph"></span>' ) . '<b>' . esc_html( rk_term_name( $t ) ) . '</b>' . rk_icon( 'chevron-right' ) . '</a>'; // phpcs:ignore
		}
		echo '</div><button class="arr next" type="button" aria-label="' . esc_attr( rk_t( 'Далі', 'Далее' ) ) . '">' . rk_icon( 'chevron-right' ) . '</button></div></div>'; // phpcs:ignore
	}
	echo '</div></section>';
};
/** A full-width block breaks the product grid: close the grid, show the band, open the grid again. */
$band = function ( $list ) use ( $hblock ) {
	if ( ! $list ) {
		return;
	}
	echo "    </div>\n  </div>\n";
	foreach ( $list as $k ) {
		$hblock( $k );
	}
	echo "  <div class=\"wrap\">\n    <div class=\"c-grid\">\n";
};
?>
<main class="cat-page">
<?php
$hero = $img( $g( 'hero_img' ), 'full' );
$ht   = rk_tr( $d, 'hero_t' );
if ( $hero || '' !== $ht ) :
	?>
  <section class="c-hero"<?php echo $hero ? ' style="background-image:url(' . esc_url( $hero ) . ')"' : ''; ?>>
    <div class="wrap">
	<?php if ( '' !== $ht ) : ?><p class="c-hero-t"><?php echo esc_html( $ht ); ?></p><?php endif; ?>
	<?php if ( '' !== rk_tr( $d, 'hero_btn' ) ) : ?><button class="btn-red c-hero-b" type="button" data-callback><?php echo esc_html( rk_tr( $d, 'hero_btn' ) ); ?></button><?php endif; ?>
    </div>
  </section>
<?php endif; ?>

  <div class="wrap">
    <nav class="crumbs" aria-label="<?php echo esc_attr( rk_t( 'Навігація', 'Навигация' ) ); ?>">
      <a href="<?php echo esc_url( rk_url( home_url( '/' ) ) ); ?>"><?php echo esc_html( rk_t( 'Головна', 'Главная' ) ); ?></a>
<?php
foreach ( array_reverse( get_ancestors( $term->term_id, 'rk_cat', 'taxonomy' ) ) as $pid ) :
	$p = get_term( $pid, 'rk_cat' );
	?>
      <i aria-hidden="true">&gt;</i><a href="<?php echo esc_url( rk_cat_url( $p ) ); ?>"><?php echo esc_html( rk_term_name( $p ) ); ?></a>
<?php endforeach; ?>
      <i aria-hidden="true">&gt;</i><span aria-current="page"><?php echo esc_html( $name ); ?></span>
    </nav>
    <h1 class="c-h1"><?php echo esc_html( rk_cat_seo( $term, 'h1' ) ); ?></h1>

    <div class="c-grid">
<?php if ( ! $items ) : ?>
      <p class="c-empty"><?php echo esc_html( rk_t( 'Товари цієї категорії скоро з’являться. Зателефонуйте нам — підберемо техніку під ваше завдання.', 'Товары этой категории скоро появятся. Позвоните нам — подберем технику под вашу задачу.' ) ); ?></p>
<?php endif; ?>
<?php
foreach ( $items as $i => $item ) :
	$c   = rk_card( $item );
	$url = rk_item_url( $item );
	$tid = get_post_thumbnail_id( $item );
	?>
      <article class="pc">
	<?php if ( '' !== $c['badge'] ) : ?><span class="pc-badge <?php echo esc_attr( $c['cls'] ); ?>"><?php echo esc_html( $c['badge'] ); ?></span><?php endif; ?>
        <a class="pc-pic" href="<?php echo esc_url( $url ); ?>" tabindex="-1" aria-hidden="true"><?php if ( $tid ) : ?><img src="<?php echo esc_url( $img( $tid, 'medium_large' ) ); ?>" alt="<?php echo esc_attr( rk_alt( $tid, rk_item_title( $item ) ) ); ?>" loading="<?php echo $i < 3 ? 'eager' : 'lazy'; ?>"><?php endif; ?></a>
        <h3 class="pc-t"><a href="<?php echo esc_url( $url ); ?>"><?php if ( '' !== $c['kind'] ) : ?><span><?php echo esc_html( $c['kind'] ); ?></span><?php endif; ?><b><?php echo esc_html( $c['name'] ); ?></b></a></h3>
	<?php if ( $c['cap'] || $c['lift'] ) : ?>
        <div class="pc-specs">
		<?php if ( $c['cap'] ) : ?><span title="<?php echo esc_attr( rk_t( 'Вантажопідйомність', 'Грузоподъемность' ) ); ?>"><?php echo rk_icon( 'weight' ); // phpcs:ignore ?><?php echo esc_html( $c['cap'] ); ?></span><?php endif; ?>
		<?php if ( $c['lift'] ) : ?><span title="<?php echo esc_attr( rk_t( 'Висота підйому', 'Высота подъема' ) ); ?>"><?php echo rk_icon( 'move-vertical' ); // phpcs:ignore ?><?php echo esc_html( $c['lift'] ); ?></span><?php endif; ?>
        </div>
	<?php endif; ?>
        <a class="pc-more" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( rk_t( 'Детальніше', 'Подробнее' ) ); ?><?php echo rk_icon( 'chevron-right' ); // phpcs:ignore ?></a>
      </article>
	<?php
	$band( isset( $blocks[ $i + 1 ] ) ? $blocks[ $i + 1 ] : array() );
endforeach;
if ( ! $items ) {
	foreach ( $blocks as $list ) {
		$band( $list );
	}
}
?>
    </div>
  </div>

<?php
$seo_t   = rk_tr( $d, 'seo_t' );
$seo_x   = rk_tr( $d, 'seo_x' );
$form_on = '1' === $g( 'form_on', '1' );
if ( '' !== $seo_t || '' !== $seo_x || $form_on ) :
	$sp = $img( $g( 'seo_img' ), 'large' );
	?>
  <section class="c-buy-band">
    <div class="wrap c-buy<?php echo $form_on ? '' : ' no-form'; ?>">
      <div class="c-buy-l">
	<?php if ( '' !== $seo_t ) : ?><h2 class="c-buy-t"><?php echo esc_html( $seo_t ); ?></h2><?php endif; ?>
	<?php if ( $sp || ! empty( $d['seo_pts'] ) ) : ?>
        <div class="c-buy-pic">
		<?php if ( $sp ) : ?><img src="<?php echo esc_url( $sp ); ?>" alt="<?php echo esc_attr( rk_alt( (int) $g( 'seo_img' ), $seo_t ) ); ?>" loading="lazy"><?php endif; ?>
		<?php if ( ! empty( $d['seo_pts'] ) ) : ?>
          <ul>
			<?php foreach ( $d['seo_pts'] as $pt ) : ?>
            <li><?php echo $pt['ic'] ? rk_icon( $pt['ic'] ) : ''; // phpcs:ignore ?><span><b><?php echo esc_html( rk_tr( $pt, 't' ) ); ?></b><?php echo esc_html( rk_tr( $pt, 'd' ) ); ?></span></li>
			<?php endforeach; ?>
          </ul>
		<?php endif; ?>
        </div>
	<?php endif; ?>
	<?php if ( '' !== $seo_x ) : ?><div class="c-text"><?php echo wp_kses_post( wpautop( do_shortcode( $seo_x ) ) ); ?></div><?php endif; ?>
      </div>
	<?php
	if ( $form_on ) :
		$caps   = $lines( $g( 'form_cap' ) );
		$lifts  = $lines( $g( 'form_lift' ) );
		$cities = $lines( rk_tr( $d, 'form_city' ) );
		$sel    = function ( $field, $label, $opts ) {
			if ( ! $opts ) {
				return;
			}
			echo '<label class="sel"><select name="' . esc_attr( $field ) . '" aria-label="' . esc_attr( $label ) . '"><option value="">' . esc_html( $label ) . '</option>';
			foreach ( $opts as $o ) {
				echo '<option>' . esc_html( $o ) . '</option>';
			}
			echo '</select>' . rk_icon( 'chevron-down' ) . '</label>'; // phpcs:ignore
		};
		?>
      <div class="c-buy-r" id="kp">
        <h3 class="c-form-t"><?php echo esc_html( rk_tr( $d, 'form_t' ) ? rk_tr( $d, 'form_t' ) : rk_t( 'Отримайте комерційну пропозицію', 'Получите коммерческое предложение' ) ); ?></h3>
		<?php if ( '' !== rk_tr( $d, 'form_l' ) ) : ?><p class="c-form-l"><?php echo esc_html( rk_tr( $d, 'form_l' ) ); ?></p><?php endif; ?>
        <form class="lead-form c-form" novalidate>
          <input name="name" placeholder="<?php echo esc_attr( rk_t( 'Ім’я', 'Имя' ) ); ?>" aria-label="<?php echo esc_attr( rk_t( 'Ім’я', 'Имя' ) ); ?>" required autocomplete="name">
          <input name="phone" type="tel" placeholder="<?php echo esc_attr( rk_t( 'Телефон', 'Телефон' ) ); ?>" aria-label="<?php echo esc_attr( rk_t( 'Телефон', 'Телефон' ) ); ?>" required autocomplete="tel">
		<?php
		$sel( 'cap', rk_t( 'Вантажопідйомність (кг)', 'Грузоподъемность (кг)' ), $caps );
		$sel( 'lift', rk_t( 'Висота підйому (мм)', 'Высота подъема (мм)' ), $lifts );
		$sel( 'city', rk_t( 'Місто доставки', 'Город доставки' ), $cities );
		?>
          <textarea name="msg" placeholder="<?php echo esc_attr( rk_t( 'Коментар або додаткові побажання', 'Комментарий или дополнительные пожелания' ) ); ?>" aria-label="<?php echo esc_attr( rk_t( 'Коментар', 'Комментарий' ) ); ?>"></textarea>
          <input type="hidden" name="subj" value="<?php echo esc_attr( rk_t( 'Комерційна пропозиція', 'Коммерческое предложение' ) . ' — ' . $name ); ?>">
          <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
          <button class="btn-red send" type="submit"><?php echo esc_html( rk_t( 'Отримати пропозицію', 'Получить предложение' ) ); ?><?php echo rk_icon( 'chevron-right' ); // phpcs:ignore ?></button>
          <div class="ok" role="status"></div>
          <div class="err" role="alert"></div>
        </form>
      </div>
	<?php endif; ?>
    </div>
  </section>
<?php endif; ?>

<?php
$logos = '1' === $g( 'trust_on', '1' ) ? rk_trust_logos() : array();
if ( $logos ) :
	?>
  <section class="c-trust">
    <div class="wrap">
      <h2 class="title c-trust-t"><?php echo esc_html( rk_t( 'Нам довіряють', 'Нам доверяют' ) ); ?></h2>
      <div class="c-logos" data-logos>
        <div class="c-logos-track">
	<?php
	foreach ( $logos as $l ) :
		$src = $img( $l['img'], 'medium' );
		if ( ! $src ) {
			continue;
		}
		$im = '<img src="' . esc_url( $src ) . '" alt="' . esc_attr( rk_alt( (int) $l['img'], $l['name'] ) ) . '" loading="lazy">';
		if ( $l['link'] ) {
			echo '<a class="logo-i" href="' . esc_url( rk_href( $l['link'] ) ) . '" target="_blank" rel="noopener nofollow">' . $im . '</a>'; // phpcs:ignore
		} else {
			echo '<span class="logo-i">' . $im . '</span>'; // phpcs:ignore
		}
	endforeach;
	?>
        </div>
        <div class="dashes"></div>
      </div>
    </div>
  </section>
<?php endif; ?>

  <div class="wrap">
<?php
$facts = isset( $d['facts'] ) ? (array) $d['facts'] : array();
if ( $facts ) :
	// Rows without a photo join the previous one as extra cards.
	$groups = array();
	foreach ( $facts as $f ) {
		if ( ! empty( $f['img'] ) || ! $groups ) {
			$groups[] = array(
				'img'   => (int) $f['img'],
				'cards' => array( $f ),
			);
		} else {
			$groups[ count( $groups ) - 1 ]['cards'][] = $f;
		}
	}
	?>
    <section class="c-facts">
	<?php if ( '' !== rk_tr( $d, 'facts_t' ) ) : ?><h2 class="c-title c-pill"><?php echo esc_html( rk_tr( $d, 'facts_t' ) ); ?></h2><?php endif; ?>
	<?php
	foreach ( $groups as $n => $gr ) :
		$fp    = $img( $gr['img'], 'large' );
		$multi = count( $gr['cards'] ) > 1;
		?>
      <div class="fact<?php echo 0 === $n % 2 ? ' rev' : ''; ?><?php echo $multi ? ' multi' : ''; ?><?php echo $fp ? '' : ' no-pic'; ?>">
		<?php if ( $fp ) : ?><div class="fact-pic"><img src="<?php echo esc_url( $fp ); ?>" alt="<?php echo esc_attr( rk_alt( $gr['img'], rk_tr( $gr['cards'][0], 't' ) ) ); ?>" loading="lazy"></div><?php endif; ?>
        <div class="fact-txt">
		<?php foreach ( $gr['cards'] as $cd ) : ?>
          <div class="fact-card">
			<?php if ( '' !== rk_tr( $cd, 't' ) ) : ?><h3><?php echo esc_html( rk_tr( $cd, 't' ) ); ?></h3><?php endif; ?>
			<?php echo wp_kses_post( wpautop( rk_tr( $cd, 'x' ) ) ); ?>
          </div>
		<?php endforeach; ?>
        </div>
      </div>
	<?php endforeach; ?>
    </section>
<?php endif; ?>

<?php
$faq = isset( $d['faq'] ) ? (array) $d['faq'] : array();
if ( $faq ) :
	$fq = $img( $g( 'faq_img' ), 'medium_large' );
	?>
    <section class="c-faq">
      <div class="c-faq-l">
        <h2 class="c-title"><?php echo esc_html( rk_tr( $d, 'faq_t' ) ? rk_tr( $d, 'faq_t' ) : rk_t( 'Часті запитання', 'Частые вопросы' ) ); ?></h2>
	<?php if ( $fq ) : ?><img src="<?php echo esc_url( $fq ); ?>" alt="<?php echo esc_attr( rk_alt( (int) $g( 'faq_img' ), $name ) ); ?>" loading="lazy"><?php endif; ?>
      </div>
      <div class="c-faq-r">
	<?php foreach ( $faq as $q ) : ?>
        <div class="qa">
          <button type="button" aria-expanded="false"><span><?php echo esc_html( rk_tr( $q, 'q' ) ); ?></span><i class="pm" aria-hidden="true"></i></button>
          <div class="ans"><div><?php echo wp_kses_post( wpautop( rk_tr( $q, 'a' ) ) ); ?></div></div>
        </div>
	<?php endforeach; ?>
      </div>
    </section>
	<?php
	// FAQ markup for search engines.
	$ld = array();
	foreach ( $faq as $q ) {
		$ld[] = array(
			'@type'          => 'Question',
			'name'           => rk_tr( $q, 'q' ),
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => wp_strip_all_tags( rk_tr( $q, 'a' ) ),
			),
		);
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $ld ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>'; // phpcs:ignore
	?>
<?php endif; ?>
  </div>
</main>
<?php
get_footer();
