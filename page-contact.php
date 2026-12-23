<?php
/**
 * Chiengtori Contact Page Template
 *
 * @package Chiengtori
 */

get_header();
?>

<main id="main-content">
  <!-- ═══════════════════════════════ 1. SPLIT HERO / FORM ═══ -->
  <section class="contact-hero-split" id="contact-top">
    <div class="contact-hero-grid">
      
      <!-- Left Column: Form & Success States -->
      <div class="contact-hero__left">
        
        <!-- Standard Form State -->
        <div class="contact-form-block" id="contact-form-block">
          <h1 class="contact-title">
            <span class="title-vertel">Vertel</span> <span class="title-je">je</span><br>
            <span class="title-verhaal">verhaal</span>
          </h1>

          <form class="chiengtori-contact-form" id="contact-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
            <input type="hidden" name="action" value="chiengtori_contact_submit">
            <?php wp_nonce_field( 'chiengtori_contact_nonce', 'contact_nonce' ); ?>

            <div class="form-group">
              <label for="first_name" class="form-label"><?php esc_html_e( 'Vul je voornaam in', 'chiengtori' ); ?></label>
              <input type="text" id="first_name" name="first_name" class="form-input" placeholder="<?php esc_attr_e( 'Vul je voornaam in', 'chiengtori' ); ?>" required autocomplete="given-name">
            </div>

            <div class="form-group">
              <label for="last_name" class="form-label"><?php esc_html_e( 'Achternaam', 'chiengtori' ); ?></label>
              <input type="text" id="last_name" name="last_name" class="form-input" placeholder="<?php esc_attr_e( 'Vul je achternaam in', 'chiengtori' ); ?>" autocomplete="family-name">
            </div>

            <div class="form-group">
              <label for="contact_email" class="form-label"><?php esc_html_e( 'E-mailadres', 'chiengtori' ); ?></label>
              <input type="email" id="contact_email" name="contact_email" class="form-input" placeholder="<?php esc_attr_e( 'Vul je e-mailadres in', 'chiengtori' ); ?>" required autocomplete="email">
            </div>

            <div class="form-group">
              <label for="contact_message" class="form-label"><?php esc_html_e( 'Bericht', 'chiengtori' ); ?></label>
              <textarea id="contact_message" name="contact_message" class="form-input form-textarea" rows="6" placeholder="<?php esc_attr_e( 'Typ hier je bericht', 'chiengtori' ); ?>" required></textarea>
            </div>

            <div class="form-actions">
              <button type="submit" class="btn-circle-submit" aria-label="<?php esc_attr_e( 'Verstuur bericht', 'chiengtori' ); ?>">
                <span class="btn-submit-text">Verstuur<br>bericht</span>
                <svg class="btn-submit-arrow" viewBox="0 0 20 12" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                  <path d="M1,6 H18 M13,1 L18,6 L13,11" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </button>
            </div>
          </form>
        </div>

        <!-- Success State (Dynamic on Submit) -->
        <div class="contact-state--success" id="contact-success" style="display: none;">
          <h2 class="contact-title">
            <span class="title-vertel">Bedankt</span> <span class="title-je">voor je</span><br>
            <span class="title-verhaal">bericht!</span>
          </h2>
          <p class="contact-lead">
            Voor nieuwsgierige kinderen, dappere dromers en iedereen die nog weet hoe groot een verhaal kan voelen. We nemen snel contact met je op.
          </p>
          <div class="contact-success-illustration">
            <img
              src="<?php echo chiengtori_asset( 'images/success-submission.png' ); ?>"
              alt="Bericht succesvol verzonden illustratie"
              loading="eager"
            >
          </div>
          <div>
            <button type="button" class="cta-pill" id="btn-reset-form">
              <span>Stuur nog een bericht</span>
              <svg viewBox="0 0 15 15" fill="none" stroke="#123C2B" stroke-width="1.4" aria-hidden="true">
                <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
          </div>
        </div>

      </div>

      <!-- Right Column: Visual Hero Artwork matching Figma exactly -->
      <div class="contact-hero__right">
        <img
          src="<?php echo chiengtori_asset( 'images/contact-right-image.png' ); ?>"
          alt="Chiengtori verhalen en manuscripten illustratie"
          class="contact-hero__image"
          loading="eager"
        >
      </div>

    </div>
  </section>

  <!-- ═══════════════════════════════ 2. CONTACT INFO BAR ═══ -->
  <section class="contact-info-bar" aria-label="<?php esc_attr_e( 'Contactgegevens', 'chiengtori' ); ?>">
    <div class="contact-info-container">
      <div class="contact-info-col">
        <span class="contact-info-label">Email</span>
        <a href="mailto:hello@chiengtori.nl" class="contact-info-value">hello@chiengtori.nl</a>
      </div>

      <div class="contact-info-col">
        <span class="contact-info-label">Telefoon</span>
        <a href="tel:+31612345678" class="contact-info-value">+31 6 1234 5678</a>
      </div>

      <div class="contact-info-col">
        <span class="contact-info-label">Adres</span>
        <span class="contact-info-value">Chiengtori Nederland Online uitgeverij</span>
      </div>
    </div>
  </section>

  <!-- ═══════════════════════════════ 3. NEWSLETTER SECTION ═══ -->
  <?php get_template_part( 'template-parts/newsletter' ); ?>
</main>

<?php
get_footer();
