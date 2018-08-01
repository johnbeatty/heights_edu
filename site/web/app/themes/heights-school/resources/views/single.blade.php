@extends('layouts.flex')

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @include('partials.components.title-hero',[
      'crumb' => ['url' => get_permalink( get_option( 'page_for_posts' )), 'title' => 'News'],
      'subheading' => 'This is the subheading.',
    ])
  @endsection

  @section('content-flex')
    @include('partials.flex.flex-master')
  @endsection
@endwhile
