@php
$justify = get_sub_field('justify_content');
if ($justify != 'is-centered') {
  $justify = '';
}
@endphp
<div class="section @php if (get_sub_field('heights_red')) { echo 'is-primary-bg'; } @endphp">
  <div class="container">
    <div class="columns {{ $justify }}">
      <div class="column is-12 is-9-widescreen content">
        @php the_sub_field('content') @endphp
      </div>
    </div>
  </div>
</div>
