document.addEventListener('DOMContentLoaded', function () {
  new window.swiper('.wwb-reference-slider .swiper', {
	slidesPerView: 1,
	spaceBetween: 20, // 40
	loop: true,
	speed: 1600, // 2000
  autoHeight: true,
	/*autoplay: {
	  delay: 5000,
	},*/
	navigation: {
	  nextEl: ".wwb-reference-slider__next",
	  prevEl: ".wwb-reference-slider__prev",
	},
	pagination: {
	  el: '.wwb-reference-slider__pagination',
	  type: 'bullets',
	  // clickable: true,
	},
	/*breakpoints: {
	  768: {
		slidesPerView: 2,
	  },
	  900: {
		slidesPerView: 3,
	  },
	  1250: {
		slidesPerView: 3,
	  }
	}*/
  })
});
