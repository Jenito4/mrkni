@extends('layouts.app')
@include('partials.page-header')
@section('content')
  @while(have_posts()) @php(the_post())
  @includeFirst(['partials.content-page', 'partials.content'])
  @endwhile
@endsection
