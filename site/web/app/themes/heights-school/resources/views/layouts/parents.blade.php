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
              <aside class="menu has-padding-1">
                <p class="menu-label">
                  Information
                </p>
                <ul class="menu-list">
                  <li><a>School Supplies</a></li>
                  <li><a>Summer Assignments</a></li>
                  <li><a>Summer Reading</a></li>
                  <li><a>Students Handbook</a></li>
                  <li><a>FAQs</a></li>
                  <li><a>Immunization Forms</a></li>
                </ul>
                <p class="menu-label">
                  Events and Enrichment
                </p>
                <ul class="menu-list">
                  <li><a>School Events</a></li>
                  <li><a>Lecture Series</a></li>
                  <li><a>Parents Association</a></li>
                  <li><a>Recommended Reading</a></li>
                </ul>
                <p class="menu-label">
                  Financial
                </p>
                <ul class="menu-list">
                  <li><a>Enrollment</a></li>
                  <li><a>Lunch Plan</a></li>
                  <li><a>After School Activity Buses</a></li>
                </ul>
              </aside>
            </div>

            <div class="column is-9">
              <div class="hs-parents-search">
                <i class="fa fa-search"></i>
                <input placeholder="Search Parent Resources..." />
                <div class="search-go">
                  <i class="fa fa-arrow-right"></i>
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
