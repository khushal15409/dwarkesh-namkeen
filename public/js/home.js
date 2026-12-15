/* Home page hero slider. */
if (window.Swiper && document.querySelector('.dn-hero-swiper')) {
  new Swiper('.dn-hero-swiper', {
    loop: true,
    speed: 900,
    effect: 'fade',
    fadeEffect: { crossFade: true },
    autoplay: { delay: 5500, disableOnInteraction: false, pauseOnMouseEnter: true },
    pagination: { el: '.dn-hero-pagination', clickable: true },
    navigation: { prevEl: '.dn-hero-prev', nextEl: '.dn-hero-next' }
  });
}
