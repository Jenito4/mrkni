@if($data['mapa']['coords'])
      <div class="wwContainer" data-aos="fade-up">
        <div id="estate__map">

          @if($data['mapa']['locationName'])
            <div class="estate__locationName">
              {!! $data['mapa']['locationName'] !!}
            </div>
          @endif

          <x-map :points="$mapPoint" :async="false" :disableCard="true" :scroll="false"></x-map>
        </div>
      </div>
@endif
