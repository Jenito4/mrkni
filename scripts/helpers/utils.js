// Directly enqueued to page

window.ww = {};

window.ww.addClass = function (el, className) {
  const classList = className.split(' ');
  el.classList.add(classList[0]);
  if (classList.length > 1) {
    window.ww.addClass(el, classList.slice(1).join(' '));
  }
};

window.ww.removeClass = function (el, className) {
  const classList = className.split(' ');
  el.classList.remove(classList[0]);
  if (classList.length > 1) {
    window.ww.removeClass(el, classList.slice(1).join(' '));
  }
};

window.ww.toggleClass = function (el, className, bool) {
  if (bool) {
    window.ww.addClass(el, className);
  } else {
    window.ww.removeClass(el, className);
  }
};

window.ww.moveFocus = function (element) {
  if (!element) {
    element = document.getElementsByTagName('body')[0];
  }

  element.focus();

  if (document.activeElement !== element) {
    element.setAttribute('tabindex', '-1');
    element.focus();
  }
};

window.ww.getIndexInArray = function (array, el) {
  return Array.prototype.indexOf.call(array, el);
};
