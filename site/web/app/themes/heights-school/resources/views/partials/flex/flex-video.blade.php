<div class="hero hs-boxed-video @php if (get_sub_field('heights_red')) { echo 'is-primary-bg'; } @endphp">
  <div class="hero-body">
    <div class="container">
      <div class="columns is-centered">
        <div class="column is-two-thirds has-text-centered">
          <h2 class="title">{{ get_sub_field('title') }}</h2>
          <hr />
          <div class="embed-container">
            <iframe src="{{ get_sub_field('vimeo_link') }}" width="640" height="360" frameborder="0" allowfullscreen></iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
