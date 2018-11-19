@php
  $items = hs_get_coauthor_cpts($author)
@endphp
@if (! empty($items))
  <div class="content hs-sports-coach-container">
  @foreach ($items as $type => $elements)
    @if ($type == 'courses' && ! empty($elements))
      <span class="hs-coach-name is-marginless has-text-left">Upper School</span>
      <ul>
        @foreach ($elements as $title => $perma)
          <li>
            <a href="{{ $perma }}">@php echo $title @endphp</a>
          </li>
        @endforeach
      </ul>
    @elseif ($type == 'clubs' && ! empty($elements))
      <span class="hs-coach-name is-marginless has-text-left">Clubs</span>
      <ul>
        @foreach ($elements as $title => $perma)
          <li>
            <a href="{{ $perma }}">@php echo $title @endphp</a>
          </li>
        @endforeach
      </ul>
    @elseif ($type == 'sports' && ! empty($elements))
      <span class="hs-coach-name is-marginless has-text-left">Sports</span>
      <ul>
        @foreach ($elements as $title => $perma)
          <li>
            <a href="{{ $perma }}">@php echo $title @endphp</a>
          </li>
        @endforeach
      </ul>
    @endif
  @endforeach
  </div>
@endif
