export default {
  init() {
    function hs_initiate_forum_card(){
      var el = $(this);
      var type = el.data('forum-type');
      var url = 'https://heightsforum.org/wp-json/wp/v2';
      if (type === 'id') {
        url += '/posts/';
        url += el.data('forum-post-id');
      } else if (type === 'podcast') {
        url += '/posts?per_page=1&categories=';
        url += '67'; // Category ID for podcasts.
      } else if (type === 'article') {
        url += '/posts?per_page=1&categories=';
        url += '66'; // Category ID for articles.
      } else if (type === 'review') {
        url += '/review?per_page=1';
      } else {
        return;
      }
      get_forum_content(url, el);
    }

    // For pulling posts from HeightsForum.org API.
    function update_forum_cards(response, el){
      if ( el.data('forum-type') !== 'id' ) {
        response = response[0];
      }
      var date = new Date(response.date);
      var title = response.title.rendered;
      var link = response.link;
      var excerpt = response.excerpt.rendered;
      var image = response.featured_image_url;
      var category = response.categories ? response.categories[0] : false;
      var postType = response.type;
      var card = el;
      if (postType === 'post') {
        switch (category) {
          case 67:
            postType = 'Podcast';
            break;
          case 66:
            postType = 'Article';
            break;
          default:
            postType = false;
        }
      } else if (postType === 'review') {
        postType = 'Review';
      } else {
        postType = false;
      }
      card.find('.hs-card-image').css(
        'background-image',
        'url(' + image + ')'
      );
      card.find('.hs-card-image').removeClass('is-hidden');
      var dateOptions = {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
      };
      card.find('.content small').html( date.toLocaleDateString('en-US', dateOptions) );
      if (postType) {
        card.find('.content small').append(' | ' + postType);
      }
      card.find('.content h3').html( title );
      card.find('.content').append( excerpt );
      card.find('a.card-footer-item').attr( 'href', link );
    }

    function hide_forum_posts_loading( el ) {
      var loading = el.find('.hs-forum-card-loading');
      var button = el.find('.card-footer');
      loading.addClass('is-hidden');
      button.removeClass('is-hidden');
    }

    function get_forum_content( URL, el ) {
      $.ajax({
        type: 'GET',
        url: URL,
        dataType: 'json',
        error: function (response) {
          var loading = $('#hs-forum-section-loading');
          loading.html('<h4>Sorry, we were unable to load the posts from the Forum, please check back again later.</h4>');
          return response;
        },
        success: function(response) {
          update_forum_cards(response, el);
          hide_forum_posts_loading( el );
        },
      });
    }
    $('.hs-forum-card-api').map( hs_initiate_forum_card );
  },
};
