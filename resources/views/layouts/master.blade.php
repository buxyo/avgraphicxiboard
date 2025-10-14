<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="ltr"
      data-nav-layout="vertical"
      data-vertical-style="default"
      data-page-style="modern"
      data-width="fullwidth"
      data-header-position="fixed"
      data-menu-position="fixed"
      loader="enable">

<head>

    <!-- Meta Data -->
    <meta charset="UTF-8">
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Intelboard - @yield('title', __('messages.dashboard'))</title>
    <meta name="Description" content="{{ __('messages.app_description') }}">
    <meta name="Author" content="Intelboard">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Title-->
    <title> Vyzor - Laravel Bootstrap 5 Premium Admin & Dashboard Template </title>

    <!-- Favicon -->
    <link rel="icon" href="{{asset('build/assets/images/brand-logos/favicon.ico')}}" type="image/x-icon">

    <!-- ICONS CSS -->
    <link href="{{asset('build/assets/icon-fonts/icons.css')}}" rel="stylesheet">
    <link href="{{asset('build/assets/custom.css')}}" rel="stylesheet">

    @include('layouts.components.styles')

    <!-- APP CSS & APP SCSS -->
    @vite(['resources/sass/app.scss'])

    @yield('styles')

    {{-- Theme setup script and jQuery removed from head --}}

</head>

<body class="">

<div class="progress-top-bar"></div>

<!-- Start::main-switcher -->
@include('layouts.components.switcher')
<!-- End::main-switcher -->

<!-- Loader -->
<div id="loader" >
    <img src="{{asset('build/assets/images/media/loader.svg')}}" alt="">
</div>
<!-- Loader -->

<div class="page">

    <!-- Start::main-header -->
    @include('layouts.components.main-header')
    <!-- End::main-header -->

    <!-- Start::main-sidebar -->
    @include('layouts.components.main-sidebar')
    <!-- End::main-sidebar -->

    <!-- Start::app-content -->
    <div class="main-content app-content">
        <div class="container-fluid page-container main-body-container">

            @yield('content')

        </div>
    </div>
    <!-- End::content  -->

    <!-- Start::main-footer -->
    @include('layouts.components.footer')
    <!-- End::main-footer -->

    <!-- Start::main-modal -->
    @include('layouts.components.modal')
    <!-- End::main-modal -->

    @yield('modals')

</div>

{{-- JQUERY FIX: Load jQuery first --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Main Theme Js: Load after DOM structure (for main.js to access the HTML elements) -->
<script src="{{asset('build/assets/main.js')}}"></script>

<!-- Scripts -->
@include('layouts.components.scripts')

<!-- Sticky JS -->
<script src="{{asset('build/assets/sticky.js')}}"></script>

<!-- Custom-Switcher JS -->
@vite('resources/assets/js/custom-switcher.js')

<!-- App JS-->
@vite('resources/js/app.js')

<!-- End Scripts -->

</body>

</html>
