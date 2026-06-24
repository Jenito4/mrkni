{{--
  Template Name: Nemovitosti - prodané
--}}

@extends('layouts.app')

@section('content')
  @include('partials.page-header')
  @include('partials.content-page')

  <div class="wwContainer">
    {{--

    <x-nemofilters></x-nemofilters>

    <x-map :points="$nemovitostiAll" :scroll="false"></x-map>
--}}

    <div class="estateGrid">
      @foreach($nemovitostiPaged as $estate)
        <x-nemovitost :estate="$estate"></x-nemovitost>
      @endforeach
    </div>

    <div class="pagination">
      <?php
        $GLOBALS['wp_query'] = $queryPaged; //set query bcs of pagination
      ?>

      <div class="paginationDesktop">
        {!! get_the_posts_pagination(['mid_size' => '3']) !!}
      </div>

{{--      <div class="paginationMobile">--}}
{{--        {!! get_the_posts_pagination(['mid_size' => '1']) !!}--}}
{{--      </div>--}}
    </div>
  </div>
@endsection
