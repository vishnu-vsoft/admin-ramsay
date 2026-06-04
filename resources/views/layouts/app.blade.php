<!doctype html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title> @yield('page-title') </title>

    <link rel="apple-touch-icon" sizes="57x57" href="/favicons/apple-icon-57x57.png">
    <link rel="apple-touch-icon" sizes="60x60" href="/favicons/apple-icon-60x60.png">
    <link rel="apple-touch-icon" sizes="72x72" href="/favicons/apple-icon-72x72.png">
    <link rel="apple-touch-icon" sizes="76x76" href="/favicons/apple-icon-76x76.png">
    <link rel="apple-touch-icon" sizes="114x114" href="/favicons/apple-icon-114x114.png">
    <link rel="apple-touch-icon" sizes="120x120" href="/favicons/apple-icon-120x120.png">
    <link rel="apple-touch-icon" sizes="144x144" href="/favicons/apple-icon-144x144.png">
    <link rel="apple-touch-icon" sizes="152x152" href="/favicons/apple-icon-152x152.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/favicons/apple-icon-180x180.png">
    <link rel="icon" type="image/png" sizes="192x192"  href="/favicons/android-icon-192x192.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicons/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="96x96" href="/favicons/favicon-96x96.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicons/favicon-16x16.png">
    <link rel="manifest" href="/favicons/manifest.json">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="msapplication-TileImage" content="/favicons/ms-icon-144x144.png">
    <meta name="theme-color" content="#ffffff">
    <meta name="application-name" content=""/>


    {!! HTML::style("https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css") !!}
    {!! HTML::style('/css/vendor/bootstrap-float-label.min.css') !!}
    {!! HTML::style('css/main.css') !!}
    {!! HTML::style('css/dore.light.blueyale.min.css') !!}
    {!! HTML::style('font/iconsmind-s/css/iconsminds.css') !!}
    {!! HTML::style('font/simple-line-icons/css/simple-line-icons.css') !!}
    {!! HTML::style('css/dore.light.blueyale.min.css') !!}
    {!! HTML::style('css/vendor/perfect-scrollbar.css') !!}
    {!! HTML::style('css/vendor/quill.snow.css') !!}
    {!! HTML::style('css/vendor/quill.bubble.css') !!}
    {!! HTML::style('css/vendor/select2.min.css') !!}
    {!! HTML::style('css/vendor/select2-bootstrap.min.css') !!}
    {!! HTML::style('css/vendor/dropzone.min.css') !!}
    {!! HTML::style('css/vendor/bootstrap-datepicker3.min.css') !!}
    {!! HTML::style('css/vendor/component-custom-switch.min.css') !!}
    {!! HTML::style('css/vendor/smart_wizard.min.css') !!}
    {{-- jQuery loads via vendor.js at end of body (avoid loading two jQuery versions) --}}

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">

<style>
    .note-editor.note-airframe .note-editing-area .note-editable, .note-editor.note-frame .note-editing-area .note-editable {
        padding: 10px;
        overflow: auto;
        word-wrap: break-word;
        background: #fff !important;
    }
</style>
    @yield('styles')

    @hook('app:styles')
</head>
<body id="app-container" class="menu-default">
    @include('partials.navbar')
    @include('partials.sidebar.main')

    <main class="default-transition">
        <div class="container-fluid ">
            <div class="row">
                <div class="content-page" style="width: 100%">
                        @yield('content')
                </div>
            </div>
        </div>
    </main>


    <script src="{{ url(mix('assets/js/vendor.js')) }}"></script>
    <script src="{{ url('assets/js/as/app.js') }}"></script>
    <script src="{{ url("js/vendor/ckeditor5-build-classic/ckeditor.js") }}"></script>
    <script src="{{ url("js/vendor/perfect-scrollbar.min.js") }}"></script>
    <script src="{{ url("js/vendor/select2.full.js") }}"></script>
    <script src="{{ url("js/vendor/dropzone.min.js") }}"></script>
    {{-- bootstrap-datepicker is already bundled in vendor.js --}}
    <script src="{{ url("js/vendor/jquery.smartWizard.min.js") }}"></script>


    {{-- DORE SCRIPTS --}}

    <script src="/js/dore.script.js"></script>
    <script async defer src="https://maps.google.com/maps/api/js?sensor=false&libraries=places&key=AIzaSyAHUdAPQxPuUCVtf47siqKkruTavMu8mT4"></script>
    <script src="/js/locationpicker.jquery.js"></script>
    <script src="/js/jquery.dirrty.js"></script>

    <script src="/js/scripts.js"></script>
    {!! HTML::script('js/scripts.single.theme.js') !!}
    <script src="{{ url('js/app-overlay-fix.js') }}"></script>

    @yield('scripts')

    @hook('app:scripts')
</body>
</html>
