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
      @if (have_rows('show_times'))
        @php $times = array() @endphp
        @while (have_rows('show_times')) @php the_row() @endphp
          @php array_push($times, get_sub_field('date')) @endphp
        @endwhile
        @include('partials.components.part-datetime', ['datetimes' => $times])
      @endif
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
