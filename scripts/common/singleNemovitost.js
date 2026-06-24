export {
  hideMakler
}

function hideMakler() {
  const observer = new IntersectionObserver(
    ([e]) => {

      if (e.isIntersecting) {
        e.target.parentElement.setAttribute('stuck', "true");
      } else {
        e.target.parentElement.removeAttribute('stuck');
      }
    }, {
      rootMargin: '-100% 0px 0px 0px',
      threshold: 0}
  );

  let maklerDataElement = document.querySelector('#main > .estate__makler > .estate__maklerData');
  let maklerBarDataElement = document.querySelector('#main > .makler__makler > .makler__maklerData');

  if (maklerDataElement) {
    observer.observe(document.querySelector('#main > .estate__makler > .estate__maklerData'));
  }

  if (maklerBarDataElement) {
    observer.observe(document.querySelector('#main > .makler__makler > .makler__maklerData'));
  }
}
