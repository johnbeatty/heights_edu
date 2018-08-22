<div class="columns is-mobile is-wrap">
  @while (have_rows( 'image_gallery' )) @php the_row() @endphp
    @php
      $image_id = get_sub_field('image');
      $image_url = wp_get_attachment_image_src( $image_id, 'large' )[0];
    @endphp
    <div class="column is-4-desktop is-6-touch">
      <div class="hs-modal-image has-background-cover" style="background-image: url({{ $image_url }});">
      </div>
      <div class="modal">
        <div class="modal-background"></div>
        <div class="modal-content has-comp-padding">
          <p class="image is-6by9">
            <img src="{{ $image_url }}" alt="">
          </p>
          <p class="has-text-centered has-text-white">
            {{ get_sub_field('image_caption') }}
          </p>
        </div>
        <button class="modal-close is-large" aria-label="close"></button>
      </div>
    </div>
  @endwhile
</div>
