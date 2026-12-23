<?php
/**
 * Empty Cart Page Template
 *
 * @package Chiengtori
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_cart_is_empty' );
?>

<div class="cart-empty-state" id="cart-empty-view">
  <svg class="cart-empty-icon" viewBox="0 0 48 48" fill="none" stroke="#123C2B" stroke-width="1.6" aria-hidden="true">
    <path d="M8 14h32l-3 22H11L8 14Z"/>
    <path d="M16 14V10a8 8 0 0 1 16 0v4"/>
  </svg>
  <h2 class="cart-empty-title"><?php esc_html_e( 'Je winkelmand is momenteel leeg.', 'chiengtori' ); ?></h2>
  <p class="cart-empty-text"><?php esc_html_e( 'Ontdek onze bijzondere verhalen en voeg je favoriete boek toe.', 'chiengtori' ); ?></p>
  <a href="<?php echo esc_url( chiengtori_page_url( 'boeken' ) ); ?>" class="cta-pill cart-empty-btn">
    <span><?php esc_html_e( 'Bekijk onze boeken', 'chiengtori' ); ?></span>
    <svg class="icon-arrow" viewBox="0 0 15 15" fill="none" stroke="#123C2B" stroke-width="1.4" aria-hidden="true">
      <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
  </a>
</div>
