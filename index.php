<?php
/**
 * Chiengtori Index Template (Fallback)
 *
 * @package Chiengtori
 */

get_header();
?>

<main id="main-content" class="site-main">
  <div class="privacy-container" style="padding-top: 140px; padding-bottom: 80px; min-height: 60vh;">
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) :
            the_post();
            ?>
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="margin-bottom: 48px;">
              <header class="entry-header" style="margin-bottom: 16px;">
                <h2 class="entry-title" style="font-family: var(--font-display, 'Space Grotesk', sans-serif); font-size: 2rem; color: #123C2B;">
                  <a href="<?php the_permalink(); ?>" style="color: inherit; text-decoration: none;"><?php the_title(); ?></a>
                </h2>
              </header>

              <div class="entry-summary privacy-article-body" style="font-size: 1.05rem; line-height: 1.7; color: #33443C;">
                <?php the_excerpt(); ?>
              </div>
            </article>
            <?php
        endwhile;

        the_posts_navigation();
    else :
        ?>
        <p><?php esc_html_e( 'Geen berichten gevonden.', 'chiengtori' ); ?></p>
        <?php
    endif;
    ?>
  </div>
</main>

<?php
get_footer();
