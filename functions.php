<?php
/**
 * Chiengtori Theme Functions & Definitions
 *
 * @package Chiengtori
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

define( 'CHIENGTORI_VERSION', '1.0.0' );
define( 'CHIENGTORI_DIR', get_template_directory() );
define( 'CHIENGTORI_URI', get_template_directory_uri() );

/**
 * Theme Setup
 */
function chiengtori_setup() {
    // Add default title tag support
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails
    add_theme_support( 'post-thumbnails' );

    // HTML5 markup support
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // WooCommerce Support
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    // Register navigation menus
    register_nav_menus( array(
        'primary' => esc_html__( 'Hoofdnavigatie', 'chiengtori' ),
        'footer'  => esc_html__( 'Footernavigatie', 'chiengtori' ),
    ) );
}
add_action( 'after_setup_theme', 'chiengtori_setup' );

/**
 * Handle "Koop nu!" Instant Checkout Redirect
 */
function chiengtori_buy_now_redirect( $url ) {
    if ( isset( $_REQUEST['buy_now'] ) && function_exists( 'wc_get_checkout_url' ) ) {
        return wc_get_checkout_url();
    }
    return $url;
}
add_filter( 'woocommerce_add_to_cart_redirect', 'chiengtori_buy_now_redirect' );

/**
 * Helper: Retrieve Product Book Meta (Auteur, Leeftijd, Pagina's, Seizoen)
 */
function chiengtori_get_book_meta( $product_id, $field ) {
    if ( ! function_exists( 'wc_get_product' ) ) {
        return '';
    }
    $product = is_a( $product_id, 'WC_Product' ) ? $product_id : wc_get_product( $product_id );
    if ( ! $product ) {
        return '';
    }

    $val = '';
    // Check WooCommerce attributes (e.g. pa_auteur or custom attribute Auteur)
    if ( method_exists( $product, 'get_attribute' ) ) {
        $val = $product->get_attribute( $field );
        if ( ! $val ) {
            $val = $product->get_attribute( 'pa_' . sanitize_title( $field ) );
        }
    }
    // Check custom post meta
    if ( ! $val ) {
        $val = get_post_meta( $product->get_id(), '_' . $field, true );
        if ( ! $val ) {
            $val = get_post_meta( $product->get_id(), $field, true );
        }
    }
    return $val;
}

/**
 * Enqueue Styles and Scripts
 */
function chiengtori_scripts() {
    // Google Fonts
    wp_enqueue_style(
        'chiengtori-google-fonts',
        'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap',
        array(),
        null
    );

    // Main Compiled Stylesheet (cache-busted with filemtime)
    $css_version = file_exists( CHIENGTORI_DIR . '/assets/css/style.css' )
        ? filemtime( CHIENGTORI_DIR . '/assets/css/style.css' )
        : CHIENGTORI_VERSION;

    wp_enqueue_style(
        'chiengtori-main-style',
        CHIENGTORI_URI . '/assets/css/style.css',
        array(),
        $css_version
    );

    // Root Theme Stylesheet
    wp_enqueue_style(
        'chiengtori-theme-style',
        get_stylesheet_uri(),
        array( 'chiengtori-main-style' ),
        $css_version
    );

    // Main Interactive JS
    wp_enqueue_script(
        'chiengtori-main-script',
        CHIENGTORI_URI . '/assets/js/main.js',
        array( 'jquery' ),
        CHIENGTORI_VERSION,
        true
    );

    // Pass WooCommerce endpoints and nonces to JS
    wp_localize_script(
        'chiengtori-main-script',
        'chiengtori_vars',
        array(
            'ajax_url'     => admin_url( 'admin-ajax.php' ),
            'nonce'        => wp_create_nonce( 'chiengtori_cart_nonce' ),
            'cart_url'     => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' ),
            'checkout_url' => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' ),
        )
    );
}
add_action( 'wp_enqueue_scripts', 'chiengtori_scripts' );

/**
 * Dequeue WooCommerce Default Styles
 * We handle all styling ourselves — WooCommerce CSS would conflict.
 */
