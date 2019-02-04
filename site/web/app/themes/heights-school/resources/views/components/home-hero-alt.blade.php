<div class="hero hs-fp-hero is-fullheight is-flex is-centered">
  <div class="hs-fp-img-container parallax-window" data-parallax="scroll" data-image-src="{{wp_get_attachment_url(get_post_thumbnail_id(get_the_ID()))}}">
  </div>
    <div class="hs-fp-logo-container is-flex is-centered is-flex-column">
      <div class="hs-mfa-container-mobile is-hidden-desktop is-flex-column is-centered">
        <img class="crest" src="@php echo get_template_directory_uri() . '/assets/images/crest.svg' @endphp" />
        <h2 class="is-hs-font has-text-white">The Heights School</h2>
        <img class="mfa" src="@php echo get_template_directory_uri() . '/assets/images/crest.svg' @endphp" />
        <div class="hs-fp-mobile-list is-flex is-centered">
          @while (have_rows('hero_buttons')) @php the_row() @endphp
            <a href="{{get_sub_field('button_link')}}" class="button is-primary is-outlined is-inverted hs-fp-list-button">{{get_sub_field('button_text')}}</a>
          @endwhile
        </div>
        <div class="hs-fp-scroll-icon">
          <i class="fa fa-angle-down bounce"></i>
        </div>
      </div>
      <div class="hs-mfa-container has-text-centered is-centered is-hidden-touch is-flex is-flex-column is-centered">
        <h2 class="is-hs-font has-size-3 has-text-white is-marginless">The Heights School</h2>
        <span class="is-hs-font hs-fp-subtitle has-text-white">An independent day-school for boys grades 3-12</span>
        <img src="@php echo get_template_directory_uri() . '/assets/images/crest.svg' @endphp" />
      </div>{{-- .hs-mfa-container --}}
      <div class="hs-fp-bg-shadow">
      </div>
    </div>
    <div class="hs-fp-footer is-flex-column">
      <div class="hs-fp-buttons container is-hidden-touch">
        <div class="hs-fp-buttons-container">
          @while (have_rows('hero_buttons')) @php the_row() @endphp
            <a href="{{get_sub_field('button_link')}}" class="button is-primary is-outlined is-inverted hs-fp-button">{{get_sub_field('button_text')}}</a>
          @endwhile
        </div>
      </div>
    </div>
</div>
