{{--
  Template Name: [Browse] Custom Repeater
--}}

@extends('layouts.flex')

@php
  $parentData = App\hs_parent_info();
@endphp

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @include('partials.components.title-banner', [
      'crumb' => ['url' => $parentData['parentUrl'], 'title' => $parentData['parentTitle']],
    ])
    @include('partials.components.nav-tabs-menu', ['parentData' => $parentData])
  @endsection

  @section('content-flex')
    @component('partials.bulma.section-container-columns')
      @slot('content')
        <div class="column is-9">
          @php
            $alm_shortcode = get_field('alm_shortcode');
            echo do_shortcode($alm_shortcode);
          @endphp
        </div>{{-- is-9s --}}
        <div class="is-sidebar column is-3">
          @include('partials.components.sidebar', [
            'sidebars' => get_field('repeater_sidebar'),
          ])
          @php the_field('sidebar_content') @endphp
        </div>{{-- is-3 --}}
      @endslot
    @endcomponent
  @endsection
@endwhile