function chiengtori_dequeue_woocommerce_styles( $enqueue_styles ) {
    // Remove all default WooCommerce stylesheets
    unset( $enqueue_styles['woocommerce-general'] );
    unset( $enqueue_styles['woocommerce-layout'] );
    unset( $enqueue_styles['woocommerce-smallscreen'] );
    return $enqueue_styles;
}
add_filter( 'woocommerce_enqueue_styles', 'chiengtori_dequeue_woocommerce_styles' );

/**
 * Disable WooCommerce Block Styles (for classic shortcode pages)
 */
add_action( 'wp_enqueue_scripts', function() {
    wp_dequeue_style( 'wc-blocks-style' );
    wp_dequeue_style( 'wc-blocks-vendors-style' );
    wp_dequeue_style( 'woocommerce-inline' );
}, 100 );

/**
 * Remove default coupon and login notices above checkout stepper
 */
remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );
remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_login_form', 10 );

/**
 * Enqueue Multi-Step Checkout JS (checkout page and template)
 */
add_action( 'wp_enqueue_scripts', function() {
    global $post;
    $has_checkout_shortcode = is_a( $post, 'WP_Post' ) && has_shortcode( $post->post_content, 'woocommerce_checkout' );

    $is_checkout_page = ( function_exists( 'is_checkout' ) && is_checkout() )
        || is_page_template( 'page-templates/template-checkout.php' )
        || is_page_template( 'template-checkout.php' )
        || is_page_template( 'page-checkout.php' )
        || is_page( array( 'checkout', 'afrekenen', 'check', 'bestellen' ) )
        || $has_checkout_shortcode;

    if ( $is_checkout_page && ! ( function_exists( 'is_order_received_page' ) && is_order_received_page() ) ) {
        wp_enqueue_script(
            'chiengtori-checkout-steps',
            CHIENGTORI_URI . '/assets/js/checkout-steps.js',
            array( 'jquery' ),
            CHIENGTORI_VERSION,
            true  // footer
        );
    }
} );

/**
 * WooCommerce Live AJAX Cart Fragment for Header Cart Icon
 */
function chiengtori_cart_fragments( $fragments ) {
    $cart_count = ( function_exists( 'WC' ) && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
    $cart_url   = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );

    // Desktop cart (in the main nav) and mobile cart (in the mobile header)
    $cart_icons = array(
        'a#header-cart-icon'        => array( 'header-cart-icon', 'cart-wrap' ),
        'a#header-cart-icon-mobile' => array( 'header-cart-icon-mobile', 'cart-wrap cart-wrap-mobile' ),
    );

    foreach ( $cart_icons as $selector => $icon ) {
        ob_start();
        ?>
        <a href="<?php echo esc_url( $cart_url ); ?>" class="<?php echo esc_attr( $icon[1] ); ?>" id="<?php echo esc_attr( $icon[0] ); ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Winkelmand (%d items)', 'chiengtori' ), $cart_count ) ); ?>">
          <svg viewBox="0 0 30 30" fill="none" stroke="#123C2B" stroke-width="1.6" aria-hidden="true">
            <path d="M6 9h18l-2 13H8L6 9Z"/>
            <path d="M11 9V7a4 4 0 0 1 8 0v2"/>
          </svg>
          <span class="cart-badge" <?php echo $cart_count === 0 ? 'style="display:none;"' : ''; ?>><?php echo esc_html( $cart_count ); ?></span>
        </a>
        <?php
        $fragments[ $selector ] = ob_get_clean();
    }

    return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'chiengtori_cart_fragments' );

/**
 * AJAX Add to Cart Handler for Single Product Page
 */
function chiengtori_ajax_add_to_cart() {
    $product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
    $quantity   = isset( $_POST['quantity'] ) ? absint( $_POST['quantity'] ) : 1;

    if ( ! $product_id || ! function_exists( 'WC' ) ) {
        wp_send_json_error( array( 'message' => esc_html__( 'Ongeldig product.', 'chiengtori' ) ) );
    }

    $passed_validation = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, $quantity );
    if ( $passed_validation && WC()->cart->add_to_cart( $product_id, $quantity ) ) {
        do_action( 'woocommerce_ajax_added_to_cart', $product_id );

        $count = WC()->cart->get_cart_contents_count();
        wp_send_json_success( array(
            'cart_count' => $count,
            'cart_url'   => wc_get_cart_url(),
            'message'    => esc_html__( 'Toegevoegd aan winkelmand!', 'chiengtori' ),
        ) );
    }

    wp_send_json_error( array( 'message' => esc_html__( 'Kon product niet toevoegen.', 'chiengtori' ) ) );
}
add_action( 'wp_ajax_chiengtori_ajax_add_to_cart', 'chiengtori_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_chiengtori_ajax_add_to_cart', 'chiengtori_ajax_add_to_cart' );

