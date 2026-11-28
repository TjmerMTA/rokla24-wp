<?php
/**
 * Any other page: header, content, footer. Sections that are not built yet show a short "coming soon" note.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main class="page">
  <div class="wrap">
<?php
if ( have_posts() && ! is_404() ) :
	while ( have_posts() ) :
		the_post();
		?>
    <article <?php post_class(); ?>>
		<?php if ( is_singular() ) : ?>
      <h1 class="title"><?php the_title(); ?></h1>
      <div class="content"><?php the_content(); ?></div>
		<?php else : ?>
      <h2 class="list-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
      <div class="content"><?php the_excerpt(); ?></div>
		<?php endif; ?>
    </article>
		<?php
	endwhile;
	the_posts_pagination();
else :
	?>
    <div class="soon">
      <h1 class="title"><?php echo esc_html( rk_t( 'Розділ готується', 'Раздел готовится' ) ); ?></h1>
      <p><?php echo esc_html( rk_t( 'Ця сторінка зʼявиться на наступному етапі робіт. Поки що — головна сторінка, шапка та підвал.', 'Эта страница появится на следующем этапе работ. Пока что — главная страница, шапка и подвал.' ) ); ?></p>
      <p><a class="btn-red" href="<?php echo esc_url( rk_url( home_url( '/' ) ) ); ?>"><?php echo esc_html( rk_t( 'На головну', 'На главную' ) ); ?></a></p>
    </div>
<?php endif; ?>
  </div>
</main>
<?php
get_footer();
