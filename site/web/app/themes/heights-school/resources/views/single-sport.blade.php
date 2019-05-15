{{--
  Template for sports on heights.edu.
--}}

@extends('layouts.flex')

@section('hero')
  @include('partials.components.title-banner', [
    'crumb' => ['url' => '/sports', 'title' => 'All Sports',],
  ])
  @component('partials.components.nav-tabs-slot')
    @slot('list')
      <ul>
        <li id="hs-sports-schedule-tab" class="is-active"><a>Schedule</a></li>
        @if (have_rows('roster'))
          <li id="hs-sports-roster-tab"><a>Roster</a></li>
        @endif
        @if (get_field('about_the_team'))
          <li id="hs-sports-about-tab"><a>About the Team</a></li>
        @endif
        <li id="hs-coach-tab"><a href="#hs-coach-contact">Coaches</a></li>
      </ul>
    @endslot
  @endcomponent
@endsection

@section('content-flex')
  @while(have_posts()) @php the_post() @endphp
    <div class="section">
      <div class="container">
        <div class="columns">
          <div class="column is-three-quarters">
            @include('partials.sports.schedule')
            @if (have_rows('roster'))
              @include('partials.sports.roster')
            @endif
            @if (get_field('about_the_team'))
              @include('partials.sports.about')
            @endif
          </div>{{-- .is-three-quarters --}}
          <div class="column is-one-quarter" id="hs-coach-contact">
            @include('partials.sports.coaches')
          </div>
        </div>
      </div>
    </div>
  @endwhile
@endsection
