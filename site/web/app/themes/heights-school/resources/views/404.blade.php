@extends('layouts.flex')
{{-- @php
  $text = 'The glory of God is a Man Fully Alive.';
  $author = 'St. Iranaeus';
  if (function_exists('hs_get_404_quote')) {
    $quote = hs_get_404_quote();
    if ($quote !== false) {
      $text = $quote[0];
      $author = $quote[1];
    }
  }
@endphp --}}

@section('hero')
  <section class="hero is-primary has-background-cover has-comp-padding">
    <div class="hero-body">
      <div class="container">
        <div class="hs-404-quote">
          <h1 class="hs-blockquote is-marginless has-text-white" id="hs-404-quote"></h1>
          <h2 class="hs-blockquote-cite is-marginless has-text-white" id="hs-404-quote-author"></h2>
        </div>
      </div>
    </div>
  </section>
@endsection

@section('content-flex')
  <div class="container">
    <div class="section">
      <h1>
        Sorry, the page could not be found!
      </h1>
      <p>
        You can use the search bar below to try to find what you are looking for.
      </p>
      @php echo get_search_form() @endphp
    </div>
  </div>
@endsection
