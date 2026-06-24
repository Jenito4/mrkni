<article @php(post_class()) data-aos="fade-in">
  <a href="{!! get_permalink() !!}" target="_self" class="postThumbnail">
    {!! get_the_post_thumbnail() !!}
  </a>

  <header>
    <div>
      @include('partials.entry-meta')
    </div>
    <h2 class="entry-title">
      <a href="{{ get_permalink() }}">
        {!! $title !!}
      </a>
    </h2>
  </header>

  <div class="entry-summary">
    @php(the_excerpt())
  </div>

  <div class="post__continueInReading">
    <a href="{!! get_post_permalink() !!}">{{__('Pokračovat ve čtení...', 'sage')}}</a>
  </div>
</article>
