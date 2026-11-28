<?php
/**
 * Category page: a simple grid of products (the full catalog pages come at the next step).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
$term = get_queried_object();
?>
<main class="item-page">
  <div class="wrap">
    <nav class="crumbs" aria-label="<?php echo esc_attr( rk_t( 'Навігація', 'Навигация' ) ); ?>">
      <a href="<?php echo esc_url( rk_url( home_url( '/' ) ) ); ?>"><?php echo esc_html( rk_t( 'Головна', 'Главная' ) ); ?></a><?php echo rk_icon( 'chevron-right' ); // phpcs:ignore ?><span aria-current="page"><?php echo esc_html( rk_term_name( $term ) ); ?></span>
    </nav>
    <h1 class="i-title"><?php echo esc_html( rk_term_name( $term ) ); ?></h1>
    <div class="cat-list">
<?php
while ( have_posts() ) :
	the_post();
	$rd = rk_item_data( get_the_ID() );
	?>
      <a class="rel" href="<?php echo esc_url( rk_item_url( get_post() ) ); ?>">
        <span class="rel-top"><?php if ( ! empty( $rd['brand'] ) ) : ?><span class="rel-brand"><?php echo esc_html( $rd['brand'] ); ?></span><?php endif; ?><?php if ( ! empty( $rd['model'] ) ) : ?><b class="rel-model"><?php echo esc_html( $rd['model'] ); ?></b><?php endif; ?></span>
	<?php if ( has_post_thumbnail() ) : ?><img src="<?php echo esc_url( get_the_post_thumbnail_url( null, 'medium' ) ); ?>" alt="<?php echo esc_attr( rk_alt( get_post_thumbnail_id(), rk_item_title( get_post() ) ) ); ?>" loading="lazy"><?php endif; ?>
        <span class="rel-name"><?php echo esc_html( rk_item_title( get_post() ) ); ?></span>
      </a>
<?php endwhile; ?>
    </div>
    <?php the_posts_pagination(); ?>
  </div>
</main>
<style>.cat-list{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:16px;margin-top:18px}.cat-list .rel{width:auto}</style>
<?php
get_footer();
