export default {
  init() {
    jQuery(document).ready( function($) {

      function filterItem(index, element) {
        if(element){
          return element.getAttribute('data-camp-title').includes($('#filter').val().toLowerCase());
        } else {
          return false;
        }
      }

      function showItem(index, element){
        element.setAttribute("style", "");
        $(element).parents('ul').prev('.hs-camp-week-title').show();
      }

      function setupFilter(){
        if( $('#filter').length > 0 ){
          $('#filter').on('input', function() {
            var sel = $('#week-select');
            if (sel.find(':selected').val() != 'all') {
              sel.val('all');
              updateWeeks('all');
            }
            $('[data-filterable="true"]').hide();
            $('[data-filterable="true"]').parents('ul').prev('.hs-camp-week-title').hide();
            $('[data-filterable="true"]').filter(filterItem).map(showItem);
          });
        }
      }

      function updateWeeks(week) {
        var weeks = $('.hs-camp-week-title');
        if( week == 'all' ){
          weeks.show();
          $('ul.alm-listing').show()
        } else {
          weeks.hide();
          $('ul.alm-listing').hide()
          $('[data-filter-week="' + week + '"]').show();
          $('[data-filter-week="' + week + '"]').next('ul.alm-listing').show();
        }
      }

      function getDropdown(){
        var sel = $('#week-select');
        sel.change( function() {
          var week = sel.find(':selected').val();
          $('#filter').val('');
          $('[data-filterable="true"]').filter(filterItem).map(showItem);
          updateWeeks(week);
        })
      }
      setupFilter();
      getDropdown();
    });
  },
};
