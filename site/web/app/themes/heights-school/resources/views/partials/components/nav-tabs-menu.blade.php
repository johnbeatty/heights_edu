<section class="hs-nav-tabs">
  <div class="container">
    <div class="tabs">
      @php
      if( $parentData['isChild'] && ! $parentData['isParent'] ) {
        wp_nav_menu( array(
          'theme_location' => 'primary_navigation',
          'start_in' => $parentData['parent'],
          'container' => false,
          'walker' => new Child_Walker_Nav_Menu(),
          'depth' => 1
        ) );
      } elseif( $parentData['isParent'] ) {
        wp_nav_menu( array(
          'theme_location' => 'primary_navigation',
          'start_in' => get_the_ID(),
          'container' => false,
          'depth' => 1
        ) );
      }
      @endphp
    </div>
  </div>
</section>
