export default {
  init() {
    // console.log('Javascript Fired.');
    function show_season( id ) {
      var target = $( id );
      target.removeClass( 'inactive' );
      target.siblings().each( function() {
        $( this ).addClass( 'inactive' );
      });
    }
    $( '.hs-sport-tab' ).click( function() {
      var self = $( this );
      self.parent().addClass( 'is-active' );
      self.parent().siblings().each( function() {
        $( this ).removeClass( 'is-active' );
      });
      var id = self.data('target');
      show_season( id );
    })
  },
};
