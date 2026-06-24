document.addEventListener('DOMContentLoaded', function () {

  const el = document.querySelector('.wwb-main-image-slider .swiper');
  if (!el) return;
  window.addEventListener('load', () => {
    new Swiper(el, {
      slidesPerView: 1,
      loop: window.innerWidth > 768,
      speed: 500,

      autoplay: {
        delay: 5000,
      },
    });
  });
});
