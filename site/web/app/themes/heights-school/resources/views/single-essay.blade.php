@extends('layouts.flex')

@while(have_posts()) @php the_post() @endphp
  @php
    $subheading = 'Written by ' . get_the_author();
    $subheading .= ' on ' . get_the_date() . '.';
  @endphp
  @section('hero')
    @include('partials.components.title-hero',[
      'crumb' => ['url' => get_post_type_archive_link('essay'), 'title' => 'Faculty Essays'],
      'subheading' => $subheading
    ])
  @endsection

  @section('content-flex')
    <div class="section">
      <div class="container">
        <div class="columns">
          <div class="column is-two-thirds">
            @php the_content() @endphp
          </div>{{-- is-two-thirds --}}
          <div class="column is-one-third">
            @include( 'partials.components.sidebar', [
              'sidebars' => ['about'],
              ] )
          </div>{{-- is-one-third --}}
        </div>{{-- columns --}}
      </div>{{-- container --}}
    </div>
  @endsection
@endwhile
