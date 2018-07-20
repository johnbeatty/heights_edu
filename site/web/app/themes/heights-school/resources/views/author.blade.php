{{--
  Template for displaying faculty/staff bios.
--}}

@extends('layouts.flex')

@php
  $author = get_user_by( 'slug', get_query_var( 'author_name' ) );
  $authorID = $author->ID;
  $uid = 'user_' . $authorID;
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
        <div class="column is-2 is-self-centered">
          <figure class="image is-marginless" >
            <img src="{{ get_field( 'bio_picture', $uid ) }}" >
          </figure>
        </div>
        <div class="column is-6 is-self-centered">
          <div class="content">
            <h2 class="has-text-weight-bold">About {{ get_the_author_meta( 'first_name', $authorID )}}</h2>
            <span>{{ get_field('degrees', $uid) }}</span>
            <span>At The Heights since {{ get_field('year_hired', $uid) }}</span>
            @php echo get_field('bio', $uid) @endphp
          </div>
        </div>
        <div class="column is-3">
          <h2>Sidebar goes here.</h2>
        </div>
      </div>
    </div>
  </div>
  @php
    print_r( hs_get_coauthor_cpts($author) );
  @endphp
@endsection
