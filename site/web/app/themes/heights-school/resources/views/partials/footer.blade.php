{{-- <footer class="content-info">
  <div class="container">
    @php dynamic_sidebar('sidebar-footer') @endphp
  </div>
</footer> --}}

<footer class="footer">
  <div class="container content">
    <div class="columns">
      <div class="column is-hs-footer-left">
        @php
          dynamic_sidebar( 'footer-left' )
        @endphp
      </div>
      <div class="column is-hs-footer-right">
        @php
          dynamic_sidebar( 'footer-right' )
        @endphp
      </div>
    </div>
  </div>
</footer>
