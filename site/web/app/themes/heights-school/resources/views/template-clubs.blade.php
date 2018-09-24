{{--
  Template Name: [Browse] Clubs
--}}

@extends('layouts.flex')

@php
  $parentData = App\hs_parent_info();
@endphp

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @include('partials.components.title-banner', [
      'crumb' => ['url' => $parentData['parentUrl'], 'title' => $parentData['parentTitle']],
    ])
    @include('partials.components.nav-tabs-menu', ['parentData' => $parentData])
  @endsection

  @section('content-flex')
    @component('partials.bulma.section-container-columns')
      @slot('content')
        <div class="column is-one-quarter">
          <div class="hs-course-form hs-sticky-sidebar">
            <h3>Browse Clubs:</h3>
            <input id="hs-course-term" class="input" type="text" placeholder="Search for club...">
            <a id="hs-form-submit" class="button is-primary is-medium is-fullwidth">Find Club</a>
          </div>
        </div>
        <div class="column is-three-quarters">
          @php echo do_shortcode('[ajax_load_more repeater="template_4" post_type="club" posts_per_page="100" orderby="name" scroll="false" progress_bar="true" progress_bar_color="951b1b" button_label="More Clubs" button_loading_label="Loading Clubs..."]') @endphp
        </div>{{-- is-three-quarters --}}
      @endslot
    @endcomponent
  @endsection
@endwhile
