@php
if (isset($mainImage) && $mainImage) {
    $introClass = '';
} else {
    $introClass = 'noPhoto';
}
@endphp

<div id="estate__intro" class="{!! $introClass !!}">
  @if(isset($mainImage) && $mainImage)
    <div class="estate__imageContainer">
      <img src="{!! $mainImage['full'] !!}" alt="{!! $mainImage['alt'] !!}">
    </div>
  @endif

  <div class="estate__introContainer">
    <div class="estate__title" data-aos="fade-up">
      <h1>{!! $title !!}</h1>
      <p class="estate__title-location">{!! $data['mapa']['locationName'] !!}</p>

      {{--@if(isset($type))
        <div class="estate__status estate__status--{!! remove_accents($type) !!}">{!! $type !!}</div>
      @endif--}}
    </div>

    {{-- <div class="estate__menu">
       @foreach($menu as $item)
         <a href="{!! $item['url'] !!}">{!! $item['title'] !!}</a>
       @endforeach
     </div> --}}
   </div>
 </div>

 {{-- FSLIGHTBOX IMAGE --}}
@if(isset($mainImage) && $mainImage)
  <a style="display: none;" data-fslightbox="gallery" href="{!! $mainImage['full'] !!}">
    <img src="{!! $mainImage['full'] !!}" alt="{!! $mainImage['alt'] !!}">
  </a>
@endif
