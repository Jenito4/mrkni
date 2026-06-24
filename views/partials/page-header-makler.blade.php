<div class="page-header-makler">
  <div class="page-header__inner">

    @if($bottomLeftLinks || $bottomRightSocials)
        <div class="bottomTitle">
          <h1>{!! $title !!}</h1>
        </div>
      <div class="page-header__socialsRight">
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
