document.addEventListener('DOMContentLoaded', function () {
   new Swiper('.wwb-nemovitosti-slider .swiper', {
  	slidesPerView: 1,
  	spaceBetween: 30,
  	loop: true,
  	speed: 1300,
  	/*autoplay: {
  	  delay: 5000,
  	},*/
  	navigation: {
  	  nextEl: ".wwb-nemovitosti-slider__next",
  	  prevEl: ".wwb-nemovitosti-slider__prev",
  	},
  	pagination: {
  	  el: '.wwb-nemovitosti-slider__pagination',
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
