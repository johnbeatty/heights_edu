@if (get_sub_field('header'))
  <h2 class="is-size-3 is-hs-font">{{get_sub_field('header')}}</h2>
@endif
<div class="columns is-wrap hs-table-cells">
  @if (have_rows('cells'))
    @while (have_rows('cells')) @php the_row() @endphp
      @php $width = get_sub_field('full_width') ? 'is-12' : 'is-6' @endphp
      <div class="column {{$width}} content hs-cells-container is-marginless">
        <h3 class="is-size-5 hs-cell-title has-text-weight-bold is-marginless has-text-white">{{get_sub_field('header')}}</h3>
        <div class="hs-cell-content">
          @php echo get_sub_field('content') @endphp
        </div>
      </div>
    @endwhile
  @endif
</div>
