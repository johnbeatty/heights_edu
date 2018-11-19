{{--
  Template Name: [Browse] Course Catalog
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
    @component('partials.components.nav-tabs-slot')
      @slot('list')
        <ul class="hs-course-departments">
          <li id="all-courses" class="is-active"><a>All Departments</a></li>
          @php hs_render_taxonomy( 'department' ) @endphp
        </ul>
      @endslot
    @endcomponent
  @endsection

  @section('content-flex')
    @component('partials.bulma.section-container-columns')
      @slot('content')
        <div class="column is-one-quarter">
          <div class="hs-course-form hs-sticky-sidebar">
            <h3>Filter Courses:</h3>
            <input id="hs-course-term" class="input" type="text" placeholder="Search for course...">
            <label class="checkbox">
              <input id="hs-course-form-required" type="checkbox">
              Only required courses.
            </label>
            <label class="checkbox">
              <input id="hs-course-form-ap" type="checkbox">
              Only 400+ Level Courses.
            </label>
            <a id="hs-form-submit" class="button is-primary is-medium is-fullwidth">Find Course</a>
          </div>
        </div>
        <div class="column is-three-quarters">
          @php echo do_shortcode('[ajax_load_more repeater="template_1" post_type="course" posts_per_page="20" scroll="false" progress_bar="true" progress_bar_color="951b1b" button_label="More Courses" button_loading_label="Loading Courses..." orderby="meta_value" order="ASC" meta_key="abbreviation"]') @endphp
        </div>{{-- is-three-quarters --}}
      @endslot
    @endcomponent
  @endsection
@endwhile
