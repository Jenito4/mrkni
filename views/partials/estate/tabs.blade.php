@if($data['description'] || $data['mapa']['coords'] || $data['files'])
    @php
      $tabActive = false;
    @endphp

    <div class="estate__tabs">
      <div class="estate__tabContainer">
        @if($data['description'])
          <a href="javascript:void(0);" class="estate__tab {!! $tabActive ? '' : 'active' !!}" data-estate-tab="1"><span class="estate__tabText">{!! __('Popis', 'sage') !!}</span></a>
          @php $tabActive = 1; @endphp
        @endif

        @if($data['mapa']['coords'])
          <a href="javascript:void(0);" class="estate__tab {!! $tabActive ? '' : 'active' !!}" data-estate-tab="2"><span class="estate__tabText">{!! __('Mapa', 'sage') !!}</span></a>
          @php
            if ($tabActive === false) {
              $tabActive = 2;
            }
          @endphp
        @endif

        @if($status === 'active' && $data['files'])
          <a href="javascript:void(0);" class="estate__tab {!! $tabActive ? '' : 'active' !!}" data-estate-tab="3"><span class="estate__tabText">{!! __('Dokumenty', 'sage') !!}</span></a>
          @php
            if ($tabActive === false) {
              $tabActive = 3;
            }
          @endphp
        @endif
      </div>

      <div class="estate__tabContentContainer">
        @if($data['description'])
          <div class="estate__tabContent {!! $tabActive === 1 ? 'active' : '' !!}" data-estate-tab-content="1">

            @if($disposition)
              <p class="mb-0"><strong>{{__('Dispozice:', 'sage')}}</strong> {!! $disposition !!}</p>
            @endif

            @if($size)
              <p><strong>{{__('Rozloha:', 'sage')}}</strong> {!! $size !!}</p>
            @endif

            {!! $data['description'] !!}
          </div>
        @endif
        @if($data['mapa']['coords'])
          <div class="estate__tabContent {!! $tabActive === 2 ? 'active' : '' !!}" data-estate-tab-content="2">
            <div class="estate__locationName">
              {!! $data['mapa']['locationName'] !!}
            </div>

            <x-map :points="$mapPoint" :async="true" :disableCard="true"></x-map>
          </div>
        @endif
        @if($status === 'active' && $data['files'])
          <div class="estate__tabContent {!! $tabActive === 3 ? 'active' : '' !!}" data-estate-tab-content="3">
            <ul class="estate__downloadList">
              @foreach($data['files'] as $file)
                <li>
                  <a href="{!! $file['file']['link'] !!}">{!! $file['file']['title'] !!}</a>
                </li>
              @endforeach
            </ul>
          </div>
        @endif
      </div>
    </div>
@endif
