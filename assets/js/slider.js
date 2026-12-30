/**
 * Swiper initialisation (optional sliders)
 */
(function () {
  'use strict';
  if (typeof Swiper === 'undefined') return;

  document.querySelectorAll('[data-swiper]').forEach((el) => {
    new Swiper(el, {
      slidesPerView: 1.15,
      spaceBetween: 16,
      centeredSlides: false,
      loop: false,
      grabCursor: true,
      breakpoints: {
        640: { slidesPerView: 2.1, spaceBetween: 18 },
        1024: { slidesPerView: 3, spaceBetween: 22 },
      },
      pagination: el.querySelector('.swiper-pagination')
        ? { el: el.querySelector('.swiper-pagination'), clickable: true }
        : undefined,
    });
  });
})();
