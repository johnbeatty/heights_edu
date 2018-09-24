{{--
  Template for clubs on heights.edu.
--}}

@extends('layouts.flex')

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @include('partials.components.title-hero', [
      'crumb' => ['url' => get_post_type_archive_link( 'club' ), 'title' => 'All Clubs'],
      'subheading' => get_field('subheading'),
    ])
    @component('partials.components.nav-tabs-slot', ['col_class' => 'is-two-thirds'])
      @slot('list')
        <ul>
          <li><a href="#club-mission">Club Mission</a></li>
          <li><a href="#club-topics">Events & Topics</a></li>
          <li><a href="#club-benefits">Skills & Benefits</a></li>
          @if (get_field('resources'))
            <li><a href="#club-resources">Additional Resources</a></li>
          @endif
        </ul>
      @endslot
    @endcomponent
  @endsection

  @section('content-flex')
    @component('partials.bulma.section-container-columns', [
      'columns_class' => 'hs-row-reverse',
    ])
      @slot('content')
        @component('partials.components.card-fixed', [
          'col_class' => 'is-one-third',
          'title' => get_the_title()
        ])
          @slot('card_content')
            @php hs_render_club_info( hs_get_club_info(), null, null, 'is-hidden-tablet-only' ) @endphp
          @endslot
        @endcomponent
        <div class="column is-two-thirds hs-sections">
          <span class='hs-anchor' id='club-mission'></span>
          <h2>Club Mission</h2>
          @php the_field('mission') @endphp
          <span class='hs-anchor' id='club-topics'></span>
          <h2>Events & Topics</h2>
          @php the_field('topics') @endphp
          <span class='hs-anchor' id='club-benefits'></span>
          <h2>Skills & Benefits</h2>
          @php the_field('benefits') @endphp
          @if (get_field('resources'))
            <span class='hs-anchor' id='club-resources'></span>
            <h2>Additional Resources</h2>
            @php the_field('resources') @endphp
          @endif
        </div>{{-- is-two-thirds --}}
      @endslot
    @endcomponent
  @endsection

@endwhile
