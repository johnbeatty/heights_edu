@if ( ! isset($flex_field) )
  @php $flex_field = 'page_content' @endphp
@endif

@if ( have_rows( $flex_field ) )
  @while ( have_rows( $flex_field ) ) @php the_row() @endphp
    @if (get_row_layout() == 'text' )
      @include('partials.flex.flex-col-content')
    @elseif (get_row_layout() == 'accordion' )
      @include('partials.flex.flex-col-accordion')
    @elseif (get_row_layout() == 'hero')
      @include('partials.flex.flex-col-hero')
    @elseif (get_row_layout() == 'image_gallery')
      @include('partials.flex.flex-col-image-gallery')
    @elseif (get_row_layout() == 'table_cells')
      @include('partials.flex.flex-col-cells')
    @elseif (get_row_layout() == 'blockquote')
      @include('partials.flex.flex-hero-quote')
    @endif
  @endwhile
@endif
