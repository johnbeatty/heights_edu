{{--
  Template Name: [Browse] Sports Directory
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
    @component('partials.components.nav-tabs-slot')
      @slot('list')
        <ul>
          <li class="is-active"><a data-target="#hs-fall-sports" class="hs-sport-tab">Fall</a></li>
          <li><a data-target="#hs-winter-sports" class="hs-sport-tab">Winter</a></li>
          <li><a data-target="#hs-spring-sports" class="hs-sport-tab">Spring</a></li>
        </ul>
      @endslot
    @endcomponent
  @endsection

  @section('content-flex')
    @component('partials.bulma.section-container-columns')
      @slot('content')
        <div class="column is-two-thirds">
          @if (have_rows('fall_season'))
            <div id="hs-fall-sports" class="hs-sports-cards-container">
              @while (have_rows('fall_season')) @php the_row() @endphp
                @php
                  $teams = array();
                  while (have_rows('teams')) {
                    the_row();
                    $link = get_permalink(get_sub_field('sport_post_object'));
                    $name = get_sub_field('team_level');
                    array_push(
                      $teams,
                      '<a href ="' . $link . '">' . $name . ' <i class="fa fa-angle-right"></i></a>'
                    );
                  }
                @endphp
                @component('partials.sports.panel', [
                  'image' => wp_get_attachment_image_src(get_sub_field('background_image'), 'large')[0],
                  'title' => get_sub_field('name'),
                ])
                  @slot('items')
                    @php echo join($teams) @endphp
                  @endslot
                @endcomponent
              @endwhile
            </div>
          @endif
          @if (have_rows('winter_season'))
            <div id="hs-winter-sports" class="hs-sports-cards-container inactive">
              @while (have_rows('winter_season')) @php the_row() @endphp
                @php
                  $teams = array();
                  while (have_rows('teams')) {
                    the_row();
                    $link = get_permalink(get_sub_field('sport_post_object'));
                    $name = get_sub_field('team_level');
                    array_push(
                      $teams,
                      '<a href ="' . $link . '">' . $name . ' <i class="fa fa-angle-right"></i></a>'
                    );
                  }
                @endphp
                @component('partials.sports.panel', [
                  'image' => wp_get_attachment_image_src(get_sub_field('background_image'), 'large')[0],
                  'title' => get_sub_field('name'),
                ])
                  @slot('items')
                    @php echo join($teams) @endphp
                  @endslot
                @endcomponent
              @endwhile
            </div>
          @endif
          @if (have_rows('spring_season'))
            <div id="hs-spring-sports" class="hs-sports-cards-container inactive">
              @while (have_rows('spring_season')) @php the_row() @endphp
                @php
                  $teams = array();
                  while (have_rows('teams')) {
                    the_row();
                    $link = get_permalink(get_sub_field('sport_post_object'));
                    $name = get_sub_field('team_level');
                    array_push(
                      $teams,
                      '<a href ="' . $link . '">' . $name . ' <i class="fa fa-angle-right"></i></a>'
                    );
                  }
                @endphp
                @component('partials.sports.panel', [
                  'image' => wp_get_attachment_image_src(get_sub_field('background_image'), 'large')[0],
                  'title' => get_sub_field('name'),
                ])
                  @slot('items')
                    @php echo join($teams) @endphp
                  @endslot
                @endcomponent
              @endwhile
            </div>
          @endif
        </div>
        <div class="column is-one-third">
          @include('partials.components.sidebar', [
            'sidebars' => ['athletics'],
          ])
        </div>
      @endslot
    @endcomponent
  @endsection
@endwhile
