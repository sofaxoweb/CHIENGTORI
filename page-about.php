<?php
/**
 * Chiengtori About Us Page Template
 *
 * @package Chiengtori
 */

get_header();
?>

<main id="main-content">
  <!-- ═══════════════════════════════ 1. ABOUT HERO SECTION ═══ -->
  <section class="about-hero-section" id="over-ons" aria-labelledby="about-hero-heading">
    <div class="about-hero-deco-star" aria-hidden="true">
      <svg viewBox="0 0 56 56" fill="none">
        <path d="M28 3.5L31.9667 19.8333L45.7333 10.2667L36.1667 24.0333L52.5 28L36.1667 31.9667L45.7333 45.7333L31.9667 36.1667L28 52.5L24.0333 36.1667L10.2667 45.7333L19.8333 31.9667L3.5 28L19.8333 24.0333L10.2667 10.2667L24.0333 19.8333L28 3.5Z" fill="#FF5A4F"/>
      </svg>
    </div>

    <div class="about-hero-grid">
      <div class="about-hero-text">
        <span class="label">OVER CHIENGTORI</span>
        <h1 class="about-hero-title" id="about-hero-heading">
          Ons <span class="coral">verhaal.</span>
        </h1>
        <p class="about-hero-desc">
          Chiengtori maakt boeken die nieuwsgierigheid aanwakkeren, verschillende perspectieven laten zien en kinderen dichter bij elkaar brengen.
        </p>
      </div>

      <div class="about-hero-illustration">
        <img
          src="<?php echo chiengtori_asset( 'images/about-hero.png' ); ?>"
          alt="Illustratie van een open boek waaruit bloemen, planten en speelse vormen ontspringen"
          class="about-hero-img"
          loading="eager"
        >
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════ 2. BRAND STORY SECTION ═══ -->
  <section class="brand-story" id="verhaal">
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
          <a class="story-link-pill mint" href="#manifest">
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

  <!-- ═══════════════════════════════ 3. MANIFEST SECTION ═══ -->
  <section class="manifest-section" id="manifest" aria-labelledby="manifest-heading">
    <div class="manifest-layout-grid">
      <div>
        <span class="label">WAAR WE IN GELOVEN</span>
        <h2 class="manifest-intro-heading" id="manifest-heading">
          Ons kleine <span class="accent-blue">grote</span><br>manifest.
        </h2>
        <p class="manifest-intro-desc">
          Vier principes die op ons bureau liggen bij ieder verhaal, iedere illustratie en iedere keuze.
        </p>
      </div>

      <div class="manifest-cards-quad">
        <!-- Card 01: Lilac -->
        <article class="manifest-card-quad-item manifest-c1">
          <div class="manifest-card-top-row">
            <span class="manifest-card-num">01</span>
            <svg class="manifest-card-star" viewBox="0 0 56 56" fill="none" aria-hidden="true">
              <path d="M28 3.5L31.9667 19.8333L45.7333 10.2667L36.1667 24.0333L52.5 28L36.1667 31.9667L45.7333 45.7333L31.9667 36.1667L28 52.5L24.0333 36.1667L10.2667 45.7333L19.8333 31.9667L3.5 28L19.8333 24.0333L10.2667 10.2667L24.0333 19.8333L28 3.5Z" fill="#123C2B"/>
            </svg>
          </div>
          <h4>Klein is nooit onbelangrijk.</h4>
          <p>
            We kiezen verhalen waarin een klein gebaar, een vreemde vraag of een onverwachte vriendschap de hele wereld kan openklappen.
          </p>
        </article>

        <!-- Card 02: Mint -->
        <article class="manifest-card-quad-item manifest-c2">
          <div class="manifest-card-top-row">
            <span class="manifest-card-num">02</span>
            <svg class="manifest-card-star" viewBox="0 0 56 56" fill="none" aria-hidden="true">
              <path d="M28 3.5L31.9667 19.8333L45.7333 10.2667L36.1667 24.0333L52.5 28L36.1667 31.9667L45.7333 45.7333L31.9667 36.1667L28 52.5L24.0333 36.1667L10.2667 45.7333L19.8333 31.9667L3.5 28L19.8333 24.0333L10.2667 10.2667L24.0333 19.8333L28 3.5Z" fill="#123C2B"/>
            </svg>
          </div>
          <h4>Kinderen zijn lezers. Punt.</h4>
          <p>
            We praten niet naar beneden. Onze boeken zijn helder zonder simpel te worden, speels zonder de werkelijkheid uit de weg te gaan.
          </p>
        </article>

        <!-- Card 03: Coral -->
        <article class="manifest-card-quad-item manifest-c3">
          <div class="manifest-card-top-row">
            <span class="manifest-card-num">03</span>
            <svg class="manifest-card-star" viewBox="0 0 56 56" fill="none" aria-hidden="true">
              <path d="M28 3.5L31.9667 19.8333L45.7333 10.2667L36.1667 24.0333L52.5 28L36.1667 31.9667L45.7333 45.7333L31.9667 36.1667L28 52.5L24.0333 36.1667L10.2667 45.7333L19.8333 31.9667L3.5 28L19.8333 24.0333L10.2667 10.2667L24.0333 19.8333L28 3.5Z" fill="#FFFFFF"/>
            </svg>
          </div>
          <h4>Meer stemmen, meer werelden.</h4>
          <p>
            We bouwen aan een fonds waarin ieder kind iets van zichzelf herkent én kennismaakt met levens die heel anders zijn.
          </p>
        </article>

        <!-- Card 04: Blue -->
        <article class="manifest-card-quad-item manifest-c4">
          <div class="manifest-card-top-row">
            <span class="manifest-card-num">04</span>
            <svg class="manifest-card-star" viewBox="0 0 56 56" fill="none" aria-hidden="true">
              <path d="M28 3.5L31.9667 19.8333L45.7333 10.2667L36.1667 24.0333L52.5 28L36.1667 31.9667L45.7333 45.7333L31.9667 36.1667L28 52.5L24.0333 36.1667L10.2667 45.7333L19.8333 31.9667L3.5 28L19.8333 24.0333L10.2667 10.2667L24.0333 19.8333L28 3.5Z" fill="#FFFFFF"/>
            </svg>
          </div>
          <h4>Een boek is een mooi object.</h4>
          <p>
            Van omslag tot laatste punt: illustratie, papier en typografie dragen het verhaal. Boeken horen vastgepakt, doorgegeven en bewaard te worden.
          </p>
        </article>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════ 4. WHY WE EXIST SECTION ═══ -->
  <section class="why-exist-section" id="waarom" aria-labelledby="why-heading">
    <div class="why-exist-inner">
      <span class="why-exist-label">WAAROM WE BESTAAN</span>
      <h2 class="why-exist-heading" id="why-heading">
        Verhalen helpen kinderen<br>zichzelf, <span class="faded">elkaar en de<br>wereld beter te begrijpen.</span>
      </h2>

      <div class="why-cards-row">
        <!-- Column 1: Zichzelf herkennen -->
        <div class="why-col-card">
          <svg class="why-icon" width="44" height="44" viewBox="0 0 44 44" fill="none" aria-hidden="true">
            <path d="M40.33 14.67C40.33 14.67 32.13 5.5 22 5.5C11.88 5.5 3.67 14.67 3.67 14.67" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M22 12.83C12.99 12.83 6.29 21.6 3.67 25.67C6.29 29.73 12.99 38.5 22 38.5C31.01 38.5 37.71 29.73 40.33 25.67C37.71 21.6 31.01 12.83 22 12.83Z" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M27.5 25.67C27.5 22.63 25.04 20.17 22 20.17C18.96 20.17 16.5 22.63 16.5 25.67C16.5 28.7 18.96 31.17 22 31.17C25.04 31.17 27.5 28.7 27.5 25.67Z" stroke="white" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <h3 class="why-col-title">Zichzelf herkennen.</h3>
        </div>

        <!-- Column 2: Werelden ontdekken -->
        <div class="why-col-card">
          <svg class="why-icon" width="44" height="44" viewBox="0 0 44 44" fill="none" aria-hidden="true">
            <path d="M27.5 3.67C29.23 11.35 32.23 14.67 40.33 16.5C32.65 18.23 29.33 21.23 27.5 29.33C25.77 21.65 22.77 18.33 14.67 16.5C22.77 14.67 25.77 11.35 27.5 3.67Z" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M12.83 22C14.14 27.79 16.51 29.93 22 31.17C16.21 32.47 14.07 34.85 12.83 40.33C11.53 34.54 9.16 32.4 3.67 31.17C9.46 29.86 11.6 27.49 12.83 22Z" stroke="white" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <h3 class="why-col-title">Werelden ontdekken.</h3>
        </div>

        <!-- Column 3: Elkaar beter begrijpen -->
        <div class="why-col-card">
          <svg class="why-icon" width="44" height="44" viewBox="0 0 44 44" fill="none" aria-hidden="true">
            <path d="M26.58 15.58C24.99 16.38 20.37 17.73 15.82 17.59C14.63 17.56 13.75 16.53 13.75 15.33C13.75 14.37 14.32 13.5 15.17 13.05C17.3 11.92 20.62 9.94 22.91 8.51C24.12 7.76 25.51 7.33 26.94 7.33C27.91 7.33 28.88 7.53 29.78 7.92L34.49 9.94C34.72 10.03 34.96 10.08 35.21 10.08H38.5C39.51 10.08 40.33 10.9 40.33 11.92V26.13C40.33 26.89 39.72 27.5 38.96 27.5C38.66 27.5 38.37 27.6 38.13 27.78L36.3 29.15C35.35 29.86 34.19 30.25 33 30.25H25.67" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M26.58 15.58L32.21 21.96C33.17 23.01 33.13 24.62 32.13 25.62C31.09 26.66 29.41 26.66 28.37 25.62C29.39 26.64 29.43 28.32 28.42 29.33C27.4 30.35 25.76 30.35 24.75 29.33L23.83 28.42C24.85 29.43 24.85 31.07 23.83 32.08C22.82 33.1 21.18 33.1 20.17 32.08C21.18 33.1 21.18 34.74 20.17 35.75L20.06 35.86C19.54 36.38 18.84 36.67 18.11 36.67H17.88C16.99 36.67 16.15 36.32 15.53 35.7L8.41 28.57C7.72 27.89 6.79 27.5 5.81 27.5H5.5C4.49 27.5 3.67 26.68 3.67 25.67V11.92C3.67 10.9 4.49 10.08 5.5 10.08H20.17" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <h3 class="why-col-title">Elkaar beter begrijpen.</h3>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════ 5. NEWSLETTER SECTION ═══ -->
  <?php get_template_part( 'template-parts/newsletter' ); ?>
</main>

<?php
get_footer();
