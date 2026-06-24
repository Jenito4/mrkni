<nav class="{!! $wrapperClass !!}">
  @if (has_nav_menu($themeLocation))
    {!! wp_nav_menu([
  'theme_location' => $themeLocation,
  'menu_class'     => $menuClass,
  'before'         => '',
  'after'          => '',
  'walker'         => $walker,
  'echo' => false
  ]) !!}
  @endif

  @if($search)
    <a href="javascript:void(0);" class="navigation__search js_search">
      @svg(search)
    </a>
  @endif
</nav>
