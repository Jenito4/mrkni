<div class="blogCategories">
  @foreach($categories as $cat)
    <a href="{!! $cat['link'] !!}" {!! isset($cat['class'])? 'class=' . $cat['class'] : '' !!}>{!! $cat['title'] !!}</a>
  @endforeach
</div>
