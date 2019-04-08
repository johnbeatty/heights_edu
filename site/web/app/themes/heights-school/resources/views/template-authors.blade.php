{{--
  Template Name: [Browse] Faculty & Staff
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
        <ul id="faculty-nav-select">
          <li data-division="all" class="faculty-select is-active"><a>All Faculty and Staff</a></li>
          <li data-division="lower" class="faculty-select"><a>Lower School</a></li>
          <li data-division="middle" class="faculty-select"><a>Middle School</a></li>
          <li data-division="upper" class="faculty-select"><a>Upper School</a></li>
          <li data-division="staff" class="faculty-select"><a>Staff</a></li>
        </ul>
      @endslot
    @endcomponent
  @endsection

  @section('content-flex')
    @component('partials.bulma.section-container-columns')
      @slot('content')
        <div class="is-sidebar column is-3">
          <div class="hs-course-form hs-sticky-sidebar">
            <h3>Find Faculty:</h3>
            <input id="filter" class="input" type="text" placeholder="Search for name...">
            {{-- <a id="hs-form-submit" class="button is-primary is-medium is-fullwidth">Search</a> --}}
          </div>
        </div>{{-- is-3 --}}
        <div class="column is-9">
          @php
          $args = array(
            'meta_query' => array(
              'relation' => 'OR',
              array(
                'key' => 'employee_type',
                'value' => 'faculty',
                'compare' => 'LIKE'
              ),
              array(
                'key' => 'employee_type',
                'value' => 'staff',
                'compare' => 'LIKE'
              ),
              // array(
              //   'key' => 'employee_type',
              //   'value' => 'coach',
              //   'compare' => 'LIKE'
              // )
            ),
            'meta_key' => 'last_name',
            'orderby' => 'meta_value',
            'order' => 'ASC',
          );
          $user_query = new WP_User_Query( $args );
          @endphp
          @if (! empty( $user_query->get_results() ) )
            <div class="columns is-wrap" id="faculty-directory-list">
              @foreach ( $user_query->get_results() as $user )
                @php
                  $uid = 'user_' . $user->ID;
                  $user_img = wp_get_attachment_image_src( get_field('bio_picture', $uid), 'small' )[0];
                  $title = get_field('title', $uid);
                  $div_class = '';
                  if( get_field('school_division', $uid) ) {
                    foreach( get_field('school_division', $uid) as $division ) {
                      switch ($division) {
                        case 'lower':
                          $div_class .= 'user-lower ';
                          break;
                        case 'middle':
                          $div_class .= 'user-middle ';
                          break;
                        case 'upper':
                          $div_class .= 'user-upper ';
                          break;
                        default:
                          break;
                      }
                    }
                  }
                  foreach( get_field('employee_type', $uid) as $e_type ){
                    switch($e_type){
                      case 'faculty':
                        $div_class .= 'user-faculty ';
                        break;
                      case 'staff':
                        $div_class .= 'user-staff ';
                        break;
                      case 'coach':
                        $div_class .= 'user-coach ';
                        break;
                      default:
                        break;
                    }
                  }
                @endphp
                  <div class="column is-6 user-listing {{ $div_class }}" data-filterable="true" data-filter-key="{{ strtolower($title) }} {{ strtolower($user->display_name) }}">
                    <div class="hs-directory-item is-flex">
                        <div class="directory-img has-background-cover is-self-centered" style="background-image: url('{{ $user_img }}');">
                          <a href="{{ get_author_posts_url($user->ID) }}">
                          </a>
                        </div>
                      <ul class="is-self-centered">
                        <li><strong><a href="{{ get_author_posts_url($user->ID) }}">{{ $user->display_name }}</a></strong></li>
                        <li><i>{{ get_field('title', $uid) }}</i></li>
                        <li><i class="fa fa-phone"></i>301.365.0227 ext. {{ get_field('extension', $uid)}}</li>
                        <li><i class="fa fa-envelope"></i>{{ $user->user_email }}</li>
                      </ul>
                    </div>
                  </div>
              @endforeach
            </div>
          @endif
        </div>{{-- is-9 --}}
      @endslot
    @endcomponent
  @endsection
@endwhile
