@extends('layouts.app')

@section( 'content' )
  @while(have_posts()) @php the_post() @endphp
    @include('/components.home-hero')
    @include('/components.home-news')
    @include('/components.events-block')
    @include('/components.home-facts')

    {{-- @include('/components.home-news') --}}
  @endwhile
@endsection
