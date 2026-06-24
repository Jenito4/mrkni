document.addEventListener('DOMContentLoaded', function () {
  let swiper = new window.swiper('.wwb-makleri-slider .swiper', {
	slidesPerView: 1,
	spaceBetween: 0,
	loop: true,
	speed: 1300,
	autoplay: {
	  delay: 5000,
	},
	pagination: {
	  el: '.wwb-makleri-slide__pagination',
	  type: 'bullets',
	  clickable: true
	},
  });

  swiper.on('slideChange', function (swiper) {
	// Wait for classes
	setTimeout(function () {
	  const activeElement = document.querySelector('.wwb-makleri-slider [data-makleri-slide-text].active');
	  const activeIndex = document.querySelector('.wwb-makleri-slider .swiper-slide-active').getAttribute('data-makleri-slide');
	  const element = document.querySelector('.wwb-makleri-slider [data-makleri-slide-text="' + activeIndex + '"]');

	  activeElement.classList.remove('active');
	  element.classList.add('active');
	}, 100);
  });
});
