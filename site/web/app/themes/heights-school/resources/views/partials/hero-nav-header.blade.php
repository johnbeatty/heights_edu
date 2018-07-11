{{-- Menu Logic --}}
@php
$children = get_children( array( 'post_parent' => get_the_ID() ) );
if( ! empty( $children ) ){
  $isParent = True;
} else {
  $isParent = False;
}

$parent = $post->post_parent;
if ( is_page() && $parent ) {
  $isChild = True;
  $parentUrl = get_permalink( $parent );
  $parentTitle = get_the_title( $parent );
} else {
  $isChild = False;
}
@endphp
{{-- End Menu Logic --}}

<section
  class="hero is-primary is-medium has-background-cover has-overlay has-comp-padding is-bold"
  style="background:url({{wp_get_attachment_url(get_post_thumbnail_id(get_the_ID()))}}) no-repeat center center; background-size: cover;">
    <div class="hero-body has-overlay">
      <div class="container">
        @if ($isChild)
          <i class="fa fa-angle-left"></i> <a class="underline" href="{{ $parentUrl }}">{{ $parentTitle }}</a>
        @endif
        <h1 class="title">
          {{ the_title() }}
        </h1>
        <h2 class="subtitle">
          Explore the wonders of The Heights Lower School.
        </h2>
      </div>
    </div>

</section>

@if ($isChild || $isParent)
  <section class="hs-nav-tabs">
    <div class="container">
      <div class="tabs">
        @php
        if( $isChild && ! $isParent ) {
          wp_nav_menu( array(
            'menu' => 'primary',
            'start_in' => $parent,
            'container' => false,
            'walker' => new Child_Walker_Nav_Menu(),
            'depth' => 1
          ) );
        } elseif( $isParent ) {
          wp_nav_menu( array(
            'menu' => 'primary',
            'start_in' => get_the_ID(),
            'container' => false,
            'depth' => 1
          ) );
        }
        @endphp
      </div>
    </div>
  </section>
@endif
