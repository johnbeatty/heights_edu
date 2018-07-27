<div class="hs-sticky-sidebar">
  <h2>Coaches:</h2>
  <hr />
  <div class="content hs-sports-coach-container">
    @if (have_rows('coach_contacts'))
      @while (have_rows('coach_contacts')) @php the_row() @endphp
        @php
          $coach = get_sub_field('user');
          $coachData = get_userdata($coach)->data;
          $ext = get_field('extension', 'user_' . $coach);
        @endphp
        <span class="hs-coach-name is-marginless has-text-left">{{ get_sub_field('title') }}:</span>
        <ul>
          <li><a href="{{ get_author_posts_url($coach) }}"><i class="fa fa-user"></i></a>{{ $coachData->display_name }}</li>
          @if (get_sub_field('phone'))
            <li><a href="tel:{{ get_sub_field('phone') }}"><i class="fa fa-phone"></i></a>{{ get_sub_field('phone') }}</li>
          @elseif ($ext)
            <li><a href="tel:3013650227,{{$ext}}"><i class="fa fa-phone"></i></a>301-365-0227 ext. {{$ext}}</li>
          @endif
          <li><a href="mailto:{{ $coachData->user_email }}"><i class="fa fa-envelope"></i></a>{{ $coachData->user_email }}</li>
        </ul>
      @endwhile
    @endif
  </div>
</div>
