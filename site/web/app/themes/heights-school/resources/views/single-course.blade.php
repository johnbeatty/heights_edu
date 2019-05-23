{{--
  Template for courses on heights.edu.
--}}

@extends('layouts.flex')

@php
  $course_info = hs_get_course_info();
  $summer_assignment = get_field('summer_assignment');
@endphp

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @include('partials.components.title-hero', [
      'crumb' => ['url' => get_post_type_archive_link( 'course' ), 'title' => 'All Courses'],
      'subheading' => $course_info['id'],
    ])
    @component('partials.components.nav-tabs-third', ['col_class' => 'is-two-thirds'])
      @slot('list')
        <ul class="hs-tabs-wrap">
          <li><a href="#course-description">Description</a></li>
          <li><a href="#course-textbooks">Textbooks</a></li>
          <li><a href="#course-requirements">Requirements</a></li>
          <li><a href="#successful-students">Successful Students</a></li>
          @if (get_field('additional_resources'))
            <li><a href="#additional-resources">Additional Resources</a></li>
          @endif
          @if ($summer_assignment['enable_summer_assignment'])
            <li><a href="#summer-assignment">Summer Assignment</a></li>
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
            @php hs_render_course_info( $course_info, null, null, 'is-hidden-tablet-only' ) @endphp
          @endslot
        @endcomponent
        <div class="column is-two-thirds hs-sections">
          <span class='hs-anchor' id='course-description'></span>
          <h2>Description and Objectives</h2>
          @php the_field('description') @endphp
          <span class='hs-anchor' id='course-textbooks'></span>
          <h2>Textbooks</h2>
          @php the_field('textbooks') @endphp
          <span class='hs-anchor' id='course-requirements'></span>
          <h2>Course Requirements</h2>
          @php the_field('course_requirements') @endphp
          <span class='hs-anchor' id='successful-students'></span>
          <h2>Successful Students</h2>
          @php the_field('successful_students') @endphp
          @if (get_field('additional_resources'))
            <span class='hs-anchor' id='additional-resources'></span>
            <h2>Additional Resources</h2>
            @php the_field('additional_resources') @endphp
          @endif
          @if ($summer_assignment['enable_summer_assignment'])
            <span class='hs-anchor' id='summer-assignment'></span>
            <h2>Summer Assignment</h2>
            @php echo $summer_assignment['summer_assignment'] @endphp
          @endif
        </div>{{-- is-two-thirds --}}
      @endslot
    @endcomponent
  @endsection

@endwhile
