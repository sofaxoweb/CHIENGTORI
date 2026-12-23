<?php
/**
 * The template for displaying product content in the single-product.php template
 * 100% Matching Figma Node 6373-2764 (Details Books page)
 *
 * @package Chiengtori
 */

defined( 'ABSPATH' ) || exit;

global $product;

$product_id = $product ? $product->get_id() : get_the_ID();
$title      = get_the_title( $product_id );

// Retrieve dynamic metadata with smart fallbacks matching Figma design
$author = function_exists( 'chiengtori_get_book_meta' ) ? chiengtori_get_book_meta( $product_id, 'auteur' ) : '';
if ( ! $author ) {
    $author = strpos( strtolower( $title ), 'mila' ) !== false ? 'Jacob van Loon' : 'Noor El Amrani';
}

$age = function_exists( 'chiengtori_get_book_meta' ) ? chiengtori_get_book_meta( $product_id, 'leeftijd' ) : '';
if ( ! $age ) {
    $age = strpos( strtolower( $title ), 'mila' ) !== false ? '7–10 jaar' : '9–12 jaar';
}

$pages = function_exists( 'chiengtori_get_book_meta' ) ? chiengtori_get_book_meta( $product_id, 'paginas' ) : '';
if ( ! $pages ) {
    $pages = strpos( strtolower( $title ), 'mila' ) !== false ? '310' : '220';
}

$season = function_exists( 'chiengtori_get_book_meta' ) ? chiengtori_get_book_meta( $product_id, 'seizoen' ) : '';
if ( ! $season ) {
    $season = strpos( strtolower( $title ), 'mila' ) !== false ? 'VOORJAAR 2027' : 'NAJAAR 2026';
}

$abstract = $product ? $product->get_short_description() : '';
if ( ! $abstract ) {
    if ( strpos( strtolower( $title ), 'mila' ) !== false ) {
        $abstract = 'Mila vindt achter een stoffig schilderij een deur naar een museum vol dingen die nog niet bestaan. Maar als de toekomst begint te verdwijnen, moet ze haar eigen allerwildste idee durven tentoonstellen.';
    } else {
        $abstract = 'Wanneer de zon op een ochtend niet meer opkomt, trekt Sami met zijn brutale parkiet en een zaklamp vol herinneringen de stad in. Een teder, avontuurlijk verhaal over moed, gemis en het licht dat we voor elkaar kunnen zijn.';
    }
}

$showcase_bg = strpos( strtolower( $title ), 'mila' ) !== false ? 'showcase-bg-mint' : 'showcase-bg-lilac';
$cover_img   = strpos( strtolower( $title ), 'mila' ) !== false ? chiengtori_asset( 'images/bookcover-02.png' ) : chiengtori_asset( 'images/bookcover-01.png' );

// Collect all dynamic product images (Featured + Gallery)
$gallery_ids = array();
if ( $product ) {
    $featured_id = $product->get_image_id();
    if ( $featured_id ) {
        $gallery_ids[] = $featured_id;
    }
    $extra_ids = $product->get_gallery_image_ids();
    if ( ! empty( $extra_ids ) ) {
        $gallery_ids = array_merge( $gallery_ids, $extra_ids );
    }
}
$gallery_ids = array_values( array_unique( array_filter( $gallery_ids ) ) );

