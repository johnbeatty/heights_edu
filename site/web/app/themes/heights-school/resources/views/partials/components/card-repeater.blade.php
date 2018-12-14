<div class="card hs-post-card">
  <div class="card-image">
    <div class="hs-card-image has-background-cover" style="background-image:url({{ wp_get_attachment_image_src( get_sub_field('image'), 'medium' )[0] }});">
    </div>
  </div>
  <div class="card-content">
    <div class="content">
      {{-- <small>January 1, 2018</small> --}}
      <h3>{{ get_sub_field('title') }}</h3>
      <p>{{ get_sub_field('description') }}</p>
    </div>
  </div>
  @if (have_rows('buttons'))
    <footer class="card-footer">
      @while (have_rows('buttons')) @php the_row() @endphp
        <a href="{{ get_sub_field('button_link')}}" class="card-footer-item">{{ get_sub_field('button_text') }}</a>
      @endwhile
    </footer>
  @endif
</div>
