@while (have_rows('panels')) @php the_row() @endphp
  <div class="hs-accordion-container">
    <div class="hs-accordion-head">
      <span>{{ get_sub_field('title') }}</span><i class="fa fa-angle-down"></i>
    </div>
    <div class="hs-accordion-body">
      @php the_sub_field('content') @endphp
    </div>
  </div>
@endwhile
