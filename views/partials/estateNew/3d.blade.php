@if($tour3d['text'] !== false)
  <div id="estate__layout">
    <div class="estate__layoutContainer" data-gallery-count="{!! count($gallery['default']) !!}">
      @foreach( $tour3d['text'] as $item )
        @if($item['type'] === "image")
        <a data-fslightbox="gallery" href="{!! $item['url'] !!}">
          <img src="{!! $item['url'] !!}" alt="{!! $item['alt'] !!}" loading="lazy">
          <p class="layout__label--mini">{!! $item['title'] !!}</p>
        </a>
        @else
          <div class="estate__pdf-container">
            <iframe src="{!! $item['link'] !!}" controls=""></iframe>
            <p class="layout__label--mini">{!! $item['title'] !!}</p>
          </div>
        @endif
      @endforeach
    </div>
  </div>
@endif
