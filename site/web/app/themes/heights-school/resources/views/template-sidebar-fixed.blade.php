{{--
  Template Name: [Flex] Sectioned Content with Hero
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
          <div class="column is-two-thirds hs-sections">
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
          </div>{{-- is-two-thirds --}}
          <div class="column is-one-third">
            <div class="is-hidden-touch hs-sticky-sidebar">
              <h2>Sections</h2>
              <ul>
                @foreach ($sections as $key => $value)
                  <li class="hs-sections-link is-marginless" id='@php echo ('section-' . $key) @endphp'>
                    <a href='#{{ $key }}'>{{ $value }}</a>
                  </li>
                @endforeach
              </ul>
            </div>
          </div>{{-- is-one-third --}}
        </div>{{-- columns --}}
      </div>{{-- container --}}
    </div>
  @endsection
@endwhile
