export default {
  init() {
    // JavaScript to be fired on all pages

    // For Desktop Nav Bar
    function nav_hover( $ ) {
      var navItem = $( '.hs-bottom-nav .hs-nav-inner > li' );
      navItem.hover( (e) => {
        var self = $( e.currentTarget );
        var item = self.children( '.hs-submenu-container' );
        item.css( {'display': 'block'} );
        self.addClass( 'active' );
      }, ( e ) => {
        var self = $( e.currentTarget );
        var item = self.children( '.hs-submenu-container' );
        item.css( {'display': 'none'} );
        self.removeClass( 'active' );
      });
    }
    function nav_quit( $ ) {
      var navQuit = $( '.hs-submenu-item > h3 > i' );
      navQuit.click( (e) => {
        var self = $( e.currentTarget );
        self.parents( 'li' ).trigger( 'mouseleave' );
      })
    }

    // For Mobile Nav Bar
    function mb_nav_click( $ ) {
      var navBar = $( '.hs-mobile-nav' );
      var navTrigger = $( '.hs-mobile-nav-trigger' );
      var underlay = $( '.hs-mobile-nav-underlay' );
      var elements = [navBar, navTrigger, underlay];

      function activate() {
        for (var i = 0; i < elements.length; i++) {
          elements[i].addClass( 'is-open' );
        }
      }

      function deactivate() {
        for (var i = 0; i < elements.length; i++) {
          elements[i].removeClass( 'is-open' );
        }
      }

      navTrigger.click( (e) => {
        var self = $( e.currentTarget );
        if ( self.hasClass( 'is-open' ) ) {
          deactivate();
        } else {
          activate();
        }
      });
      underlay.click( (e) => {
        var self = $( e.currentTarget );
        if ( self.hasClass( 'is-open' ) ) {
          deactivate();
        }
      });
    }

    // For Mobile Dropdown
    function mb_accordion( $ ) {
      var top = $( '.hs-accordion-top' );

      top.click( (e) => {
        var self = $( e.currentTarget );
        var content = self.children( '.hs-accordion-content' );
        if ( self.hasClass( 'is-open' ) ) {
          content.removeClass( 'is-open' );
          self.removeClass( 'is-open' );
        } else {
          self.addClass( 'is-open' );
          content.addClass( 'is-open' );
        }
      });
    }

    mb_accordion( jQuery );
    nav_hover( jQuery );
    nav_quit( jQuery );
    mb_nav_click( jQuery );
  },
  finalize() {
    // JavaScript to be fired on all pages, after page specific JS is fired
  },
};
