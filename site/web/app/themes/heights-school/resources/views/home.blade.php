@extends('layouts.flex')

@php
  $parentData = App\hs_parent_info();
@endphp

@section('hero')
  @include('partials.components.title-banner', [
    'heading' => App::title(),
  ])
  @component('partials.components.nav-tabs-slot')
    @slot('list')
      <ul>
        <li class="is-active"><a>All News</a></li>
        <li><a>School Life</a></li>
        <li><a>Alumni</a></li>
      </ul>
    @endslot
  @endcomponent
@endsection

@section('content-flex')
  @component('partials.bulma.section-container-columns')
    @slot('content')
      <div class="column">
        @php echo do_shortcode('[ajax_load_more repeater="template_6" post_type="post" button_label="Older News" button_loading_label="Loading News..."]'); @endphp
      </div>
    @endslot
  @endcomponent
@endsection
