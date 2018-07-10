{{--
  Template Name: Fixed Sidebar with Hero
--}}

@extends('layouts.flex')

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @include('partials.hero-nav-header')
  @endsection

  @section('content-flex')
    <div class="section">
      <div class="container">
        <div class="columns is-block-desktop">
          <div class="column is-two-thirds is-inline-block-desktop">
            @php the_content() @endphp
          </div>{{-- is-three-quarters --}}
          <div class="column is-pulled-right-desktop is-one-third hs-sticky-sidebar">
            <h2>This is the sidebar</h2>
            <p>
              This is the sidebar content.
            </p>
          </div>{{-- is-one-quarter --}}
        </div>{{-- columns --}}
      </div>{{-- container --}}
    </div>
  @endsection
@endwhile
