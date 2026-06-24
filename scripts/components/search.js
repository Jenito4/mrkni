export {
  initSearch,
}

function initSearch()
{
  let search = document.querySelectorAll('.js_search')
  let searchModal = document.querySelector('#search')
  let searchInput = document.querySelector('.js_searchInput')
  let closeSearch = document.querySelector('.js_search__close');
  let searchOverlay = document.querySelector('#searchBefore');

  search.forEach((el) => {
    el.addEventListener('click', () => {
      searchModal.classList.toggle('active');
      setTimeout(function () {
        searchInput.focus();
      }, 400);
    });
  });

  closeSearch.addEventListener('click', () => {
    searchModal.classList.remove('active');
  });

  searchOverlay.addEventListener('click', () => {
    searchModal.classList.remove('active');
  });

  document.addEventListener('keyup', (e) => {
    if (e.key === "Escape") {
      searchModal.classList.remove('active');
    }
  });

  if (searchInput) {
    addMultipleListeners(searchInput, ['change', 'keyup', 'input', 'paste'], debounce(() => {getSearchResults()}, 700));
  }
}

function addMultipleListeners(element,events,handler,useCapture,args)
{
  if (!(events instanceof Array)) {
    throw 'addMultipleListeners: '+
    'please supply an array of eventstrings '+
    '(like ["click","mouseover"])';
  }
  //create a wrapper to be able to use additional arguments
  var handlerFn = function (e) {
    handler.apply(this, args && args instanceof Array ? args : []);
  }
  for (var i=0; i<events.length; i+=1) {
    element.addEventListener(events[i],handlerFn,useCapture);
  }
}

function debounce(callback, wait)
{
  let timeout;
  return (...args) => {
    clearTimeout(timeout);
    timeout = setTimeout(function () {
      callback.apply(this, args); }, wait);
  };
}

function getSearchResults()
{
  const input = document.querySelector('.js_searchInput');
  const inputVal = input.value;

  fetch('/wp-json/wp/v2/search?search="' + inputVal + '"', { headers: { "Content-Type": "application/json; charset=utf-8" }})
    .then(res => res.json())
    .then(response => {
      if (inputVal === '') {
        placePlaceholder()
      } else {
        if (response.length > 0) {
          // let results = sortSearchResults(response);

          placeResultsToPage(response);
          // placeCategoriesToPage(results);
        } else {
          placeText();
        }
      }
    })
    .catch(err => {
      console.log(err)
      console.log('No results found')
    });
}

function sortSearchResults(results)
{
  let output = [];

  results.forEach((el) => {
    if (typeof output[el.type] === 'undefined') {
      output[el.type] = [];
    }

    if (typeof output[el.type][el.subtype] === 'undefined') {
      output[el.type][el.subtype] = [];
    }

    output[el.type][el.subtype].push(el);
  });

  return output;
}

function placePlaceholder()
{
  let searchResultsLocation = document.querySelector('.search__results');
  searchResultsLocation.innerHTML = document.querySelector('[data-default-text]').getAttribute('data-default-text');
}

function placeText()
{
  let searchResultsLocation = document.querySelector('.search__results');
  searchResultsLocation.innerHTML = document.querySelector('[data-default-no-text]').getAttribute('data-default-no-text');
}

function placeResultsToPage(results)
{
  let searchResultsLocation = document.querySelector('.search__results');
  let output = '';

  results.forEach((el) => {
    let subtype = '';

    if (el.subtype === 'post') {
      subtype = 'příspěvek'
    } else if (el.subtype === 'page') {
      subtype = 'stránka';
    } else if (el.subtype === 'nemovitost') {
      subtype = 'nemovitost';
    } else if (el.subtype === 'makler') {
      subtype = 'makléř'
    }

    output += '<a href="' + el.url + '" class="type--' + el.type + ' ' + 'subtype--' + el.subtype +  '"><h3 class="font-semibold">' + el.title +  '</h3><div><div><small>' + el.url + '</small></div><small class="search-subtype-badge inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none rounded">' + subtype + '</small></div></a>';
  })

  searchResultsLocation.innerHTML = output;
}