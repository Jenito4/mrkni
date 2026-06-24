<div id="wrapper">
  @include('sections.header')

  <main id="main">
    @yield('content')
  </main>

  @hasSection('sidebar')
    <aside class="sidebar">
      @yield('sidebar')
    </aside>
  @endif

  @include('sections.footer')
</div>

<div id="search">
  <div id="searchBefore"></div>
  <div id="searchInner">
    <div class="search__header">
      <div class="search__innerContainer">
        <div class="search__headerContent">
          <div class="search__icon">
            @svg(search)
          </div>
          <input class="js_searchInput" type="text" placeholder="{!! __('Vyhledávání', 'sage') !!}">
          <div class="search__close js_search__close">×</div>
        </div>
      </div>
    </div>
    <div class="search__body">
      <div class="search__innerContainer search__bodyContainer">
        <div class="search__filters">
        </div>
        <div class="search__results" data-default-no-text="{!! __('Bohužel, vyhledávání nenašlo žádné výsledky. Zkuste jiné klíčové slovo, nebo zkraťte délku výrazu.', 'sage') !!}" data-default-text="{!! __('Hledejte na našem webu, nemovitosti, články a mnoho dalšího. Zadejte dotaz do políčka výše a výsledky.', 'sage') !!}">
          {!! __('Hledejte klíčová slova, třeba dům na prodej, Šumperk, nebo pozemek. Najdeme vám cokoliv.', 'sage') !!}
        </div>
      </div>
    </div>
  </div>
</div>
