<?php
/**
 * Chiengtori Default Page Template
 *
 * @package Chiengtori
 */

get_header();
?>

<main id="main-content" class="site-main">
  <div class="privacy-container" style="padding-top: 140px; padding-bottom: 80px; min-height: 60vh;">
    <?php
    while ( have_posts() ) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
          <header class="entry-header" style="margin-bottom: 32px;">
            <h1 class="entry-title" style="font-family: var(--font-display, 'Space Grotesk', sans-serif); font-size: clamp(2rem, 4vw, 3.2rem); font-weight: 700; color: #123C2B; line-height: 1.15; letter-spacing: -0.03em;">
              <?php the_title(); ?>
            </h1>
          </header>

          <div class="entry-content privacy-article-body" style="font-size: 1.05rem; line-height: 1.7; color: #33443C;">
            <?php
            the_content();

            wp_link_pages( array(
                'before' => '<div class="page-links">' . esc_html__( 'Pagina\'s:', 'chiengtori' ),
                'after'  => '</div>',
            ) );
            ?>
          </div>
        </article>
        <?php
    endwhile;
    ?>
  </div>
</main>

<?php
get_footer();
