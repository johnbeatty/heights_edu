@extends('layouts.flex')

@php
  $parentData = App\hs_parent_info();
@endphp

@section('hero')
  @include('partials.components.title-banner', [
    'heading' => App::title(),
  ])
@endsection

@section('content-flex')
  @component('partials.bulma.section-container-columns')
    @slot('content')
      <div class="column is-two-thirds">
        @php echo do_shortcode('[ajax_load_more repeater="template_6" post_type="post" button_label="Older News" button_loading_label="Loading News..."]'); @endphp
      </div>
      <div class="column is-one-third">
        @include('partials.components.sidebar', [
          'sidebars' => ['about'],
        ])
      </div>
    @endslot
  @endcomponent
@endsection
