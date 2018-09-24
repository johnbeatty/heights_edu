<header class="banner">

{{-- BEGIN FULL NAVBARS --}}
  <div class="hs-navs-container is-fixed is-hidden-touch">
    <nav class="hs-top-nav has-text-white">
      <div class="container is-flex hs-nav-inner">
        <a href="{{get_home_url()}}">
        <img src=
          @php
            echo get_template_directory_uri() . '/assets/images/crest.svg';
          @endphp
        />
        </a>
        <a style="flex-grow: 1;" href="{{get_home_url()}}">
          <h1 class="hs-nav-title">The Heights School</h1>
        </a>
        <a class="hs-top-link">Parents</a>
        <a class="hs-top-link">Alumni</a>
        <a class="hs-top-link">Forum</a>
        <i class="fa fa-calendar-alt hs-expand-icon">
          <ul class="hs-expandable-box">
            <li>School Calendar</li>
            <li>Sports Calendar</li>
            <li>Parents Calendar</li>
          </ul>
        </i>
        <i class="fa fa-search hs-expand-icon">
          <div class="hs-expandable-box is-flex">
            <input />
            <i class="fa fa-arrow-right"></i>
          </div>
        </i>
      </div>{{-- .container --}}
    </nav>{{-- .hs-top-nav --}}

    <nav class="hs-bottom-nav">
      @php

        $args = Array(
          'menu'=>'primary',
          'menu_class' => 'menu is-flex container hs-nav-inner',
          'echo' => false,
          'depth'=>0,
          'walker'=> new Main_Walker_Nav_Menu()
        );
        print ( wp_nav_menu( $args ) );


      @endphp
    </nav>{{-- .hs-bottom-nav --}}

  </div>{{-- .hs-navs-container --}}

{{-- END FULL NAVBARS --}}

{{-- BEGIN MOBILE NAVBAR --}}

  <div class="hs-mobile-nav-trigger is-hidden-desktop">
    <i class="fa fa-bars"></i>
  </div>

  <div class="hs-mobile-nav-underlay is-hidden-desktop">

  </div>

  <div class="nav hs-mobile-nav is-hidden-desktop">
    <div class="hs-mobile-top-nav">
      <h1 class="hs-nav-title">The Heights School</h1>
      <hr />
      <div class="hs-mobile-nav-inner">
        <div class="hs-nav-item">
          <i class="fa fa-search" id="hs-mobile-search-icon">
          </i>
        </div>
        <div class="hs-nav-item">
          <i class="fa fa-home hs-expand-icon">
            <ul class="hs-expandable-box">
              <li>Home</li>
              <li>Alumni</li>
              <li>Parents</li>
              <li>Forum</li>
            </ul>
          </i>
        </div>
        <div class="hs-nav-item">
          <i class="fa fa-calendar-alt hs-expand-icon">
            <ul class="hs-expandable-box">
              <li>School Calendar</li>
              <li>Sports Calendar</li>
              <li>Parents Calendar</li>
            </ul>
          </i>
        </div>
      </div>{{-- .hs-mobile-nav-inner --}}
      <div class="hs-mobile-searchbox is-flex">
        <input />
        <i class="fa fa-arrow-right"></i>
      </div>
    </div>
    <nav class="hs-mobile-nav-list">
    @php

      $args = Array(
        'menu' => 'primary',
        'echo' => false,
        'depth'=>2,
        'walker'=> new Mobile_Walker_Nav_Menu()
      );
      print ( wp_nav_menu( $args ) );

    @endphp
    </nav>{{-- .hs-mobile-nav-list --}}
  </div>{{-- .hs-mobile nav --}}

{{-- END MOBILE NAVBAR --}}


</header>
