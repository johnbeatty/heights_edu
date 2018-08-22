@if ( ! empty( $sidebars ) )
  @foreach ( $sidebars as $sidebar )
    @php
      dynamic_sidebar( $sidebar )
    @endphp
  @endforeach
@endif
