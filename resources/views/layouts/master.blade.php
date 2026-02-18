<!DOCTYPE html>
<html>

<head>
    <title>SenseForce - @yield('title')</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Header Stylesheets --}}
    @include('layouts.partials.head')
    @yield('style')
</head>

<body>

    <div id="pcoded" class="pcoded">
        <div class="pcoded-overlay-box"></div>
        <div class="pcoded-container navbar-wrapper">

            {{-- Header / Topbar --}}
            @include('layouts.partials.header')

            <div class="pcoded-main-container">
                <div class="pcoded-wrapper">

                    {{-- Sidebar --}}
                    @include('layouts.partials.sidebar')

                    {{-- Main Content --}}
                    <div class="pcoded-content">
                        <div class="pcoded-inner-content">
                            <div class="main-body">
                                <div class="page-wrapper">
                                    @yield('content')
                                </div>
                                {{-- <div id="styleSelector"></div> --}}
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Footer (optional) --}}
            {{-- @include('layouts.partials.footer') --}}
        </div>
    </div>

    {{-- Footer Scripts --}}
    @include('layouts.partials.footer-links')

    {{-- Page Specific Scripts --}}
    @yield('scripts')

</body>

</html>