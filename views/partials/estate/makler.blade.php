<?php if($status === 'active' && $makler): ?>
  <p class="estate__maklerQuestion">{{ __('Zaujala vás tato nemovitost?', 'sage') }}</p>
  <p class="estate__maklerNotNiceText">{!! __('na starost ji má', 'sage') !!}</p>
  <?= wp_get_attachment_image($makler['acf']['imageHalf']['ID'], 'height') ?>
  <h3>{!! $makler['name'] !!}</h3>
  <div class="estate__maklerDetails">
    <a href="tel:{!! $makler['acf']['phone'] !!}">{!! $makler['acf']['phone'] !!}</a>
    <a href="mailto:{!! $makler['acf']['email'] !!}">{!! $makler['acf']['email'] !!}</a>
  </div>

  <div class="estate__maklerButtons">
    <a class="btn--darkBlue" href="tel:{!! $makler['acf']['phone'] !!}">@svg(phone){{ __('Ozvěte se makléři', 'sage') }}</a>
    <a class="btn--link" href="{!! $makler['url'] !!}">{{ __('Více o makléři', 'sage') }}</a>
  </div>
<?php endif; ?>
