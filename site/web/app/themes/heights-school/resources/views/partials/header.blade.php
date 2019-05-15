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
        <a style="margin-right:auto;" href="{{get_home_url()}}">
          <h1 class="hs-nav-title">The Heights School</h1>
        </a>
        @php
        $top_args = Array(
          'theme_location' => 'top_level_navigation',
          'items_wrap' => '%3$s',
          'echo' => false,
          'depth'=> 1,
          'walker'=> new Walker_Top_Menu()
        );
        print ( wp_nav_menu( $top_args ) );
        @endphp
        <i class="fa fa-calendar-alt hs-expand-icon">
          <ul class="hs-expandable-box">
            @php
            $calendar_args = Array(
              'theme_location' => 'calendar_navigation',
              'items_wrap' => '%3$s',
              'echo' => false,
              'depth'=> 1,

            );
            print ( wp_nav_menu( $calendar_args ) );
            @endphp
          </ul>
        </i>
        <i class="fa fa-search hs-expand-icon">
          <div class="hs-expandable-box is-flex">
            <form role="search" method="get" id="searchform" action="@php echo get_home_url(); @endphp">
              <input type="text" value="" name="s" id ="s" />
              <button type ="submit" id="searchsubmit" class="fa fa-arrow-right"></button>
            </form>
          </div>
        </i>
      </div>{{-- .container --}}
    </nav>{{-- .hs-top-nav --}}

    <nav class="hs-bottom-nav">
      @php

        $primary_args = Array(
          'theme_location' => 'primary_navigation',
          'menu_class' => 'menu is-flex container hs-nav-inner',
          'echo' => false,
          'depth'=>0,
          'walker'=> new Main_Walker_Nav_Menu()
        );
        print ( wp_nav_menu( $primary_args ) );


      @endphp
    </nav>{{-- .hs-bottom-nav --}}

    {{-- For desktop weather alert --}}
    @if ( function_exists( 'hhelper_create_plugin_settings_page' ) )
      @php
      $alertEnabled = get_option('hs_enable_alert');
      $alertMessage = get_option('hs_alert_message');
      @endphp
      @if ( $alertEnabled )
        <div class="hs-weather-alert-container is-flex is-centered">
          <span class="hs-weather-alert-message">@php echo $alertMessage @endphp</span>
        </div>
      @endif
    @endif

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
              <li><a href="{{ get_home_url() }}">Home</a></li>
              @php
              $top_args = Array(
                'theme_location' => 'top_level_navigation',
                'items_wrap' => '%3$s',
                'echo' => false,
                'depth'=> 1,
              );
              print ( wp_nav_menu( $top_args ) );
              @endphp
            </ul>
          </i>
        </div>
        <div class="hs-nav-item">
          <i class="fa fa-calendar-alt hs-expand-icon">
            <ul class="hs-expandable-box">
            @php print ( wp_nav_menu( $calendar_args ) ) @endphp
            </ul>
          </i>
        </div>
      </div>{{-- .hs-mobile-nav-inner --}}
      <div class="hs-mobile-searchbox is-flex">
        <form role="search" method="get" id="searchform" action="@php echo get_home_url(); @endphp">
          <input type="text" value="" name="s" id ="s" />
          <button type ="submit" id="searchsubmit" class="fa fa-arrow-right"></button>
        </form>
      </div>
    </div>
    <nav class="hs-mobile-nav-list">
    @php

      $mobile_args = Array(
        'theme_location' => 'primary_navigation',
        'echo' => false,
        'depth'=>2,
        'walker'=> new Mobile_Walker_Nav_Menu()
      );
      print ( wp_nav_menu( $mobile_args ) );

    @endphp
    </nav>{{-- .hs-mobile-nav-list --}}
  </div>{{-- .hs-mobile nav --}}

{{-- END MOBILE NAVBAR --}}


</header>

{{-- For mobile weather alert --}}
@if ( function_exists( 'hhelper_create_plugin_settings_page' ) )
  @php
  $alertEnabled = get_option('enable_alert');
  $alertMessage = get_option('alert_message');
  @endphp
  @if ( $alertEnabled )
    <div class="hs-weather-alert-container is-flex is-centered is-hidden-desktop" @if (is_front_page()) style="position:absolute;" @endif>
      <span class="hs-weather-alert-message">@php echo $alertMessage @endphp</span>
    </div>
  @endif
@endif
