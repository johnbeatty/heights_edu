<div class="section">
  <h1 class="has-text-centered hs-fp-section-title">Heights News</h1>
  <div class="container">
    <div class="columns">
      @php $first = true @endphp
      @while (have_rows('news_selector')) @php the_row() @endphp
        @php
          $id = get_sub_field('post');
          $date = get_the_date('', $id);
          $title = get_the_title($id);
          $link = get_the_permalink($id);
        @endphp
        @if ($first)
          <div class="column is-one-half hs-news-featured-container is-flex-column">
            <div class="has-background-cover hs-news-featured" style="background-image:url('@php echo get_the_post_thumbnail_url($id, 'large') @endphp')">
            </div>
            <span class="hs-news-featured-date">{{ $date }}</span>
            <a href="{{ $link }}"><h2 class="has-text-weight-light">@php echo $title @endphp</a></h2>
            <a href="{{ $link }}" class="is-hidden-mobile has-text-right">Read on <i class="fa fa-angle-right"></i></a>
            <hr class="is-hidden-desktop is-hidden-tablet" />
          </div>
          <div class="column is-one-half">
            <ul class="alm-listing">
              <div class="alm-reveal">
          @php $first = false @endphp
        @else
          <li class="hs-repeater-course-item">
            <a href="{{ $link }}">
              <div class="hs-repeater-course-id is-hidden-mobile">
                <div class="hs-repeater-id has-background-cover" style="background-image: url('@php echo get_the_post_thumbnail_url($id, 'small') @endphp');">
                </div>
              </div>
            </a>
            <div class="hs-repeater-course-info">
              <span class="department">{{ $date }}</span>
              <h2 class="course_name has-text-weight-light"><a href="{{ $link }}">@php echo $title @endphp</a></h2>
            </div>
          </li>
        @endif
      @endwhile
          </div>
        </ul>
      </div>
    </div>
  </div>
</div>
