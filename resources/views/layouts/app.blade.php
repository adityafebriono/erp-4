<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Styles -->
    <link rel="icon" href="{!! asset('images/favicon.ico') !!}"/>
	<link href="{{ mix('/css/app.css') }}" rel="stylesheet">
	<link href="{{ asset ('/css/custom.css') }}" rel="stylesheet">

	@yield('css')

</head>

<body class="app">

    @if(config('app.debug') == 'true')
        <div class="triangle-left"></div>
        <span class="demo">DEMO</span>
    @endif


    <div class="row">
        <!-- #Left Sidebar ==================== -->

        <!-- #Main ============================ -->
        <div class="container-fluid">

            <!-- ### $Topbar ### -->
            @include('layouts.partials.topbar')

            <!-- ### $App Screen Content ### -->
            <main class='main-content' style="background-color:#{{ Auth::user()->background != NULL ? Auth::user()->background : 'e6edf5'}}">
                <div id='mainContent'>
                    <div class="container-fluid">
                        <h4 class="c-grey-900 mT-10">@yield('page-header')</h4>
                        <div aria-label="breadcrumb">@yield('breadcrumbs')</div>
						@include('layouts.partials.messages')
						@yield('content')
                    </div>
                </div>
            </main>

            <!-- ### $App Screen Footer ### -->
            <footer class="bdT ta-c p-30 lh-0 fsz-sm c-grey-600">
                <span>Copyright © 2022
                    <a href="{{ config('app.url') }}" >{{ config('app.copyright') }}</a>. All rights reserved.</span>
            </footer>
        </div>
    </div>

    <script src="{{ mix('/js/app.js') }}"></script>
    <script src="{{ asset('/js/index.js') }}"></script>

    @yield('js')

</body>

</html>
