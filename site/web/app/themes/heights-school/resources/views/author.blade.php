{{--
  Template for displaying faculty/staff bios.
--}}

@extends('layouts.flex')

@php
  $author = get_user_by( 'slug', get_query_var( 'author_name' ) );
  $authorID = $author->ID;
  $authorData = $author->data;
@endphp

@section('hero')
  @include('partials.components.title-banner', [
    'heading' => $authorData->user_nicename,
  ])
@endsection

@section('content-flex')
  @php
    print_r( hs_get_coauthor_cpts($author) );
  @endphp
@endsection
