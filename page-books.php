<?php
/**
 * Chiengtori Books Page Template
 *
 * @package Chiengtori
 */

get_header();
?>

<main id="main-content">
  <!-- ═══════════════════════════════ 1. BOOKS HERO ═══ -->
  <section class="books-hero books-hero-desktop" id="top-hero">
    <div class="books-hero-left">
      <div class="books-hero-tags">
        <span>Onze boeken</span>
        <span>Twee verhalen &bull; Binnenkort</span>
      </div>

      <h1 class="books-hero-title">
        Meer dan<br>
        een <span class="line-blue">boek.</span>
      </h1>

      <div class="books-hero-bottom">
        <p class="books-hero-desc">
          Voor nieuwsgierige kinderen, dappere dromers en iedereen die nog weet hoe groot een verhaal kan voelen.
        </p>
        <a class="cta-circle" href="#boeken" aria-label="Ontdek onze boeken">
          <span>Ontdek onze<br>boeken</span>
          <svg viewBox="0 0 28 28" fill="none" stroke="#123C2B" stroke-width="1.6" aria-hidden="true">
            <path d="M6,14 H22 M15,7 L22,14 L15,21" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
      </div>
    </div>

    <div class="books-hero-right">
      <img
        src="<?php echo chiengtori_asset( 'images/books-hero.png' ); ?>"
        alt="Chiengtori boeken op een sokkel omgeven door bloemen en geometrische vormen"
        class="books-hero-img"
        loading="eager"
      >
    </div>
  </section>
  <section class="books-hero books-hero-mobile" id="top-hero">
    <div class="books-hero-right">
      <img
        src="<?php echo chiengtori_asset( 'images/books-hero.png' ); ?>"
        alt="Chiengtori boeken op een sokkel omgeven door bloemen en geometrische vormen"
        class="books-hero-img"
        loading="eager"
      >
    </div> 
  
  <div class="books-hero-left">
      <div class="books-hero-tags">
        <span>Onze boeken</span>
        <span>Twee verhalen &bull; Binnenkort</span>
      </div>

      <h1 class="books-hero-title">
        Meer dan<br>
        een <span class="line-blue">boek.</span>
      </h1>

      <div class="books-hero-bottom">
        <p class="books-hero-desc">
          Voor nieuwsgierige kinderen, dappere dromers en iedereen die nog weet hoe groot een verhaal kan voelen.
        </p>
        <a class="cta-circle" href="#boeken" aria-label="Ontdek onze boeken">
          <span>Ontdek onze<br>boeken</span>
          <svg viewBox="0 0 28 28" fill="none" stroke="#123C2B" stroke-width="1.6" aria-hidden="true">
            <path d="M6,14 H22 M15,7 L22,14 L15,21" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
      </div>
    </div>

  
  </section>

  <!-- ═══════════════════════════════ 2. TICKER MARQUEE ═══ -->
  <div class="ticker" aria-hidden="true">
    <div class="ticker-track">
      <span class="ticker-item">Verhalen met verbeelding <span class="ticker-star">&#10022;</span></span>
      <span class="ticker-item">Boeken om te bewaren <span class="ticker-star">&#10022;</span></span>
      <span class="ticker-item">Kleine stemmen, groots verteld <span class="ticker-star">&#10022;</span></span>
      <span class="ticker-item">Verhalen met verbeelding <span class="ticker-star">&#10022;</span></span>
      <span class="ticker-item">Boeken om te bewaren <span class="ticker-star">&#10022;</span></span>
      <span class="ticker-item">Kleine stemmen, groots verteld <span class="ticker-star">&#10022;</span></span>
    </div>
  </div>

  <!-- ═══════════════════════════════ 3. BOOKS PRODUCT SHOWCASE ═══ -->
  <section class="upcoming-section" id="boeken" aria-labelledby="boeken-title">
    <div class="upcoming-head">
      <div class="upcoming-eyebrow">Binnenkort bij Chiengtori</div>
      <h2 class="upcoming-heading" id="boeken-title">
        Twee verhalen.<br><span class="accent">Een wereld</span> aan ruimte.
      </h2>
      <p class="upcoming-desc">
        Ons eerste fonds groeit rustig en aandachtig. Maak kennis met de eerste twee boeken die straks hun weg naar lezers vinden.
      </p>
    </div>

    <div class="book-cards-list">
      <!-- Book 01: De nacht die blauw bleef -->
      <article class="book-card-item">
        <div class="book-num-col"><span>01</span></div>
        <div class="book-showcase-box showcase-bg-lilac">
          <img
            src="<?php echo chiengtori_asset( 'images/bookcover-01.png' ); ?>"
            alt="Boekomslag: De nacht die blauw bleef door Noor El Amrani"
            class="book-cover-img"
            loading="lazy"
          >
          <div class="mockup-controls">
            <button type="button" class="mockup-ctrl-btn" data-flip aria-label="Vorige weergave van het boek">
              <svg viewBox="0 0 20 20" fill="none"><path d="M12.5 4L6.5 10l6 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <button type="button" class="mockup-ctrl-btn" data-flip aria-label="Volgende weergave van het boek">
              <svg viewBox="0 0 20 20" fill="none"><path d="M7.5 4l6 6-6 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
          </div>
        </div>
        <div class="book-details-box">
          <div class="book-meta-row">
            <span>Najaar 2026</span>
            <span>9&ndash;12 jaar</span>
          </div>
          <span class="book-by-label">Geschreven door</span>
          <h3 class="book-author-title">Noor El Amrani</h3>
          <p class="product-pages-info">220 pagina&rsquo;s</p>
          <p class="book-desc-text">
            Wanneer de zon op een ochtend niet meer opkomt, trekt Sami met zijn brutale parkiet en een zaklamp vol herinneringen de stad in. Een teder, avontuurlijk verhaal over moed, gemis en het licht dat we voor elkaar kunnen zijn.
          </p>
          <p class="product-price-badge">&euro;18</p>
          <div class="product-actions-group">
            <a class="btn-action-link" href="https://chiengtori.nl/product/de-nacht-die-blauw-bleef/">
              <span>Koop nu!</span>
              <svg viewBox="0 0 15 15" fill="none"><path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <a class="btn-action-link" href="https://chiengtori.nl/product/de-nacht-die-blauw-bleef/">
              <span>In winkelwagen</span>
              <svg viewBox="0 0 15 15" fill="none"><path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
          </div>
        </div>
      </article>

      <!-- Book 02: Mila en het museum van morgen -->
      <article class="book-card-item">
        <div class="book-num-col"><span>02</span></div>
        <div class="book-showcase-box showcase-bg-mint">
          <img
            src="<?php echo chiengtori_asset( 'images/bookcover-02.png' ); ?>"
            alt="Boekomslag: Mila en het museum van morgen door Jacob van Loon"
            class="book-cover-img"
            loading="lazy"
          >
          <div class="mockup-controls">
            <button type="button" class="mockup-ctrl-btn" data-flip aria-label="Vorige weergave van het boek">
              <svg viewBox="0 0 20 20" fill="none"><path d="M12.5 4L6.5 10l6 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <button type="button" class="mockup-ctrl-btn" data-flip aria-label="Volgende weergave van het boek">
              <svg viewBox="0 0 20 20" fill="none"><path d="M7.5 4l6 6-6 6" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
          </div>
        </div>
        <div class="book-details-box">
          <div class="book-meta-row">
            <span>Voorjaar 2027</span>
            <span>7&ndash;10 jaar</span>
          </div>
          <span class="book-by-label">Geschreven door</span>
          <h3 class="book-author-title">Jacob van Loon</h3>
          <p class="product-pages-info">310 pagina&rsquo;s</p>
          <p class="book-desc-text">
            Mila vindt achter een stoffig schilderij een deur naar een museum vol dingen die nog niet bestaan. Maar als de toekomst begint te verdwijnen, moet ze haar eigen allerwildste idee durven tentoonstellen.
          </p>
          <p class="product-price-badge">&euro;20</p>
          <div class="product-actions-group">
            <a class="btn-action-link" href="https://chiengtori.nl/product/jacob-van-loon/">
              <span>Koop nu!</span>
              <svg viewBox="0 0 15 15" fill="none"><path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
            <a class="btn-action-link" href="https://chiengtori.nl/product/jacob-van-loon/">
              <span>In winkelwagen</span>
              <svg viewBox="0 0 15 15" fill="none"><path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </a>
          </div>
        </div>
      </article>
    </div>
  </section>

  <!-- ═══════════════════════════════ 4. STORY VALUES SECTION ═══ -->
  <section class="story-values-section" id="waarden" aria-labelledby="waarden-heading">
    <svg class="story-values-spark" viewBox="0 0 56 56" fill="none" aria-hidden="true">
      <path d="M28 3.5L31.9667 19.8333L45.7333 10.2667L36.1667 24.0333L52.5 28L36.1667 31.9667L45.7333 45.7333L31.9667 36.1667L28 52.5L24.0333 36.1667L10.2667 45.7333L19.8333 31.9667L3.5 28L19.8333 24.0333L10.2667 10.2667L24.0333 19.8333L28 3.5Z" fill="#FF5A4F"/>
    </svg>

    <div class="values-head">
      <div>
        <span class="label">De kracht van verhalen</span>
        <h2 class="values-title" id="waarden-heading">
          Wat verhalen <span class="coral">meegeven.</span>
        </h2>
      </div>
      <p class="values-intro-desc">
        Ontdek hoe onze boeken kinderen laten herkennen, verwonderen en verder denken.
      </p>
    </div>

    <div class="values-grid-quad">
      <!-- Card 01: Herkenning (Lilac) -->
      <article class="value-card-item val-card-lilac">
        <div class="value-card-top">
          <span class="value-card-num">01</span>
          <svg class="value-card-icon" viewBox="0 0 28 28" fill="none" aria-hidden="true">
            <circle cx="14" cy="14" r="12" stroke="#123C2B" stroke-width="1.8"/>
            <circle cx="14" cy="14" r="4.5" fill="#123C2B"/>
          </svg>
        </div>
        <div>
          <h3 class="value-card-title">Herkenning</h3>
          <p class="value-card-desc">Kinderen mogen zichzelf, hun gevoelens en hun vragen terugvinden in een verhaal.</p>
        </div>
      </article>

      <!-- Card 02: Nieuwsgierigheid (Mint) -->
      <article class="value-card-item val-card-mint">
        <div class="value-card-top">
          <span class="value-card-num">02</span>
          <svg class="value-card-icon" viewBox="0 0 28 28" fill="none" aria-hidden="true">
            <circle cx="14" cy="14" r="12" stroke="#123C2B" stroke-width="1.8"/>
            <circle cx="14" cy="14" r="4.5" fill="#123C2B"/>
          </svg>
        </div>
        <div>
          <h3 class="value-card-title">Nieuwsgierigheid</h3>
          <p class="value-card-desc">Verhalen openen nieuwe idee&euml;n, perspectieven en kleine ontdekkingen.</p>
        </div>
      </article>

      <!-- Card 03: Gesprek (Coral) -->
      <article class="value-card-item val-card-coral">
        <div class="value-card-top">
          <span class="value-card-num">03</span>
          <svg class="value-card-icon" viewBox="0 0 28 28" fill="none" aria-hidden="true">
            <circle cx="14" cy="14" r="12" stroke="#FFFFFF" stroke-width="1.8"/>
            <circle cx="14" cy="14" r="4.5" fill="#FFFFFF"/>
          </svg>
        </div>
        <div>
          <h3 class="value-card-title">Gesprek</h3>
          <p class="value-card-desc">Boeken die uitnodigen om vragen te stellen en samen verder te denken.</p>
        </div>
      </article>

      <!-- Card 04: Aandacht (Blue) -->
      <article class="value-card-item val-card-blue">
        <div class="value-card-top">
          <span class="value-card-num">04</span>
          <svg class="value-card-icon" viewBox="0 0 28 28" fill="none" aria-hidden="true">
            <circle cx="14" cy="14" r="12" stroke="#FFFFFF" stroke-width="1.8"/>
            <circle cx="14" cy="14" r="4.5" fill="#FFFFFF"/>
          </svg>
        </div>
        <div>
          <h3 class="value-card-title">Aandacht</h3>
          <p class="value-card-desc">Van tekst en illustratie tot papier en detail, alles krijgt de aandacht die het verdient.</p>
        </div>
      </article>
    </div>
  </section>

  <!-- ═══════════════════════════════ 5. NEWSLETTER ═══ -->
  <?php get_template_part( 'template-parts/newsletter' ); ?>
</main>

<?php
get_footer();
