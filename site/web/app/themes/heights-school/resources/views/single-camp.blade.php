{{--
  Template for courses on heights.edu.
--}}

@extends('layouts.flex')

@php $camp_info = hs_get_camp_info() @endphp

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @include('partials.components.title-hero', [
      'crumb' => ['url' => get_post_type_archive_link( 'camp' ), 'title' => 'All Camps'],
    ])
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
            @php hs_render_camp_info( $camp_info, null, null, 'is-hidden-tablet-only' ) @endphp
            <div class="hs-card-button-container is-flex is-centered">
              <a href ="{{ get_field('active_link') }}" class="button is-primary">Purchase</a>
            </div>
          @endslot
        @endcomponent
        <div class="column is-two-thirds hs-sections">
          @include('partials.flex.flex-col-master', [
            'flex_field' => 'page_content_page_content',
          ])
        </div>{{-- is-two-thirds --}}
      @endslot
    @endcomponent
  @endsection

@endwhile
