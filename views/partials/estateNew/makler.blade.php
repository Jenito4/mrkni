<?php if($status === 'active' && $makler): ?>
{{--<div class="estate__prewhite"></div>--}}
<div class="estate__makler-menu-bar">
  <div class="estate__menu-makler">
    @foreach($menu as $item)
      <a href="{!! $item['url'] !!}">{!! $item['title'] !!}</a>
    @endforeach
  </div>
</div>
<?php endif; ?>
