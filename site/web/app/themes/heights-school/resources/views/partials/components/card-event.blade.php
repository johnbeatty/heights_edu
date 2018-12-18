@php
  $id = get_sub_field('event');
  $image = get_the_post_thumbnail_url($id, 'large');
  $title = get_the_title($id);
  $link = get_the_permalink($id);
  $date = strtotime(get_field('date', $id));
  $description = get_sub_field('description');
@endphp
<div class="card hs-post-card">
  <div class="card-image">
    <div class="hs-card-image has-background-cover" style="background-image:url({{ $image }});">
    </div>
    <div class="hs-cal-date incard">
      <span class="cal-month">{{ date('M', $date) }}</span>
      <span class="cal-day">{{ date('d', $date) }}</span>
    </div>
  </div>
  <div class="card-content">
    <div class="content">
      <small>{{ date('F j, Y', $date) }}</small>
      <h3>@php echo $title @endphp</h3>
      <p>@php echo $description @endphp</p>
    </div>
  </div>
  <footer class="card-footer">
    <a href="{{ $link }}" class="card-footer-item">Learn More</a>
  </footer>
</div>
