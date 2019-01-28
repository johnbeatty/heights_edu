export default {
  init() {
    $('.hs-modal-trigger').click( function() {
      var el = $( this );
      var target = el.data('modal-target');
      $( '#' + target ).addClass('is-active');
    })

    $('button.modal-close-button').click( function() {
      var el = $( this );
      var modal = el.parents('.modal');
      modal.removeClass('is-active');
    })

    function filterItem(index, element) {
      if(element){
        return element.getAttribute('data-filter-key').includes($('#hs-course-term').val().toLowerCase());
      } else {
        return false;
      }
    }

    function showItem(index, element){
      element.setAttribute("style", "");
    }

    function setupFilter(){
      if( $('#hs-course-term').length > 0 ){
        $('#hs-course-term').on('input', function() {
          $('[data-filterable="true"]').hide();
          $('[data-filterable="true"]').filter(filterItem).map(showItem);
        });
      }
    }
    return setupFilter();
  },
};
