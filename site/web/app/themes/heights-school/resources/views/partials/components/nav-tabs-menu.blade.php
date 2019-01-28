<section class="hs-nav-tabs">
  <div class="container hs-horizontal-menu">
    <div class="tabs is-marginless">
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
    {{-- Paddles commented out because they do more harm than good. --}}
    {{-- <div class="paddles">
  		<button class="left-paddle paddle is-hidden">
  			<i class="fa fa-angle-left"></i>
  		</button>
  		<button class="right-paddle paddle is-hidden">
  			<i class="fa fa-angle-right"></i>
  		</button>
  	</div> --}}
  </div>
</section>
