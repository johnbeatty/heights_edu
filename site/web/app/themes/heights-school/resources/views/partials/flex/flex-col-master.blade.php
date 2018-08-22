@if ( have_rows( 'page_content' ) )
  @while ( have_rows( 'page_content' ) ) @php the_row() @endphp
    @if (get_row_layout() == 'text' )
      @include('partials.flex.flex-col-content')
    @elseif (get_row_layout() == 'accordion' )
      @include('partials.flex.flex-col-accordion')
    @elseif (get_row_layout() == 'hero')
      @include('partials.flex.flex-col-hero')
    @elseif (get_row_layout() == 'image_gallery')
      @include('partials.flex.flex-col-image-gallery')
    @endif
  @endwhile
@endif
