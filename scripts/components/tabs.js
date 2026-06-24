export {
  initTabs,
}

function initTabs()
{
  window.smapLoaded = false;

  const tabs = document.querySelectorAll('[data-estate-tab]');
  const tabContents = document.querySelectorAll('[data-estate-tab-content]');

  tabs.forEach((el) => {
    el.addEventListener('click', () => {
      const tabId = el.getAttribute('data-estate-tab');
      const tabContent = document.querySelector('[data-estate-tab-content="' + tabId + '"]');

      // Disable all tabs
      tabs.forEach((element) => {
        element.classList.remove('active');
      });

      // Disable all tab contents
      tabContents.forEach((element) => {
        element.classList.remove('active');
      });

      // Set active the correct ones
      el.classList.add('active');
      tabContent.classList.add('active');


      if (!window.smapLoaded && tabId == 2) {
        window.loadSmap(); // reload seznam map
        window.smapLoaded = true;
      }
    });
  });
}