/**
 * AJAX Update Cart Item Quantity
 */
function chiengtori_update_cart_item_qty() {
    $cart_item_key = isset( $_POST['cart_item_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) ) : '';
    $quantity      = isset( $_POST['quantity'] ) ? absint( $_POST['quantity'] ) : 1;

    if ( ! $cart_item_key || ! function_exists( 'WC' ) || ! WC()->cart ) {
        wp_send_json_error( array( 'message' => esc_html__( 'Ongeldig winkelmandje.', 'chiengtori' ) ) );
    }

    WC()->cart->set_quantity( $cart_item_key, $quantity, true );

    $cart_count = WC()->cart->get_cart_contents_count();
    $subtotal   = WC()->cart->get_cart_subtotal();
    $shipping   = WC()->cart->needs_shipping() ? WC()->cart->get_cart_shipping_total() : '&euro;4';
    $tax        = WC()->cart->get_cart_tax();
    $total      = WC()->cart->get_cart_total();

    wp_send_json_success( array(
        'cart_count' => $cart_count,
        'subtotal'   => $subtotal,
        'shipping'   => $shipping,
        'tax'        => $tax ? wc_price( $tax ) : '&euro;0',
        'total'      => $total,
    ) );
}
add_action( 'wp_ajax_chiengtori_update_cart_item_qty', 'chiengtori_update_cart_item_qty' );
add_action( 'wp_ajax_nopriv_chiengtori_update_cart_item_qty', 'chiengtori_update_cart_item_qty' );

/**
 * AJAX Remove Cart Item
 */
function chiengtori_remove_cart_item() {
    $cart_item_key = isset( $_POST['cart_item_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) ) : '';

    if ( ! $cart_item_key || ! function_exists( 'WC' ) || ! WC()->cart ) {
        wp_send_json_error( array( 'message' => esc_html__( 'Ongeldig item.', 'chiengtori' ) ) );
    }

    WC()->cart->remove_cart_item( $cart_item_key );

    $cart_count = WC()->cart->get_cart_contents_count();
    $subtotal   = WC()->cart->get_cart_subtotal();
    $shipping   = WC()->cart->needs_shipping() ? WC()->cart->get_cart_shipping_total() : '&euro;4';
    $tax        = WC()->cart->get_cart_tax();
    $total      = WC()->cart->get_cart_total();

    wp_send_json_success( array(
        'cart_count' => $cart_count,
        'subtotal'   => $subtotal,
        'shipping'   => $shipping,
        'tax'        => $tax ? wc_price( $tax ) : '&euro;0',
        'total'      => $total,
    ) );
}
add_action( 'wp_ajax_chiengtori_remove_cart_item', 'chiengtori_remove_cart_item' );
add_action( 'wp_ajax_nopriv_chiengtori_remove_cart_item', 'chiengtori_remove_cart_item' );

/**
 * Preconnect for Google Fonts
 */
function chiengtori_resource_hints( $urls, $relation_type ) {
    if ( 'preconnect' === $relation_type ) {
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
        );
        $urls[] = array(
            'href'        => 'https://fonts.gstatic.com',
            'crossorigin' => 'anonymous',
        );
    }
    return $urls;
}
add_filter( 'wp_resource_hints', 'chiengtori_resource_hints', 10, 2 );

/**
 * Helper: Asset URL
 */
function chiengtori_asset( $relative_path ) {
    return esc_url( CHIENGTORI_URI . '/assets/' . ltrim( $relative_path, '/' ) );
}

/**
 * Helper: Resolve Page URL by common slugs or template
 */
function chiengtori_page_url( $slug_or_template ) {
    // Check if page exists by slug
    $page = get_page_by_path( $slug_or_template );
    if ( $page ) {
        return get_permalink( $page->ID );
    }

    // Check by page template
    $pages = get_pages( array(
        'meta_key'   => '_wp_page_template',
        'meta_value' => 'page-templates/' . $slug_or_template . '.php',
        'number'     => 1,
    ) );

    if ( ! empty( $pages ) ) {
        return get_permalink( $pages[0]->ID );
    }

    // Fallback to home_url slug
    return home_url( '/' . ltrim( $slug_or_template, '/' ) . '/' );
}

/**
 * Helper: Check if page is active
 */
function chiengtori_is_active( $page_type ) {
    switch ( $page_type ) {
        case 'home':
            return is_front_page();
        case 'boeken':
        case 'books':
            return is_page( array( 'boeken', 'books' ) ) || is_page_template( 'page-templates/template-books.php' );
        case 'about':
        case 'over-ons':
            return is_page( array( 'about', 'over-ons' ) ) || is_page_template( 'page-templates/template-about.php' );
        case 'contact':
            return is_page( 'contact' ) || is_page_template( 'page-templates/template-contact.php' );
        case 'privacy':
            return is_page( array( 'privacy', 'privacybeleid' ) ) || is_page_template( 'page-templates/template-privacy.php' );
        default:
            return false;
    }
}

/**
 * Default Favicon / Site Icon fallback (iDEAL logo)
 */
function chiengtori_favicon_fallback() {
    if ( ! ( function_exists( 'has_site_icon' ) && has_site_icon() ) ) {
        $icon_svg = get_template_directory_uri() . '/assets/images/svgs/ideal logo.svg';
        $icon_png = get_template_directory_uri() . '/assets/images/payment-ideal.png';
        echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( $icon_svg ) . '">' . "\n";
        echo '<link rel="alternate icon" type="image/png" href="' . esc_url( $icon_png ) . '">' . "\n";
        echo '<link rel="apple-touch-icon" href="' . esc_url( $icon_png ) . '">' . "\n";
    }
}
add_action( 'admin_head', 'chiengtori_favicon_fallback', 1 );
add_action( 'login_head', 'chiengtori_favicon_fallback', 1 );

function chiengtori_site_icon_url_fallback( $url ) {
    if ( empty( $url ) ) {
        return get_template_directory_uri() . '/assets/images/svgs/ideal logo.svg';
    }
    return $url;
}
add_filter( 'get_site_icon_url', 'chiengtori_site_icon_url_fallback' );

/**
 * Save Gift Message and Custom Fields to WooCommerce Order
 */
add_action( 'woocommerce_checkout_update_order_meta', function( $order_id ) {
    if ( ! empty( $_POST['msc_gift_message'] ) ) {
        $gift_msg = sanitize_textarea_field( wp_unslash( $_POST['msc_gift_message'] ) );
        update_post_meta( $order_id, '_msc_gift_message', $gift_msg );
        $order = wc_get_order( $order_id );
        if ( $order ) {
            $order->add_order_note( sprintf( __( 'Cadeauboodschap: %s', 'chiengtori' ), $gift_msg ) );
        }
    }
} );

/**
 * Bypass strict postal code regex formatting validation to support test & international inputs
 */
add_filter( 'woocommerce_validate_postcode', '__return_true', 999 );
add_filter( 'woocommerce_default_address_fields', function( $fields ) {
    if ( isset( $fields['postcode'] ) ) {
        $fields['postcode']['validate'] = array();
    }
    return $fields;
}, 999 );

/**
 * Automatically sync billing fields to shipping fields before WooCommerce validation
 */
add_action( 'woocommerce_checkout_process', function() {
    $fields = array( 'first_name', 'last_name', 'address_1', 'address_2', 'city', 'state', 'postcode', 'country' );
    foreach ( $fields as $field ) {
        if ( empty( $_POST[ 'shipping_' . $field ] ) && ! empty( $_POST[ 'billing_' . $field ] ) ) {
            $_POST[ 'shipping_' . $field ] = sanitize_text_field( wp_unslash( $_POST[ 'billing_' . $field ] ) );
        }
    }
    if ( empty( $_POST['shipping_country'] ) ) {
        $_POST['shipping_country'] = ! empty( $_POST['billing_country'] ) ? sanitize_text_field( wp_unslash( $_POST['billing_country'] ) ) : 'NL';
    }
} );

