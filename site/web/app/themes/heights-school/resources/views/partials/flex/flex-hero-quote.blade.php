@php $size = get_sub_field('size') @endphp
<section class="hero is-primary {{$size}} has-background-cover" style="background-image: url({{ wp_get_attachment_image_src(get_sub_field('background_image'), '16-9')[0] }});">
  <div class="hero-body has-overlay has-text-centered">
    <div class="container">
      <h1 class="hs-blockquote has-text-white is-marginless">
        {{ get_sub_field('quote') }}
      </h1>
      <h2 class="hs-blockquote-cite has-text-white is-marginless">
        - {{ get_sub_field('citation') }}
      </h2>
    </div>
  </div>
</section>
