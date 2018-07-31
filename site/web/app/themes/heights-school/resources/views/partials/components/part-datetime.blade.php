@isset($datetimes)
  <div class="hs-date-times">
    @foreach ($datetimes as $date)
      @php $date = strtotime($date) @endphp
      @if ( $date < strtotime('now') )
        @continue
      @endif
      <div class="hs-date-time has-text-white">
        <div class="day">
          <span>{{ date('M', $date) }}</span>
          <span>{{ date('d', $date) }}</span>
        </div>
        <span class="time">{{ date('g:iA', $date) }}</span>
      </div>
    @endforeach
  </div>
@endisset

@isset($datetime)
  <div class="hs-date-times">
    @php $datetime = strtotime($datetime) @endphp
    @if ( $datetime < strtotime('now') )
      <div class="hs-date-time has-text-white">
        <div class="day">
          <span>{{ date('M', $datetime) }}</span>
          <span>{{ date('d', $datetime) }}</span>
        </div>
        <span class="time">{{ date('g:iA', $datetime) }}</span>
      </div>
    @endif
  </div>
@endisset
