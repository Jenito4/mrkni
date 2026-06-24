document.addEventListener('DOMContentLoaded', function () {
	let elementX = 0, elementY = 0, elementW = 0, elementH = 0, mouseX = 0, mouseY = 0;

	document.addEventListener('mousemove', function (e) {
		var rect = document.querySelector(".parallax0").getBoundingClientRect();

		let position = {
			top: rect.top + window.scrollY,
			left: rect.left + window.scrollX,
		};

		let	obj = document.querySelector(".parallax0");

		elementX = position.left;
		elementY = position.top;
		elementW = obj.offsetWidth;
		elementH = obj.offsetHeight;

		let halfW = elementW / 2;
		let halfH = elementH / 2;
		mouseX = (e.pageX - elementX - halfW) / halfW;
		mouseY = (e.pageY - elementY - halfH) / halfH;
		mouseX = Math.round(mouseX * 100) / 100;
		mouseY = Math.round(mouseY * 100) / 100;

		document.querySelector(".parallax0").style.cssText = "transform: rotateX(" + mouseY * -3 + "deg) rotateY(" + mouseX * 3 + "deg)";
		document.querySelector(".parallax1").style.cssText = "transform: translateX(" + mouseX * 3 + "px) translateY(" + mouseY * 3 + "px)";
		document.querySelector(".parallax2").style.cssText = "transform: translateX(" + mouseX * 3 + "px) translateY(" + mouseY * 3 + "px)";
		document.querySelector(".parallax3").style.cssText = "transform: translateX(" + mouseX * 3 + "px) translateY(" + mouseY * 3 + "px)";
		document.querySelector(".parallax4").style.cssText = "transform: translateX(" + mouseX * 4 + "px) translateY(" + mouseY * 4 + "px)";
		document.querySelector(".parallax5").style.cssText = "transform: translateX(" + mouseX * 4 + "px) translateY(" + mouseY * 4 + "px)";
		document.querySelector(".parallax6").style.cssText = "transform: translateX(" + mouseX * 4 + "px) translateY(" + mouseY * 4 + "px)";
	});
});
