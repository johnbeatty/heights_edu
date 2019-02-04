@php
  $type = get_post_type();
  $typeObj = get_post_type_object( $type );
  $label = $typeObj->labels->singular_name;
  $hide_authors = array(
    'page',
    'post',
    'production'
  );
  // var_dump($typeObj);
@endphp

<article class="content is-marginless">
  <header>
    <p class="is-marginless">{{ $label }} @if( ! in_array( $type, $hide_authors ) ) | @php coauthors_posts_links() @endphp @endif</p>
    <h2 class="entry-title is-size-5 is-marginless"><a href="{{ get_permalink() }}">{{ get_the_title() }}</a></h2>
  </header>
  {{-- <div class="entry-summary">
  </div> --}}
</article>
<hr />
