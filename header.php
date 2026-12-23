<?php
/**
 * Chiengtori Common Header Template
 *
 * @package Chiengtori
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php if ( ! ( function_exists( 'has_site_icon' ) && has_site_icon() ) ) : ?>
  <link rel="icon" type="image/svg+xml" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/svgs/ideal logo.svg' ); ?>">
  <link rel="alternate icon" type="image/png" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/payment-ideal.png' ); ?>">
  <link rel="apple-touch-icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/images/payment-ideal.png' ); ?>">
  <?php endif; ?>
  <?php wp_head(); ?>
</head>
<body <?php body_class( chiengtori_is_active( 'privacy' ) ? 'page-privacy-body' : '' ); ?>>
<?php wp_body_open(); ?>

<header class="site-header" id="common-header">
  <div class="header-inner">
    <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Chiengtori Home">
      <svg class="logo-mark" viewBox="0 0 48 48" aria-hidden="true">
        <rect x="4" y="11" width="20" height="32" fill="#1544DD" stroke="#123C2B" stroke-width="1"/>
        <rect x="24" y="11" width="20" height="32" fill="#75DEB0" stroke="#123C2B" stroke-width="1"/>
        <line x1="24" y1="20" x2="24" y2="43" stroke="#F7F8F5" stroke-width="1"/>
        <rect x="18" y="2" width="12" height="12" fill="#FF5A4F" stroke="#123C2B" stroke-width="1"/>
      </svg>
      <span class="name">Chiengtori</span>
    </a>

    <nav class="main-nav" aria-label="<?php esc_attr_e( 'Hoofdnavigatie', 'chiengtori' ); ?>">
      <div class="nav-links">
        <a href="<?php echo esc_url( chiengtori_page_url( 'boeken' ) ); ?>" class="nav-link <?php echo chiengtori_is_active( 'boeken' ) ? 'active' : ''; ?>" data-page="boeken"><?php esc_html_e( 'Boeken', 'chiengtori' ); ?></a>
        <a href="<?php echo esc_url( chiengtori_page_url( 'over-ons' ) ); ?>" class="nav-link <?php echo chiengtori_is_active( 'about' ) ? 'active' : ''; ?>" data-page="about"><?php esc_html_e( 'Over ons', 'chiengtori' ); ?></a>
        <a href="<?php echo esc_url( chiengtori_page_url( 'over-ons' ) . '#manifest' ); ?>" class="nav-link" data-page="manifest"><?php esc_html_e( 'Ons manifest', 'chiengtori' ); ?></a>
        <a href="<?php echo esc_url( chiengtori_page_url( 'contact' ) ); ?>" class="nav-link <?php echo chiengtori_is_active( 'contact' ) ? 'active' : ''; ?>" data-page="contact"><?php esc_html_e( 'Contact', 'chiengtori' ); ?></a>
      </div>
      <?php
      $chiengtori_cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
      $chiengtori_cart_url   = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
      ?>
      <a href="<?php echo esc_url( $chiengtori_cart_url ); ?>" class="cart-wrap" id="header-cart-icon" aria-label="<?php echo esc_attr( sprintf( __( 'Winkelmand (%d items)', 'chiengtori' ), $chiengtori_cart_count ) ); ?>">
        <svg viewBox="0 0 30 30" fill="none" stroke="#123C2B" stroke-width="1.6" aria-hidden="true">
          <path d="M6 9h18l-2 13H8L6 9Z"/>
          <path d="M11 9V7a4 4 0 0 1 8 0v2"/>
        </svg>
        <span class="cart-badge" <?php echo $chiengtori_cart_count === 0 ? 'style="display:none;"' : ''; ?>><?php echo esc_html( $chiengtori_cart_count ); ?></span>
      </a>
    </nav>

    <div class="header-actions">
      <!-- Mobile cart: always visible in the mobile header (desktop cart is in the main nav) -->
      <a href="<?php echo esc_url( $chiengtori_cart_url ); ?>" class="cart-wrap cart-wrap-mobile" id="header-cart-icon-mobile" aria-label="<?php echo esc_attr( sprintf( __( 'Winkelmand (%d items)', 'chiengtori' ), $chiengtori_cart_count ) ); ?>">
        <svg viewBox="0 0 30 30" fill="none" stroke="#123C2B" stroke-width="1.6" aria-hidden="true">
          <path d="M6 9h18l-2 13H8L6 9Z"/>
          <path d="M11 9V7a4 4 0 0 1 8 0v2"/>
        </svg>
        <span class="cart-badge" <?php echo $chiengtori_cart_count === 0 ? 'style="display:none;"' : ''; ?>><?php echo esc_html( $chiengtori_cart_count ); ?></span>
      </a>

      <a class="cta-pill" href="<?php echo esc_url( home_url( '/#nieuwsbrief' ) ); ?>">
        <span><?php esc_html_e( 'Blijf op de hoogte', 'chiengtori' ); ?></span>
        <svg class="icon-arrow" viewBox="0 0 15 15" fill="none" stroke="#123C2B" stroke-width="1.4" aria-hidden="true">
          <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>

      <!-- Mobile Hamburger Button -->
      <button class="hamburger" id="hamburger-btn" aria-label="<?php esc_attr_e( 'Menu openen', 'chiengtori' ); ?>" aria-expanded="false" aria-controls="mobile-menu">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </div>

  <!-- Mobile Dropdown Navigation -->
  <div class="mobile-menu" id="mobile-menu">
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mobile-link"><?php esc_html_e( 'Home', 'chiengtori' ); ?></a>
    <a href="<?php echo esc_url( chiengtori_page_url( 'boeken' ) ); ?>" class="mobile-link"><?php esc_html_e( 'Boeken', 'chiengtori' ); ?></a>
    <a href="<?php echo esc_url( chiengtori_page_url( 'over-ons' ) ); ?>" class="mobile-link"><?php esc_html_e( 'Over ons', 'chiengtori' ); ?></a>
    <a href="<?php echo esc_url( chiengtori_page_url( 'over-ons' ) . '#manifest' ); ?>" class="mobile-link"><?php esc_html_e( 'Ons manifest', 'chiengtori' ); ?></a>
    <a href="<?php echo esc_url( chiengtori_page_url( 'contact' ) ); ?>" class="mobile-link"><?php esc_html_e( 'Contact', 'chiengtori' ); ?></a>
    <div class="mobile-footer-action">
      <a class="cta-pill" href="<?php echo esc_url( home_url( '/#nieuwsbrief' ) ); ?>">
        <span><?php esc_html_e( 'Blijf op de hoogte', 'chiengtori' ); ?></span>
        <svg class="icon-arrow" viewBox="0 0 15 15" fill="none" stroke="#123C2B" stroke-width="1.4">
          <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
    </div>
  </div>
</header>
