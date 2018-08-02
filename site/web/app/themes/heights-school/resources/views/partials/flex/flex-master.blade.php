@if ( have_rows( 'page_content' ) )
  @while ( have_rows( 'page_content' ) ) @php the_row() @endphp
    @if (get_row_layout() == 'text' )
      @include('partials.flex.flex-content')
    @elseif (get_row_layout() == 'video_block' )
      @include('partials.flex.flex-video')
    @elseif (get_row_layout() == 'columns')
      @include('partials.flex.flex-columns')
    @elseif (get_row_layout() == 'hero')
      @include('partials.flex.flex-hero')
    @elseif (get_row_layout() == 'blockquote')
      @include('partials.flex.flex-hero-quote')
    @endif
  @endwhile
@endif
