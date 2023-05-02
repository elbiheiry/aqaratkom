@extends('admin.layout.base')
@push('stylesStack')
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
@endpush
@section('body')

    <body class="py-5">
        @include('admin.layout.components.success-notification')
        @include('admin.layout.components.mobile-menu')
        <div class="flex">
            <!-- BEGIN: Side Menu -->
            @include('admin.layout.components.side-bar')
            <!-- END: Side Menu -->
            <!-- BEGIN: Content -->
            <div class="content">
                @include('admin.layout.components.top-bar')
                @yield('content')
            </div>
            <!-- END: Content -->
        </div>

        {{-- @include('admin.layout.components.dark-mode-switcher') --}}
        {{-- @include('layout.components.main-color-switcher') --}}

        <!-- BEGIN: JS Assets-->
        {{-- <script src="https://developers.google.com/maps/documentation/javascript/examples/markerclusterer/markerclusterer.js">
        </script>
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBG7gNHAhDzgYmq4-EHvM4bqW1DNj2UCuk&libraries=places">
        </script> --}}
        <script src="{{ mix('dist/js/app.js') }}"></script>

        <script>
            axios.defaults.headers.common['X-CSRF-TOKEN'] = document.head.querySelector('meta[name="csrf-token"]').content;
        </script>
        <!-- END: JS Assets-->

        @yield('script')
        @stack('scriptsStack')
    </body>
@endsection
