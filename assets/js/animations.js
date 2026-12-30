/**
 * GSAP premium animations
 * Content remains visible if animation fails
 * Respects prefers-reduced-motion
 */
(function () {
  'use strict';

  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduce || typeof gsap === 'undefined') {
    return;
  }

  gsap.registerPlugin(ScrollTrigger);

  // Hero entrance
  const hero = document.querySelector('.hero');
  if (hero) {
    const media = hero.querySelector('.hero__video') || hero.querySelector('.hero__img');
    const tl = gsap.timeline({ defaults: { ease: 'power3.out' } });
    if (media) {
      tl.fromTo(media, { scale: 1.08 }, { scale: 1, duration: 2, clearProps: 'transform' }, 0);
    }
    tl.from('.hero__content .home-hero__brand, .hero__content .eyebrow, .hero__title, .hero__sub, .hero__actions, .home-hero__pills', {
      y: 36,
      opacity: 0,
      duration: 0.9,
      stagger: 0.08,
      clearProps: 'all',
    }, 0.2);
  }

  // Fade-up sections / cards (explicit to: opacity 1)
  gsap.utils.toArray('[data-animate]').forEach((el) => {
    const type = el.getAttribute('data-animate');
    const from = { opacity: 0, y: 28 };
    if (type === 'fade-left') {
      from.x = 40;
      from.y = 0;
    }
    if (type === 'fade-right') {
      from.x = -40;
      from.y = 0;
    }

    gsap.fromTo(
      el,
      from,
      {
        opacity: 1,
        x: 0,
        y: 0,
        duration: 0.85,
        ease: 'power3.out',
        clearProps: 'transform',
        scrollTrigger: {
          trigger: el,
          start: 'top 90%',
          toggleActions: 'play none none none',
        },
      }
    );
  });

  // Soft stagger for grids (do NOT use gsap.from with CSS opacity 0)
  ['.product-grid', '.why-grid', '.category-grid', '.project-grid', '.app-grid', '.values-grid'].forEach((sel) => {
    document.querySelectorAll(sel).forEach((grid) => {
      const cards = Array.from(grid.children).filter((c) => !c.hasAttribute('data-animate'));
      if (!cards.length) return;
      gsap.fromTo(
        cards,
        { y: 28, opacity: 0 },
        {
          y: 0,
          opacity: 1,
          duration: 0.75,
          stagger: 0.07,
          ease: 'power3.out',
          clearProps: 'transform',
          scrollTrigger: { trigger: grid, start: 'top 88%' },
        }
      );
    });
  });

  // Image clip reveals
  gsap.utils.toArray('.reveal-img').forEach((el) => {
    gsap.fromTo(
      el,
      { clipPath: 'inset(0 12% 0 0)' },
      {
        clipPath: 'inset(0 0% 0 0)',
        duration: 1.1,
        ease: 'power3.inOut',
        scrollTrigger: { trigger: el, start: 'top 82%' },
      }
    );
  });

  // Process items
  gsap.utils.toArray('.process-item').forEach((item, i) => {
    gsap.fromTo(
      item,
      { y: 24, opacity: 0 },
      {
        y: 0,
        opacity: 1,
        duration: 0.7,
        delay: i * 0.05,
        ease: 'power3.out',
        clearProps: 'transform',
        scrollTrigger: { trigger: item, start: 'top 92%' },
      }
    );
  });

  // Header
  gsap.fromTo(
    '#siteHeader',
    { y: -16, opacity: 0 },
    { y: 0, opacity: 1, duration: 0.7, ease: 'power2.out', clearProps: 'all' }
  );
})();
