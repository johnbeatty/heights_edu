@php
  $title = get_sub_field('title');
  $subtitle = get_sub_field('subtitle');
  $hasButton = get_sub_field('cta_button');
  $bodyClass = $title || $subtitle || $hasButton ? 'has-overlay' : '';
@endphp

<section class="hero is-primary is-medium has-background-cover" style="background-image: url({{ get_sub_field('background_image') }});">
  <div class="hero-body {{$bodyClass}} has-text-centered">
    <div>
      @if ( $title )
        <h1 class="title">
          {{ $title }}
        </h1>
      @endif
      @if ( $subtitle )
        <span class="subtitle">
          {{ $subtitle }}
        </span>
      @endif
      @if ( $hasButton )
        <a
        href="{{ get_sub_field('button_link') }}"
        class="button is-primary is-inverted is-outlined is-self-centered">
        {{ get_sub_field('button_text') }}
      </a>
      @endif
    </div>
  </div>
</section>
