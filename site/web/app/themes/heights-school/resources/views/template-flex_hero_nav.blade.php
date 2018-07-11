{{--
  Template Name: Flex Hero with Navigation
--}}

@extends('layouts.flex')

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @include('partials.hero-nav-header')
  @endsection

  @section('content-flex')
    @if ( have_rows( 'page_content' ) )
      @while ( have_rows( 'page_content' ) ) @php the_row() @endphp
        @if (get_row_layout() == 'text' )
          @include('partials.flex.content-flex')
        @elseif (get_row_layout() == 'video_block' )
          @include('partials.flex.boxed-video')
        @elseif (get_row_layout() == 'columns')
          @include('partials.flex.columns-flex')
        @endif
      @endwhile
    @endif
  @endsection
@endwhile
