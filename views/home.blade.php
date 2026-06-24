@extends('layouts.app')

@include('partials.page-header')

@section('content')
  <div class="wwContainer">
    {!! get_post_field('post_content', get_option( 'page_for_posts' )) !!}

    <x-blogcategories></x-blogcategories>

    @if (! have_posts())
      <x-alert type="warning">
        {!! __('Sorry, no results were found.', 'sage') !!}
      </x-alert>

      {!! get_search_form(false) !!}
    @endif

    <div class="blogPosts">
      <?php echo do_shortcode('[ajax_load_more css_classes="blogPosts" scroll_distance="-500" container_type="div" post_type="post" posts_per_page="6"]'); ?>
    </div>
  </div>
@endsection

@section('sidebar')
  @include('sections.sidebar')
@endsection
