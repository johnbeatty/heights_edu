<section class="hero is-primary-bg is-small has-comp-padding">
  <div class="hero-body">
    <div class="container">
      <div class="columns">
        <div class="column is-two-thirds">
          @isset($crumb)
            @if($crumb['url'])
              <i class="fa fa-angle-left"></i> <a class="underline" href="{{ $crumb['url'] }}">{{ $crumb['title'] }}</a>
            @endif
          @endisset
          <h1 class="title is-2 is-hs-font-alt is-italic has-text-weight-normal">
            @if( isset( $heading ) )
              {{ $heading }}
            @else
              {{ the_title() }}
            @endif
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
