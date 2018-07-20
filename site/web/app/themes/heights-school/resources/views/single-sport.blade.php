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
        <li class="is-active"><a href="#schedule">Schedule</a></li>
        <li><a href="#roster">Roster</a></li>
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
            <div class="content">
              @php the_field('announcement') @endphp
            </div>
            <div class="hs-sports-year-selector" data-feed="{{ get_field('gcal_feed') }}">
              <div class="control hs-sports-year-control">
                <div class="select">
                  <select id="year-options">
                    @php
                      $curYear = get_field('current_year');
                      $yearsShow = get_field('years_show');
                      for ($i = 0; $i <= $yearsShow; $i++) {
                        $firstYear = $curYear - $i;
                        $nextYear = $firstYear + 1;
                        $firstStr = strval($firstYear);
                        $nextStr = strval($nextYear);
                        $nextStr = substr($nextStr, -2);
                        echo '<option>' . $firstStr . '-' . $nextStr . '</option>';
                      }
                    @endphp
                  </select>
                </div>
              </div>
              <div class="hs-sports-record-container">
                <span>Record this season:</span>
                <span id="hs-sports-record">0-0-0</span>
              </div>
            </div>
            <div class="hs-sport-schedule content">
            </div>
          </div>
          <div class="column is-one-quarter" id="hs-coach-contact">
            <div class="hs-sticky-sidebar">
              <h2>Coaches:</h2>
              <hr />
            </div>
          </div>
        </div>
      </div>
    </div>
  @endwhile
@endsection
