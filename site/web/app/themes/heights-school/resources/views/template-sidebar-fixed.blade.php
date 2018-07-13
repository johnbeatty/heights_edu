{{--
  Template Name: Sectioned Content with Hero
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
    <div class="section">
      <div class="container">
        <div class="columns is-block-desktop">
          <div class="column is-two-thirds is-inline-block-desktop hs-sections">
            {{-- @php the_content() @endphp --}}
            @php $sections = array() @endphp

            @if ( have_rows('sections') )
              @while ( have_rows('sections') ) @php the_row() @endphp
                @php
                  $title = get_sub_field('header');
                  $id = App\clean($title);
                  $sections[$id] = $title;
                @endphp
                <span class='hs-anchor' id='{{ $id }}'></span>
                <h2>{{ $title }}</h2>
                <div>
                  {{ the_sub_field('section_content') }}
                </div>
              @endwhile
            @endif
          </div>{{-- is-three-quarters --}}
          <div class="column is-pulled-right-desktop is-one-third hs-sticky-sidebar">
            <div class="is-hidden-touch">
              <h2>Sections</h2>
              <ul>
                @foreach ($sections as $key => $value)
                  <li class="hs-sections-link is-marginless" id='@php echo ('section-' . $key) @endphp'>
                    <a href='#{{ $key }}'>{{ $value }}</a>
                  </li>
                @endforeach
              </ul>
            </div>
          </div>{{-- is-one-quarter --}}
        </div>{{-- columns --}}
      </div>{{-- container --}}
    </div>
  @endsection
@endwhile
