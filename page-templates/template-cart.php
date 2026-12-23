<?php
/**
 * Template Name: Winkelmand / Cart
 *
 * @package Chiengtori
 */

get_header();
?>

<main id="main-content" class="site-main cart-main-wrapper">
  <?php
  if ( function_exists( 'WC' ) && WC()->cart ) {
      wc_get_template( 'cart/cart.php' );
  } else {
      get_template_part( 'woocommerce/cart/cart' );
  }
  ?>
</main>

<?php
get_footer();
