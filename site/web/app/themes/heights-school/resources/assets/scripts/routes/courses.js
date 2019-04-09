export default {
  init() {

    /*global ajaxloadmore*/

    var alm_is_animating = false;

    jQuery(document).ready( () => {
      jQuery( '#hs-course-term' ).keypress( (e) => {
        if( e.keyCode==13 ) {
          jQuery( '#hs-form-submit' ).click();
          e.preventDefault();
        }
      })
    })

    function select_department() {
      var courseTab = jQuery('.hs-course-departments li a');
      courseTab.click( (e) => {
        var self = jQuery( e.currentTarget );
        var li = self.parent( 'li' );
        li.siblings().each( function() {
          jQuery( this ).removeClass( 'is-active' );
        });
        li.addClass( 'is-active' );
        filter_dept();
      })
    }
    select_department();

    function select_meta() {
      var trigger = jQuery( '#hs-form-submit' );
      trigger.click( () => {
        filter_meta();
      });
    }
    select_meta();

    function filter_meta() {
      var form = jQuery( '.hs-course-form' );
      var meta_keys = ['is_required', 'is_ap'];
      var meta_values = ['0, 1', '0, 1'];
      var meta_compare = ['IN', 'IN'];
      if( jQuery('#hs-course-form-required').is(':checked') ) {
        meta_values[0] = '1';
      } else {
        meta_values[0] = '0, 1';
      }
      if( jQuery('#hs-course-form-ap').is(':checked') ) {
        meta_values[1] = '1';
      } else {
        meta_values[1] = '0, 1';
      }
      var keys = meta_keys.join(':');
      var values = meta_values.join(':');
      var compare = meta_compare.join(':');
      form.data( 'search', jQuery( '#hs-course-term' ).val() );
      form.data( 'meta-key', keys );
      form.data( 'meta-value', values );
      form.data( 'meta-compare', compare );
      var data = form.data();
      ajaxloadmore.filter(300, 'slide', data);
      alm_is_animating = false;
    }

    function filter_dept() {
      if( !alm_is_animating ) {
        alm_is_animating = true;
        var form = jQuery( '.hs-course-form' );
        var deptEl = jQuery( '.hs-course-departments li.is-active' );
        var dept = deptEl.attr( 'id' );
        if ( dept == 'all-courses' ) {
          form.data( 'taxonomy', 'department' );
          form.data( 'taxonomy-terms', dept );
          form.data( 'taxonomy-operator' , 'NOT IN' );
        } else {
          form.data( 'taxonomy', 'department' );
          form.data( 'taxonomy-terms', dept );
          form.data( 'taxonomy-operator' , 'IN' );
        }
        var data = form.data();
        ajaxloadmore.filter(300, 'slide', data);
        alm_is_animating = false;
      }
    }
  },
  finalize() {
    // JavaScript to be fired on the courses page, after the init JS
  },
};
