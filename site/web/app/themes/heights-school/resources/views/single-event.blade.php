{{--
  Template for Drama Productions
--}}

@extends('layouts.flex')

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @component('partials.components.title-hero-image', [
      'subheading' => get_field('description'),
    ])
    @slot('postHeading')
      @if (get_field('date'))
        @php $time = get_field('date') @endphp
        @include('partials.components.part-datetime', ['datetime' => $time])
      @endif
      @php
        $ticket = get_field('tickets');
        if( $ticket['activate'] ){
          echo '<a class="button is-primary is-inverted is-outlined" href="';
          echo $ticket['ticket_link'];
          echo sprintf(
            '"><span>%s</span><span class="icon is-small"><i class="fa fa-angle-right"></i></span></a>',
            $ticket['ticket_text']
          );
        }
      @endphp
    @endslot
    @endcomponent
  @endsection

  @section('content-flex')
    @include('partials.flex.flex-master')
  @endsection
@endwhile
