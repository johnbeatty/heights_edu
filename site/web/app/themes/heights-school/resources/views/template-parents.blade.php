{{--
  Template Name: [Page] Parents Page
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
          <div class="column is-two-thirds">
            <div class="columns is-wrap">
              <div class="column is-4-desktop is-6-tablet is-12-mobile">
                @include('partials.components.card-repeater')
              </div>
              <div class="column is-4-desktop is-6-tablet is-12-mobile">
                @include('partials.components.card-repeater')
              </div>
              <div class="column is-4-desktop is-6-tablet is-12-mobile">
                @include('partials.components.card-repeater')
              </div>
              <div class="column is-4-desktop is-6-tablet is-12-mobile">
                @include('partials.components.card-repeater')
              </div>
              <div class="column is-4-desktop is-6-tablet is-12-mobile">
                @include('partials.components.card-repeater')
              </div>
              <div class="column is-4-desktop is-6-tablet is-12-mobile">
                @include('partials.components.card-repeater')
              </div>
            </div>
          </div>{{-- is-two-thirds --}}
          <div class="column is-one-third">
            @include('partials.components.sidebar', [
              'sidebars' => ['parents'],
            ])
          </div>{{-- is-one-third --}}
        </div>{{-- columns --}}
      </div>{{-- container --}}
    </div>
  @endsection
@endwhile
