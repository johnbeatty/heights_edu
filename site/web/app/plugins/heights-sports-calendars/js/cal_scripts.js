// Wrapper function for using jQuery '$'.
(function($){

  var apiKey = 'AIzaSyAgJuCOHXU3kqqUa9PSRV63IHKrZVFymH8';
  var target = '.hs-sport-schedule';

  function get_request_data( calId, apiKey, yearStart, yearEnd ) {
    var data = {
      format: 'json',
      calendarId: calId,
      singleEvents: true,
      orderBy: 'startTime',
      timeMax: yearEnd + '-06-01T0:00:00-05:00',
      timeMin: yearStart + '-06-01T0:00:00-05:00',
      key: apiKey,
    }
    return data;
  }

  function get_years( e ){
    var year = e.text();
    var year = year.slice(0, 4);
    var startYear = parseInt(year, 10);
    var endYear = startYear + 1;
    return [startYear, endYear];
  }

  function change_record( record ) {
    var win = record.win ? record.win : 0;
    var loss = record.loss ? record.loss : 0;
    var tie = record.tie ? record.tie : 0;
    var record_s = win.toString() + '-';
    var record_s = record_s + loss.toString() + '-';
    var record_s = record_s + tie.toString();
    $( '#hs-sports-record' ).html(record_s);
  }

  // AJAX Request function
  function get_events(data) {
  	$.ajax({
  		url: 'https://www.googleapis.com/calendar/v3/calendars/' + data.calendarId + '/events',
  		type: 'GET',
  		data: data,
  		success: (response) => {
        var record_container = '.hs-sports-record-container';
        var record = {};
        if( ! response.items.length ) {
          $(target).html('<div class="notification is-warning">No Events to Display.</div>');
          $(record_container).addClass('is-hidden');
          return;
        }
        var table = create_new_table(target);
  			for (let i = 0; i < response.items.length; i++) {
  				get_sport_data( response.items[i] );
          add_game_row( table, response.items[i] );
          if( response.items[i].results ){
            let result = response.items[i].results.result;
            if(result in record) {
              record[result]++;
            } else {
              record[result] = 1;
            }
          };
  			}
        if( ! record.win && ! record.loss && ! record.tie ){
          $(record_container).addClass('is-hidden');
        } else {
          $(record_container).removeClass('is-hidden');
          change_record( record );
        }
  		},
  		error: function() {
        var message = '<div class="notification is-danger">Sorry! Could not get';
        var message = message + 'a response from Google Calendars. While that\'s';
        var message = message + ' being figured out, why not check out <a href="';
        var message = message + 'https://heightsforum.org/">The Heights Forum</a>?</div>';
        $(target).html(message);
        return;
  		},
  	});
  }

  // Function for adding game results to event object.
  function get_sport_data(sport_event) {
  	var resultExp = /\(([^)]+)\)/;
    var messageExp = /\[(.*?)\]/;
    // Check if event has message
    var message_s = messageExp.exec(sport_event.summary);
    if( message_s ) {
      sport_event.results = null;
  		sport_event.title = /\](.*)/.exec(sport_event.summary)[1].trim();
      return;
    }
  	var result_s = resultExp.exec(sport_event.summary);
  	if( result_s ) {
  		sport_event.results = {};
  		sport_event.title = /\)(.*)/.exec(sport_event.summary)[1].trim();
  		var scoreExp = /\d+/g;
  		var scores = [];
  		var s;
  		while( (s = scoreExp.exec( result_s[1] )) != null ) {
  			scores.push(s[0]);
  		}
  		if( scores.length ) {
  			sport_event.results.heights = parseInt(scores[0]);
  			sport_event.results.opponent = parseInt(scores[1]);
  			if( sport_event.results.heights > sport_event.results.opponent ) {
  				sport_event.results.result = 'win';
  			} else if( sport_event.results.heights < sport_event.results.opponent ) {
  				sport_event.results.result = 'loss';
  			} else {
  				sport_event.results.result = 'tie';
  			}
  		} else {
  			sport_event.results.result = result_s[1];
  		}
  	} else {
  		sport_event.results = null;
  		sport_event.title = sport_event.summary;
  	}
  }

  // Function for creating sports table. Returns the new table jQuery Object.
  function create_new_table( parent_selector ){
    var parent = $(parent_selector);
    parent.html('<div class="hs-sport-table"></div>');
    var table = parent.children('.hs-sport-table');
    table.html(`<div class="hs-sport-table-row hs-sport-table-headers">
      <div class="hs-sport-cell">Game</div>
      <div class="hs-sport-cell">Date</div>
      <div class="hs-sport-cell">Time</div>
      <div class="hs-sport-cell">Location</div>
      </div>`);
    return table;
  }

  // Function for getting Google Map Query Link.
  function get_map_link( loc ) {
    if( loc ) {
      var link = '<a href="https://maps.google.com/?q=';
      var link = link + loc + '">' + loc + '</a>';
      return link;
    } else {
      return '';
    }
  }

  // Functions for formatting dates and times.
  function get_date( event, str_format ){
    if (event.start.dateTime) {
      var date = new Date(event.start.dateTime);
      var date = moment(date);
      return date.format( str_format );
    }
    else if (event.start.date) {
      var date = event.start.date;
      var date = moment(date);
      return date.format( str_format );
    } else {
      return '';
    }
  }

  function get_time( event ){
    if (event.start.dateTime) {
      var date = new Date(event.start.dateTime);
      var date = moment(date);
      return date.format('h:mma');
    } else {
      return '';
    }
  }

  // Function for appending rows to the table.
  function add_game_row( table, event ){
    table.append('<div class="hs-sport-table-row"></div>');
    var row = table.children('.hs-sport-table-row').last();
    row.append('<div class="hs-sport-cell game"></div>');
    row.append('<div class="hs-sport-cell date"></div>');
    row.append('<div class="hs-sport-cell time"></div>');
    row.append('<div class="hs-sport-cell location"></div>');
    var game = row.children('.game');
    game.html(event.title);
    game.append( get_result_badge( event ) );
    row.children('.date').html(get_date(event, 'ddd. MMM. D, YYYY'));
    row.children('.time').html(get_time(event));
    row.children('.location').html(get_map_link(event.location));
  }

  // Function for getting result badge.
  function get_result_badge( event ) {
    if( ! event.results ){
      return '';
    } else {
      var badge = '<div class="hs-sport-badge ' + event.results.result + '">';
      if( typeof event.results.heights !== 'undefined' ) {
        var score = ' (';
        var score = score + event.results.heights;
        var score = score + '-' + event.results.opponent + ')';
      } else {
        var score = '';
      };
      var badge = badge + event.results.result + score + '</div>';
      return badge;
    }
  }

  $('document').ready( function() {
    var calId = $('.hs-sports-year-selector').data('feed');
    var dropdown = $( '#year-options' );
    var option = dropdown.children('option').filter(':selected');
    var years = get_years( option );
    var data = get_request_data( calId, apiKey, years[0], years[1] );
  	get_events(data);
    $('#year-options').change( (e) => {
      var dropdown = $( e.currentTarget );
      var option = dropdown.children('option').filter(':selected');
      var years = get_years( option );
      var data = get_request_data( calId, apiKey, years[0], years[1] );
      get_events(data);
    })
  })
})(jQuery);
