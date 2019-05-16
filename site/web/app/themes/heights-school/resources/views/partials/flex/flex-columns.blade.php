@php
  $colClass = get_sub_field('column_size');
  $rowReverse = get_sub_field('reverse') ? 'hs-row-reverse' : '';
  if( get_sub_field('heights_red') ){
    $red = 'is-primary-bg';
  } else {
    $red = null;
  }
  $i = 0;
@endphp

@if ( have_rows( 'column_content' ) )
  <div class="section {{ $red }}">
    <div class="container">
      <div class="columns {{ $rowReverse }}">
        @while ( have_rows('column_content') ) @php the_row() @endphp
          @php
            if( $i != 0 ){
              $colClass = '';
            }
            $content = get_sub_field('content_type');
          @endphp
          <div class="column {{ $colClass }}">
            @if ($content == 'text')
              <div class="content">
                @php the_sub_field('text') @endphp
              </div>
            @elseif ($content == 'video')
              <div class="embed-container">
                <iframe src="{{ get_sub_field('video') }}" width="640" height="360" frameborder="0" allowfullscreen></iframe>
              </div>
            @elseif ($content == 'image')
              <img src="{{ wp_get_attachment_image_src(get_sub_field('image'), 'large')[0] }}" class="has-shadow-1" />
            @endif
            @php $i++ @endphp
          </div>
        @endwhile
      </div>
    </div>
  </div>
@endif
