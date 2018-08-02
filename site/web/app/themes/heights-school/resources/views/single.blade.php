@extends('layouts.flex')

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @include('partials.components.title-hero',[
      'crumb' => ['url' => get_permalink( get_option( 'page_for_posts' )), 'title' => 'News'],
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
            <h2>One Third Column</h2>
          </div>{{-- is-one-third --}}
        </div>{{-- columns --}}
      </div>{{-- container --}}
    </div>
  @endsection
@endwhile
