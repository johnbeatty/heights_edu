<div id="hs-sports-about" class="hs-sports-about is-hidden">
  @if (get_field('team_photo'))
    <img src="{{ get_field('team_photo') }}" />
  @endif
  <div class="content">
    @php echo get_field('about_the_team') @endphp
  </div>
</div>
