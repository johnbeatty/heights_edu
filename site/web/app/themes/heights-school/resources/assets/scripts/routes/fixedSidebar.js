import 'waypoints/lib/jquery.waypoints.min.js';

export default {
  init() {

    $('.hs-anchor').each( function() {
      $( this ).waypoint({
        handler: function(direction) {
          var section = $( '#section-' + this.element.id );
          if( direction == 'down' ) {
            section.siblings().removeClass('is-current');
            section.addClass('is-current');
          } else if ( direction == 'up' ) {
            section.siblings().removeClass('is-current');
            section.removeClass('is-current');
            section.prev().addClass('is-current');
          }
        },
        offset: 40,
      });
    });
  },
};
