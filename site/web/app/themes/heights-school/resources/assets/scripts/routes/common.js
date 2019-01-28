export default {
	init() {
		// JavaScript to be fired on all pages

		// For Smooth Scrolling on all pages.
		$(document).ready(function(){
		// Add smooth scrolling to all links
		$("a").on('click', function(event) {

			// Make sure this.hash has a value before overriding default behavior
			if (this.hash !== "") {
				// Prevent default anchor click behavior
				event.preventDefault();

				// Store hash
				var hash = this.hash;

				// Using jQuery's animate() method to add smooth page scroll
				// The optional number (800) specifies the number of milliseconds it takes to scroll to the specified area
				$('html, body').animate({
					scrollTop: $(hash).offset().top,
				}, 800, function(){

					// Add hash (#) to URL when done scrolling (default click behavior)
					window.location.hash = hash;
					});
				} // End if
			});
		});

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
				var icon = self.children( '.fa-angle-down' );
				if ( self.hasClass( 'is-open' ) ) {
					content.removeClass( 'is-open' );
					self.removeClass( 'is-open' );
					icon.removeClass( 'is-flipped' );
				} else {
					self.addClass( 'is-open' );
					content.addClass( 'is-open' );
					icon.addClass( 'is-flipped' );
				}
			});
		}

		// For Content Accordion
		function hs_accordion( $ ) {
			$('.hs-accordion-head').click( function() {
				var el = $(this);
				if( ! el.hasClass('open') ) {
					el.addClass('open');
					el.siblings('.hs-accordion-body').each( function() {
						$(this).addClass('open');
					});
				} else {
					el.removeClass('open');
					el.siblings('.hs-accordion-body').each(function() {
						$(this).removeClass('open');
					})
				}
			})
		}

		// For Image Modal
		function hs_image_modal( $ ) {
			function open_modal( modal ) {
				modal.addClass('is-active');
			}
			function close_modal( child ) {
				var el = $(child).parent('.modal');
				el.removeClass('is-active');
			}
			$( '.hs-modal-image' ).click( function() {
				var target = $(this).siblings( '.modal' );
				open_modal( target );
			})
			$( '.modal-background' ).click( function() {
				close_modal( this );
			})
			$( '.modal-close' ).click( function() {
				close_modal( this );
			})
		}

		// For Expandable Boxes
		function expand_box( $ ) {
			$( '.hs-expand-icon' ).click( function(e) {
				var box = $(this).children('.hs-expandable-box');
				if( box.hasClass('is-active') && e.target == this ) {
					box.removeClass('is-active');
				} else {
					$('.hs-expandable-box').removeClass('is-active');
					box.addClass('is-active');
				}
			});
		}

		function open_search( $ ) {
			$( '#hs-mobile-search-icon' ).click( function(e) {
				var box = $('.hs-mobile-searchbox');
				if( box.hasClass('is-active') && e.target == this ) {
					box.removeClass('is-active');
				} else {
					box.addClass('is-active');
				}
			});
		}

		// For Alert Widget
		function clone_alert( $ ) {
			var widgets = $('.hs-alert-card').clone();
			widgets.addClass('is-hidden-desktop is-marginless');
			widgets.removeClass('is-hidden-touch');
			widgets.prependTo('.main');
		}

		// For Horizontal Scroll Paddles
    // Note to self: Make this less ugly soon.

    // DISABLED UNTIL I FIND A BETTER SOLUTION.

		// function scroll_paddles( $ ) {
    //   // For checking if overflow
    //   var e = $('.hs-horizontal-menu .tabs');
    //   function isOver() {
    //     if( e[0].scrollWidth > e.width() ) {
    //       return true;
    //     } else {
    //       return false;
    //     }
    //   }
    //   function toggle_paddles(turnOn=false) {
    //     var pLeft = $('.paddles .left-paddle');
    //     var pRight = $('.paddles .right-paddle');
    //     var first = $('.hs-horizontal-menu .tabs .menu .menu-item:first-child');
    //     var last = $('.hs-horizontal-menu .tabs .menu .menu-item:last-child');
    //     if (turnOn) {
    //       pLeft.removeClass('is-hidden');
    //       pRight.removeClass('is-hidden');
    //       first.addClass('paddle-padding-l');
    //       last.addClass('paddle-padding-r');
    //     } else {
    //       pLeft.addClass('is-hidden');
    //       pRight.addClass('is-hidden');
    //       first.removeClass('paddle-padding-l');
    //       last.removeClass('paddle-padding-r');
    //     }
    //   }
    //   // Initial check for overflow
    //   $(document).ready( () => {
    //     if (isOver()) {
    //       toggle_paddles(true);
    //     } else {
    //       toggle_paddles(false);
    //     }
    //   })
    //   // On Window resize
    //   $(window).resize(function() {
    //     if (isOver()) {
    //       toggle_paddles(true);
    //     } else {
    //       toggle_paddles(false);
    //     }
    //   });
		// 	var scrollDuration = 300;
		// 	// scroll to left
		// 	$('.paddles .right-paddle').on('click', function() {
		// 		$('.tabs').animate( { scrollLeft: "+=200px"}, scrollDuration);
		// 	});
    //
		// 	// scroll to right
		// 	$('.paddles .left-paddle').on('click', function() {
		// 		$('.tabs').animate( { scrollLeft: '-=200px' }, scrollDuration);
		// 	});
		// }

		// Enable functionality
		hs_image_modal( jQuery );
		hs_accordion( jQuery );
		mb_accordion( jQuery );
		nav_hover( jQuery );
		nav_quit( jQuery );
		mb_nav_click( jQuery );
		expand_box( jQuery );
		open_search( jQuery );
		jQuery(document).ready( clone_alert );
		// scroll_paddles( jQuery );
	},
	finalize() {
		// JavaScript to be fired on all pages, after page specific JS is fired
	},
};
