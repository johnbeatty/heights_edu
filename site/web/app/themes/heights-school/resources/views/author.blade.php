{{--
  Template for displaying faculty/staff bios.
--}}

@extends('layouts.flex')

@php
  $author = get_user_by( 'slug', get_query_var( 'author_name' ) );
  $authorID = $author->ID;
  $uid = 'user_' . $authorID;
  $authorImg = wp_get_attachment_image_src( get_field('bio_picture', $uid), 'medium' )[0];
@endphp

@section('hero')
  @include('partials.components.title-banner', [
    'crumb' => ['title' => 'Directory', 'url' => '/directory'],
    'heading' => $author->display_name,
    'subheading' => get_field('title', $uid),
  ])
@endsection

@section('content-flex')
  <div class="section">
    <div class="container">
      <div class="columns">
        <div class="column is-9">
          <div class="content">
            <div class="hs-teacher-header is-flex m-b-1 is-flex-column-mobile">
              <figure class="image is-marginless" style="max-width: 180px;">
                <img src="{{ $authorImg }}" >
              </figure>
              <div class="hs-teacher-title">
                <h2 class="has-text-weight-bold m-b-1">About {{ get_the_author_meta( 'first_name', $authorID )}}</h2>
                <ul>
                  @if (get_field('degrees', $uid))
                    <li><i class="fa fa-graduation-cap"></i>{{ get_field('degrees', $uid) }}</li>
                  @endif
                  <li><i class="fa fa-trophy"></i>At The Heights since {{ get_field('year_hired', $uid) }}</li>
                  <li><a href="tel:3013650772,{{ get_field('extension', $uid)}}"><i class="fa fa-phone"></i>301.365.0227 ext. {{ get_field('extension', $uid)}}</a></li>
                  <li><a href="mailto:{{ get_the_author_meta('user_email', $authorID) }}"><i class="fa fa-envelope"></i>{{ get_the_author_meta('user_email', $authorID) }}</a></li>
                </ul>
              </div>
            </div>
            @php echo get_field('bio', $uid) @endphp
          </div>
        </div>
        <div class="column is-3 is-sidebar">
          @include('partials.authors.list-courses')
        </div>
      </div>
    </div>
  </div>
@endsection
