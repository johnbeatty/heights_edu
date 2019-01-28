export default {
  init() {
    jQuery(document).ready( function($) {

      $('.faculty-select').click( function(){
        var division = $(this).data('division');
        $(this).siblings().removeClass('is-active');
        $(this).addClass('is-active');
        if( division == 'all' ){
          $('.user-listing').removeClass('is-hidden');
        } else {
          $('.user-listing').addClass('is-hidden');
          $('.user-' + division).removeClass('is-hidden');
        }
      });

      function filterItem(index, element) {
        if(element){
          return element.getAttribute('data-filter-key').includes($('#filter').val().toLowerCase());
        } else {
          return false;
        }
      }

      function showItem(index, element){
        element.setAttribute("style", "");
      }

      function setupFilter(){
        if( $('#filter').length > 0 ){
          $('#filter').on('input', function() {
            $('[data-filterable="true"]').hide();
            $('[data-filterable="true"]').filter(filterItem).map(showItem);
          });
        }
      }
      return setupFilter();
    });
  },
};
