<div class="page-header">
  <div class="page-header__inner">
    <div>
      <div class="page-header__preTitleContainer">
        @if($preTitle)
          <p class="page-header__preTitle">{!! $preTitle !!}</p>
        @endif
        @if(isset($type))
          <div class="page-header__type">{!! $type !!}</div>
        @endif
      </div>
      <h1>{!! $title !!}</h1>
    </div>
    <div class="page-header__topRight">
      @if($headerButton)
        <a class="btn--white" href="{!! $headerButton['url'] !!}" target="{!! $headerButton['target'] !!}">{!! $headerButton['title'] !!}</a>
      @endif
    </div>
    @if($bottomLeftLinks || $bottomRightSocials)
      <div class="page-header__bottom">
        <div class="page-header__bottomLeft">
          @if($bottomLeftLinks)
            <div class="page-header__links">
              @foreach($bottomLeftLinks as $key => $link)

                @if($key === 'vCard')
                  <a download="vcard.vcf" href="data:text/vcard;base64,{!! $link['url'] !!}" target="_self">
                    {!! $link['icon'] !!}
                    <span>{!! $link['text'] !!}</span>
                  </a>
                @else
                  <a href="{!! $link['url'] !!}" target="_self">
                    {!! $link['icon'] !!}
                    <span>{!! $link['text'] !!}</span>
                  </a>
                @endif
              @endforeach
            </div>
          @endif
        </div>
        <div class="page-header__bottomRight">
          @if($bottomRightSocials)
            <div class="page-header__socials">
              @foreach($bottomRightSocials as $social)
                <a class="page-header__social" href="{!! $social['url'] !!}" target="_self">
                  {!! $social['icon'] !!}
                </a>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    @endif
  </div>
</div>
