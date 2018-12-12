<!doctype html>
<html @php language_attributes() @endphp>
  @include('partials.head')
  <body @php body_class() @endphp>
    @php do_action('get_header') @endphp
    @include('partials.header')
    <div class="wrap" role="document">
      <div class="section is-paddingless">
        <div style="padding-top: 100px;" id="spacer">
        </div>
        <div class="container is-fluid">
          <div class="columns">
            <div class="column is-3">
              <div class="hs-parent-announcement has-shadow-1">
                <h2>Announcement:</h2>
                <hr />
                <span class="date">March 15, 2018</span>
                <span class="description">The varsity lacrosse game scheduled for Wednesday at Home will be postponed to Friday.</span>
              </div>
            </div>

            <div class="column is-9">
              <div class="columns is-wrap">
                <div class="column is-3">
                  @include('partials.components.card-repeater')
                </div>
                <div class="column is-3">
                  @include('partials.components.card-repeater')
                </div>
                <div class="column is-3">
                  @include('partials.components.card-repeater')
                </div>
                <div class="column is-3">
                  @include('partials.components.card-repeater')
                </div>
                <div class="column is-3">
                  @include('partials.components.card-repeater')
                </div>
                <div class="column is-3">
                  @include('partials.components.card-repeater')
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    @php do_action('get_footer') @endphp
    @include('partials.footer')
    @php wp_footer() @endphp
  </body>
</html>
