/* ═══════════════════════════════════════════════════════════════
   CHIENGTORI — UNIFIED MASTER SCRIPT (main.js)
   Shared across Home, About Us, Books & Contact pages
   Common Header/Footer loader, animations & interactions
   ═══════════════════════════════════════════════════════════════ */

(function () {
  'use strict';

  // ── 1. Common Header & Footer Templates (Fallback for file:// & fetch) ──
  const HEADER_HTML = `
  <div class="header-inner">
    <a class="logo" href="index.html" aria-label="Chiengtori Home">
      <svg class="logo-mark" viewBox="0 0 48 48" aria-hidden="true">
        <rect x="4" y="11" width="20" height="32" fill="#1544DD" stroke="#123C2B" stroke-width="1"/>
        <rect x="24" y="11" width="20" height="32" fill="#75DEB0" stroke="#123C2B" stroke-width="1"/>
        <line x1="24" y1="20" x2="24" y2="43" stroke="#F7F8F5" stroke-width="1"/>
        <rect x="18" y="2" width="12" height="12" fill="#FF5A4F" stroke="#123C2B" stroke-width="1"/>
      </svg>
      <span class="name">Chiengtori</span>
    </a>

    <nav class="main-nav" aria-label="Hoofdnavigatie">
      <div class="nav-links">
        <a href="books.html" class="nav-link" data-page="boeken">Boeken</a>
        <a href="about.html" class="nav-link" data-page="about">Over ons</a>
        <a href="about.html#manifest" class="nav-link" data-page="manifest">Ons manifest</a>
        <a href="contact.html" class="nav-link" data-page="contact">Contact</a>
      </div>
      <div class="cart-wrap" aria-label="Winkelmand (2 items)">
        <svg viewBox="0 0 30 30" fill="none" stroke="#123C2B" stroke-width="1.6" aria-hidden="true">
          <path d="M6 9h18l-2 13H8L6 9Z"/>
          <path d="M11 9V7a4 4 0 0 1 8 0v2"/>
        </svg>
        <span class="cart-badge">2</span>
      </div>
    </nav>

    <div class="header-actions">
      <a class="cta-pill" href="#nieuwsbrief">
        <span>Blijf op de hoogte</span>
        <svg class="icon-arrow" viewBox="0 0 15 15" fill="none" stroke="#123C2B" stroke-width="1.4" aria-hidden="true">
          <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>

      <button class="hamburger" id="hamburger-btn" aria-label="Menu openen" aria-expanded="false" aria-controls="mobile-menu">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </div>

  <div class="mobile-menu" id="mobile-menu">
    <a href="index.html" class="mobile-link">Home</a>
    <a href="books.html" class="mobile-link">Boeken</a>
    <a href="about.html" class="mobile-link">Over ons</a>
    <a href="about.html#manifest" class="mobile-link">Ons manifest</a>
    <a href="contact.html" class="mobile-link">Contact</a>
    <div class="mobile-footer-action">
      <a class="cta-pill" href="#nieuwsbrief">
        <span>Blijf op de hoogte</span>
        <svg class="icon-arrow" viewBox="0 0 15 15" fill="none" stroke="#123C2B" stroke-width="1.4">
          <path d="M1,7.5 H13 M8,2.5 L13,7.5 L8,12.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </a>
    </div>
  </div>
  `;

  const FOOTER_HTML = `
  <div class="footer-container">
    <div class="footer-columns">
      <div class="footer-col footer-brand-col">
        <a class="footer-brand" href="index.html" aria-label="Chiengtori Home">
          <svg class="logo-mark" viewBox="0 0 48 48" aria-hidden="true">
            <rect x="4" y="11" width="20" height="32" fill="#1544DD" stroke="#123C2B" stroke-width="1"/>
            <rect x="24" y="11" width="20" height="32" fill="#75DEB0" stroke="#123C2B" stroke-width="1"/>
            <line x1="24" y1="20" x2="24" y2="43" stroke="#F7F8F5" stroke-width="1"/>
            <rect x="18" y="2" width="12" height="12" fill="#FF5A4F" stroke="#123C2B" stroke-width="1"/>
          </svg>
          <div class="brand-text">
            <span class="brand-name">Chiengtori</span>
            <span class="tagline">KLEINE BOEKEN &middot; GROTE VERHALEN</span>
          </div>
        </a>
      </div>

      <div class="footer-col">
        <h4 class="footer-title">Ontdek</h4>
        <nav class="footer-links-list" aria-label="Ontdek links">
          <a href="books.html">Boeken</a>
          <a href="about.html">Over ons</a>
          <a href="about.html#manifest">Ons manifest</a>
          <a href="#nieuwsbrief">Nieuwsbrief</a>
        </nav>
      </div>

      <div class="footer-col">
        <h4 class="footer-title">Volg ons</h4>
        <nav class="footer-links-list" aria-label="Social media">
          <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="external-link">
            Instagram <span>&#8599;</span>
          </a>
        </nav>
      </div>
    </div>

    <div class="footer-wordmark-wrap">
      <span class="footer-big-wordmark">Chiengtori</span>
      <div class="footer-star-spin" aria-hidden="true">
        <svg class="footer-star" viewBox="0 0 80 80" fill="none">
          <path d="M40 4 L44 36 L76 40 L44 44 L40 76 L36 44 L4 40 L36 36 Z" fill="#FF5A4F"/>
          <path d="M40 16 L43 37 L64 40 L43 43 L40 64 L37 43 L16 40 L37 37 Z" fill="#123C2B"/>
        </svg>
      </div>
    </div>

    <div class="footer-bottom">
      <span class="copyright">&copy; 2026 CHIENGTORI</span>
      <div class="footer-legal-links">
        <a href="#">Privacy</a>
        <a href="#">Voorwaarden</a>
        <a href="#top" class="back-to-top" id="back-to-top-btn">Terug naar boven &#8593;</a>
      </div>
    </div>
  </div>
  `;

  // ── 2. Initialize Common Header and Footer ──
  async function loadComponents() {
    const headerSlot = document.getElementById('common-header') || document.querySelector('header.site-header');
    const footerSlot = document.getElementById('common-footer') || document.querySelector('footer.site-footer');

    // Try fetching external component files when running over http/https
    if (window.location.protocol.startsWith('http')) {
      try {
        if (headerSlot && !headerSlot.hasChildNodes()) {
          const res = await fetch('components/header.html');
          if (res.ok) {
            headerSlot.innerHTML = await res.text();
          }
        }
      } catch (err) {
        console.warn('Fetch header failed, using fallback:', err);
      }

      try {
        if (footerSlot && !footerSlot.hasChildNodes()) {
          const res = await fetch('components/footer.html');
          if (res.ok) {
            footerSlot.innerHTML = await res.text();
          }
        }
      } catch (err) {
        console.warn('Fetch footer failed, using fallback:', err);
      }
    }

    // Fallback if slots are empty (or file:// protocol)
    if (headerSlot && (!headerSlot.children.length || headerSlot.children.length === 0)) {
      headerSlot.innerHTML = HEADER_HTML;
    }
    if (footerSlot && (!footerSlot.children.length || footerSlot.children.length === 0)) {
      footerSlot.innerHTML = FOOTER_HTML;
    }

    setActiveNavLink();
    initMobileMenu();
    initSmoothScroll();
    initBookFlipControls();
    initContactForm();
    initProductGallery();
    initProductQuantity();
  }

  // ── 3. Highlight Active Navigation Item ──
  function setActiveNavLink() {
    const pathname = window.location.pathname.toLowerCase();
    const isAbout = pathname.includes('about');
    const isBooks = pathname.includes('book') || pathname.includes('boeken');
    const isContact = pathname.includes('contact');
    const isHome = !isAbout && !isBooks && !isContact && (pathname.includes('index') || pathname.endsWith('/') || pathname === '');

    document.querySelectorAll('.nav-link').forEach(link => {
      const page = link.getAttribute('data-page');
      link.classList.remove('active');
      if (isAbout && page === 'about') {
        link.classList.add('active');
      } else if (isBooks && page === 'boeken') {
        link.classList.add('active');
      } else if (isContact && page === 'contact') {
        link.classList.add('active');
      } else if (isHome && page === 'home') {
        link.classList.add('active');
      }
    });
  }

  // ── 4. Mobile Menu Toggle ──
  function initMobileMenu() {
    const hamburger = document.getElementById('hamburger-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (!hamburger || !mobileMenu) return;

    hamburger.addEventListener('click', (e) => {
      e.stopPropagation();
      const isOpen = mobileMenu.classList.toggle('open');
      hamburger.classList.toggle('open', isOpen);
      hamburger.setAttribute('aria-expanded', String(isOpen));
    });

    document.addEventListener('click', (e) => {
      if (!mobileMenu.contains(e.target) && !hamburger.contains(e.target) && mobileMenu.classList.contains('open')) {
        mobileMenu.classList.remove('open');
        hamburger.classList.remove('open');
        hamburger.setAttribute('aria-expanded', 'false');
      }
    });

    mobileMenu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.remove('open');
        hamburger.classList.remove('open');
        hamburger.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // ── 5. Sticky Header Effect ──
  function initStickyHeader() {
    const header = document.querySelector('.site-header');
    if (!header) return;

    window.addEventListener('scroll', () => {
      if (window.scrollY > 12) {
        header.classList.add('scrolled');
      } else {
        header.classList.remove('scrolled');
      }
    }, { passive: true });
  }

  // ── 6. Interactive Book Cover Flip Controls ──
  function initBookFlipControls() {
    document.querySelectorAll('[data-flip]').forEach(btn => {
      btn.addEventListener('click', function (e) {
        e.preventDefault();
        const card = this.closest('.book-card-item');
        const cover = card ? card.querySelector('.book-cover-img') : null;
        if (cover) {
          cover.classList.toggle('is-flipped');
        }
      });
    });
  }

  // ── 7. Interactive Contact Form & Success State ──
  function initContactForm() {
    const form = document.getElementById('contact-form');
    const formBlock = document.getElementById('contact-form-block');
    const successBlock = document.getElementById('contact-success');
    const resetBtn = document.getElementById('btn-reset-form');

    if (form && successBlock) {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        const firstName = document.getElementById('first_name')?.value.trim();
        const email = document.getElementById('contact_email')?.value.trim();
        const message = document.getElementById('contact_message')?.value.trim();

        if (!firstName || !email || !message) return;

        // Transition from form to success state
        if (formBlock) formBlock.style.display = 'none';
        successBlock.style.display = 'flex';
        successBlock.scrollIntoView({ behavior: 'smooth', block: 'center' });
      });
    }

    if (resetBtn && form && formBlock && successBlock) {
      resetBtn.addEventListener('click', function (e) {
        e.preventDefault();
        form.reset();
        successBlock.style.display = 'none';
        formBlock.style.display = 'block';
        formBlock.scrollIntoView({ behavior: 'smooth', block: 'center' });
      });
    }
  }

  // ── 8. Scroll Reveal Animations (IntersectionObserver) ──
  function initScrollReveal() {
    const targets = document.querySelectorAll(
      '.home-hero-left, .home-hero-right, .upcoming-head, .book-card-item, ' +
      '.about-hero-text, .about-hero-illustration, .story-badge-circle, .story-heading-col, ' +
      '.story-right-col, .manifest-layout-grid, .manifest-card-quad-item, .why-exist-inner, ' +
      '.why-col-card, .about-newsletter-inner, .newsletter-box, .footer-columns, ' +
      '.books-hero-left, .books-hero-right, .values-head, .value-card-item, ' +
      '.contact-hero__left, .contact-hero__right, .contact-info-card'
    );

    targets.forEach(el => el.classList.add('reveal'));

    // Apply staggered delays to grid items
    document.querySelectorAll('.manifest-cards-quad, .why-cards-row, .values-grid-quad, .contact-info-grid').forEach(grid => {
      Array.from(grid.children).forEach((child, index) => {
        child.classList.add(`reveal-delay-${Math.min(index + 1, 4)}`);
      });
    });

    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.08,
        rootMargin: '0px 0px -40px 0px'
      });

      targets.forEach(el => observer.observe(el));
    } else {
      targets.forEach(el => el.classList.add('visible'));
    }
  }

  // ── 9. Smooth Anchor Scrolling with Header Offset ──
  function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        const hash = this.getAttribute('href');
        if (!hash || hash === '#') return;

        if (hash === '#top') {
          e.preventDefault();
          window.scrollTo({ top: 0, behavior: 'smooth' });
          return;
        }

        const targetEl = document.querySelector(hash);
        if (targetEl) {
          e.preventDefault();
          const headerHeight = document.querySelector('.site-header')?.offsetHeight || 88;
          const targetTop = targetEl.getBoundingClientRect().top + window.scrollY - headerHeight - 12;
          window.scrollTo({ top: targetTop, behavior: 'smooth' });
        }
      });
    });
  }

  // ── 10. Interactive Newsletter Form Handlers ──
  function initNewsletterForms() {
    const forms = document.querySelectorAll('.newsletter-pill-form, .about-newsletter-form');

    forms.forEach(form => {
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        const input = form.querySelector('input[type="email"]');
        const button = form.querySelector('button');
        const email = input?.value.trim();

        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
          if (input) {
            input.style.outline = '2px solid #FF5A4F';
            input.focus();
          }
          return;
        }

        const originalBtnText = button ? button.innerHTML : '';
        if (button) {
          button.disabled = true;
          button.innerHTML = 'Aangemeld ✓';
          button.style.background = '#75DEB0';
          button.style.color = '#123C2B';
        }
        if (input) {
          input.value = '';
          input.style.outline = '';
          input.disabled = true;
        }

        setTimeout(() => {
          if (button) {
            button.disabled = false;
            button.innerHTML = originalBtnText;
            button.style.background = '';
            button.style.color = '';
          }
          if (input) input.disabled = false;
        }, 4000);
      });
    });
  }

  
  // ── 11. Single Product Gallery & Quantity Controls ──
  function initProductGallery() {
    const mainImg = document.getElementById('product-main-img');
    const thumbs = Array.from(document.querySelectorAll('.thumb-card'));
    const prevBtn = document.getElementById('gallery-prev');
    const nextBtn = document.getElementById('gallery-next');

    if (!thumbs.length || !mainImg) return;

    let currentIndex = thumbs.findIndex(t => t.classList.contains('active'));
    if (currentIndex < 0) currentIndex = 0;

    function selectThumb(index) {
      if (index < 0) index = thumbs.length - 1;
      if (index >= thumbs.length) index = 0;
      currentIndex = index;

      thumbs.forEach((t, i) => t.classList.toggle('active', i === currentIndex));
      const targetSrc = thumbs[currentIndex].getAttribute('data-img-src');
      if (targetSrc) {
        mainImg.style.transition = 'opacity 0.15s ease';
        mainImg.style.opacity = '0.3';
        setTimeout(() => {
          mainImg.removeAttribute('srcset');
          mainImg.removeAttribute('sizes');
          mainImg.src = targetSrc;
          mainImg.style.opacity = '1';
        }, 120);
      }
    }

    thumbs.forEach((thumb, idx) => {
      thumb.addEventListener('click', function (e) {
        e.preventDefault();
        selectThumb(idx);
      });
    });

    if (prevBtn) {
      prevBtn.addEventListener('click', (e) => {
        e.preventDefault();
        selectThumb(currentIndex - 1);
      });
    }

    if (nextBtn) {
      nextBtn.addEventListener('click', (e) => {
        e.preventDefault();
        selectThumb(currentIndex + 1);
      });
    }
  }

  function initProductQuantity() {
    const input = document.getElementById('product-qty-input');
    const minus = document.getElementById('qty-minus');
    const plus = document.getElementById('qty-plus');

    if (!input || !minus || !plus) return;

    minus.addEventListener('click', (e) => {
      e.preventDefault();
      const current = parseInt(input.value, 10) || 1;
      const min = parseInt(input.min, 10) || 1;
      if (current > min) {
        input.value = current - 1;
        input.dispatchEvent(new Event('change', { bubbles: true }));
      }
    });

    plus.addEventListener('click', (e) => {
      e.preventDefault();
      const current = parseInt(input.value, 10) || 1;
      const max = parseInt(input.max, 10) || 99;
      if (current < max) {
        input.value = current + 1;
        input.dispatchEvent(new Event('change', { bubbles: true }));
      }
    });
  }

  // ── 12. WooCommerce Single Product Cart Sync & Buy Now ──
  function initSingleProductWooCommerce() {
    const addBtn = document.getElementById('btn-add-to-cart');
    const form = document.getElementById('chiengtori-single-product-form');
    if (!addBtn || !form) return;

    addBtn.addEventListener('click', function (e) {
      // If we have WooCommerce AJAX settings
      if (window.chiengtori_vars && window.chiengtori_vars.ajax_url) {
        e.preventDefault();

        const productId = addBtn.getAttribute('data-product_id') || form.querySelector('input[name="add-to-cart"]')?.value;
        const qty = form.querySelector('#product-qty-input')?.value || 1;
        const textSpan = addBtn.querySelector('.btn-text-underline') || addBtn.querySelector('span');
        const origText = textSpan ? textSpan.textContent : 'In winkelwagen';

        if (textSpan) textSpan.textContent = 'Toevoegen...';
        addBtn.disabled = true;

        const formData = new FormData();
        formData.append('action', 'chiengtori_ajax_add_to_cart');
        formData.append('product_id', productId);
        formData.append('quantity', qty);
        if (window.chiengtori_vars.nonce) {
          formData.append('nonce', window.chiengtori_vars.nonce);
        }

        fetch(window.chiengtori_vars.ajax_url, {
          method: 'POST',
          body: formData,
          credentials: 'same-origin'
        })
          .then(res => res.json())
          .then(data => {
            if (data && data.success) {
              // Update all cart badges in the header
              const count = data.data?.cart_count ?? 1;
              document.querySelectorAll('.cart-badge').forEach(badge => {
                badge.textContent = count;
                badge.style.display = count > 0 ? 'inline-flex' : 'none';
              });

              if (window.jQuery) {
                window.jQuery(document.body).trigger('wc_fragment_refresh');
                window.jQuery(document.body).trigger('added_to_cart');
              }

              if (textSpan) textSpan.textContent = 'Toegevoegd! ✓';
            } else {
              // Fallback to native form submission
              form.submit();
            }
          })
          .catch(() => {
            form.submit();
          })
          .finally(() => {
            setTimeout(() => {
              addBtn.disabled = false;
              if (textSpan) textSpan.textContent = origText;
            }, 2500);
          });
      } else {
        // Standalone preview behavior (HTML mockup)
        e.preventDefault();
        const textSpan = addBtn.querySelector('.btn-text-underline') || addBtn.querySelector('span');
        const origText = textSpan ? textSpan.textContent : 'In winkelwagen';
        if (textSpan) textSpan.textContent = 'Toegevoegd! ✓';

        document.querySelectorAll('.cart-badge').forEach(badge => {
          let current = parseInt(badge.textContent, 10) || 0;
          badge.textContent = current + 1;
          badge.style.display = 'inline-flex';
        });

        setTimeout(() => {
          if (textSpan) textSpan.textContent = origText;
        }, 2200);
      }
    });
  }

  // ── 13. Cart Page Dynamic Interactions & Calculations ──
  function initCartPage() {
    const cartContainer = document.getElementById('cart-items-container');
    const emptyView = document.getElementById('cart-empty-view');
    const contentGrid = document.getElementById('cart-content-grid');
    if (!cartContainer) return;

    function recalculateCart() {
      const items = cartContainer.querySelectorAll('.cart-item-card:not(.is-removing)');
      let totalQty = 0;
      let subtotal = 0;

      items.forEach(item => {
        const price = parseFloat(item.getAttribute('data-price')) || 0;
        const input = item.querySelector('.cart-stepper-input');
        const qty = parseInt(input?.value, 10) || 1;
        totalQty += qty;
        subtotal += price * qty;
      });

      // Update Labels & Dynamic Totals (No prefixed €4 shipping or dummy tax)
      const subtotalLabel = document.getElementById('subtotal-label');
      const subtotalVal = document.getElementById('summary-subtotal');
      const shippingVal = document.getElementById('summary-shipping');
      const taxVal = document.getElementById('summary-tax');
      const totalVal = document.getElementById('summary-total');

      let shipping = 0;
      if (shippingVal) {
        const parsedShipping = parseFloat(shippingVal.textContent.replace(/[^0-9.,]/g, '').replace(',', '.'));
        shipping = isNaN(parsedShipping) ? 0 : parsedShipping;
      }

      let tax = 0;
      if (taxVal) {
        const parsedTax = parseFloat(taxVal.textContent.replace(/[^0-9.,]/g, '').replace(',', '.'));
        tax = isNaN(parsedTax) ? 0 : parsedTax;
      }

      const total = subtotal + shipping + tax;

      if (subtotalLabel) {
        subtotalLabel.textContent = `Subtotaal (${totalQty} ${totalQty === 1 ? 'artikel' : 'artikelen'})`;
      }
      if (subtotalVal) subtotalVal.innerHTML = `&euro;${subtotal}`;
      if (totalVal) totalVal.innerHTML = `&euro;${total}`;

      // Update Header Badges
      document.querySelectorAll('.cart-badge').forEach(badge => {
        badge.textContent = totalQty;
        badge.style.display = totalQty > 0 ? 'inline-flex' : 'none';
      });

      // If empty
      if (totalQty === 0) {
        if (contentGrid) contentGrid.style.display = 'none';
        if (emptyView) emptyView.style.display = 'block';
      }
    }

    // Bind Steppers and Remove Buttons
    cartContainer.querySelectorAll('.cart-item-card').forEach(card => {
      const minus = card.querySelector('.stepper-minus');
      const plus = card.querySelector('.stepper-plus');
      const input = card.querySelector('.cart-stepper-input');
      const removeBtn = card.querySelector('.cart-remove-btn');
      const cartKey = card.getAttribute('data-cart-key');

      if (minus && input) {
        minus.addEventListener('click', (e) => {
          e.preventDefault();
          let val = parseInt(input.value, 10) || 1;
          if (val > 1) {
            input.value = val - 1;
            handleQtyChange(card, val - 1, cartKey);
          }
        });
      }

      if (plus && input) {
        plus.addEventListener('click', (e) => {
          e.preventDefault();
          let val = parseInt(input.value, 10) || 1;
          input.value = val + 1;
          handleQtyChange(card, val + 1, cartKey);
        });
      }

      if (input) {
        input.addEventListener('change', () => {
          let val = Math.max(1, parseInt(input.value, 10) || 1);
          input.value = val;
          handleQtyChange(card, val, cartKey);
        });
      }

      if (removeBtn) {
        removeBtn.addEventListener('click', (e) => {
          e.preventDefault();
          card.classList.add('is-removing');
          setTimeout(() => {
            card.remove();
            recalculateCart();
          }, 240);

          // If WooCommerce AJAX is active
          if (window.chiengtori_vars && window.chiengtori_vars.ajax_url && cartKey) {
            const fd = new FormData();
            fd.append('action', 'chiengtori_remove_cart_item');
            fd.append('cart_item_key', cartKey);
            if (window.chiengtori_vars.nonce) fd.append('nonce', window.chiengtori_vars.nonce);
            fetch(window.chiengtori_vars.ajax_url, { method: 'POST', body: fd, credentials: 'same-origin' })
              .then(() => {
                if (window.jQuery) {
                  window.jQuery(document.body).trigger('wc_fragment_refresh');
                }
              });
          }
        });
      }
    });

    function handleQtyChange(card, newQty, cartKey) {
      recalculateCart();

      // If WooCommerce AJAX is present
      if (window.chiengtori_vars && window.chiengtori_vars.ajax_url && cartKey) {
        const fd = new FormData();
        fd.append('action', 'chiengtori_update_cart_item_qty');
        fd.append('cart_item_key', cartKey);
        fd.append('quantity', newQty);
        if (window.chiengtori_vars.nonce) fd.append('nonce', window.chiengtori_vars.nonce);
        fetch(window.chiengtori_vars.ajax_url, { method: 'POST', body: fd, credentials: 'same-origin' })
          .then(res => res.json())
          .then(data => {
            if (window.jQuery) {
              window.jQuery(document.body).trigger('wc_fragment_refresh');
            }
          });
      }
    }
  }

  // ── DOM Ready Init ──
  function initAll() {
    loadComponents();
    initStickyHeader();
    initScrollReveal();
    initNewsletterForms();
    initBookFlipControls();
    initContactForm();
    initProductGallery();
    initProductQuantity();
    initSingleProductWooCommerce();
    initCartPage();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }

})();
