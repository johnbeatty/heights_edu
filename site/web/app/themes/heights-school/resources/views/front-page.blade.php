@extends('layouts.app')

@section( 'content' )
  @while(have_posts()) @php the_post() @endphp
    @include('/components.home-hero-alt')
    @include('/components.home-news')
    @include('/components.events-block')
    @include('/components.home-facts')
    @include('/components.forum-block')
  @endwhile
@endsection