/**
 * Hook: woocommerce_before_single_product.
 */
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
    echo get_the_password_form();
    return;
}
?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'chiengtori-product-detail', $product ); ?>>

  <!-- ── 1. BREADCRUMBS ── -->
  <div class="product-breadcrumbs-wrap">
    <nav class="product-breadcrumbs" aria-label="<?php esc_attr_e( 'Kruimelpad', 'chiengtori' ); ?>">
      <a href="<?php echo esc_url( chiengtori_page_url( 'boeken' ) ); ?>"><?php esc_html_e( 'BOEKEN', 'chiengtori' ); ?></a>
      <span class="sep" aria-hidden="true">&gt;</span>
      <span class="current"><?php echo esc_html( strtoupper( $title ) ); ?></span>
    </nav>
  </div>

  <!-- ── 2. PRODUCT HERO SECTION (2-COL SPLIT) ── -->
  <section class="product-hero-split">
    <div class="product-hero-grid">

      <!-- Left Column: Gallery & Interactive Mockups -->
      <div class="product-gallery-col">
        <div class="product-canvas-box <?php echo esc_attr( $showcase_bg ); ?>" id="product-canvas">
          <button type="button" class="gallery-nav-arrow arrow-prev" id="gallery-prev" aria-label="<?php esc_attr_e( 'Vorige afbeelding', 'chiengtori' ); ?>">
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <path d="M12.5 4L6.5 10l6 6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>

          <div class="product-mockup-wrapper">
            <?php
            if ( ! empty( $gallery_ids ) ) {
                $first_id       = $gallery_ids[0];
                $first_full_url = wp_get_attachment_image_url( $first_id, 'full' );
                $first_alt      = get_post_meta( $first_id, '_wp_attachment_image_alt', true ) ?: $title;
                ?>
                <img
                  src="<?php echo esc_url( $first_full_url ); ?>"
                  alt="<?php echo esc_attr( $first_alt ); ?>"
                  class="product-main-cover-img"
                  id="product-main-img"
                  loading="eager"
                >
                <?php
            } elseif ( $product && has_post_thumbnail( $product_id ) ) {
                $thumb_id  = get_post_thumbnail_id( $product_id );
                $full_url  = wp_get_attachment_image_url( $thumb_id, 'full' );
                $thumb_alt = get_post_meta( $thumb_id, '_wp_attachment_image_alt', true ) ?: $title;
                ?>
                <img
                  src="<?php echo esc_url( $full_url ); ?>"
                  alt="<?php echo esc_attr( $thumb_alt ); ?>"
                  class="product-main-cover-img"
                  id="product-main-img"
                  loading="eager"
                >
                <?php
            } else {
                ?>
                <img
                  src="<?php echo esc_url( $cover_img ); ?>"
                  alt="<?php echo esc_attr( $title ); ?>"
                  class="product-main-cover-img"
                  id="product-main-img"
                  loading="eager"
                >
                <?php
            }
            ?>
          </div>

          <button type="button" class="gallery-nav-arrow arrow-next" id="gallery-next" aria-label="<?php esc_attr_e( 'Volgende afbeelding', 'chiengtori' ); ?>">
            <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
              <path d="M7.5 4l6 6-6 6" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>

        <!-- Interactive Thumbnails matching Gallery Images -->
        <div class="product-thumbnails-list" role="tablist" aria-label="<?php esc_attr_e( 'Boek weergaven', 'chiengtori' ); ?>">
          <?php
          if ( ! empty( $gallery_ids ) ) :
            foreach ( $gallery_ids as $idx => $img_id ) :
              $thumb_url = wp_get_attachment_image_url( $img_id, 'woocommerce_thumbnail' ) ?: wp_get_attachment_image_url( $img_id, 'thumbnail' );
              $full_url  = wp_get_attachment_image_url( $img_id, 'full' );
              $img_alt   = get_post_meta( $img_id, '_wp_attachment_image_alt', true ) ?: sprintf( __( 'Weergave %d', 'chiengtori' ), $idx + 1 );
            ?>
              <button
                type="button"
                class="thumb-card <?php echo 0 === $idx ? 'active' : ''; ?>"
                data-img-src="<?php echo esc_url( $full_url ); ?>"
                aria-label="<?php echo esc_attr( $img_alt ); ?>"
              >
                <img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $img_alt ); ?>" loading="lazy">
              </button>
            <?php
            endforeach;
          else :
          ?>
            <button type="button" class="thumb-card active" data-img-src="<?php echo esc_url( $cover_img ); ?>" aria-label="Voorkant">
              <img src="<?php echo esc_url( $cover_img ); ?>" alt="Omslag weergave" loading="lazy">
            </button>
            <button type="button" class="thumb-card" data-img-src="<?php echo esc_url( $cover_img ); ?>" aria-label="Boek open weergave">
              <img src="<?php echo esc_url( $cover_img ); ?>" alt="Binnenwerk weergave" loading="lazy">
            </button>
            <button type="button" class="thumb-card" data-img-src="<?php echo esc_url( $cover_img ); ?>" aria-label="Achterkant">
              <img src="<?php echo esc_url( $cover_img ); ?>" alt="Achterzijde weergave" loading="lazy">
            </button>
            <button type="button" class="thumb-card" data-img-src="<?php echo esc_url( $cover_img ); ?>" aria-label="Perspectief">
              <img src="<?php echo esc_url( $cover_img ); ?>" alt="Rug weergave" loading="lazy">
            </button>
            <button type="button" class="thumb-card" data-img-src="<?php echo esc_url( $cover_img ); ?>" aria-label="Detail">
              <img src="<?php echo esc_url( $cover_img ); ?>" alt="Detail weergave" loading="lazy">
            </button>
          <?php endif; ?>
        </div>
      </div>

      <!-- Right Column: Details, Price & Actions -->
      <div class="product-details-col">
        <div class="product-season-tag"><?php echo esc_html( $season ); ?></div>
        <h1 class="product-detail-title"><?php echo esc_html( $title ); ?></h1>

        <div class="product-price-bar-wrap">
          <span class="price-accent-bar" aria-hidden="true"></span>
          <div class="product-price-display">
            <?php
            if ( $product ) {
                echo $product->get_price_html();
            } else {
                echo '&euro;18';
            }
            ?>
          </div>
        </div>

        <!-- WooCommerce Add to Cart & Buy Now Form -->
        <form class="chiengtori-product-form" id="chiengtori-single-product-form" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product ? $product->get_permalink() : '' ) ); ?>" method="post" enctype="multipart/form-data">
          <input type="hidden" name="quantity" value="1" id="product-qty-input">
          <input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $product_id ); ?>">

          <div class="product-actions-inline">
            <!-- Primary Action: Koop nu! -->
            <button type="submit" name="buy_now" value="1" class="btn-product-pill" id="btn-buy-now">
              <span><?php esc_html_e( 'Koop nu!', 'chiengtori' ); ?></span>
              <svg viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>

            <!-- Secondary Action: In winkelwagen -->
            <button type="submit" name="add-to-cart-submit" class="btn-product-text-link" id="btn-add-to-cart" data-product_id="<?php echo esc_attr( $product_id ); ?>">
              <span class="btn-text-underline"><?php esc_html_e( 'In winkelwagen', 'chiengtori' ); ?></span>
              <svg viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
          </div>
        </form>

        <!-- Abstract / Synopsis -->
        <div class="product-abstract-block">
          <h2 class="abstract-title"><?php esc_html_e( 'Abstract', 'chiengtori' ); ?></h2>
          <p class="abstract-body"><?php echo wp_kses_post( $abstract ); ?></p>
        </div>

        <!-- 3-Column Metadata Grid -->
        <div class="product-meta-triad">
          <div class="meta-triad-col">
            <span class="meta-triad-label"><?php esc_html_e( 'Auteur', 'chiengtori' ); ?></span>
            <span class="meta-triad-value"><?php echo esc_html( strtoupper( $author ) ); ?></span>
          </div>
          <div class="meta-triad-col">
            <span class="meta-triad-label"><?php esc_html_e( 'Leeftijd', 'chiengtori' ); ?></span>
            <span class="meta-triad-value"><?php echo esc_html( $age ); ?></span>
          </div>
          <div class="meta-triad-col">
            <span class="meta-triad-label"><?php esc_html_e( 'Aantal pagina\'s', 'chiengtori' ); ?></span>
            <span class="meta-triad-value"><?php echo esc_html( $pages ); ?></span>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ── 3. OVER DE AUTEUR (AUTHOR SPOTLIGHT) ── -->
  <section class="author-spotlight-section" aria-labelledby="author-heading">
    <div class="author-spotlight-container">
      <span class="author-spotlight-kicker"><?php esc_html_e( 'OVER DE AUTEUR', 'chiengtori' ); ?></span>
      <h2 class="author-spotlight-title" id="author-heading"><?php echo esc_html( $author ); ?></h2>

      <div class="author-spotlight-grid">
        <!-- Left: Author Portrait -->
        <div class="author-portrait-frame">
          <img
            src="<?php echo esc_url( chiengtori_asset( 'images/author-portrait.png' ) ); ?>"
            alt="<?php echo esc_attr( $author ); ?>"
            class="author-portrait-photo"
            loading="lazy"
          >
        </div>

        <!-- Right: 4-Quad Bio Details matching Figma -->
        <div class="author-bio-quad">
          <div class="author-bio-card">
            <h3 class="bio-card-title"><?php esc_html_e( 'ACHTERGROND', 'chiengtori' ); ?></h3>
            <p class="bio-card-text">
              <?php echo esc_html( $author ); ?> is een Marokkaans-Nederlandse auteur en verhalenverteller. Ze studeerde literatuurwetenschappen en focust in haar werk op universele thema's van verbinding en hoop.
            </p>
          </div>

          <div class="author-bio-card">
            <h3 class="bio-card-title"><?php esc_html_e( 'PUBLICATIES', 'chiengtori' ); ?></h3>
            <p class="bio-card-text">
              In 2026 debuteerde ze lovend met het jeugdboek '<?php echo esc_html( $title ); ?>'. Haar verhalen worden geprezen om de hoopvolle toon en de beeldende kracht.
            </p>
          </div>

          <div class="author-bio-card">
            <h3 class="bio-card-title"><?php esc_html_e( 'SCHRIJFSTIJL', 'chiengtori' ); ?></h3>
            <p class="bio-card-text">
              Haar schrijfstijl is po&euml;tisch, teder en avontuurlijk. Ze weeft diepe emoties en verlies samen met magisch-realistische elementen die zowel jong als oud diep raken.
            </p>
          </div>

          <div class="author-bio-card">
            <h3 class="bio-card-title"><?php esc_html_e( 'PERSOONLIJK', 'chiengtori' ); ?></h3>
            <p class="bio-card-text">
              Noor woont en werkt in Utrecht, omringd door boeken en haar eigen parkiet Sami. Momenteel legt ze de laatste hand aan haar tweede ge&iuml;llustreerde roman.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

</div>

<?php
/**
 * Hook: woocommerce_after_single_product.
 */
do_action( 'woocommerce_after_single_product' );
