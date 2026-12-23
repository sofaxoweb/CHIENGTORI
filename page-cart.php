<?php
/**
 * Template Name: Cart Page
 *
 * @package Chiengtori
 */

get_header();
?>

<main id="main-content" class="site-main cart-main-wrapper">
  <?php
  if ( function_exists( 'is_woocommerce' ) ) {
      // Check if WooCommerce cart function is available
      if ( function_exists( 'woocommerce_cart' ) ) {
          woocommerce_cart();
      } else {
          echo do_shortcode( '[woocommerce_cart]' );
      }
  } else {
      get_template_part( 'woocommerce/cart/cart' );
  }
  ?>
</main>

<?php
get_footer();
