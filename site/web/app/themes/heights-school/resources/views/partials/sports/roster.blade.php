<div id="hs-sports-roster" class="hs-sports-roster is-hidden">

  <img src="{{ get_field('team_photo') }}" />

  <table class="table">
    <thead>
      <tr>
        <th>Name</th>
        <th>No.</th>
        <th>Position</th>
        <th>Year</th>
      </tr>
    </thead>
    <tbody>
      @if (have_rows('roster'))
        @while (have_rows('roster')) @php the_row() @endphp
          <tr>
            <td>{{ get_sub_field('name') }}</td>
            <td>{{ get_sub_field('number') }}</td>
            <td>{{ get_sub_field('position') }}</td>
            <td>{{ get_sub_field('grade') }}</td>
          </tr>
        @endwhile
      @endif
    </tbody>
  </table>
</div>
