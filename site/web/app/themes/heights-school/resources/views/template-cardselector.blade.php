{{--
  Template Name: [Page] Card Selector
--}}

@extends('layouts.flex')

@php
  $parentData = App\hs_parent_info();
@endphp

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @include('partials.components.title-hero',[
      'crumb' => ['url' => $parentData['parentUrl'], 'title' => $parentData['parentTitle']],
      'subheading' => get_field('subheading'),
    ])
    @include('partials.components.nav-tabs-menu', ['parentData' => $parentData])
  @endsection

  @section('content-flex')
    <div class="section">
      <div class="container">
        <div class="columns">
          <div class="column is-three-quarters">
            <div class="columns is-wrap">
              @if ( have_rows( 'Cards' ) )
                @while ( have_rows( 'Cards' ) ) @php the_row() @endphp
                  @if (get_row_layout() == 'standard_card')
                    <div class="column is-4-desktop is-6-tablet is-12-mobile">
                      @include('partials.components.card-repeater')
                    </div>
                  @elseif (get_row_layout() == 'event_card')
                    <div class="column is-4-desktop is-6-tablet is-12-mobile">
                      @include('partials.components.card-event')
                    </div>
                  @elseif (get_row_layout() == 'post_card')
                    <div class="column is-4-desktop is-6-tablet is-12-mobile">
                      @include('partials.components.card-post')
                    </div>
                  @elseif (get_row_layout() == 'forum_card')
                    <div class="column is-4-desktop is-6-tablet is-12-mobile">
                      @include('partials.components.card-forum')
                    </div>
                  @endif
                @endwhile
              @endif
            </div>
          </div>{{-- is-two-thirds --}}
          <div class="column is-one-quarter">
            @if (get_field('sidebar_sidebar'))
              @include('partials.components.sidebar', [
                'sidebars' => get_field('sidebar_sidebar'),
              ])
            @endif
          </div>{{-- is-one-third --}}
        </div>{{-- columns --}}
      </div>{{-- container --}}
    </div>
  @endsection
@endwhile
