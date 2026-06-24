@if(isset($gallery) && $gallery['default'] !== [] && $gallery)
  <div id="estate__gallery">  
    <div class="estate__galleryContainer hide-on-desktop_">
      @foreach( $gallery['default'] as $item )
        @if($item['type'] === 'image')
          <a data-fslightbox="gallery" href="{!! $item['full'] !!}">
            <img src="{!! $item['thumbnail'] !!}" alt="{!! $item['alt'] !!}" loading="lazy">
          </a>
        @endif
      @endforeach
    </div>

    <div style="display: none;">
      @foreach( $gallery['default'] as $item )
          @if($item['type'] === 'video')
              <iframe src="{!! $item['url'] !!}" id="video{!! $loop->index !!}" width="1920px" height="1080px" frameBorder="0"  allow="autoplay; fullscreen" allowFullScreen></iframe>
          @elseif($item['type'] === '3d')
              <iframe src="{!! $item['url'] !!}" id="3d{!! $loop->index !!}" width="1920px" height="1080px" frameBorder="0" allow="autoplay; fullscreen" allowFullScreen></iframe>
          @endif
      @endforeach
    </div>

    <div style="display: none;">
      @foreach( $gallery['more'] as $item )
        @if($item['type'] === 'video')
          <iframe src="{!! $item['url'] !!}" id="video{!! $loop->index !!}" width="1920px" height="1080px" frameBorder="0"  allow="autoplay; fullscreen" allowFullScreen></iframe>
        @elseif($item['type'] === '3d')
          <iframe src="{!! $item['url'] !!}" id="3d{!! $loop->index !!}" width="1920px" height="1080px" frameBorder="0" allow="autoplay; fullscreen" allowFullScreen></iframe>
        @endif
      @endforeach
    </div>
  </div>
@endif
