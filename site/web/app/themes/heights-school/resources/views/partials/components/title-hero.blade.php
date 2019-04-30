@php
  $bg_position = get_field('featured_image_position');
  $bg_position = $bg_position ? $bg_position : 'center';
@endphp

<section
  class="hero is-primary is-medium has-background-cover has-comp-padding is-bold"
  style="background-image:url({{ get_the_post_thumbnail_url(null, '16-9')}}); background-position: center {{$bg_position}}">
  <div class="hero-body has-overlay">
    <div class="container">
      <div class="columns">
        <div class="column is-two-thirds">
          @isset($crumb)
            @if($crumb['url'])
              <i class="fa fa-angle-left"></i> <a class="underline" href="{{ $crumb['url'] }}">{{ $crumb['title'] }}</a>
            @endif
          @endisset
          <h1 class="title is-2 is-hs-font-alt has-text-weight-normal is-italic">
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
