@php
  $image_id = get_field('quick_facts_background_image');
  $image_url = wp_get_attachment_image_src( $image_id, 'large' )[0];
@endphp
<div class="hs-facts-section-container parallax-window" data-parallax="scroll" data-image-src="{{ $image_url }}">
  <div class="hs-facts-section-background">
  </div>
  <div class="overlay">
  </div>
  <div class="section quick-fact-section">
    <div class="container is-flex-column is-centered">
      <h1 class="has-text-centered hs-fp-section-title has-text-white">Quick Facts</h1>
      <div class="columns is-mobile is-wrap is-gapless">
        @while ( have_rows('quick_facts') ) @php the_row() @endphp
          <div class="column is-one-eighth-desktop is-3-tablet is-6-mobile has-text-centered hs-quick-fact">
            <div class="stats-container">
              <div class="stats">
                <span class="big-stat">{{ get_sub_field('big_number') }}</span>
                <span class="small-stat">{{ get_sub_field('small_description') }}</span>
              </div>
            </div>
          </div>
        @endwhile
      </div>
      <a class="button is-primary is-inverted is-outlined has-no-radius">Learn More <i class="fa fa-angle-right m-l-1"></i></a>
    </div>
  </div>
</div>
