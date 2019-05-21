@extends('layouts.flex')

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @include('partials.components.title-hero',[
      'crumb' => ['url' => get_permalink( get_option( 'page_for_posts' )), 'title' => 'News'],
      'subheading' => get_field('subheading'),
    ])
  @endsection

  @section('content-flex')
    <div class="section">
      <div class="container">
        <div class="columns">
          <div class="column is-two-thirds">
            @include('partials.flex.flex-col-master')
          </div>{{-- is-two-thirds --}}
          <div class="column is-one-third">
            @if ( ! empty(get_field('sidebar')) )
              @include( 'partials.components.sidebar', [
                'sidebars' => get_field('sidebar'),
                ] )
            @else
              @include( 'partials.components.sidebar', [
                'sidebars' => ['news'],
                ] )
            @endif
          </div>{{-- is-one-third --}}
        </div>{{-- columns --}}
      </div>{{-- container --}}
    </div>
  @endsection
@endwhile
