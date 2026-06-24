document.addEventListener('DOMContentLoaded', function () {
  const btnLoadMore = document.querySelector('[data-load-more-reviews]');

  if (btnLoadMore !== null) {
	btnLoadMore.addEventListener('click', function () {
	  let reviews = Array.from(document.querySelectorAll('.reviewHidden'));

	  if(reviews.length > 5) {
		for(let c = 5; c > 0; c--) {
		  reviews.shift().classList.remove('reviewHidden');
		}
	  } else {
		btnLoadMore.remove();

		reviews.forEach(function (review) {
			review.classList.remove('reviewHidden');
		});
	  }

	  if (window.innerWidth > 960) {
		masonryCustom('.wwb-reviews', '.wwb-reviews__review', '.reviewHidden');
	  }
	});
  }
});

// document.addEventListener('DOMContentLoaded', function () {
  if (window.innerWidth > 960) {
	masonryCustom('.wwb-reviews', '.wwb-reviews__review', '.reviewHidden');
  }
// });

window.addEventListener("resize", debounce(function(e) {
  if (window.innerWidth > 960) {
	masonryCustom('.wwb-reviews', '.wwb-reviews__review', '.reviewHidden');
  }
}));

function debounce(func){
  var timer;
  return function(event){
	if(timer) clearTimeout(timer);
	timer = setTimeout(func,100,event);
  };
}

function masonryCustom(containerSelector, itemsSelector, hiddenItemClass)
{
  const container = document.querySelector(containerSelector);
  const items = document.querySelectorAll(itemsSelector);

  let leftItemOffset = false;
  let leftItemHeight = false;
  let rightItemOffset = false;
  let rightItemHeight = false;

  items.forEach(function(item, index) {
	const rightItemBottomOffset = rightItemOffset + rightItemHeight;
	const leftItemBottomOffset = leftItemHeight + leftItemOffset;
	const itemHalfHeight = item.offsetHeight / 2;
	const rightItemHalfHeight = rightItemHeight / 2;
	const leftItemHalfHeight = leftItemHeight / 2;

	const leftItemHalfOffset = leftItemOffset + leftItemHalfHeight;
	const rightItemHalfOffset = rightItemOffset + rightItemHalfHeight;

	// First item
	if(index === 0) {
	  leftItemHeight = item.offsetHeight;
	  leftItemOffset = item.offsetTop;
	  // Second item
	} else if (index === 1) {
	  item.style.top = (leftItemHeight/2) + "px";
	  rightItemHeight = item.offsetHeight;
	  rightItemOffset = item.offsetTop;
	  // Left item
	} else if (index % 2 === 0) {

	  // if left offset is smaller than right item
	  if (rightItemBottomOffset > (leftItemBottomOffset + item.offsetHeight)) {
		if ((rightItemHalfOffset + item.offsetHeight) < (rightItemBottomOffset + itemHalfHeight)) {
		  item.style.top = (rightItemBottomOffset - itemHalfHeight) + "px";
		} else {
		  item.style.top = rightItemHalfOffset + "px";
		}
	  } else {
		item.style.top = leftItemBottomOffset + "px";
	  }

	  leftItemHeight = item.offsetHeight;
	  leftItemOffset = item.offsetTop;

	  // Right item
	} else if (index % 2 === 1) {
	  // if left offset is smaller than right item
	  if (leftItemBottomOffset > (rightItemBottomOffset + item.offsetHeight)) {
		if ((leftItemHalfOffset + item.offsetHeight) < (leftItemBottomOffset + itemHalfHeight)) {
		  item.style.top = (leftItemBottomOffset - itemHalfHeight) + "px";
		} else {
		  item.style.top = leftItemHalfOffset + "px";
		}
	  } else {
		item.style.top = rightItemBottomOffset + "px";
	  }

	  rightItemHeight = item.offsetHeight;
	  rightItemOffset = item.offsetTop;
	}
  });

  const visibleItems = document.querySelectorAll(itemsSelector + ':not(' + hiddenItemClass + ')');
  const lastItem = visibleItems[visibleItems.length - 1]

  container.style.height = lastItem.offsetTop + lastItem.offsetHeight + "px";
}
