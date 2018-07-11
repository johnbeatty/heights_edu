@if ( have_rows( 'column' ) )
  <div class="section">
    <div class="container">
      <div class="columns">
        @while ( have_rows('column') ) @php the_row() @endphp
          <div class="column has-text-centered">
            <i class="fa {{ get_sub_field('icon') }}"></i>
            <div>
              {{ get_sub_field('content') }}
            </div>
          </div>
        @endwhile
      </div>
    </div>
  </div>
@endif
