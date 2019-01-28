<div class="hero is-primary-bg">
  <div class="hero-body">
    <h1 class="has-text-centered has-text-white hs-fp-section-title">Upcoming Events</h1>
    <div class="container">
      <div class="columns is-flex-start">
        @while ( have_rows('upcoming_events') ) @php the_row() @endphp
          @while ( have_rows('events_selector' ) ) @php the_row() @endphp
            @php
              $id = get_sub_field('event');
              $title = get_the_title($id);
              $link = get_the_permalink($id);
              $date = strtotime(get_field('date', $id));
            @endphp
            <div class="column has-text-centered is-centered is-flex-column is-flex-row-mobile is-flex-start-mobile">
              <div class="hs-cal-date">
                <span class="cal-month">{{ date('M', $date) }}</span>
                <span class="cal-day">{{ date('d', $date) }}</span>
              </div>
              <div class="hs-event-description is-flex-column-mobile">
                <h3 class="has-text-white">@php echo $title @endphp</h3>
                <a href="{{ $link }}">Learn More <i class="fa fa-angle-right"></i></a>
              </div>
            </div>
          @endwhile
        @endwhile
      </div>
    </div>
  </div>
</div>
