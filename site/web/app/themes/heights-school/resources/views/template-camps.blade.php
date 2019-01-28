{{--
  Template Name: [Browse] Summer Camps
--}}

@extends('layouts.flex')

@php
  $parentData = App\hs_parent_info();
@endphp

{{-- [Move to helper plugin] Logic for getting weeks --}}
@php
  $year = 2019;
  $utime = date(strtotime(sprintf('first monday %s-6', $year)));
  $date = date("m/d/Y h:i:s A T",$utime);
  $date = new DateTimeImmutable($date);
  $endDate = new DateTimeImmutable(sprintf('%s-9-1', $year));
  $weeks = [];
  while( $date < $endDate ){
    array_push($weeks, [
      'week' => $date,
      'camps' => [],
    ]);
    $date = $date->add(new DateInterval('P7D'));
  }
  $allCamps = new WP_Query(
    array(
      'post_type' => 'camp',
      'posts_per_page' => -1,
    )
  );
  if ( $allCamps->have_posts() ) {
    while ( $allCamps->have_posts() ) {
      $allCamps->the_post();
      $campData = hs_get_camp_info();
      foreach( $campData['weeks'] as $campWeek ){
        $dWeek = new DateTimeImmutable($campWeek);
        foreach( $weeks as $weekKey=>$week ){
          if( ($week['week'] <= $dWeek) && ($dWeek <= $week['week']->add(new DateInterval('P5D'))) ) {
            array_push( $weeks[$weekKey]['camps'], $campData );
            break;
          }
        }
      }
    }
  }
@endphp

@while(have_posts()) @php the_post() @endphp
  @section('hero')
    @include('partials.components.title-banner', [
      'crumb' => ['url' => $parentData['parentUrl'], 'title' => $parentData['parentTitle']],
    ])
  @endsection

  @section('content-flex')
    @component('partials.bulma.section-container-columns')
      @slot('content')
        <div class="column is-one-quarter">
          <div class="hs-course-form hs-sticky-sidebar">
            <h3>Search for camps:</h3>
            <input id="filter" class="input" type="text" placeholder="Search for camp...">
            <h3>Browse by Week:</h3>
            <div class="select is-fullwidth">
              <select id="week-select">
                <option value="all">All Weeks</option>
                @foreach ($weeks as $week)
                  @if ( ! empty($week['camps']) )
                    <option value="{{$week['week']->format('mdy')}}">@php echo $week['week']->format('F j, Y') @endphp</option>
                  @endif
                @endforeach
              </select>
            </div>
          </div>
        </div>
        <div class="column is-three-quarters">
          @foreach ($weeks as $week)
            @if ( ! empty($week['camps']) )
              <h3 class="hs-camp-week-title" data-filter-week="{{$week['week']->format('mdy')}}">@php echo $week['week']->format('F j, Y') @endphp</h3>
              <ul class="alm-listing">
                <div class="alm-reveal">
                  @foreach ($week['camps'] as $camp)
                    <li class="hs-repeater-course-item is-borderless" data-filterable="true" data-camp-title="{{ strtolower($camp['title']) }}">
                      <a href="{{ $camp['url'] }}">
                        <div class="hs-repeater-course-id is-hidden-mobile">
                          <div class="hs-repeater-id">
                            <span>@php echo strtoupper( $week['week']->format('M') ) @endphp</span>
                            <span>@php echo $week['week']->format('d') @endphp</span>
                          </div>
                        </div>
                      </a>
                      <div class="hs-repeater-course-info">
                        @php $rangeType = ( $camp['range_type'] == 'age' ? 'Ages:' : 'Grades:' ) @endphp
                        <span class="department">{{ $rangeType }} {{ $camp['range'][0] . '-' . $camp['range'][1]}} | {{ $camp['time'] }}</span>
                        <h2 class="course_name has-text-weight-light"><a href="{{ $camp['url'] }}">@php echo $camp['title'] @endphp</a></h2>
                        @if ( count($camp['packages']) > 1 )
                          <span>Price: ${{ reset($camp['packages'])[0] }}-${{ end($camp['packages'])[0] }}</span>
                        @else
                          <span>Price: ${{ reset($camp['packages'])[0] }}</span>
                        @endif
                      </div>
                    </li>
                  @endforeach
                </div>
              </ul>
            @endif
          @endforeach
        </div>{{-- is-three-quarters --}}
      @endslot
    @endcomponent
  @endsection
@endwhile
