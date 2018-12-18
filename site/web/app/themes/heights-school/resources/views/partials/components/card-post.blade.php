@php
  $id = get_sub_field('post');
  $image = get_the_post_thumbnail_url($id, 'large');
  $title = get_the_title($id);
  $link = get_the_permalink($id);
  $description = get_sub_field('description');
@endphp
<div class="card hs-post-card">
  <div class="card-image">
    <div class="hs-card-image has-background-cover" style="background-image:url({{ $image }});">
    </div>
  </div>
  <div class="card-content">
    <div class="content">
      <h3>@php echo $title @endphp</h3>
      <p>@php echo $description @endphp</p>
    </div>
  </div>
  <footer class="card-footer">
    <a href="{{ $link }}" class="card-footer-item">Read On</a>
  </footer>
</div>
