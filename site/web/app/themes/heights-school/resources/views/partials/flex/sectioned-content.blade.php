@php
  $sections = array();
@endphp

@if ( have_rows('sections') )
  @while ( have_rows('sections') ) @php the_row() @endphp
    @php
      $title = get_sub_field('header');
      $id = str_replace( ' ', '-', $title );
      $sections[$id] = $title;
    @endphp
    <h2>{{ $title }}</h2>
    <span class='hs-anchor' id='{{ $id }}'></span>
    <div>
      {{ the_sub_field('section_content') }}
    </div>
  @endwhile
@endif
