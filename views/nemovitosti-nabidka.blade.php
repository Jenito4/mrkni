{{--
  Template Name: Nemovitosti - v nabídce
--}}

@extends('layouts.app')

@section('content')
  @include('partials.page-header')

  <div class="wwContainer">

    <x-nemofilters></x-nemofilters>

{{--    <x-map :points="$nemovitostiAll" :scroll="false"></x-map>--}}

    <div class="estateGrid">
      @foreach($nemovitostiPaged as $estate)
        <x-nemovitost :estate="$estate"></x-nemovitost>

      @endforeach
    </div>

    <div id="infiniteScrollSentinel"></div>

    <div class="pagination">
      <?php

      $pagination_query = $queryPaged;
      $GLOBALS['wp_query'] = $pagination_query;

      ?>

      <div class="paginationDesktop">
        {!! get_the_posts_pagination(['mid_size' => '3']) !!}
      </div>

    </div>
  </div>

  @include('partials.content-page')
@endsection
