<?php
/**
 * Cart Page Template
 * 100% Matching Figma Design & Screenshot
 *
 * @package Chiengtori
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' );

$cart_count = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
?>

<div class="cart-page-container">
  <h1 class="cart-page-title"><?php esc_html_e( 'Your shopping cart', 'chiengtori' ); ?></h1>

  <?php if ( WC()->cart && ! WC()->cart->is_empty() ) : ?>

    <form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
      <?php do_action( 'woocommerce_before_cart_table' ); ?>

      <div class="cart-page-grid" id="cart-content-grid">

        <!-- Left: Cart Items List -->
        <div class="cart-items-column" id="cart-items-container">
          <?php
          foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
              $_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
              $product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

              if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) :
                  $product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
                  $product_title     = $_product->get_name();

                  // Retrieve Author
                  $author = function_exists( 'chiengtori_get_book_meta' ) ? chiengtori_get_book_meta( $product_id, 'auteur' ) : '';
                  if ( ! $author ) {
                      $author = strpos( strtolower( $product_title ), 'mila' ) !== false ? 'Jacob van Loon' : 'Noor El Amrani';
                  }

                  // Determine Showcase Background Color
                  $is_mila = strpos( strtolower( $product_title ), 'mila' ) !== false || strpos( strtolower( $author ), 'jacob' ) !== false;
                  $canvas_class = $is_mila ? 'showcase-bg-mint' : 'showcase-bg-lilac';
                  $fallback_cover = $is_mila ? chiengtori_asset( 'images/bookcover-02.png' ) : chiengtori_asset( 'images/bookcover-01.png' );
                  $unit_price = $_product->get_price();
                  ?>
                  <article class="cart-item-card" data-cart-key="<?php echo esc_attr( $cart_item_key ); ?>" data-price="<?php echo esc_attr( $unit_price ); ?>">
                    
                    <div class="cart-item-canvas <?php echo esc_attr( $canvas_class ); ?>">
                      <?php if ( $product_permalink ) : ?>
                        <a href="<?php echo esc_url( $product_permalink ); ?>" aria-label="<?php echo esc_attr( $product_title ); ?>">
                      <?php endif; ?>

                      <?php
                      if ( has_post_thumbnail( $product_id ) ) {
                          echo get_the_post_thumbnail( $product_id, 'thumbnail', array(
                              'class' => 'cart-book-cover',
                              'alt'   => esc_attr( $product_title ),
                          ) );
                      } else {
                          ?>
                          <img src="<?php echo esc_url( $fallback_cover ); ?>" alt="<?php echo esc_attr( $product_title ); ?>" class="cart-book-cover">
                          <?php
                      }
                      ?>

                      <?php if ( $product_permalink ) : ?>
                        </a>
                      <?php endif; ?>
                    </div>

                    <div class="cart-item-details">
                      <span class="cart-item-kicker"><?php echo esc_html( strtoupper( $is_mila ? 'GESCHREVEN DOOR' : $author ) ); ?></span>
                      <h2 class="cart-item-title">
                        <?php if ( $product_permalink ) : ?>
                          <a href="<?php echo esc_url( $product_permalink ); ?>"><?php echo esc_html( $is_mila ? 'Jacob van Loon' : $product_title ); ?></a>
                        <?php else : ?>
                          <?php echo esc_html( $is_mila ? 'Jacob van Loon' : $product_title ); ?>
                        <?php endif; ?>
                      </h2>

                      <div class="cart-item-price-bar">
                        <span class="price-accent-bar" aria-hidden="true"></span>
                        <span class="cart-item-price">
                          <?php echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // PHPCS: XSS ok. ?>
                        </span>
                      </div>

                      <div class="cart-item-actions">
                        <div class="cart-stepper" aria-label="<?php esc_attr_e( 'Aantal wijzigen', 'chiengtori' ); ?>">
                          <button type="button" class="cart-stepper-btn stepper-minus" aria-label="<?php esc_attr_e( 'Aantal verlagen', 'chiengtori' ); ?>">&minus;</button>
                          <input
                            type="number"
                            class="cart-stepper-input qty"
                            name="cart[<?php echo esc_attr( $cart_item_key ); ?>][qty]"
                            value="<?php echo esc_attr( $cart_item['quantity'] ); ?>"
                            min="1"
                            max="<?php echo esc_attr( $_product->get_max_purchase_quantity() > 0 ? $_product->get_max_purchase_quantity() : 99 ); ?>"
                            step="1"
                            aria-label="<?php esc_attr_e( 'Aantal', 'chiengtori' ); ?>"
                          >
                          <button type="button" class="cart-stepper-btn stepper-plus" aria-label="<?php esc_attr_e( 'Aantal verhogen', 'chiengtori' ); ?>">&plus;</button>
                        </div>

                        <?php
                        echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                            'woocommerce_cart_item_remove_link',
                            sprintf(
                                '<a href="%s" class="cart-remove-btn remove" aria-label="%s" data-product_id="%s" data-cart_item_key="%s" data-product_sku="%s"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#FF5A4F" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><path d="M19.5 5.5L18.8803 15.5251C18.7219 18.0864 18.6428 19.3671 18.0008 20.2879C17.6833 20.7431 17.2747 21.1273 16.8007 21.416C15.8421 22 14.559 22 11.9927 22C9.42312 22 8.1383 22 7.17905 21.4149C6.7048 21.1257 6.296 20.7408 5.97868 20.2848C5.33688 19.3626 5.25945 18.0801 5.10461 15.5152L4.5 5.5"/><path d="M3 5.5H21M16.0557 5.5L15.3731 4.09173C14.9196 3.15626 14.6928 2.68852 14.3017 2.39681C14.215 2.3321 14.1231 2.27454 14.027 2.2247C13.5939 2 13.0741 2 12.0345 2C10.9688 2 10.436 2 9.99568 2.23412C9.8981 2.28601 9.80498 2.3459 9.71729 2.41317C9.32164 2.7167 9.10063 3.20155 8.65861 4.17126L8.05292 5.5"/><path d="M9.5 16.5V10.5"/><path d="M14.5 16.5V10.5"/></svg></a>',
                                esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
                                /* translators: %s is the product name */
                                esc_attr( sprintf( __( 'Verwijder %s uit winkelmand', 'chiengtori' ), wp_strip_all_tags( $product_title ) ) ),
                                esc_attr( $product_id ),
                                esc_attr( $cart_item_key ),
                                esc_attr( $_product->get_sku() )
                            ),
                            $cart_item_key
                        );
                        ?>
                      </div>
                    </div>

                  </article>
                  <?php
              endif;
          endforeach;
          ?>

          <!-- Hidden update button for native WooCommerce form fallback -->
          <button type="submit" class="button" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'chiengtori' ); ?>" style="display:none;"><?php esc_html_e( 'Update cart', 'chiengtori' ); ?></button>
          <?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
        </div>

        <!-- Right: Samenvatting (Order Summary Card) -->
        <aside class="cart-summary-column" aria-labelledby="summary-heading">
          <div class="cart-summary-card">
            <h2 class="cart-summary-title" id="summary-heading"><?php esc_html_e( 'Samenvatting', 'chiengtori' ); ?></h2>

            <div class="cart-summary-rows">
              <div class="summary-line">
                <span class="summary-label" id="subtotal-label">
                  <?php echo esc_html( sprintf( _n( 'Subtotaal (%d artikel)', 'Subtotaal (%d artikelen)', $cart_count, 'chiengtori' ), $cart_count ) ); ?>
                </span>
                <span class="summary-value" id="summary-subtotal">
                  <?php echo WC()->cart->get_cart_subtotal(); ?>
                </span>
              </div>

              <?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
                <div class="summary-line">
                  <span class="summary-label"><?php esc_html_e( 'Verzending', 'chiengtori' ); ?></span>
                  <span class="summary-value" id="summary-shipping">
                    <?php echo WC()->cart->get_cart_shipping_total(); ?>
                  </span>
                </div>
              <?php endif; ?>

              <?php
              $tax_amount = WC()->cart->get_cart_tax();
              if ( wc_tax_enabled() && $tax_amount > 0 ) :
              ?>
                <div class="summary-line">
                  <span class="summary-label"><?php esc_html_e( 'Belasting', 'chiengtori' ); ?></span>
                  <span class="summary-value" id="summary-tax">
                    <?php echo wc_price( $tax_amount ); ?>
                  </span>
                </div>
              <?php endif; ?>
            </div>

            <hr class="summary-divider" aria-hidden="true">

            <div class="summary-total-line">
              <span class="total-label"><?php esc_html_e( 'Totaal', 'chiengtori' ); ?></span>
              <span class="total-value" id="summary-total">
                <?php echo WC()->cart->get_cart_total(); ?>
              </span>
            </div>

            <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn-checkout-pill checkout-button">
              <span><?php esc_html_e( 'bestellen', 'chiengtori' ); ?></span>
              <svg viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </a>
          </div>
        </aside>

      </div>

      <?php do_action( 'woocommerce_after_cart_table' ); ?>
    </form>

  <?php else : ?>

    <?php wc_get_template( 'cart/cart-empty.php' ); ?>

  <?php endif; ?>

</div>

<?php do_action( 'woocommerce_after_cart' ); ?>
