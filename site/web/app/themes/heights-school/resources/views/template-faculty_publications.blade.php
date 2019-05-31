{{--
  Template Name: [Browse] Faculty Publications - Prototype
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
            <a class="hs-publications-filter hs-button button is-primary is-fullwidth is-outlined">Faculty Essays</a>
            <a class="hs-publications-filter hs-button button is-primary is-fullwidth is-outlined">Letters from the Headmaster</a>
          </div>
        </div>
        <div class="column is-three-quarters">
          @php
            $publications = new WP_Query(
              array(
                'post_type' => 'essay',
                'posts_per_page' => -1,
              )
            );
          @endphp
          @if ($publications->have_posts())
            @while ($publications->have_posts()) @php $publications->the_post() @endphp
              <ul class="alm-listing">
                <div class="alm-reveal">
                  <li class="hs-repeater-course-item">
                    <a href="<?php echo get_permalink(); ?>">
                      <div class="hs-repeater-course-id is-hidden-mobile">
                        <div class="hs-repeater-id has-background-cover" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>');">
                        </div>
                      </div>
                    </a>
                    <div class="hs-repeater-course-info">
                      <span class="department"><?php echo get_the_date(); ?></span>
                      <h2 class="course_name"><a href="<?php echo get_permalink(); ?>"><?php the_title(); ?></a></h2>
                    	<?php if( get_post_type() != 'post' ): ?>
                      <span>by <?php coauthors_posts_links(); ?></span>
                    	<?php endif; ?>
                    </div>
                  </li>
                </div>
              </ul>
            @endwhile
          @endif
        </div>{{-- is-three-quarters --}}
      @endslot
    @endcomponent
  @endsection
@endwhile
