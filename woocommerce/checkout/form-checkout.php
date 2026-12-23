<?php
/**
 * Multi-Step Checkout — Chiengtori
 * Steps: Gegevens (Contact & Verzending) → Betaling → Overzicht
 * Pixel-perfect Figma design with native WooCommerce dynamic integration.
 *
 * @package Chiengtori
 * @version 2.1.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'DONOTCACHEPAGE' ) ) {
    define( 'DONOTCACHEPAGE', true );
}

do_action( 'woocommerce_before_checkout_form', $checkout );

if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
    echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) );
    return;
}

$cart       = WC()->cart;
$cart_count = $cart ? $cart->get_cart_contents_count() : 0;
$nl_states  = function_exists( 'WC' ) && WC()->countries ? WC()->countries->get_states( 'NL' ) : array();
$gateways   = function_exists( 'WC' ) && WC()->payment_gateways ? WC()->payment_gateways()->get_available_payment_gateways() : array();

// Dynamic ETA calculation (2 weekdays ahead)
$days = array( 'zo', 'ma', 'di', 'wo', 'do', 'vr', 'za' );
$months = array( 1 => 'jan', 2 => 'feb', 3 => 'mrt', 4 => 'apr', 5 => 'mei', 6 => 'jun', 7 => 'jul', 8 => 'aug', 9 => 'sep', 10 => 'okt', 11 => 'nov', 12 => 'dec' );
$delivery_time = strtotime( '+2 weekdays' );
$day_name = $days[ (int) date( 'w', $delivery_time ) ];
$day_num  = date( 'j', $delivery_time );
$month_num = (int) date( 'n', $delivery_time );
$month_name = $months[ $month_num ];
$eta_text = sprintf( 'Aankomst op %s %d %s', $day_name, $day_num, $month_name );
?>

<div class="msc-wrapper" id="chiengtori-checkout" data-current-step="1">

  <!-- ══════════════════════════════════════════
       PROGRESS STEPPER
       Contact ── Verzending ── Betaling ── Overzicht
  ══════════════════════════════════════════ -->
  <nav class="msc-stepper" aria-label="Checkout stappen">
    <div class="msc-stepper-track">

      <div class="msc-step is-active" data-step="1">
        <div class="msc-dot"></div>
        <span class="msc-dot-label">Contact</span>
      </div>

      <div class="msc-connector" data-conn="1"></div>

      <div class="msc-step is-active" data-step="2">
        <div class="msc-dot"></div>
        <span class="msc-dot-label">Verzending</span>
      </div>

      <div class="msc-connector" data-conn="2"></div>

      <div class="msc-step" data-step="3">
        <div class="msc-dot"></div>
        <span class="msc-dot-label">Betaling</span>
      </div>

      <div class="msc-connector" data-conn="3"></div>

      <div class="msc-step" data-step="4">
        <div class="msc-dot"></div>
        <span class="msc-dot-label">Overzicht</span>
      </div>

    </div>
  </nav>

  <!-- ══════════════════════════════════════════
       LAYOUT GRID: Left Column (Form) + Right Column (Besteloverzicht)
  ══════════════════════════════════════════ -->
  <div class="msc-layout">

    <!-- ─── LEFT COLUMN: Multi-Step Interactive Sections ─── -->
    <div class="msc-form-col">
      <form
        id="msc-form"
        name="checkout"
        method="post"
        class="checkout woocommerce-checkout"
        action="<?php echo esc_url( wc_get_checkout_url() ); ?>"
        enctype="multipart/form-data"
        novalidate
      >

        <!-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
             STEP 1: GEGEVENS (CONTACT & VERZENDING)
        ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ -->
        <div class="msc-page-step" id="msc-step-shipping" data-step-screen="1">

          <!-- CONTACT -->
          <section class="msc-block-section">
            <h2 class="msc-section-title">Contact</h2>
            <div class="msc-field-wrap">
              <label for="billing_email" class="msc-field-label">E-mailadres</label>
              <input
                type="email"
                id="billing_email"
                name="billing_email"
                class="msc-input"
                placeholder="Vul je e-mailadres in"
                value="<?php echo esc_attr( $checkout->get_value( 'billing_email' ) ); ?>"
                autocomplete="email"
                required
              >
              <span class="msc-field-error" id="err-billing_email" hidden>Vul een geldig e-mailadres in</span>
            </div>
          </section>

          <!-- VERZENDING -->
          <section class="msc-block-section">
            <h2 class="msc-section-title">Verzending</h2>

            <div class="msc-grid-2">
              <div class="msc-field-wrap">
                <label for="billing_first_name" class="msc-field-label">Voornaam</label>
                <input
                  type="text"
                  id="billing_first_name"
                  name="billing_first_name"
                  class="msc-input"
                  value="<?php echo esc_attr( $checkout->get_value( 'billing_first_name' ) ); ?>"
                  autocomplete="given-name"
                  required
                >
                <span class="msc-field-error" id="err-billing_first_name" hidden>Vul je voornaam in</span>
              </div>
              <div class="msc-field-wrap">
                <label for="billing_last_name" class="msc-field-label">Achternaam</label>
                <input
                  type="text"
                  id="billing_last_name"
                  name="billing_last_name"
                  class="msc-input"
                  value="<?php echo esc_attr( $checkout->get_value( 'billing_last_name' ) ); ?>"
                  autocomplete="family-name"
                  required
                >
                <span class="msc-field-error" id="err-billing_last_name" hidden>Vul je achternaam in</span>
              </div>
            </div>

            <div class="msc-field-wrap">
              <label for="billing_phone" class="msc-field-label">Telefoonnummer</label>
              <input
                type="tel"
                id="billing_phone"
                name="billing_phone"
                class="msc-input"
                value="<?php echo esc_attr( $checkout->get_value( 'billing_phone' ) ); ?>"
                autocomplete="tel"
              >
            </div>

            <div class="msc-field-wrap">
              <label for="billing_address_1" class="msc-field-label">Adres</label>
              <input
                type="text"
                id="billing_address_1"
                name="billing_address_1"
                class="msc-input"
                placeholder="Inclusief appartement, suite of verdiepingsnummer"
                value="<?php echo esc_attr( $checkout->get_value( 'billing_address_1' ) ); ?>"
                autocomplete="street-address"
                required
              >
              <span class="msc-field-error" id="err-billing_address_1" hidden>Vul je straat en huisnummer in</span>
            </div>

            <div class="msc-field-wrap">
              <label for="msc_delivery_notes" class="msc-field-label">
                Bezorgnotities <span class="msc-optional">(optioneel)</span>
              </label>
              <input
                type="text"
                id="msc_delivery_notes"
                name="order_comments"
                class="msc-input"
                placeholder="Bijv. bel aan bij de buren"
                value="<?php echo esc_attr( $checkout->get_value( 'order_comments' ) ); ?>"
              >
            </div>

            <div class="msc-grid-3">
              <div class="msc-field-wrap">
                <label for="billing_city" class="msc-field-label">Stad</label>
                <input
                  type="text"
                  id="billing_city"
                  name="billing_city"
                  class="msc-input"
                  value="<?php echo esc_attr( $checkout->get_value( 'billing_city' ) ); ?>"
                  autocomplete="address-level2"
                  required
                >
                <span class="msc-field-error" id="err-billing_city" hidden>Vul je stad in</span>
              </div>

              <div class="msc-field-wrap">
                <label for="billing_state" class="msc-field-label">Provincie</label>
                <?php if ( ! empty( $nl_states ) ) : ?>
                  <select id="billing_state" name="billing_state" class="msc-select">
                    <option value="">Selecteer</option>
                    <?php foreach ( $nl_states as $code => $name ) : ?>
                      <option value="<?php echo esc_attr( $code ); ?>" <?php selected( $checkout->get_value( 'billing_state' ), $code ); ?>>
                        <?php echo esc_html( $name ); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                <?php else : ?>
                  <input
                    type="text"
                    id="billing_state"
                    name="billing_state"
                    class="msc-input"
                    placeholder="Selecteer"
                    value="<?php echo esc_attr( $checkout->get_value( 'billing_state' ) ); ?>"
                  >
                <?php endif; ?>
              </div>

              <div class="msc-field-wrap">
                <label for="billing_postcode" class="msc-field-label">Postcode</label>
                <input
                  type="text"
                  id="billing_postcode"
                  name="billing_postcode"
                  class="msc-input"
                  value="<?php echo esc_attr( $checkout->get_value( 'billing_postcode' ) ); ?>"
                  autocomplete="postal-code"
                  required
                >
                <span class="msc-field-error" id="err-billing_postcode" hidden>Vul je postcode in</span>
              </div>
            </div>

            <!-- Hidden WooCommerce form requirements -->
            <input type="hidden" id="billing_country" name="billing_country" value="<?php echo esc_attr( $checkout->get_value( 'billing_country' ) ?: 'NL' ); ?>">
            <input type="hidden" name="billing_address_2" value="">
            <input type="hidden" name="ship_to_different_address" value="0">
            <input type="hidden" id="ship_first" name="shipping_first_name" value="">
            <input type="hidden" id="ship_last" name="shipping_last_name" value="">
            <input type="hidden" id="ship_addr" name="shipping_address_1" value="">
            <input type="hidden" id="ship_addr2" name="shipping_address_2" value="">
            <input type="hidden" id="ship_city" name="shipping_city" value="">
            <input type="hidden" id="ship_state" name="shipping_state" value="">
            <input type="hidden" id="ship_postcode" name="shipping_postcode" value="">
            <input type="hidden" name="shipping_country" value="NL">

            <!-- Checkbox: Save address -->
            <div class="msc-check-row">
              <label class="msc-check-label">
                <span class="msc-check-wrap">
                  <input type="checkbox" name="msc_save_address" id="msc_save_address" class="msc-checkbox" checked>
                  <span class="msc-checkmark"></span>
                </span>
                <span class="msc-check-text">Adres opslaan in mijn account</span>
              </label>
            </div>

            <!-- Shipping method selection cards -->
            <div class="msc-shipping-methods" id="msc-shipping-methods">
              <?php
              $packages   = WC()->shipping() ? WC()->shipping()->get_packages() : array();
              $has_rates  = false;
              if ( ! empty( $packages ) ) :
                foreach ( $packages as $pkg_i => $pkg ) :
                  $chosen = isset( WC()->session->chosen_shipping_methods[ $pkg_i ] )
                    ? WC()->session->chosen_shipping_methods[ $pkg_i ] : '';
                  $first_rate = true;
                  foreach ( $pkg['rates'] as $rate_key => $rate ) :
                    $has_rates  = true;
                    $is_checked = $chosen ? $rate_key === $chosen : $first_rate;
                    $first_rate = false;
                    ?>
                    <label class="msc-shipping-card <?php echo $is_checked ? 'is-sel' : ''; ?>">
                      <span class="msc-radio-wrap">
                        <input type="radio" name="shipping_method[<?php echo esc_attr( $pkg_i ); ?>]"
                               value="<?php echo esc_attr( $rate_key ); ?>"
                               class="msc-radio-ship" <?php checked( $is_checked ); ?>>
                        <span class="msc-radio-custom"></span>
                      </span>
                      <div class="msc-shipping-info">
                        <strong><?php echo esc_html( $rate->label ); ?> - <?php echo wc_price( $rate->cost ); ?></strong>
                        <span class="msc-eta"><?php echo esc_html( $eta_text ); ?></span>
                      </div>
                    </label>
                  <?php
                  endforeach;
                endforeach;
              endif;
              if ( ! $has_rates ) : ?>
                <label class="msc-shipping-card is-sel">
                  <span class="msc-radio-wrap">
                    <input type="radio" name="shipping_method[0]" value="flat_rate:1" class="msc-radio-ship" checked>
                    <span class="msc-radio-custom"></span>
                  </span>
                  <div class="msc-shipping-info">
                    <strong>PostNL brievenbuspakje+ - &euro;5,00</strong>
                    <span class="msc-eta"><?php echo esc_html( $eta_text ); ?></span>
                  </div>
                </label>
              <?php endif; ?>
            </div>

            <!-- Gift message toggle -->
            <div class="msc-gift-section">
              <label class="msc-check-label" id="msc-gift-toggle-label">
                <span class="msc-check-wrap">
                  <input type="checkbox" id="msc-gift-check" name="msc_has_gift" class="msc-checkbox">
                  <span class="msc-checkmark"></span>
                </span>
                <span class="msc-check-text"><span class="msc-gift-icon" aria-hidden="true">&#127873;</span> Voeg een cadeauboodschap toe</span>
              </label>
              <div id="msc-gift-wrap" class="msc-gift-wrap" hidden>
                <textarea
                  class="msc-input msc-textarea"
                  id="msc_gift_message"
                  name="msc_gift_message"
                  placeholder="Schrijf hier je bericht..."
                ></textarea>
              </div>
            </div>

            <!-- Submit to Step 2 button -->
            <div class="msc-btn-bar is-center">
              <button type="button" class="msc-pill-btn" data-action="goto-step" data-target="2">
                <span>Doorgaan naar betaling</span>
                <svg viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                  <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </button>
            </div>

          </section>
        </div><!-- /#msc-step-shipping -->


        <!-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
             STEP 2: BETALING
        ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ -->
        <div class="msc-page-step" id="msc-step-payment" data-step-screen="2" hidden>
          <section class="msc-block-section">
            <h2 class="msc-section-title">Betaling</h2>

            <div class="msc-payment-list" id="msc-payment-list">
              <?php
              $ideal_svg_path = get_template_directory_uri() . '/assets/images/svgs/ideal logo.svg';
              $ideal_png_path = get_template_directory_uri() . '/assets/images/payment-ideal.png';

              if ( ! empty( $gateways ) ) :
                $first_gw = true;
                foreach ( $gateways as $gw ) :
                  $checked  = $first_gw;
                  $first_gw = false;
                  $is_ideal = ( false !== stripos( $gw->id, 'ideal' ) || false !== stripos( $gw->title, 'ideal' ) );
                  $is_card  = ( false !== stripos( $gw->id, 'card' ) || false !== stripos( $gw->id, 'stripe' ) || false !== stripos( $gw->id, 'cc' ) );
                  ?>
                  <div class="msc-payment-item <?php echo $checked ? 'is-sel' : ''; ?>" data-gateway="<?php echo esc_attr( $gw->id ); ?>">
                    <label class="msc-payment-row">
                      <span class="msc-radio-wrap">
                        <input
                          type="radio"
                          name="payment_method"
                          value="<?php echo esc_attr( $gw->id ); ?>"
                          class="msc-payment-radio"
                          <?php checked( $checked ); ?>
                        >
                        <span class="msc-radio-custom"></span>
                      </span>

                      <span class="msc-pay-icon">
                        <?php if ( $is_ideal ) : ?>
                          <img src="<?php echo esc_url( $ideal_png_path ); ?>" alt="iDEAL" class="msc-ideal-badge">
                        <?php elseif ( $gw->get_icon() ) : ?>
                          <?php echo $gw->get_icon(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                        <?php endif; ?>
                      </span>

                      <span class="msc-pay-name"><?php echo esc_html( $gw->get_title() ); ?></span>
                      <span class="msc-pay-toggle"><?php echo $checked ? '&minus;' : '+'; ?></span>
                    </label>

                    <div class="msc-pay-details" <?php if ( ! $checked ) : ?>hidden<?php endif; ?>>
                      <div class="msc-card-panel">
                        <?php if ( $gw->has_fields() || $gw->get_description() ) : ?>
                          <div class="payment_box payment_method_<?php echo esc_attr( $gw->id ); ?> msc-pay-box">
                            <?php $gw->payment_fields(); ?>
                          </div>
                        <?php endif; ?>
                        <?php if ( $is_ideal && ! $gw->has_fields() ) : ?>
                          <p class="msc-pay-desc">Je wordt doorgestuurd naar iDEAL om je bank te kiezen en de betaling veilig af te ronden.</p>
                        <?php endif; ?>
                      </div>
                    </div>
                  </div>
                <?php
                endforeach;
              else : // Standalone fallback if gateways not configured in admin yet ?>
                <!-- iDEAL (Expanded by default) -->
                <div class="msc-payment-item is-sel" data-gateway="ideal">
                  <label class="msc-payment-row">
                    <span class="msc-radio-wrap">
                      <input type="radio" name="payment_method" value="ideal" class="msc-payment-radio" checked>
                      <span class="msc-radio-custom"></span>
                    </span>
                    <span class="msc-pay-icon">
                      <span class="msc-ideal-pill">iDEAL</span>
                    </span>
                    <span class="msc-pay-name">iDEAL</span>
                    <span class="msc-pay-toggle">&minus;</span>
                  </label>
                  <div class="msc-pay-details">
                    <div class="msc-card-panel">
                      <p class="msc-pay-desc">Je wordt doorgestuurd naar iDEAL om je bank te kiezen en de betaling veilig af te ronden.</p>
                    </div>
                  </div>
                </div>

                <!-- Creditcard -->
                <div class="msc-payment-item" data-gateway="card">
                  <label class="msc-payment-row">
                    <span class="msc-radio-wrap">
                      <input type="radio" name="payment_method" value="card" class="msc-payment-radio">
                      <span class="msc-radio-custom"></span>
                    </span>
                    <span class="msc-pay-icon">
                      <span class="msc-card-pill">VISA</span>
                    </span>
                    <span class="msc-pay-name">Creditcard</span>
                    <span class="msc-pay-toggle">+</span>
                  </label>
                  <div class="msc-pay-details" hidden>
                    <div class="msc-card-panel">
                      <div class="msc-field-wrap">
                        <label class="msc-field-label">Creditcardnummer</label>
                        <input type="text" class="msc-input" id="msc_cc_num" placeholder="•••• •••• •••• ••••" maxlength="19">
                      </div>
                      <div class="msc-grid-2">
                        <div class="msc-field-wrap">
                          <label class="msc-field-label">Vervaldatum</label>
                          <input type="text" class="msc-input" id="msc_cc_exp" placeholder="MM/JJ" maxlength="5">
                        </div>
                        <div class="msc-field-wrap">
                          <label class="msc-field-label">Beveiligingscode</label>
                          <input type="text" class="msc-input" id="msc_cc_cvc" placeholder="CVC" maxlength="4">
                        </div>
                      </div>
                      <div class="msc-field-wrap">
                        <label class="msc-field-label">Naam op kaart</label>
                        <input type="text" class="msc-input" id="msc_cc_name" placeholder="Bijv. Alex de Jong">
                      </div>
                    </div>
                  </div>
                </div>
              <?php endif; ?>
            </div>

            <!-- Newsletter & Terms -->
            <div class="msc-agreements">
              <label class="msc-check-label">
                <span class="msc-check-wrap">
                  <input type="checkbox" name="chiengtori_newsletter" id="chiengtori_newsletter" class="msc-checkbox">
                  <span class="msc-checkmark"></span>
                </span>
                <span class="msc-check-text">Ja, ik wil de Chiengtori nieuwsbrief ontvangen</span>
              </label>

              <label class="msc-check-label" id="terms-label">
                <span class="msc-check-wrap">
                  <input type="checkbox" name="terms" id="terms" class="msc-checkbox" checked>
                  <span class="msc-checkmark"></span>
                </span>
                <span class="msc-check-text">
                  Ik ga akkoord met de <a href="<?php echo esc_url( wc_get_page_permalink( 'terms' ) ?: home_url( '/algemene-voorwaarden/' ) ); ?>" target="_blank">algemene voorwaarden</a> en het <a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>" target="_blank">privacybeleid</a>
                </span>
              </label>
              <span class="msc-field-error" id="err-terms" hidden>Je moet akkoord gaan met de voorwaarden om verder te gaan</span>
            </div>

            <!-- Submit to Step 3 (Overzicht) -->
            <div class="msc-btn-bar is-center">
              <button type="button" class="msc-pill-btn" data-action="goto-step" data-target="3">
                <span>Doorgaan naar overzicht</span>
                <svg viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                  <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </button>
            </div>

          </section>
        </div><!-- /#msc-step-payment -->


        <!-- ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
             STEP 3: OVERZICHT (REVIEW & PLACE ORDER)
        ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━ -->
        <div class="msc-page-step" id="msc-step-review" data-step-screen="3" hidden>
          <section class="msc-block-section msc-review-section">

            <!-- Review Row: Contact -->
            <div class="msc-review-row">
              <div class="msc-review-header">
                <h2 class="msc-review-title">Contact</h2>
              </div>
              <div class="msc-review-content" id="rev-contact-content">
                <span class="msc-rev-email">Alex@gmail.com</span>
              </div>
              <div class="msc-review-action">
                <button type="button" class="msc-edit-link" data-action="goto-step" data-target="1">Bewerken</button>
              </div>
            </div>

            <!-- Review Row: Verzending -->
            <div class="msc-review-row">
              <div class="msc-review-header">
                <h2 class="msc-review-title">Verzending</h2>
              </div>
              <div class="msc-review-content" id="rev-shipping-content">
                <div class="msc-rev-name">Alex</div>
                <div class="msc-rev-addr">Universiteitsstraat 12</div>
                <div class="msc-rev-city">1012 AB Amsterdam</div>
                <div class="msc-rev-phone">(020) 123 4567</div>
                <div class="msc-rev-method">PostNL brievenbuspakje+ &ndash; &euro;5,00</div>
                <div class="msc-rev-eta"><?php echo esc_html( $eta_text ); ?></div>
              </div>
              <div class="msc-review-action">
                <button type="button" class="msc-edit-link" data-action="goto-step" data-target="1">Bewerken</button>
              </div>
            </div>

            <!-- Review Row: Betaling -->
            <div class="msc-review-row">
              <div class="msc-review-header">
                <h2 class="msc-review-title">Betaling</h2>
              </div>
              <div class="msc-review-content" id="rev-payment-content">
                <div class="msc-rev-pay-head">
                  <span class="msc-ideal-pill">iDEAL</span>
                  <span class="msc-rev-pay-title">iDEAL</span>
                </div>
                <p class="msc-rev-pay-desc">Je wordt doorgestuurd naar iDEAL om je bank te kiezen en de betaling veilig af te ronden.</p>
              </div>
              <div class="msc-review-action">
                <button type="button" class="msc-edit-link" data-action="goto-step" data-target="2">Bewerken</button>
              </div>
            </div>

            <!-- Place Order Button -->
            <?php wp_nonce_field( 'woocommerce-process_checkout', 'woocommerce-process-checkout-nonce' ); ?>
            <div class="msc-btn-bar is-center msc-place-order-bar">
              <button
                type="submit"
                id="place_order"
                name="woocommerce_checkout_place_order"
                class="msc-pill-btn msc-place-order"
                value="<?php echo esc_attr( apply_filters( 'woocommerce_order_button_text', __( 'Bestelling plaatsen', 'chiengtori' ) ) ); ?>"
              >
                <span><?php echo esc_html( apply_filters( 'woocommerce_order_button_text', __( 'Bestelling plaatsen', 'chiengtori' ) ) ); ?></span>
                <svg viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                  <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </button>
            </div>

          </section>
        </div><!-- /#msc-step-review -->

      </form>
    </div><!-- /.msc-form-col -->

    <!-- ─── RIGHT COLUMN: Persistent Besteloverzicht ─── -->
    <aside class="msc-order-panel" aria-labelledby="msc-panel-title">
      <div class="msc-order-card">
        <h2 class="msc-order-card-title" id="msc-panel-title">Besteloverzicht</h2>

        <div class="msc-order-lines">
          <div class="msc-order-line">
            <span class="msc-ol-lbl" id="msc-subtotal-label">
              <?php echo esc_html( sprintf(
                _n( 'Subtotaal (%d artikel)', 'Subtotaal (%d artikelen)', $cart_count, 'chiengtori' ),
                $cart_count
              ) ); ?>
            </span>
            <span class="msc-ol-val" id="msc-subtotal-val">
              <?php echo $cart ? $cart->get_cart_subtotal() : '&euro;0'; ?>
            </span>
          </div>

          <div class="msc-order-line" id="msc-shipping-row">
            <span class="msc-ol-lbl">Verzend- en administratiekosten</span>
            <span class="msc-ol-val" id="msc-shipping-val">
              <?php
              if ( $cart && $cart->needs_shipping() ) {
                  $shipping_total = $cart->get_cart_shipping_total();
                  echo $shipping_total ? $shipping_total : '&euro;5,00'; // phpcs:ignore
              } else {
                  echo '&euro;0';
              }
              ?>
            </span>
          </div>

          <?php
          $tax = $cart ? $cart->get_cart_tax() : 0;
          ?>
          <div class="msc-order-line" id="msc-tax-row">
            <span class="msc-ol-lbl">Belasting</span>
            <span class="msc-ol-val" id="msc-tax-val">
              <?php echo $tax > 0 ? wc_price( $tax ) : '&euro;0'; // phpcs:ignore ?>
            </span>
          </div>
        </div>

        <hr class="msc-order-divider">

        <div class="msc-order-total-row">
          <span class="msc-ot-lbl">Totaal</span>
          <span class="msc-ot-val" id="msc-total-val">
            <?php echo $cart ? $cart->get_cart_total() : '&euro;0'; // phpcs:ignore ?>
          </span>
        </div>
      </div>
    </aside>

  </div><!-- /.msc-layout -->
</div><!-- /.msc-wrapper -->

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
