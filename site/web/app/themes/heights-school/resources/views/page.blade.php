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
          <div class="column is-two-thirds content">
            @include('partials.flex.flex-col-master')
          </div>{{-- is-two-thirds --}}
          <div class="column is-one-third">
            @if (get_field('sidebar'))
              @include('partials.components.sidebar', [
                'sidebars' => get_field('sidebar'),
              ])
            @endif
          </div>{{-- is-one-third --}}
        </div>{{-- columns --}}
      </div>{{-- container --}}
    </div>
  @endsection
@endwhile
