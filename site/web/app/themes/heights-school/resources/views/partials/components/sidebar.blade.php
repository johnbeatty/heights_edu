@if ( ! empty( $sidebars ) )
  <div class="is-sidebar">
    @foreach ( $sidebars as $sidebar )
      @php
        dynamic_sidebar( $sidebar )
      @endphp
    @endforeach
  </div>
@endif
