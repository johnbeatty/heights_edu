@php
  $bg_position = get_field('featured_image_position');
  $bg_position = $bg_position ? $bg_position : 'center';
  $bg_image = get_the_post_thumbnail_url(null, '16-9');
  $heroClasses = $bg_image ? 'is-medium has-background-cover' : 'is-small';
  $overlayClass = $bg_image ? 'has-overlay' : '';
@endphp

<section
  class="hero is-primary has-comp-padding is-bold {{ $heroClasses }}"
  style="background-image:url({{ $bg_image }}); background-position: center {{$bg_position}}">
  <div class="hero-body {{ $overlayClass }}">
    <div class="container">
      <div class="columns">
        <div class="column is-two-thirds">
          @isset($crumb)
            @if($crumb['url'])
              <i class="fa fa-angle-left"></i> <a class="underline" href="{{ $crumb['url'] }}">@php echo $crumb['title'] @endphp</a>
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
