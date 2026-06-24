<header id="header">
  <div class="header__container">
    <div class="header__left">

      {{-- <x-navigation wrapper-class="nav-primary" menu-class="navigation" theme-location="primary_navigation" mega-menu="false"></x-navigation> --}}

      {{-- <x-search></x-search> --}}

      <div class="header-contacts">
        <a class="header-email" href="mailto:info@mrkninareality.cz">
          <svg><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#email"></use></svg>
          <span>info@mrkninareality.cz</span>
        </a>
        <a class="header-phone" href="tel:+420739289379 ">
          <svg><use xlink:href="<?= \Roots\asset('images/icons.svg')->uri() ?>#cellPhone"></use></svg>
          <span>+420&nbsp;739&nbsp;289&nbsp;379</span>
        </a>
      </div>
    </div>

    <div class="header__center">
      <a class="header__brand" href="{{ home_url('/') }}" rel="noopener norefferer">
        <img src="@asset('images/mrkniWhite.png')" alt="{{$siteName}}" title="{{$siteName}}" />
      </a>
    </div>

    <div class="header__right">
      <x-navigation wrapper-class="nav-primary" menu-class="navigation" theme-location="primary_navigation" mega-menu="false"></x-navigation>
    </div>
  </div>

  <x-hamburger></x-hamburger>
    <a href="javascript:void(0);" class="header__searchMobile js_search">
      @svg(search)
    </a>
  <x-navigation wrapper-class="nav-primary--mobile" menu-class="navigation--mobile" theme-location="mobile_navigation" mega-menu="false" show-search="true"></x-navigation>
</header>

