<section class="hs-nav-tabs">
  <div class="container">
    @isset($col_class)
    <div class="columns">
      <div class="column {{ $col_class }}">
        @endisset
        <div class="tabs">
          {{ $list }}
        </div>
        @isset($col_class)
      </div>
    </div>
    @endisset
  </div>
</section>
