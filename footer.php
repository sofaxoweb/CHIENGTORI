<?php
/**
 * Chiengtori Common Footer Template
 *
 * @package Chiengtori
 */
?>
<footer class="site-footer" id="common-footer">
  <div class="footer-container">
    <div class="footer-columns">
      <div class="footer-col footer-brand-col">
        <a class="footer-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Chiengtori Home">
          <svg class="logo-mark" viewBox="0 0 48 48" aria-hidden="true">
            <rect x="4" y="11" width="20" height="32" fill="#1544DD" stroke="#123C2B" stroke-width="1"/>
            <rect x="24" y="11" width="20" height="32" fill="#75DEB0" stroke="#123C2B" stroke-width="1"/>
            <line x1="24" y1="20" x2="24" y2="43" stroke="#F7F8F5" stroke-width="1"/>
            <rect x="18" y="2" width="12" height="12" fill="#FF5A4F" stroke="#123C2B" stroke-width="1"/>
          </svg>
          <div class="brand-text">
            <span class="brand-name">Chiengtori</span>
            <span class="tagline"><?php esc_html_e( 'KLEINE BOEKEN · GROTE VERHALEN', 'chiengtori' ); ?></span>
          </div>
        </a>
      </div>

      <div class="footer-col">
        <h4 class="footer-title"><?php esc_html_e( 'Ontdek', 'chiengtori' ); ?></h4>
        <nav class="footer-links-list" aria-label="<?php esc_attr_e( 'Ontdek links', 'chiengtori' ); ?>">
          <a href="<?php echo esc_url( chiengtori_page_url( 'boeken' ) ); ?>"><?php esc_html_e( 'Boeken', 'chiengtori' ); ?></a>
          <a href="<?php echo esc_url( chiengtori_page_url( 'over-ons' ) ); ?>"><?php esc_html_e( 'Over ons', 'chiengtori' ); ?></a>
          <a href="<?php echo esc_url( chiengtori_page_url( 'over-ons' ) . '#manifest' ); ?>"><?php esc_html_e( 'Ons manifest', 'chiengtori' ); ?></a>
          <a href="<?php echo esc_url( chiengtori_page_url( 'contact' ) ); ?>" class="footer-link-contact"><?php esc_html_e( 'Contact', 'chiengtori' ); ?></a>
          <a href="<?php echo esc_url( home_url( '/#nieuwsbrief' ) ); ?>"><?php esc_html_e( 'Nieuwsbrief', 'chiengtori' ); ?></a>
        </nav>
      </div>

      <div class="footer-col">
        <h4 class="footer-title"><?php esc_html_e( 'Volg ons', 'chiengtori' ); ?></h4>
        <nav class="footer-links-list" aria-label="<?php esc_attr_e( 'Social media', 'chiengtori' ); ?>">
          <a href="https://www.instagram.com/brushesnblunts/" target="_blank" rel="noopener noreferrer" class="external-link">
            Instagram <span>&#8599;</span>
          </a>
        </nav>
      </div>
    </div>

   

    <div class="footer-bottom">
      <span class="copyright">&copy; <?php echo esc_html( max( 2027, (int) date( 'Y' ) ) ); ?> CHIENGTORI</span>
      <div class="footer-legal-links">
        <a href="<?php echo esc_url( chiengtori_page_url( 'privacy' ) ); ?>" class="<?php echo chiengtori_is_active( 'privacy' ) ? 'active' : ''; ?>"><?php esc_html_e( 'PRIVACY', 'chiengtori' ); ?></a>
        <a href="#"><?php esc_html_e( 'VOORWAARDEN', 'chiengtori' ); ?></a>
        <a href="#top" class="back-to-top" id="back-to-top-btn"><?php esc_html_e( 'TERUG NAAR BOVEN ↑', 'chiengtori' ); ?></a>
      </div>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
