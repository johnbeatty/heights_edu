<section class="hero is-primary is-medium has-background-cover" style="background-image: url({{ get_sub_field('background_image') }});">
  <div class="hero-body has-overlay has-text-centered">
    <div>
      <h1 class="title">
        {{ get_sub_field('title') }}
      </h1>
      <span class="subtitle">
        {{ get_sub_field('subtitle') }}
      </span>
      <a
        href="{{ get_sub_field('button_link') }}"
        class="button is-primary is-inverted is-outlined is-self-centered">
        {{ get_sub_field('button_text') }}
      </a>
    </div>
  </div>
</section>
