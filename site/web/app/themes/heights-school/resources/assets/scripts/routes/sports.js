export default {
  init() {

    function hide_element( e, target, hidden ) {
      var self = $(e);
      self.addClass('is-active');
      self.siblings().each( function() {
        $(this).removeClass('is-active');
      })
      var reveal = $(target);
      var hide = $(hidden);
      hide.addClass('is-hidden');
      reveal.removeClass('is-hidden');
    }

    $('#hs-sports-schedule-tab').click( (e) => {
      hide_element(
        e.currentTarget,
        '#hs-sports-schedule',
        '#hs-sports-roster');
    });
    $('#hs-sports-roster-tab').click( (e) => {
      hide_element(
        e.currentTarget,
        '#hs-sports-roster',
        '#hs-sports-schedule');
    });
  },
};
