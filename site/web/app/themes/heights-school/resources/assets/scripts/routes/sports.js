export default {
  init() {

    function hide_element( e, target ) {
      var self = $(e);
      self.addClass('is-active');
      self.siblings().each( function() {
        $(this).removeClass('is-active');
      })
      var reveal = $(target);
      reveal.siblings().each( function() {
        $(this).addClass('is-hidden');
      })
      reveal.removeClass('is-hidden');
    }

    $('#hs-sports-schedule-tab').click( (e) => {
      hide_element(
        e.currentTarget,
        '#hs-sports-schedule');
    });
    $('#hs-sports-roster-tab').click( (e) => {
      hide_element(
        e.currentTarget,
        '#hs-sports-roster');
    });
    $('#hs-sports-about-tab').click( (e) => {
      hide_element(
        e.currentTarget,
        '#hs-sports-about');
    });
  },
};
