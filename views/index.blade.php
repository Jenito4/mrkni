@extends('layouts.app')

@include('partials.page-header')

@section('content')
  <div class="wwContainer">

    @if (! have_posts())
      <div class="text-center mt-20">
        {!! __('Bohužel pro vás zde nemáme žádné příspěvky', 'sage') !!}
      </div>
    @endif

    <div class="blogPosts">
      @while(have_posts()) @php(the_post())
      @includeFirst(['partials.content-' . get_post_type(), 'partials.content'])
      @endwhile
    </div>


    <div class="pagination">
      <div class="paginationDesktop">
        {!! get_the_posts_pagination(['mid_size' => '3']) !!}
      </div>

      <div class="paginationMobile">
        {!! get_the_posts_pagination(['mid_size' => '1']) !!}
      </div>
    </div>
  </div>
@endsection

@section('sidebar')
  @include('sections.sidebar')
@endsection
