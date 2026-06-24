document.addEventListener('DOMContentLoaded', function () {
  new window.swiper('.wwb-reviews-slider .swiper', {
	slidesPerView: 1,
	spaceBetween: 30,
	loop: true,
	speed: 1300,
	autoplay: {
	  delay: 5000,
	},
	navigation: {
	  nextEl: ".wwb-reviews-slider__next",
	  prevEl: ".wwb-reviews-slider__prev",
	},
	pagination: {
	  el: '.wwb-reviews-slider__pagination',
	  type: 'bullets',
	  clickable: true
	},
	breakpoints: {
	  768: {
		slidesPerView: 2,
	  },
	  1250: {
		slidesPerView: 3,
	  }
	}
  })
});
