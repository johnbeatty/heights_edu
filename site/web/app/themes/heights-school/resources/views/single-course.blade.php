{{--
  Template for courses on heights.edu.
--}}

@extends('layouts.flex')

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @include('partials.components.title-hero', [
      'crumb' => ['url' => get_post_type_archive_link( 'course' ), 'title' => 'All Courses'],
      'subheading' => 'C SCI 421/422',
    ])
    @component('partials.components.nav-tabs-slot', ['col_class' => 'is-two-thirds'])
      @slot('list')
        <ul>
          <li><a href="#course-description">Description</a></li>
          <li><a href="#course-objectives">Objectives</a></li>
          <li><a href="#course-textbooks">Textbooks</a></li>
        </ul>
      @endslot
    @endcomponent
  @endsection

  @section('content-flex')
    @component('partials.bulma.section-container-columns', [
      'columns_class' => 'is-block-desktop',
    ])
      @slot('content')
        <div class="column is-inline-block-desktop is-two-thirds hs-sections">
          <span class='hs-anchor' id='course-description'></span>
          <h2>About this Course</h2>
          @php the_field('description') @endphp
          <span class='hs-anchor' id='course-objectives'></span>
          <h2>Course Objectives</h2>
          @php print_r( hs_get_course_info() ) @endphp
          @php the_field('objectives') @endphp
          <span class='hs-anchor' id='course-textbooks'></span>
          <h2>Textbooks</h2>
          @php the_field('textbooks') @endphp
        </div>{{-- is-two-thirds --}}
        @component('partials.components.card-fixed', [
          'col_class' => 'is-one-third',
          'title' => get_the_title()
        ])
          @slot('card_content')
            @php hs_render_course_info( hs_get_course_info(), null, null, 'is-hidden-touch' ) @endphp
          @endslot
        @endcomponent
      @endslot
    @endcomponent
  @endsection

@endwhile
