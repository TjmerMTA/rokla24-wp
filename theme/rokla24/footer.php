<?php
/**
 * Footer: logo and contacts, catalog / clients / service + rent columns, official dealer logos, bottom strip.
 * Also the call-back window used by every "Передзвоніть мені" button.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$rk_soc = array(
	'youtube'   => 'YouTube',
	'facebook'  => 'Facebook',
	'instagram' => 'Instagram',
	'linkedin'  => 'LinkedIn',
);
?>
<footer class="ftr">
  <div class="wrap f-grid">
    <div class="f-about">
      <a class="logo f-logo" href="<?php echo esc_url( rk_url( home_url( '/' ) ) ); ?>"><svg class="truck" viewBox="0 0 40 28" aria-hidden="true"><path d="M3 4h4l5 14h16" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/><path d="M12 18h22v-4H17" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><circle cx="14" cy="23" r="3" fill="currentColor"/><circle cx="30" cy="23" r="3" fill="currentColor"/></svg><?php echo rk_logo_html(); // phpcs:ignore ?></a>
      <p><?php echo rk_br( rk_mod( 'footer_text' ) ); // phpcs:ignore ?></p>
      <ul class="f-contacts">
        <li><a href="<?php echo esc_url( rk_tel( 'phone2' ) ); ?>"><?php echo rk_icon( 'phone' ); // phpcs:ignore ?><b><?php echo esc_html( rk_mod( 'phone2_label' ) ); ?></b></a></li>
        <li><a href="mailto:<?php echo esc_attr( rk_mod( 'email' ) ); ?>"><?php echo rk_icon( 'mail' ); // phpcs:ignore ?><?php echo esc_html( rk_mod( 'email' ) ); ?></a></li>
        <li><a href="<?php echo esc_url( rk_url( home_url( '/' ) ) ); ?>"><?php echo rk_icon( 'globe' ); // phpcs:ignore ?><?php echo esc_html( rk_mod( 'site_label' ) ); ?></a></li>
      </ul>
      <div class="soc">
<?php foreach ( $rk_soc as $k => $label ) : ?>
<?php if ( rk_mod( 'soc_' . $k ) ) : ?>
        <a href="<?php echo esc_url( rk_mod( 'soc_' . $k ) ); ?>" aria-label="<?php echo esc_attr( $label ); ?>" target="_blank" rel="noopener"><?php echo rk_icon( $k ); // phpcs:ignore ?></a>
<?php endif; ?>
<?php endforeach; ?>
      </div>
    </div>
    <div>
      <h2 class="f-h"><?php echo esc_html( rk_mod( 'f_catalog_title' ) ); ?></h2>
      <ul class="f-links"><?php rk_list_links( 'f_catalog' ); ?></ul>
    </div>
    <div>
      <h2 class="f-h"><?php echo esc_html( rk_mod( 'f_clients_title' ) ); ?></h2>
      <ul class="f-links"><?php rk_list_links( 'f_clients' ); ?></ul>
    </div>
    <div>
      <h2 class="f-h"><?php echo esc_html( rk_mod( 'f_service_title' ) ); ?></h2>
      <ul class="f-links"><?php rk_list_links( 'f_service' ); ?></ul>
      <h2 class="f-h f-h2"><?php echo esc_html( rk_mod( 'f_rent_title' ) ); ?></h2>
      <ul class="f-links"><?php rk_list_links( 'f_rent' ); ?></ul>
    </div>
    <div class="f-dealer">
      <h2 class="f-h"><?php echo esc_html( rk_mod( 'f_dealer_title' ) ); ?></h2>
      <div class="brand-grid">
<?php foreach ( rk_lines( 'brands_list' ) as $b ) : ?>
        <a href="<?php echo esc_url( rk_href( $b['url'] ) ); ?>" title="<?php echo esc_attr( $b['title'] ); ?>"><?php if ( $b['extra'] ) : ?><img src="<?php echo esc_url( rk_img( $b['extra'] ) ); ?>" alt="<?php echo esc_attr( $b['title'] ); ?>" loading="lazy"><?php else : ?><?php echo esc_html( $b['title'] ); ?><?php endif; ?></a>
<?php endforeach; ?>
      </div>
      <button class="consult" data-callback><?php echo rk_icon( 'headphones' ); // phpcs:ignore ?><span><?php echo esc_html( rk_mod( 'f_consult' ) ); ?></span></button>
    </div>
  </div>
  <div class="f-bottom">
    <div class="wrap f-bot-in">
      <div><?php echo rk_icon( 'map-pin' ); // phpcs:ignore ?><span><?php echo esc_html( implode( '  |  ', array_map( 'trim', explode( '|', rk_mod( 'f_cities' ) ) ) ) ); ?></span></div>
      <div><?php echo rk_icon( 'wrench' ); // phpcs:ignore ?><span><?php echo esc_html( rk_mod( 'f_service_note' ) ); ?></span></div>
      <div><?php echo rk_icon( 'truck' ); // phpcs:ignore ?><span><?php echo esc_html( rk_mod( 'f_delivery' ) ); ?></span></div>
    </div>
  </div>
</footer>

<div class="modal" id="cbModal" aria-hidden="true">
  <div class="shade" data-mclose></div>
  <div class="m-box" role="dialog" aria-modal="true" aria-labelledby="cbTitle">
    <button class="m-x" data-mclose aria-label="<?php echo esc_attr( rk_t( 'Закрити', 'Закрыть' ) ); ?>"><?php echo rk_icon( 'x' ); // phpcs:ignore ?></button>
    <h2 id="cbTitle"><?php echo esc_html( rk_mod( 'callback_btn' ) ); ?></h2>
    <p class="lead"><?php echo esc_html( rk_t( 'Залиште номер — менеджер передзвонить протягом 15 хвилин у робочий час.', 'Оставьте номер — менеджер перезвонит в течение 15 минут в рабочее время.' ) ); ?></p>
    <form class="lead-form" novalidate>
      <input name="name" placeholder="<?php echo esc_attr( rk_t( "Ім'я", 'Имя' ) ); ?>" aria-label="<?php echo esc_attr( rk_t( "Ім'я", 'Имя' ) ); ?>" required autocomplete="name">
      <input name="phone" type="tel" placeholder="<?php echo esc_attr( rk_t( 'Телефон', 'Телефон' ) ); ?>" aria-label="<?php echo esc_attr( rk_t( 'Телефон', 'Телефон' ) ); ?>" required autocomplete="tel">
      <input type="hidden" name="msg" value="<?php echo esc_attr( rk_t( 'Передзвоніть мені', 'Перезвоните мне' ) ); ?>">
      <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
      <button class="btn-red send" type="submit"><?php echo esc_html( rk_t( 'Чекаю на дзвінок', 'Жду звонка' ) ); ?></button>
      <div class="ok" role="status"></div>
      <div class="err" role="alert"></div>
    </form>
  </div>
</div>

<button class="totop" id="totop" aria-label="<?php echo esc_attr( rk_t( 'Вгору', 'Наверх' ) ); ?>"><?php echo rk_icon( 'chevron-up' ); // phpcs:ignore ?></button>

<?php wp_footer(); ?>
</body>
</html>
