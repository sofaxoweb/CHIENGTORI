<?php
/**
 * Chiengtori Front Page / Home Template
 *
 * @package Chiengtori
 */

get_header();
?>

<main id="main-content">
  <!-- ═══════════════════════════════ HERO SECTION ═══ -->
  <section class="home-hero home-hero-desktop">
    <div class="home-hero-left">
      <div class="home-hero-tags">
        <span>Onafhankelijke kinderboekenuitgeverij</span>
        <span>Nederland &middot; Online</span>
      </div>

      <h1 class="home-hero-title">
        Kleine<br class="desktop-br">boeken.
        <span class="line-blue">Grote<br class="desktop-br">verhalen.</span>
      </h1>

      <div class="home-hero-bottom">
        <p class="home-hero-desc">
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

    <div class="home-hero-right">
      <img
        src="<?php echo chiengtori_asset( 'images/homepage-hero.png' ); ?>"
        alt="Kleurrijke illustraties van magische landschappen en open boeken"
        class="home-hero-img"
        loading="eager"
      >
      <div class="home-badge-top">Verhalen om in te verdwijnen</div>
      <div class="home-badge-bottom">
        <svg viewBox="0 0 48 48" aria-hidden="true">
          <rect x="4" y="11" width="20" height="32" fill="#1544DD" stroke="#123C2B" stroke-width="1"/>
          <rect x="24" y="11" width="20" height="32" fill="#75DEB0" stroke="#123C2B" stroke-width="1"/>
          <line x1="24" y1="20" x2="24" y2="43" stroke="#F7F8F5" stroke-width="1"/>
          <rect x="18" y="2" width="12" height="12" fill="#FF5A4F" stroke="#123C2B" stroke-width="1"/>
        </svg>
        <span>Nieuw fonds<br>vanaf 2026</span>
      </div>
    </div>
  </section>
  <section class="home-hero home-hero-mobile">
   <div class="home-hero-right">
      <img
        src="<?php echo chiengtori_asset( 'images/homepage-hero.png' ); ?>"
        alt="Kleurrijke illustraties van magische landschappen en open boeken"
        class="home-hero-img"
        loading="eager"
      >
      <div class="home-badge-top">Verhalen om in te verdwijnen</div>
      <div class="home-badge-bottom">
        <svg viewBox="0 0 48 48" aria-hidden="true">
          <rect x="4" y="11" width="20" height="32" fill="#1544DD" stroke="#123C2B" stroke-width="1"/>
          <rect x="24" y="11" width="20" height="32" fill="#75DEB0" stroke="#123C2B" stroke-width="1"/>
          <line x1="24" y1="20" x2="24" y2="43" stroke="#F7F8F5" stroke-width="1"/>
          <rect x="18" y="2" width="12" height="12" fill="#FF5A4F" stroke="#123C2B" stroke-width="1"/>
        </svg>
        <span>Nieuw fonds<br>vanaf 2026</span>
      </div>
    </div> 
  <div class="home-hero-left">
      <div class="home-hero-tags">
        <span>Onafhankelijke kinderboekenuitgeverij</span>
        <span>Nederland &middot; Online</span>
      </div>

      <h1 class="home-hero-title">
        Kleine<br class="desktop-br">boeken.
        <span class="line-blue">Grote<br class="desktop-br">verhalen.</span>
      </h1>

      <div class="home-hero-bottom">
        <p class="home-hero-desc">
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

  <!-- ═══════════════════════════════ TICKER MARQUEE ═══ -->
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

  <!-- ═══════════════════════════════ UPCOMING BOOKS ═══ -->
  <section class="upcoming-section" id="boeken">
    <div class="upcoming-head">
      <div class="upcoming-eyebrow">Binnenkort bij Chiengtori</div>
      <h2 class="upcoming-heading">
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
        </div>
        <div class="book-details-box">
          <div class="book-meta-row">
            <span>Najaar 2026</span>
            <span>9&ndash;12 jaar</span>
          </div>
          <span class="book-by-label">Geschreven door</span>
          <h3 class="book-author-title">Noor El Amrani</h3>
          <p class="book-desc-text">
            Wanneer de zon op een ochtend niet meer opkomt, trekt Sami met zijn brutale parkiet en een zaklamp vol herinneringen de stad in. Een teder, avontuurlijk verhaal over moed, gemis en het licht dat we voor elkaar kunnen zijn.
          </p>
          <blockquote class="book-quote-box">
            &ldquo;Voor kinderen die vragen durven stellen als de wereld even stilvalt.&rdquo;
          </blockquote>
          <a class="book-link-action" href="https://chiengtori.nl/product/de-nacht-die-blauw-bleef/" aria-label="Lees meer over De nacht die blauw bleef">
            <span>Lees meer</span>
            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.4">
              <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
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
        </div>
        <div class="book-details-box">
          <div class="book-meta-row">
            <span>Voorjaar 2027</span>
            <span>7&ndash;10 jaar</span>
          </div>
          <span class="book-by-label">Geschreven door</span>
          <h3 class="book-author-title">Jacob van Loon</h3>
          <p class="book-desc-text">
            Mila vindt achter een stoffig schilderij een deur naar een museum vol dingen die nog niet bestaan. Maar als de toekomst begint te verdwijnen, moet ze haar eigen allerwildste idee durven tentoonstellen.
          </p>
          <blockquote class="book-quote-box">
            &ldquo;Een kleurrijke ode aan verbeelding, uitvinden en lekker eigenwijs denken.&rdquo;
          </blockquote>
          <a class="book-link-action" href="https://chiengtori.nl/product/jacob-van-loon/" aria-label="Lees meer over Mila en het museum van morgen">
            <span>Lees meer</span>
            <svg width="15" height="15" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.4">
              <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
        </div>
      </article>
    </div>
  </section>

  <!-- ═══════════════════════════════ BRAND STORY ═══ -->
  <section class="brand-story" id="over-ons-story">
    <div class="story-watermark-text" aria-hidden="true">CHIENGTORI</div>
    <div class="story-inner">
      <div class="story-badge-col">
        <div class="story-badge-circle" aria-label="Opgericht 2026 Nederland">
          <span class="est">Est.</span>
          <span class="year">2026</span>
          <span class="country">Nederland</span>
        </div>
      </div>

      <div class="story-heading-col">
        <span class="story-eyebrow">Ons kleine, eigenwijze fonds</span>
        <h2 class="story-title">
          Chiengtori maakt plek voor verhalen <span class="accent">die bijblijven.</span>
        </h2>
      </div>

      <div class="story-right-col">
        <p class="story-lede">
          We zijn een onafhankelijke uitgeverij voor kinderboeken met literaire kwaliteit, visuele lef en een warm hart.
        </p>
        <div class="story-paragraphs-grid">
          <p>
            Chiengtori ontstond vanuit een eenvoudig idee: de verhalen die ons als kind raken, dragen we een leven lang mee. Ze leren ons kijken, vragen en verbeelden &mdash; naar de wereld én naar elkaar.
          </p>
          <p>
            Daarom werken we nauw samen met schrijvers, illustratoren en vormgevers. Niet om zo veel mogelijk boeken te maken, maar om ieder boek precies de aandacht te geven die het verdient.
          </p>
        </div>
        <div class="story-links-stack">
          <a class="story-link-pill mint" href="<?php echo esc_url( chiengtori_page_url( 'over-ons' ) ); ?>">
            <span>Maak kennis met ons</span>
            <svg width="14" height="14" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.4">
              <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
          <a class="story-link-pill white" href="mailto:manuscripten@chiengtori.nl">
            <span>manuscripten@chiengtori.nl</span>
            <svg width="14" height="14" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.4">
              <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════ NEWSLETTER ═══ -->
  <?php get_template_part( 'template-parts/newsletter' ); ?>
</main>

<?php
get_footer();
