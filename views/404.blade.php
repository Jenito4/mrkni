@extends('layouts.app')

@section('content')
  @include('partials.page-header')

  <div class="wwContainer">
    @if (! have_posts())

      <div class="for0For">
        <h3 class="text-center">
          {!! __('Kde nic není, ani makléř nepomůže. Zkuste to ještě jednou.', 'sage') !!}
        </h3>

        <div class="mt-10 text-center">
          <a class="btn--blue" href="{!! get_site_url() !!}">Přejít na hlavní stránku</a>
        </div>
      </div>
    @endif
  </div>
@endsection
