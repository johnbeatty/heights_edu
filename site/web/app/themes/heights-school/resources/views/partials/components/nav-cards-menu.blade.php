<section class="section">
  <div class="container">
      @php
      if( $parentData['isChild'] && ! $parentData['isParent'] ) {
        wp_nav_menu( array(
          'theme_location' => 'primary_navigation',
          'start_in' => $parentData['parent'],
          'container' => false,
          'items_wrap' => '<div class="columns is-wrap">%3$s</div>',
          'walker' => new Child_Walker_Card_Menu(),
          'depth' => 1
        ) );
      } elseif( $parentData['isParent'] ) {
        wp_nav_menu( array(
          'theme_location' => 'primary_navigation',
          'start_in' => get_the_ID(),
          'container' => false,
          'items_wrap' => '<div class="columns is-wrap">%3$s</div>',
          'walker' => new Child_Walker_Card_Menu(),
          'depth' => 1
        ) );
      }
      @endphp
  </div>
</section>
