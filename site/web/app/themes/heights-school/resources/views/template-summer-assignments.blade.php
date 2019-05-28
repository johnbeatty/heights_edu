{{--
  Template Name: [Browse] Summer Assignments
--}}

@extends('layouts.flex')

@php
  $parentData = App\hs_parent_info();
@endphp

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @include('partials.components.title-hero',[
      'crumb' => ['url' => $parentData['parentUrl'], 'title' => $parentData['parentTitle']],
      'subheading' => get_field('subheading'),
    ])
    @include('partials.components.nav-tabs-menu', ['parentData' => $parentData])
  @endsection

  @section('content-flex')
    @component('partials.bulma.section-container-columns')
      @slot('content')
        <div class="column is-one-quarter">
          <div class="hs-course-form hs-sticky-sidebar">
            <h3>Search for Course:</h3>
            <input id="hs-course-term" class="input" type="text" placeholder="Course name or department...">
          </div>
        </div>
        <div class="column is-three-quarters">
          @php
            $allCourses = new WP_Query(
              array(
                'post_type' => 'course',
                'posts_per_page' => -1,
                'meta_query' => array(
                  array(
                    'relation' => 'AND',
                    'number' => array(
                      'key' => 'course_number',
                      'compare' => 'EXISTS',
                    ),
                    'abbr' => array(
                      'key' => 'abbreviation',
                      'compare' => 'EXISTS',
                    )
                  ),
                  array(
                    'key' => 'summer_assignment_enable_summer_assignment',
                    'compare' => '=',
                    'value' => '1',
                  )
                ),
                'orderby' => array(
                  'abbr' => 'ASC',
                  'number', 'ASC',
                ),
                'fields' => 'ids',
              )
            );
          @endphp
          <div>
            {{-- I'm not proud of how ugly everything below looks. Move to a partial later. --}}
            <ul class="alm-listing">
              <div class="alm-reveal">
                @while ($allCourses->have_posts()) @php $allCourses->the_post() @endphp
                  @php $postObj = get_post(); @endphp
                  @php $courseData = hs_get_course_info($postObj); @endphp
                  <li class="hs-repeater-course-item" data-filter-key="{{ strtolower($courseData['departments_s']) }} {{ strtolower(get_the_title()) }}" data-filterable="true">
                    <a class="hs-modal-trigger" data-modal-target="{{$postObj->ID}}">
                      <div class="hs-repeater-course-id is-hidden-mobile">
                        <div class="hs-repeater-id">
                          <span>@php echo $courseData['abbreviation']; @endphp</span>
                          <span>@php echo $courseData['number']; @endphp @php if($courseData['semesters'] == 2){
                  				echo '/';
                  				$secondsem = (string)($courseData['number'] + 1);
                  				echo $secondsem[strlen($secondsem) - 1];
                  				}
                  			@endphp
                        	</span>
                        </div>
                      </div>
                    </a>
                    <div class="hs-repeater-course-info">
                      <span class="department">@php echo $courseData['departments_s']; @endphp | @php echo $courseData['id']; @endphp</span>
                      <h2 class="course_name"><a class="hs-modal-trigger" data-modal-target="{{$postObj->ID}}">@php the_title(); @endphp</a></h2>
                    </div>
                  </li>
                  <div class="modal" id="{{$postObj->ID}}">
                    <div class="modal-background"></div>
                      <div class="modal-card">
                        <header class="modal-card-head">
                          <p class="modal-card-title">@php the_title(); @endphp</p>
                        </header>
                        <section class="modal-card-body">
                          @php echo get_field('summer_assignment')['summer_assignment']; @endphp
                        </section>
                        <footer class="modal-card-foot">
                          <a href="{{ get_permalink() }}" class="button is-primary">See Syllabus</a>
                          <button class="button modal-close-button">Close</button>
                        </footer>
                      </div>
                  </div>
                @endwhile
              </div>
            </ul>
          </div>
        </div>{{-- is-three-quarters --}}
      @endslot
    @endcomponent
  @endsection
@endwhile
