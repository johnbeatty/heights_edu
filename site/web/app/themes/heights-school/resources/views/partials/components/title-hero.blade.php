<section
  class="hero is-primary is-medium has-background-cover has-overlay has-comp-padding is-bold"
  style="background:url({{wp_get_attachment_url(get_post_thumbnail_id(get_the_ID()))}}) no-repeat center center; background-size: cover;">
  <div class="hero-body has-overlay">
    <div class="container">
      <div class="columns">
        <div class="column is-two-thirds">
          @isset($crumb)
            @if($crumb['url'])
              <i class="fa fa-angle-left"></i> <a class="underline" href="{{ $crumb['url'] }}">{{ $crumb['title'] }}</a>
            @endif
          @endisset
          <h1 class="title is-2">
            {{ the_title() }}
          </h1>
          @isset($subheading)
          <h2 class="subtitle">
            {{ $subheading }}
          </h2>
          @endisset
        </div>{{-- is-two-thirds --}}
        @isset( $column )
          <div class="column is-one-third">
            {{ $column }}
          </div>
        @endisset
      </div>
    </div>
  </div>
</section>
