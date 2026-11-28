<?php
/**
 * Header: logo, main menu with catalog drop-down (mega menu), phones, call-back, search, language switch, mobile drawer.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$rk_nav     = rk_lines( 'nav_main' );
$rk_catalog = rk_lines( 'catalog_list' );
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
    <button class="burger" id="burger" aria-label="<?php echo esc_attr( rk_t( 'Меню', 'Меню' ) ); ?>" aria-controls="drawer" aria-expanded="false"><?php echo rk_icon( 'menu' ); // phpcs:ignore ?></button>
    <a class="logo" href="<?php echo esc_url( rk_url( home_url( '/' ) ) ); ?>" aria-label="ROKLA24"><?php echo rk_logo_html(); // phpcs:ignore ?></a>

    <nav class="nav" aria-label="<?php echo esc_attr( rk_t( 'Головне меню', 'Главное меню' ) ); ?>">
      <ul>
<?php foreach ( $rk_nav as $it ) : ?>
<?php if ( 'mega' === $it['extra'] ) : ?>
        <li class="has-mega">
          <a href="<?php echo esc_url( rk_href( $it['url'] ) ); ?>" aria-haspopup="true"><?php echo esc_html( $it['title'] ); ?><?php echo rk_icon( 'chevron-down' ); // phpcs:ignore ?></a>
          <div class="mega" role="region" aria-label="<?php echo esc_attr( $it['title'] ); ?>">
            <div class="wrap mega-in">
              <ul class="mega-cats">
	<?php foreach ( $rk_catalog as $c ) : ?>
                <li>
                  <a href="<?php echo esc_url( rk_href( $c['url'] ) ); ?>">
		<?php if ( $c['extra'] ) : ?><img src="<?php echo esc_url( rk_img( $c['extra'] ) ); ?>" alt="" loading="lazy" width="48" height="44"><?php else : ?><span class="ph"></span><?php endif; ?>
                    <span><?php echo esc_html( $c['title'] ); ?></span>
                  </a>
		<?php if ( $c['children'] ) : ?>
                  <ul class="sub">
			<?php foreach ( $c['children'] as $s ) : ?>
                    <li><a href="<?php echo esc_url( rk_href( $s['url'] ) ); ?>"><?php echo esc_html( $s['title'] ); ?></a></li>
			<?php endforeach; ?>
                  </ul>
		<?php endif; ?>
                </li>
	<?php endforeach; ?>
              </ul>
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
        </div>
      </div>
      <button class="cb-btn" data-callback><?php echo esc_html( rk_mod( 'callback_btn' ) ); ?></button>
    </div>

    <form class="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" role="search">
      <input type="search" name="s" placeholder="<?php echo esc_attr( rk_mod( 'search_ph' ) ); ?>" aria-label="<?php echo esc_attr( rk_mod( 'search_ph' ) ); ?>">
<?php if ( 'ru' === rk_lang() ) : ?><input type="hidden" name="lang" value="ru"><?php endif; ?>
      <button type="submit" aria-label="<?php echo esc_attr( rk_t( 'Шукати', 'Искать' ) ); ?>"><?php echo rk_icon( 'search' ); // phpcs:ignore ?></button>
    </form>

    <a class="m-call" href="<?php echo esc_url( rk_tel() ); ?>" aria-label="<?php echo esc_attr( rk_mod( 'phone_label' ) ); ?>"><?php echo rk_icon( 'phone' ); // phpcs:ignore ?></a>

    <div class="lang" id="lang">
      <button class="lang-cur" aria-haspopup="true" aria-expanded="false"><?php echo rk_icon( 'globe' ); // phpcs:ignore ?><?php echo 'ru' === rk_lang() ? 'Ru' : 'Ua'; ?><?php echo rk_icon( 'chevron-down' ); // phpcs:ignore ?></button>
      <div class="lang-list">
        <a href="<?php echo esc_url( rk_lang_url( 'uk' ) ); ?>" hreflang="uk" lang="uk"<?php echo 'uk' === rk_lang() ? ' class="on"' : ''; ?>>Українська</a>
        <a href="<?php echo esc_url( rk_lang_url( 'ru' ) ); ?>" hreflang="ru" lang="ru"<?php echo 'ru' === rk_lang() ? ' class="on"' : ''; ?>>Русский</a>
      </div>
    </div>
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
