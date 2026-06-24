@if($status === 'active' && $data['files'])
  <div class="wwContainer" data-aos="fade-up">
    <div id="estate__files">
      <p>{!! __('Tady najdete veškeré dokumenty, které vás zajímají.', 'sage') !!}</p>

      <div class="estate__filesContainer">
        @foreach($data['files'] as $file)
            <a href="{!! $file['file']['link'] !!}" class="estate__file" download>
              @svg(download)
              <span>{!! $file['file']['title'] !!}</span>
            </a>
        @endforeach
      </div>
    </div>
  </div>
@endif
