{{--
  Template for Drama Productions
--}}

@extends('layouts.flex')

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @component('partials.components.title-hero-image', [
      'crumb' => [
        'title' => 'All Productions',
        'url' => '#Make this later',
      ],
      'subheading' => get_field('description'),
    ])
    @slot('postHeading')
      <div class="hs-date-times">
        <div class="hs-date-time has-text-white">
          <div class="day">
            <span>JUN</span>
            <span>25</span>
          </div>
          <span class="time">6:00pm</span>
        </div>
        <div class="hs-date-time has-text-white">
          <div class="day">
            <span>JUN</span>
            <span>26</span>
          </div>
          <span class="time">4:30pm</span>
        </div>
      </div>
      @php
        $ticket = get_field('tickets');
        if( $ticket['activate'] ){
          echo '<a class="button is-primary is-inverted is-outlined" href="';
          echo $ticket['ticket_link'];
          echo '"><span>Buy Tickets</span><span class="icon is-small"><i class="fa fa-angle-right"></i></span></a>';
        }
      @endphp
    @endslot
    @endcomponent
  @endsection

  @section('content-flex')
    @include('partials.flex.flex-master')
  @endsection
@endwhile
