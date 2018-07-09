@extends('layouts.app')

@section( 'content' )
  @while(have_posts()) @php the_post() @endphp
    @include('/components.home-hero')
    @include('/components.quote-block')

    {{-- @include('/components.home-news') --}}
  @endwhile
@endsection
