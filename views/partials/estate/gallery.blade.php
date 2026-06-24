<div class="swiper">
  <div class="swiper-parent-container">
    <!-- Swiper TOP -->
    <div class="swiper-container gallery-top">
      <div class="swiper-wrapper">
        @foreach( $gallery as $item )
          <div class="swiper-slide">
            @if($item['type'] === 'image')
              <a data-fslightbox="gallery" href="{!! $item['full'] !!}">
                <img src="{!! $item['full'] !!}" alt="{!! $item['alt'] !!}">
              </a>
            @elseif($item['type'] === 'video')
              <a data-fslightbox="gallery" data-class="fslightbox-source" class="fs-youtube" href="#video{!! $loop->index !!}">
                <iframe src="{!! $item['url'] !!}" width="1920px" height="1080px" frameBorder="0"  allow="autoplay; fullscreen" allowFullScreen></iframe>
              </a>
            @elseif($item['type'] === '3d')
              <a data-fslightbox="gallery" data-class="fslightbox-source" href="#3d{!! $loop->index !!}">
                <div class="gallery__label">@svg(cube) 3D prohlídka</div>
                <iframe src="{!! $item['url'] !!}" width="1920px" height="1080px" frameBorder="0" allow="autoplay; fullscreen" allowFullScreen></iframe>
              </a>
            @endif
          </div>
        @endforeach
      </div>
    </div>

    <!-- Add Arrows -->
    <div class="swiper-button-next swiper-button-white"></div>
    <div class="swiper-button-prev swiper-button-white"></div>

    <!-- Swiper THUMBS -->
    <div class="swiper-container gallery-thumbs">
      <div class="swiper-wrapper">

        @foreach( $gallery as $item )
          <div class="swiper-slide">
            @if($item['type'] === 'image')
              <img src="{!! $item['thumbnail'] !!}" alt="{!! $item['alt'] !!}">
            @elseif($item['type'] === 'video')
              <div class="gallery__label--mini">Video</div>

              @if($item['videoThumbnail'])
                  <img src="{!! $item['videoThumbnail'] !!}">
              @else
                  <div class="gallery__thumbnailPlaceholder"></div>
              @endif
            @elseif($item['type'] === '3d')
              <div class="gallery__label--mini">3D prohlídka</div>
              @if($item['videoThumbnail'])
                <img src="{!! $item['videoThumbnail'] !!}">
              @else
                <div class="gallery__thumbnailPlaceholder"></div>
              @endif
            @endif
          </div>
        @endforeach

      </div>
    </div>
  </div>
</div>

<div style="display: none;">
  @foreach( $gallery as $item )
      @if($item['type'] === 'video')
          <iframe src="{!! $item['url'] !!}" id="video{!! $loop->index !!}" width="1920px" height="1080px" frameBorder="0"  allow="autoplay; fullscreen" allowFullScreen></iframe>
      @elseif($item['type'] === '3d')
          <iframe src="{!! $item['url'] !!}" id="3d{!! $loop->index !!}" width="1920px" height="1080px" frameBorder="0" allow="autoplay; fullscreen" allowFullScreen></iframe>
      @endif
  @endforeach
</div>
