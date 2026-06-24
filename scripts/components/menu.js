export {
  initHamburger,
  setMenuScrollClass,
  initSubmenuMobile,
}

/**
 * Control hamburger mobile menu
 */

function initHamburger()
{
  const hamburger = document.getElementsByClassName('hamburger')[0];
  const body = document.body;

  hamburger.addEventListener('click', () => {
    hamburger.classList.toggle('is-active');
    body.classList.toggle('js_menu-active');
  });
}

function initSubmenuMobile()
{
  const element = document.querySelectorAll('.nav-primary--mobile .menu-item-has-children');
  const submenu = document.querySelectorAll('.nav-primary--mobile .sub-menu');

  submenu.forEach((el) => {
    el.addEventListener('click', (event) => {
      event.stopPropagation();
    });
  });

  element.forEach((el) => {
    el.addEventListener('click', function () {
      this.classList.toggle('js_active');
    });
  });
}

/**
 * Check if user scrolled from top of page
 */

function setMenuScrollClass()
{
  const body = document.body;
  let menuOffset = 0;

  if (window.scrollY <= menuOffset) {
    body.classList.remove('js_page-scrolled');
  } else {
    body.classList.add('js_page-scrolled');
  }

  window.addEventListener('scroll', function () {
    if (window.scrollY <= menuOffset) {
      body.classList.remove('js_page-scrolled');
    } else {
      body.classList.add('js_page-scrolled');
    }
  });
}
