`@extends('layouts.flex')

@section('hero')
  @include('partials.components.title-banner', [
    'heading' => App::title(),
  ])
@endsection

@section('content-flex')

  @component('partials.bulma.section-container-columns')
    @slot('content')
      <div class="column is-two-thirds">
        @if (!have_posts())
          <div class="alert alert-warning">
            {{ __('Sorry, no results were found.', 'sage') }}
          </div>
          {!! get_search_form(false) !!}
        @endif
        @while(have_posts()) @php the_post() @endphp
          @include('partials.content-search')
        @endwhile
        {!! get_the_posts_navigation() !!}
      </div>
    @endslot
  @endcomponent
@endsection
