<section class="hero is-medium has-comp-padding" style="position:relative; overflow:hidden;">
  <div class="hs-image-underlay has-background-cover" style="background-image:url({{wp_get_attachment_url(get_post_thumbnail_id(get_the_ID()))}});">
  </div>
  <div class="hero-body has-overlay">
    <div class="container">
      <div class="columns hs-row-reverse is-centered">
        <div class="column is-one-third">
          <img src="{{wp_get_attachment_url(get_post_thumbnail_id(get_the_ID(), 'large'))}}" class="hs-hero-book" />
        </div>
        <div class="column is-two-thirds">
          @isset($crumb)
            @if($crumb['url'])
              <i class="fa fa-angle-left has-text-white"></i> <a class="underline has-text-white" href="{{ $crumb['url'] }}">{{ $crumb['title'] }}</a>
            @endif
          @endisset
          <h1 class="has-text-white title is-2">
            {{ the_title() }}
          </h1>
          @isset($subheading)
          <h2 class="has-text-white subtitle">
            @php echo $subheading @endphp
          </h2>
          @endisset
          @isset($postHeading)
            @php echo $postHeading @endphp
          @endisset
        </div>{{-- is-two-thirds --}}
      </div>
    </div>
  </div>
</section>
