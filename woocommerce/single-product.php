<?php
/**
 * The Template for displaying all single products
 *
 * @package Chiengtori
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

get_header( 'shop' );
?>

<main id="main-content" class="site-main chiengtori-single-product-page">
    <?php
    while ( have_posts() ) :
        the_post();
        if ( function_exists( 'wc_get_template_part' ) ) {
            wc_get_template_part( 'content', 'single-product' );
        } else {
            get_template_part( 'woocommerce/content-single-product' );
        }
    endwhile;
    ?>
</main>

<?php
get_footer( 'shop' );
