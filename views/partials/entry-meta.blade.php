<div class="postSingle__meta">
  @if($category)
    <a href="{{ get_category_link( $category->term_id ) }}">{{ $category->name }}</a>
  @endif

  <time class="updated" datetime="{{ get_post_time('c', true) }}">
    {{ get_the_date() }}
  </time>
</div>
