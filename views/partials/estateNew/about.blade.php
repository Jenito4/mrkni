@if($data['description'])
  <div id="estate__about">
    <div class="wwContainer" data-aos="fade-up">
      <div class="estate__aboutContainer">
        @if($disposition || $size)
          <div>
            @if($disposition)
              <div class="estate__aboutItem">
                <div class="estate__aboutItemTitle">
                  @svg({"icon": "new-disposition", "width": "30px", "height": "30px"})<strong>{{__('Dispozice', 'sage')}}</strong>
                </div>
                <span class="estate__aboutItemText">{!! $disposition !!}</span>
                <span class="estate__aboutItemText">{!! $dispositionMore !!}</span>
              </div>
            @endif
            @if($size)
                <div class="estate__aboutItem">
                  <div class="estate__aboutItemTitle">
                    @svg({"icon": "new-size", "width": "30px", "height": "30px"})<strong>{{__('Rozloha', 'sage')}}</strong>
                  </div>
                  <span class="estate__aboutItemText">{!! $size !!}</span>
                  <span class="estate__aboutItemText">{!! $sizeMore !!}</span>
                </div>
            @endif
            @if($floor)
                <div class="estate__aboutItem">
                  <div class="estate__aboutItemTitle">
                    @svg({"icon": "new-stairs", "width": "30px", "height": "30px"})<strong>{{__('Patro', 'sage')}}</strong>
                  </div>
                  <span class="estate__aboutItemText">{!! $floor !!}</span>
                </div>
            @endif
            @if($energyClass)
              <div class="estate__aboutItem">
                <div class="estate__aboutItemTitle">
                  @svg({"icon": "new-electricity", "width": "30px", "height": "30px"})<strong>{{__('Energetická třída', 'sage')}}</strong>
                </div>
                <span class="estate__aboutItemText">{!! $energyClass !!}</span>
              </div>
            @endif
            @if($parameters)
                @foreach($parameters as $parameter)
                  <div class="estate__aboutItem">
                    <div class="estate__aboutItemTitle">
                      @svg({"icon": "new-size", "width": "30px", "height": "30px"})<strong>{!! $parameter['name'] !!}</strong>
                    </div>
                    <span class="estate__aboutItemText">{!! $parameter['value'] !!}</span>
                  </div>
                @endforeach
            @endif
              @if($price)
                <div class="estate__aboutItem">
                  <div class="estate__aboutItemTitle">
                    @svg({"icon": "new-price", "width": "30px", "height": "30px"})<strong>{{__('Cena', 'sage')}}</strong>
                  </div>
                  <span class="estate__aboutItemText price" style="font-weight: 600">{!! $price !!}</span>
                  <span class="estate__aboutItemText">{!! $priceMore !!}</span>
                </div>
              @endif
          </div>
        @endif
        <div class="estate__about-description">
          {!! $data['description'] !!}
        </div>
      </div>
    </div>
  </div>
@endif
