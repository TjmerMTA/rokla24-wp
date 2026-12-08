<?php
/**
 * Header: logo, main menu with the catalog mega menu (client mockups 02.12: own layouts for 1200+, 1024–1199,
 * 768–1023 and phones — accordion), phones with call-back, search, language switch, drawer with the rest of the menu.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$rk_nav     = rk_lines( 'nav_main' );
$rk_catalog = rk_lines( 'catalog_list' );
// Catalog menu: lines without sub-items are tiles with a picture, lines with sub-items are the two big blocks.
$rk_tiles  = array_values( array_filter( $rk_catalog, function ( $c ) { return ! $c['children']; } ) );
$rk_groups = array_values( array_filter( $rk_catalog, function ( $c ) { return (bool) $c['children']; } ) );
$rk_brands  = rk_lines( 'brands_list' );
$rk_cities  = rk_cities();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="hdr" id="hdr">
  <div class="wrap hdr-in">
    <a class="logo" href="<?php echo esc_url( rk_url( home_url( '/' ) ) ); ?>" aria-label="ROKLA24"><?php echo rk_logo_html(); // phpcs:ignore ?></a>

    <nav class="nav" aria-label="<?php echo esc_attr( rk_t( 'Головне меню', 'Главное меню' ) ); ?>">
      <ul>
<?php foreach ( $rk_nav as $it ) : ?>
<?php if ( 'mega' === $it['extra'] ) : ?>
        <li class="has-mega">
          <a class="mega-t" href="<?php echo esc_url( rk_href( $it['url'] ) ); ?>" aria-haspopup="true" aria-expanded="false"><?php echo esc_html( $it['title'] ); ?><?php echo rk_icon( 'chevron-down' ); // phpcs:ignore ?></a>
          <div class="mega" role="region" aria-label="<?php echo esc_attr( $it['title'] ); ?>">
            <div class="wrap mega-in">
              <ul class="mega-tiles">
	<?php foreach ( $rk_tiles as $c ) : ?>
                <li><a class="mt" href="<?php echo esc_url( rk_href( $c['url'] ) ); ?>"><?php if ( $c['extra'] ) : ?><img src="<?php echo esc_url( rk_img( $c['extra'] ) ); ?>" alt="<?php echo esc_attr( $c['title'] ); ?>" loading="lazy" width="64" height="64"><?php else : ?><span class="ph"></span><?php endif; ?><span class="mt-n"><?php echo esc_html( $c['title'] ); ?></span><?php echo rk_icon( 'chevron-right' ); // phpcs:ignore ?></a></li>
	<?php endforeach; ?>
              </ul>
              <div class="mega-groups">
	<?php foreach ( $rk_groups as $c ) : ?>
                <div class="mg">
                  <a class="mg-h" href="<?php echo esc_url( rk_href( $c['url'] ) ); ?>" aria-expanded="false"><span class="mg-l"><?php echo $c['icon'] ? rk_icon( $c['icon'] ) : ''; // phpcs:ignore ?><span><?php echo esc_html( $c['title'] ); ?></span></span><span class="mg-r"><?php echo rk_icon( 'chevron-right' ); // phpcs:ignore ?></span><span class="mg-d"><?php echo rk_icon( 'chevron-down' ); // phpcs:ignore ?></span></a>
                  <div class="mg-b">
		<?php if ( $c['extra'] ) : ?><a class="mg-pic" href="<?php echo esc_url( rk_href( $c['url'] ) ); ?>" tabindex="-1"><img src="<?php echo esc_url( rk_img( $c['extra'] ) ); ?>" alt="<?php echo esc_attr( $c['title'] ); ?>" loading="lazy"></a><?php endif; ?>
                    <ul class="mg-sub">
		<?php foreach ( $c['children'] as $s ) : ?>
                      <li><a href="<?php echo esc_url( rk_href( $s['url'] ) ); ?>"><?php echo rk_icon( 'chevron-right' ); // phpcs:ignore ?><span><?php echo esc_html( $s['title'] ); ?></span></a></li>
		<?php endforeach; ?>
                    </ul>
                  </div>
                </div>
	<?php endforeach; ?>
              </div>
              <div class="mega-side">
                <h4><?php echo esc_html( rk_mod( 'brands_title' ) ); ?></h4>
                <div class="brand-grid">
	<?php foreach ( $rk_brands as $b ) : ?>
                  <a href="<?php echo esc_url( rk_href( $b['url'] ) ); ?>" title="<?php echo esc_attr( $b['title'] ); ?>"><?php if ( $b['extra'] ) : ?><img src="<?php echo esc_url( rk_img( $b['extra'] ) ); ?>" alt="<?php echo esc_attr( $b['title'] ); ?>" loading="lazy"><?php else : ?><?php echo esc_html( $b['title'] ); ?><?php endif; ?></a>
	<?php endforeach; ?>
                </div>
                <a class="btn-red all" href="<?php echo esc_url( rk_href( $it['url'] ) ); ?>"><?php echo esc_html( rk_mod( 'catalog_all' ) ); ?><?php echo rk_icon( 'arrow-right' ); // phpcs:ignore ?></a>
              </div>
            </div>
          </div>
        </li>
<?php elseif ( $it['children'] ) : ?>
        <li class="has-sub">
          <a href="<?php echo esc_url( rk_href( $it['url'] ) ); ?>" aria-haspopup="true"><?php echo esc_html( $it['title'] ); ?><?php echo rk_icon( 'chevron-down' ); // phpcs:ignore ?></a>
          <ul class="drop">
	<?php foreach ( $it['children'] as $s ) : ?>
            <li><a href="<?php echo esc_url( rk_href( $s['url'] ) ); ?>"><?php echo esc_html( $s['title'] ); ?></a></li>
	<?php endforeach; ?>
          </ul>
        </li>
<?php else : ?>
        <li><a href="<?php echo esc_url( rk_href( $it['url'] ) ); ?>"><?php echo esc_html( $it['title'] ); ?></a></li>
<?php endif; ?>
<?php endforeach; ?>
      </ul>
    </nav>

    <div class="hdr-phone">
      <div class="ph-top">
        <a class="ph-main" href="<?php echo esc_url( rk_tel() ); ?>"><?php echo rk_icon( 'phone' ); // phpcs:ignore ?><span><?php echo esc_html( rk_mod( 'phone_label' ) ); ?></span></a>
        <button class="ph-more" id="phMore" aria-label="<?php echo esc_attr( rk_t( 'Телефони по містах', 'Телефоны по городам' ) ); ?>" aria-expanded="false"><?php echo rk_icon( 'chevron-down' ); // phpcs:ignore ?></button>
        <div class="ph-list" id="phList">
<?php foreach ( $rk_cities as $c ) : ?>
          <a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', '+38' . $c['phone'] ) ); ?>"><b><?php echo esc_html( $c['city'] ); ?></b><span><?php echo esc_html( $c['phone'] ); ?></span></a>
<?php endforeach; ?>
          <button class="cb-btn" data-callback><?php echo esc_html( rk_mod( 'callback_btn' ) ); ?></button>
        </div>
      </div>
    </div>

    <form class="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" role="search">
      <input type="search" name="s" placeholder="<?php echo esc_attr( rk_mod( 'search_ph' ) ); ?>" aria-label="<?php echo esc_attr( rk_mod( 'search_ph' ) ); ?>">
<?php if ( 'ru' === rk_lang() ) : ?><input type="hidden" name="lang" value="ru"><?php endif; ?>
      <button type="submit" aria-label="<?php echo esc_attr( rk_t( 'Шукати', 'Искать' ) ); ?>"><?php echo rk_icon( 'search' ); // phpcs:ignore ?></button>
    </form>

    <a class="m-call" href="<?php echo esc_url( rk_tel() ); ?>" aria-label="<?php echo esc_attr( rk_mod( 'phone_label' ) ); ?>"><?php echo rk_icon( 'phone' ); // phpcs:ignore ?></a>

    <div class="lang" id="lang">
      <button class="lang-cur" aria-haspopup="true" aria-expanded="false" aria-label="<?php echo esc_attr( rk_t( 'Мова сайту', 'Язык сайта' ) ); ?>"><?php echo rk_icon( 'globe' ); // phpcs:ignore ?><span><?php echo 'ru' === rk_lang() ? 'RU' : 'UA'; ?></span><?php echo rk_icon( 'chevron-down' ); // phpcs:ignore ?></button>
      <div class="lang-list">
        <a href="<?php echo esc_url( rk_lang_url( 'uk' ) ); ?>" hreflang="uk" lang="uk"<?php echo 'uk' === rk_lang() ? ' class="on"' : ''; ?>>Українська</a>
        <a href="<?php echo esc_url( rk_lang_url( 'ru' ) ); ?>" hreflang="ru" lang="ru"<?php echo 'ru' === rk_lang() ? ' class="on"' : ''; ?>>Русский</a>
      </div>
    </div>

    <button class="burger" id="burger" aria-label="<?php echo esc_attr( rk_t( 'Меню', 'Меню' ) ); ?>" aria-controls="drawer" aria-expanded="false"><?php echo rk_icon( 'menu' ); // phpcs:ignore ?></button>
  </div>
</header>

<div class="drawer" id="drawer" aria-hidden="true">
  <div class="shade" data-close></div>
  <div class="panel" role="dialog" aria-label="<?php echo esc_attr( rk_t( 'Меню', 'Меню' ) ); ?>">
    <div class="d-top">
      <a class="logo" href="<?php echo esc_url( rk_url( home_url( '/' ) ) ); ?>"><?php echo rk_logo_html(); // phpcs:ignore ?></a>
      <button class="close" data-close aria-label="<?php echo esc_attr( rk_t( 'Закрити', 'Закрыть' ) ); ?>"><?php echo rk_icon( 'x' ); // phpcs:ignore ?></button>
    </div>
    <form class="search d-search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" role="search">
      <input type="search" name="s" placeholder="<?php echo esc_attr( rk_mod( 'search_ph' ) ); ?>" aria-label="<?php echo esc_attr( rk_mod( 'search_ph' ) ); ?>">
      <button type="submit" aria-label="<?php echo esc_attr( rk_t( 'Шукати', 'Искать' ) ); ?>"><?php echo rk_icon( 'search' ); // phpcs:ignore ?></button>
    </form>
    <ul class="d-nav">
<?php foreach ( $rk_nav as $it ) : ?>
<?php
	$kids = ( 'mega' === $it['extra'] ) ? $rk_catalog : $it['children'];
	if ( $kids ) :
		?>
      <li class="d-acc"><button><?php echo esc_html( $it['title'] ); ?><?php echo rk_icon( 'chevron-down' ); // phpcs:ignore ?></button>
        <ul>
		<?php foreach ( $kids as $s ) : ?>
          <li><a href="<?php echo esc_url( rk_href( $s['url'] ) ); ?>" data-close><?php echo esc_html( $s['title'] ); ?></a></li>
		<?php endforeach; ?>
        </ul>
      </li>
	<?php else : ?>
      <li><a href="<?php echo esc_url( rk_href( $it['url'] ) ); ?>" data-close><?php echo esc_html( $it['title'] ); ?></a></li>
	<?php endif; ?>
<?php endforeach; ?>
    </ul>
    <div class="d-foot">
      <a class="ph-main" href="<?php echo esc_url( rk_tel() ); ?>"><?php echo rk_icon( 'phone' ); // phpcs:ignore ?><?php echo esc_html( rk_mod( 'phone_label' ) ); ?></a>
      <button class="cb-btn" data-callback><?php echo esc_html( rk_mod( 'callback_btn' ) ); ?></button>
      <div class="d-lang">
        <a href="<?php echo esc_url( rk_lang_url( 'uk' ) ); ?>"<?php echo 'uk' === rk_lang() ? ' class="on"' : ''; ?>>UA</a>
        <a href="<?php echo esc_url( rk_lang_url( 'ru' ) ); ?>"<?php echo 'ru' === rk_lang() ? ' class="on"' : ''; ?>>RU</a>
      </div>
    </div>
  </div>
</div>
