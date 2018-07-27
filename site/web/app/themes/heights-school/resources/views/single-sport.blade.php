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
        <li id="hs-sports-roster-tab"><a>Roster</a></li>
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
            @include('partials.sports.roster')
          </div>{{-- .is-three-quarters --}}
          <div class="column is-one-quarter" id="hs-coach-contact">
            @include('partials.sports.coaches')
          </div>
        </div>
      </div>
    </div>
  @endwhile
@endsection
