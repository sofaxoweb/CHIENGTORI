<?php
/**
 * Template Name: Product Detail — De nacht die blauw bleef
 *
 * @package Chiengtori
 */

get_header();
?>

<main id="main-content" class="site-main chiengtori-single-product-page">
  <?php
  // Load the single product content component
  get_template_part( 'woocommerce/content-single-product' );
  ?>
</main>

<?php
get_footer();
