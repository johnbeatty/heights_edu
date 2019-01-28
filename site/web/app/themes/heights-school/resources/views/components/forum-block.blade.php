<div class="hero" style="background: #fff;">
  <div class="hero-body">
    <div id="hs-forum-section-loading" class="is-flex-column is-centered">
      <div class="lds-ripple"><div></div><div></div></div>
      <h3 class="is-marginless">Loading posts from The Heights Forum...</h3>
    </div>
    <div id="hs-forum-section" class="is-hidden" data-forum="{{ get_field('forum_api_endpoint') }}">
      <h1 class="has-text-centered hs-fp-section-title">From the Forum</h1>
      <div class="container">
        <div class="columns is-flex-start">
          @foreach (range(0, 3) as $num)
            <div class="column">
              <div class="card hs-post-card" id="hs-forum-card-{{ $num }}">
                <div class="card-image">
                  <div class="hs-card-image has-background-cover">
                  </div>
                </div>
                <div class="card-content">
                  <div class="content">
                    <small>January 1, 2019</small>
                    <h3>Forum Post Title</h3>
                  </div>
                </div>
                <footer class="card-footer">
                  <a href="" class="card-footer-item">Read On</a>
                </footer>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>
