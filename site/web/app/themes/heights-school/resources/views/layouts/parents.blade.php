<!doctype html>
<html @php language_attributes() @endphp>
  @include('partials.head')
  <body @php body_class() @endphp>
    @php do_action('get_header') @endphp
    @include('partials.header')
    <div class="wrap" role="document">
      <section class="section has-comp-padding">
        <div class="columns">

          <div class="column is-one-quarter">

            <div class="hs-parents-announcement">
              <h2>Announcement:</h2>
              <hr />
              <p>March 15, 2018</p>
              <p>
              This is the announcement to parents.
              Hello world. The music palace will be
              completed one day.
              </p>
            </div>

            <div class="hs-parents-news">
              <h2>News:</h2>
              <hr />
              <p>March 16, 2018</p>
              <p>
              This is the news. Hello World. The Heights
              won first place at the thing.
              </p>
              <a>Read More</a> <i class="fa fa-angle-right"></i>
              <hr />
              <p>March 15, 2018</p>
              <p>
              This is the news. Hello World. The Heights
              won first place at the other thing.
              </p>
              <a>Read More</a> <i class="fa fa-angle-right"></i>
            </div>

            <nav class="hs-parents-navigation">
              <h2>Information</h2>
              <ul>
                <li>School Supplies</li>
                <li>Summer Assignments</li>
                <li>Summer Reading</li>
                <li>Student Handbook</li>
                <li>Parent FAQs</li>
                <li>Immunization Forms</li>
                <li>Athletic Release Forms</li>
                <li>Snow Days</li>
                <li>Transcript Requests</li>
              </ul>
            </nav>
          </div>

          <div class="column is-three-quarters">
            <p>
            Content
            </p>
          </div>

        </div>
      </section>
    </div>
    @php do_action('get_footer') @endphp
    @include('partials.footer')
    @php wp_footer() @endphp
  </body>
</html>
