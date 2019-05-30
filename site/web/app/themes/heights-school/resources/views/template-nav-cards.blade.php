{{--
  Template Name: [Browse] Page Children Cards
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
    {{-- @include('partials.flex.flex-master') --}}
    @include('partials.components/nav-cards-menu')
  @endsection
@endwhile
