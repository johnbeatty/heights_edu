<section class="hero is-primary is-medium has-background-cover" style="background-image: url({{ get_sub_field('background_image') }});">
  <div class="hero-body has-overlay has-text-centered">
    <div>
      @if ( get_sub_field('title') )
        <h1 class="title">
          {{ get_sub_field('title') }}
        </h1>
      @endif
      @if ( get_sub_field('subtitle') )
        <span class="subtitle">
          {{ get_sub_field('subtitle') }}
        </span>
      @endif
      @if ( get_sub_field('cta_button') )
        <a
        href="{{ get_sub_field('button_link') }}"
        class="button is-primary is-inverted is-outlined is-self-centered">
        {{ get_sub_field('button_text') }}
      </a>
      @endif
    </div>
  </div>
</section>
