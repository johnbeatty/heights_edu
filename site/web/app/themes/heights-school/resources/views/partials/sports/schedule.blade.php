<div id="hs-sports-schedule">
  <div class="content">
    @php the_field('announcement') @endphp
  </div>
  <div class="hs-sports-year-selector" data-feed="{{ get_field('gcal_feed') }}">
    <div class="control hs-sports-year-control">
      <div class="select">
        <select id="year-options">
          @php
            $curYear = get_field('current_year');
            $yearsShow = get_field('years_show');
            for ($i = 0; $i <= $yearsShow; $i++) {
              $firstYear = $curYear - $i;
              $nextYear = $firstYear + 1;
              $firstStr = strval($firstYear);
              $nextStr = strval($nextYear);
              $nextStr = substr($nextStr, -2);
              echo '<option>' . $firstStr . '-' . $nextStr . '</option>';
            }
          @endphp
        </select>
      </div>
    </div>
    @php
      $hide_record = 'is-hidden';
    @endphp
    <div class="hs-sports-record-container is-hidden">
      <span>Record this season:</span>
      <span id="hs-sports-record">0-0-0</span>
    </div>
  </div>
  <div class="hs-sport-schedule content">
  </div>
</div>
