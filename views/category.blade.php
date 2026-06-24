@extends('layouts.app')

@include('partials.page-header')

@section('content')
  <div class="wwContainer">
    {!! get_post_field('post_content', get_option( 'page_for_posts' )) !!}

    <x-blogcategories></x-blogcategories>

    @if (! have_posts())
      <div class="text-center mt-20">
        {!! __('Bohužel pro vás zde nemáme žádné příspěvky', 'sage') !!}
      </div>
    @endif

    <div class="blogPosts">
      <?php echo do_shortcode('[ajax_load_more css_classes="blogPosts" scroll_distance="-500" container_type="div" post_type="post" posts_per_page="6" archive="true"]'); ?>
    </div>
  </div>
@endsection

@section('sidebar')
  @include('sections.sidebar')
@endsection
