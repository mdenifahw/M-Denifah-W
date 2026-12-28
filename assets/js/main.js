(() => {
  'use strict';

  /* ========================================================================
     1. Conditional Popover Polyfill (only when native support is missing)
     ======================================================================== */
  if (!Object.hasOwn(HTMLElement.prototype, 'popover')) {
    const script = document.createElement('script');
    script.src = 'https://unpkg.com/@oddbird/popover-polyfill@latest/dist/popover.min.js';
    script.async = true;
    document.head.appendChild(script);
  }

  /* ========================================================================
     2. Responsive Navbar Layout Switch (ResizeObserver + Popover sync)
     ======================================================================== */
  const header = document.getElementById('site-header');
  const headerInner = header ? header.querySelector('.header-inner') : null;
  const siteMenu = document.getElementById('site-menu');

  if (header && headerInner && siteMenu) {
    let lastHeaderWidth = 0;

    const syncNavLayout = () => {
      const currentWidth = header.clientWidth;
      const isCurrentlyWide = header.classList.contains('is-wide');

      if (!isCurrentlyWide && currentWidth <= lastHeaderWidth && lastHeaderWidth > 0) {
        lastHeaderWidth = currentWidth;
        return;
      }
      lastHeaderWidth = currentWidth;

      const wasOpen = !isCurrentlyWide && siteMenu.matches(':popover-open');

      header.classList.add('is-measuring');
      header.classList.add('is-wide');
      siteMenu.removeAttribute('popover');

      const fitsInline = headerInner.scrollWidth <= headerInner.clientWidth;

      if (!fitsInline) {
        header.classList.remove('is-wide');
        siteMenu.setAttribute('popover', 'auto');
        if (wasOpen && typeof siteMenu.showPopover === 'function') {
          try {
            siteMenu.showPopover();
          } catch (_) {
            // Ignore if already open or unsupported
          }
        }
      }

      requestAnimationFrame(() => {
        header.classList.remove('is-measuring');
      });
    };

    const ro = new ResizeObserver(syncNavLayout);
    ro.observe(header);
    ro.observe(siteMenu);
    syncNavLayout();

    // Auto-close mobile popover when clicking a section link
    siteMenu.querySelectorAll('a.nav-link').forEach((link) => {
      link.addEventListener('click', () => {
        if (!header.classList.contains('is-wide') && siteMenu.matches(':popover-open')) {
          try {
            siteMenu.hidePopover();
          } catch (_) {
            // Ignore
          }
        }
      });
    });
  }

  /* ========================================================================
     3. Single-Page Scroll-Spy (Highlights Active Section in Navbar)
     ======================================================================== */
  const sections = Array.from(document.querySelectorAll('section[data-section]'));
  const navLinks = Array.from(document.querySelectorAll('.nav-link[data-nav-section]'));

  if (sections.length > 0 && navLinks.length > 0) {
    const setActiveSection = (sectionId) => {
      navLinks.forEach((link) => {
        const isMatch = link.getAttribute('data-nav-section') === sectionId;
        link.classList.toggle('is-active', isMatch);
        if (isMatch) {
          link.setAttribute('aria-current', 'location');
        } else {
          link.removeAttribute('aria-current');
        }
      });
    };

    const observer = new IntersectionObserver(
      (entries) => {
        const visible = entries
          .filter((entry) => entry.isIntersecting)
          .sort((a, b) => b.intersectionRatio - a.intersectionRatio);

        if (visible.length > 0) {
          const id = visible[0].target.getAttribute('data-section');
          if (id) setActiveSection(id);
        }
      },
      {
        rootMargin: '-22% 0px -58% 0px',
        threshold: [0.05, 0.2, 0.4],
      }
    );

    sections.forEach((sec) => observer.observe(sec));

    window.addEventListener(
      'scroll',
      () => {
        const atBottom =
          window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 24;
        if (atBottom) {
          setActiveSection('contact');
        }
      },
      { passive: true }
    );
  }

  /* ========================================================================
     4. Project Gallery Carousel (Left / Right Buttons, Dots & Swipe Sync)
     ======================================================================== */
  const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.querySelectorAll('[data-gallery]').forEach((gallery) => {
    const track = gallery.querySelector('.gallery-track');
    if (!(track instanceof HTMLElement)) return;

    const slides = Array.from(track.querySelectorAll('.gallery-slide'));
    if (slides.length <= 1) return;

    const prevBtn = gallery.querySelector('[data-gallery-dir="prev"]');
    const nextBtn = gallery.querySelector('[data-gallery-dir="next"]');
    const dots = Array.from(gallery.querySelectorAll('[data-gallery-index]'));
    const counterEl = gallery.querySelector('[data-gallery-current]');
    const statusEl = gallery.querySelector('[data-gallery-status]');

    let activeIndex = 0;
    let pendingTarget = null;
    let rafId = 0;

    const updateIndicators = (idx, announce = false) => {
      activeIndex = idx;
      if (counterEl) {
        counterEl.textContent = String(idx + 1);
      }
      dots.forEach((dot, i) => {
        if (i === idx) {
          dot.setAttribute('aria-current', 'true');
        } else {
          dot.removeAttribute('aria-current');
        }
      });
      if (announce && statusEl) {
        statusEl.textContent = `Menampilkan gambar ${idx + 1} dari ${slides.length}`;
      }
    };

    const computeNearestIndex = () => {
      const width = track.clientWidth || 1;
      const idx = Math.round(track.scrollLeft / width);
      return Math.max(0, Math.min(slides.length - 1, idx));
    };

    const goToSlide = (targetIdx) => {
      const total = slides.length;
      const wrapped = ((targetIdx % total) + total) % total;
      const slide = slides[wrapped];
      if (!(slide instanceof HTMLElement)) return;

      pendingTarget = wrapped;
      updateIndicators(wrapped, false);

      track.scrollTo({
        left: slide.offsetLeft,
        behavior: prefersReducedMotion() ? 'auto' : 'smooth',
      });
    };

    prevBtn?.addEventListener('click', () => {
      const base = pendingTarget !== null ? pendingTarget : computeNearestIndex();
      goToSlide(base - 1);
    });

    nextBtn?.addEventListener('click', () => {
      const base = pendingTarget !== null ? pendingTarget : computeNearestIndex();
      goToSlide(base + 1);
    });

    dots.forEach((dot) => {
      dot.addEventListener('click', () => {
        const idx = Number(dot.getAttribute('data-gallery-index') || '0');
        goToSlide(idx);
      });
    });

    track.addEventListener(
      'scroll',
      () => {
        if (pendingTarget !== null || rafId) return;
        rafId = requestAnimationFrame(() => {
          rafId = 0;
          const idx = computeNearestIndex();
          if (idx !== activeIndex) {
            updateIndicators(idx, false);
          }
        });
      },
      { passive: true }
    );

    const onScrollSettled = () => {
      pendingTarget = null;
      const idx = computeNearestIndex();
      updateIndicators(idx, true);
    };

    if ('onscrollend' in window) {
      track.addEventListener('scrollend', onScrollSettled, { passive: true });
    } else {
      let timer = 0;
      track.addEventListener(
        'scroll',
        () => {
          clearTimeout(timer);
          timer = window.setTimeout(onScrollSettled, 140);
        },
        { passive: true }
      );
    }
  });

  /* ========================================================================
     5. Skills Section: Interactive Category Filter & Mobile Tap Tooltip
     ======================================================================== */
  const skillFilterBtns = Array.from(document.querySelectorAll('[data-skill-filter]'));
  const skillGroups = Array.from(document.querySelectorAll('[data-skill-group]'));

  if (skillFilterBtns.length > 0 && skillGroups.length > 0) {
    skillFilterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const target = btn.getAttribute('data-skill-filter') || 'all';

        skillFilterBtns.forEach((b) => {
          const active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        skillGroups.forEach((group) => {
          const groupId = group.getAttribute('data-skill-group');
          const shouldHide = target !== 'all' && groupId !== target;
          group.hidden = shouldHide;
          if (!shouldHide) {
            group.classList.add('is-inview');
            group.querySelectorAll('[data-scroll-reveal]').forEach((el) => {
              el.classList.add('is-inview');
            });
          }
        });
      });
    });
  }

  const skillTiles = Array.from(document.querySelectorAll('.skill-icon-tile'));
  if (skillTiles.length > 0) {
    skillTiles.forEach((tile) => {
      tile.addEventListener('click', (e) => {
        e.stopPropagation();
        const already = tile.classList.contains('is-active');
        skillTiles.forEach((t) => t.classList.remove('is-active'));
        if (!already) {
          tile.classList.add('is-active');
        }
      });
    });

    document.addEventListener('click', () => {
      skillTiles.forEach((t) => t.classList.remove('is-active'));
    });
  }

  /* ========================================================================
     6. Experience Section: Live Event Filter
     ======================================================================== */
  const eventFilterInput = document.getElementById('event-filter');
  const eventTable = document.getElementById('event-table');
  const eventEmptyState = document.getElementById('event-empty-state');

  if (eventFilterInput instanceof HTMLInputElement && eventTable) {
    const rows = Array.from(eventTable.querySelectorAll('tbody tr'));

    eventFilterInput.addEventListener('input', () => {
      const query = eventFilterInput.value.trim().toLowerCase();
      let visibleCount = 0;

      rows.forEach((row) => {
        const haystack = row.getAttribute('data-search') || '';
        const match = query === '' || haystack.includes(query);
        row.hidden = !match;
        if (match) visibleCount += 1;
      });

      if (eventEmptyState) {
        eventEmptyState.hidden = visibleCount > 0;
      }
    });
  }

  /* ========================================================================
     6. Contact Section: Validation & AJAX Message Submission
     ======================================================================== */
  const contactForm = document.getElementById('contact-message-form');
  if (contactForm instanceof HTMLFormElement) {
    const emailInput = document.getElementById('contact-email');
    const messageInput = document.getElementById('contact-message');
    const emailError = document.getElementById('email-error');
    const messageError = document.getElementById('message-error');
    const submitBtn = document.getElementById('contact-submit-btn');
    const statusBox = document.getElementById('form-status');

    const setFieldError = (input, errorEl, msg) => {
      if (!input || !errorEl) return;
      if (msg) {
        input.setAttribute('aria-invalid', 'true');
        errorEl.textContent = msg;
      } else {
        input.removeAttribute('aria-invalid');
        errorEl.textContent = '';
      }
    };

    const validateEmail = () => {
      if (!(emailInput instanceof HTMLInputElement)) return true;
      const val = emailInput.value.trim();
      if (!val) {
        setFieldError(emailInput, emailError, 'Alamat Gmail/email wajib diisi.');
        return false;
      }
      if (!emailInput.checkValidity()) {
        setFieldError(emailInput, emailError, 'Masukkan format email yang benar (contoh: nama@gmail.com).');
        return false;
      }
      setFieldError(emailInput, emailError, '');
      return true;
    };

    const validateMessage = () => {
      if (!(messageInput instanceof HTMLTextAreaElement)) return true;
      const val = messageInput.value.trim();
      if (val.length < 5) {
        setFieldError(messageInput, messageError, 'Pesan minimal 5 karakter.');
        return false;
      }
      setFieldError(messageInput, messageError, '');
      return true;
    };

    if (emailInput) {
      emailInput.addEventListener('blur', () => {
        if (emailInput.value.trim() !== '') validateEmail();
      });
      emailInput.addEventListener('input', () => {
        if (emailInput.getAttribute('aria-invalid') === 'true') validateEmail();
      });
    }

    if (messageInput) {
      messageInput.addEventListener('blur', () => {
        if (messageInput.value.trim() !== '') validateMessage();
      });
      messageInput.addEventListener('input', () => {
        if (messageInput.getAttribute('aria-invalid') === 'true') validateMessage();
      });
    }

    contactForm.addEventListener('submit', async (event) => {
      event.preventDefault();

      const emailOk = validateEmail();
      const messageOk = validateMessage();

      if (!emailOk) {
        emailInput?.focus();
        return;
      }
      if (!messageOk) {
        messageInput?.focus();
        return;
      }

      const endpoint = contactForm.getAttribute('data-ajax-endpoint') || 'api/send-message.php';
      const btnText = submitBtn?.querySelector('.btn-text');

      if (submitBtn instanceof HTMLButtonElement) submitBtn.disabled = true;
      if (btnText) btnText.textContent = 'Mengirim...';
      if (statusBox) {
        statusBox.className = 'form-status';
        statusBox.textContent = '';
      }

      try {
        const formBody = new URLSearchParams();
        new FormData(contactForm).forEach((value, key) => {
          if (typeof value === 'string') {
            formBody.append(key, value);
          }
        });

        const response = await fetch(endpoint, {
          method: 'POST',
          body: formBody,
          headers: {
            Accept: 'application/json',
            'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
          },
        });

        const data = await response.json().catch(() => ({
          ok: false,
          message: 'Respons server tidak dapat dibaca.',
        }));

        if (response.ok && data.ok) {
          if (statusBox) {
            statusBox.className = 'form-status is-success';
            statusBox.textContent = data.message || 'Pesan berhasil terkirim. Terima kasih telah menghubungi saya!';
          }
          contactForm.reset();
        } else {
          if (statusBox) {
            statusBox.className = 'form-status is-error';
            statusBox.textContent = data.message || 'Gagal mengirim pesan. Silakan coba lagi.';
          }
        }
      } catch (_) {
        if (statusBox) {
          statusBox.className = 'form-status is-error';
          statusBox.textContent = 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda.';
        }
      } finally {
        if (submitBtn instanceof HTMLButtonElement) submitBtn.disabled = false;
        if (btnText) btnText.textContent = 'Kirim';
      }
    });
  }

  /* ========================================================================
     7. Bi-Directional Scroll Animations, Scroll Progress & Box Spotlight Glow
     ======================================================================== */
  if (!prefersReducedMotion()) {
    // A. Assign data-scroll-reveal automatically across all sections & boxes
    const assignReveal = (selector, variant = 'up', staggerMs = 0, maxDelayMs = 420) => {
      const nodes = Array.from(document.querySelectorAll(selector));
      nodes.forEach((el, index) => {
        if (!(el instanceof HTMLElement) || el.hasAttribute('data-scroll-reveal')) return;
        el.setAttribute('data-scroll-reveal', variant);
        if (staggerMs > 0) {
          const delay = Math.min(index * staggerMs, maxDelayMs);
          el.style.setProperty('--reveal-delay', `${delay}ms`);
        }
      });
    };

    // Hero & Portfolio split columns glide in from left/right
    assignReveal('.hero-content', 'left');
    assignReveal('.hero-visual', 'right');
    assignReveal('.portfolio-aside', 'left');
    assignReveal('.portfolio-divisions-head', 'right');

    // Portfolio 4 division cards stagger in
    document.querySelectorAll('.category-cards-grid').forEach((grid) => {
      Array.from(grid.children).forEach((card, idx) => {
        if (card instanceof HTMLElement) {
          card.setAttribute('data-scroll-reveal', 'up');
          card.style.setProperty('--reveal-delay', `${idx * 85}ms`);
        }
      });
    });

    // Skills header, category blocks & staggered skill icon boxes
    assignReveal('.skills-header-center', 'up');
    document.querySelectorAll('.skill-category-block').forEach((block) => {
      if (block instanceof HTMLElement) {
        block.setAttribute('data-scroll-reveal', 'up');
      }
      Array.from(block.querySelectorAll('.skill-icon-item')).forEach((item, idx) => {
        if (item instanceof HTMLElement) {
          item.setAttribute('data-scroll-reveal', 'up');
          item.style.setProperty('--reveal-delay', `${Math.min(idx * 35, 320)}ms`);
        }
      });
    });

    // Experience, Contact, Category Detail & Project Detail blocks
    assignReveal('.section-head-simple', 'up');
    assignReveal('.stacked-tables > .surface-card', 'up', 90);
    assignReveal('.contact-col-brand', 'left');
    assignReveal('.contact-col-social', 'up', 80);
    assignReveal('.contact-col-form', 'right');
    assignReveal('.category-topbar', 'up');
    assignReveal('.category-gif-hero', 'up');
    assignReveal('.category-table-section', 'up', 90);
    assignReveal('.breadcrumb-row', 'up');
    assignReveal('.project-showcase', 'up');

    const revealTargets = Array.from(document.querySelectorAll('[data-scroll-reveal]'));
    if (revealTargets.length > 0 && 'IntersectionObserver' in window) {
      document.documentElement.classList.add('has-scroll-anim');

      const revealObserver = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            const el = entry.target;
            if (!(el instanceof HTMLElement)) return;

            if (entry.isIntersecting) {
              el.classList.add('is-inview');
              el.classList.remove('is-above');
            } else {
              // Reversible on both scroll-down and scroll-up!
              el.classList.remove('is-inview');
              if (entry.boundingClientRect.top < 0) {
                el.classList.add('is-above');
              } else {
                el.classList.remove('is-above');
              }
            }
          });
        },
        {
          threshold: 0.08,
          rootMargin: '0px 0px -5% 0px',
        }
      );

      revealTargets.forEach((el) => revealObserver.observe(el));
    }

    // B. Top Glowing Scroll Progress Bar & Gentle Polaroid Parallax
    const polaroidStages = Array.from(document.querySelectorAll('.polaroid-stage'));
    let scrollTicking = false;

    const updateScrollEffects = () => {
      scrollTicking = false;
      const docEl = document.documentElement;
      const maxScroll = Math.max(1, docEl.scrollHeight - window.innerHeight);
      const progress = Math.max(0, Math.min(1, window.scrollY / maxScroll));
      docEl.style.setProperty('--scroll-progress', progress.toFixed(4));

      const vhCenter = window.innerHeight * 0.5;
      polaroidStages.forEach((stage) => {
        if (!(stage instanceof HTMLElement)) return;
        const rect = stage.getBoundingClientRect();
        if (rect.bottom < -100 || rect.top > window.innerHeight + 100) return;
        const centerOffset = (rect.top + rect.height * 0.5 - vhCenter) / window.innerHeight;
        const parallaxPx = Math.max(-14, Math.min(14, centerOffset * -24));
        stage.style.setProperty('--parallax-y', `${parallaxPx.toFixed(1)}px`);
      });
    };

    window.addEventListener(
      'scroll',
      () => {
        if (!scrollTicking) {
          scrollTicking = true;
          requestAnimationFrame(updateScrollEffects);
        }
      },
      { passive: true }
    );
    updateScrollEffects();
  }

  // C. Interactive Cursor-Following Spotlight Glow on Cards
  if (window.matchMedia('(hover: hover)').matches) {
    const glowBoxes = document.querySelectorAll(
      '.surface-card, .profile-notes-card, .category-card-btn'
    );
    glowBoxes.forEach((box) => {
      if (!(box instanceof HTMLElement)) return;
      box.addEventListener(
        'pointermove',
        (e) => {
          const rect = box.getBoundingClientRect();
          const x = e.clientX - rect.left;
          const y = e.clientY - rect.top;
          box.style.setProperty('--glow-x', `${x.toFixed(0)}px`);
          box.style.setProperty('--glow-y', `${y.toFixed(0)}px`);
        },
        { passive: true }
      );
    });
  }
})();
