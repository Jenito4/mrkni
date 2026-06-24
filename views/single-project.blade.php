@extends('layouts.app')

@section('content')
  @while(have_posts()) @php(the_post())
  @includeFirst(['partials.content-project', 'partials.content-single'])
  @endwhile
@endsection
