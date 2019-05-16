@php
  $forumId = get_sub_field('id') ? get_sub_field('id') : false;
  $forumClass = 'hs-forum-card-id';
  if (! $forumId ) {
    $forumType = get_sub_field('type');
    $forumClass = 'hs-forum-card-' . $forumType;
  } else {
    $forumType = 'id';
  }
  $buttonText = get_sub_field('button_text');
@endphp

<div class="card hs-post-card hs-forum-card-api" data-forum-type="{{$forumType}}" data-forum-post-id="{{$forumId}}">
  <div class="card-image">
    <div class="hs-card-image has-background-cover is-hidden" style="background-image:url({{ wp_get_attachment_image_src( get_sub_field('image'), 'medium' )[0] }});">
    </div>
  </div>
  <div class="card-content">
    <div class="content">
      <small><span class="hs-forum-type"></span></small>
      <h3 class="hs-forum-card-title"></h3>
      <p class="hs-forum-card-description"></p>
    </div>
    <div style="padding:1rem;" class="hs-forum-card-loading is-flex is-centered is-flex-column">
      <div class="lds-ripple"><div></div></div>
      <p class="has-text-centered">
        Loading post from The Heights Forum...
      </p>
    </div>
  </div>
  <footer class="card-footer">
    <a href="#" class="card-footer-item">{{ $buttonText }}</a>
  </footer>
</div>
