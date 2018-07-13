<div class="section @isset( $section_class ) {{ $section_class }} @endisset">
  <div class="container @isset( $container_class ) {{ $container_class }} @endisset">
    <div class="columns @isset( $columns_class ) {{ $columns_class }} @endisset">
      {{ $content }}
    </div>{{-- columns --}}
  </div>{{-- container --}}
</div>{{-- section --}}
