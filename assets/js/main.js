/**
 * RAINISH INDIA — Main UI interactions
 */
(function () {
  'use strict';

  const header = document.getElementById('siteHeader');
  const toggle = document.getElementById('navToggle');
  const mobileNav = document.getElementById('mobileNav');

  // Sticky header shrink + live height for pinned bars
  const setHeaderOffset = () => {
    if (!header) return;
    document.documentElement.style.setProperty('--header-offset', header.offsetHeight + 'px');
  };
  const onScroll = () => {
    if (!header) return;
    header.classList.toggle('is-scrolled', window.scrollY > 24);
    setHeaderOffset();
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });
  window.addEventListener('resize', setHeaderOffset, { passive: true });
  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(setHeaderOffset);
  }

  // Pin services category bar under header while scrolling
  const jump = document.querySelector('.services-jump');
  if (jump) {
    const spacer = document.createElement('div');
    spacer.className = 'services-jump-spacer';
    spacer.setAttribute('aria-hidden', 'true');
    jump.insertAdjacentElement('afterend', spacer);

    const pinJump = () => {
      const headerH = header ? header.offsetHeight : 68;
      document.documentElement.style.setProperty('--header-offset', headerH + 'px');

      const jumpH = jump.offsetHeight;
      const anchorTop = spacer.classList.contains('is-active')
        ? spacer.getBoundingClientRect().top
        : jump.getBoundingClientRect().top;

      if (anchorTop <= headerH) {
        if (!jump.classList.contains('is-fixed')) {
          spacer.style.height = jumpH + 'px';
          spacer.classList.add('is-active');
          jump.classList.add('is-fixed');
        }
      } else if (jump.classList.contains('is-fixed')) {
        jump.classList.remove('is-fixed');
        spacer.classList.remove('is-active');
        spacer.style.height = '';
      }
    };

    pinJump();
    window.addEventListener('scroll', pinJump, { passive: true });
    window.addEventListener('resize', pinJump, { passive: true });
  }

  // Mobile nav
  if (toggle && mobileNav) {
    const closeBtn = document.getElementById('navClose');
    let closeTimer = null;

    const setOpen = (open) => {
      toggle.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      document.body.classList.toggle('nav-open', open);

      if (closeTimer) {
        clearTimeout(closeTimer);
        closeTimer = null;
      }

      if (open) {
        mobileNav.hidden = false;
        document.body.style.overflow = 'hidden';
        requestAnimationFrame(() => {
          mobileNav.classList.add('is-visible');
        });
        setHeaderOffset();
      } else {
        mobileNav.classList.remove('is-visible');
        closeTimer = setTimeout(() => {
          mobileNav.hidden = true;
          document.body.style.overflow = '';
        }, 280);
      }
    };

    toggle.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      setOpen(mobileNav.hidden || !mobileNav.classList.contains('is-visible'));
    });

    if (closeBtn) {
      closeBtn.addEventListener('click', (e) => {
        e.preventDefault();
        setOpen(false);
      });
    }

    mobileNav.addEventListener('click', (e) => {
      if (e.target === mobileNav) setOpen(false);
    });

    mobileNav.querySelectorAll('a').forEach((a) => {
      a.addEventListener('click', () => setOpen(false));
    });

    window.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && mobileNav.classList.contains('is-visible')) setOpen(false);
    });

    window.addEventListener('resize', () => {
      if (window.innerWidth > 1100 && mobileNav.classList.contains('is-visible')) setOpen(false);
    });
  }

  // Project filters
  const filterBar = document.querySelector('[data-project-filters]');
  if (filterBar) {
    const cards = document.querySelectorAll('[data-project-card]');
    filterBar.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-filter]');
      if (!btn) return;
      filterBar.querySelectorAll('.filter-btn').forEach((b) => b.classList.remove('is-active'));
      btn.classList.add('is-active');
      const filter = btn.getAttribute('data-filter');
      cards.forEach((card) => {
        const cat = card.getAttribute('data-category');
        const show = filter === 'all' || cat === filter;
        card.classList.toggle('is-hidden', !show);
      });
    });
  }

  // Lightbox
  const lightbox = document.getElementById('lightbox');
  const lightboxImg = document.getElementById('lightboxImg');
  const lightboxClose = document.getElementById('lightboxClose');
  document.querySelectorAll('[data-lightbox]').forEach((el) => {
    el.addEventListener('click', () => {
      if (!lightbox || !lightboxImg) return;
      lightboxImg.src = el.getAttribute('data-lightbox') || el.querySelector('img')?.src || '';
      lightboxImg.alt = el.querySelector('img')?.alt || 'Project image';
      lightbox.hidden = false;
      document.body.style.overflow = 'hidden';
    });
  });
  const closeLightbox = () => {
    if (!lightbox) return;
    lightbox.hidden = true;
    document.body.style.overflow = '';
  };
  lightboxClose?.addEventListener('click', closeLightbox);
  lightbox?.addEventListener('click', (e) => {
    if (e.target === lightbox) closeLightbox();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeLightbox();
  });

  // Contact form → mailto (static PHP friendly)
  const form = document.getElementById('contactForm');
  if (form) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const data = new FormData(form);
      const name = (data.get('name') || '').toString().trim();
      const phone = (data.get('phone') || '').toString().trim();
      const email = (data.get('email') || '').toString().trim();
      const city = (data.get('city') || '').toString().trim();
      const interest = (data.get('interest') || '').toString().trim();
      const message = (data.get('message') || '').toString().trim();

      if (!name || !phone || !message) {
        alert('Please fill in your name, phone and project details.');
        return;
      }

      const to = form.getAttribute('data-mailto') || 'info@rainish.in';
      const subject = encodeURIComponent('Enquiry from ' + name + ' — ' + interest);
      const body = encodeURIComponent(
        'Name: ' + name + '\n' +
        'Phone: ' + phone + '\n' +
        'Email: ' + email + '\n' +
        'City: ' + city + '\n' +
        'Interest: ' + interest + '\n\n' +
        'Message:\n' + message
      );
      window.location.href = 'mailto:' + to + '?subject=' + subject + '&body=' + body;
    });
  }

  // Hero background video
  const hero = document.querySelector('.hero');
  const heroVideo = document.querySelector('.hero__video');
  if (hero && heroVideo) {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const enableVideo = () => {
      hero.classList.add('has-video');
      heroVideo.muted = true;
      const playPromise = heroVideo.play();
      if (playPromise && typeof playPromise.catch === 'function') {
        playPromise.catch(() => {
          /* keep has-video so poster frame still shows over fallback when possible */
        });
      }
    };

    heroVideo.addEventListener('error', () => {
      hero.classList.remove('has-video');
    }, true);

    if (reduceMotion) {
      heroVideo.removeAttribute('autoplay');
      heroVideo.pause();
      hero.classList.remove('has-video');
    } else {
      heroVideo.setAttribute('playsinline', '');
      heroVideo.muted = true;
      if (heroVideo.readyState >= 2) {
        enableVideo();
      } else {
        heroVideo.addEventListener('loadeddata', enableVideo, { once: true });
        heroVideo.addEventListener('canplay', enableVideo, { once: true });
        // Force load in case browser deferred it
        try { heroVideo.load(); } catch (e) {}
      }

      document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
          heroVideo.pause();
        } else if (!reduceMotion) {
          heroVideo.play().catch(() => {});
        }
      });
    }
  }
})();
