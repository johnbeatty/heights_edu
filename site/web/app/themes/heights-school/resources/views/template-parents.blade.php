{{--
  Template Name: [Page] Parents Page
--}}

@extends('layouts.parents')

@section('content')
  @while(have_posts()) @php the_post() @endphp

  @endwhile
@endsection
