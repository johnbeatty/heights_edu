{{--
  Template Name: Flex Hero with Navigation
--}}

@extends('layouts.flex')

@php
  $parentData = App\hs_parent_info();
@endphp

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @include('partials.components.title-hero',[
      'crumb' => ['url' => $parentData['parentUrl'], 'title' => $parentData['parentTitle']],
      'subheading' => 'This is the subheading.',
    ])
    @include('partials.components.nav-tabs-menu', ['parentData' => $parentData])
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
