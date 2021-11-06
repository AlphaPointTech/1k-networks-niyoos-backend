<!DOCTYPE html>
<html lang="en">
<head>
    <title>@yield('title','Home') - 1K Kirana Bazaar</title>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="/favicon.ico" type="image/x-icon" />
    <link rel="icon" href="/favicon.ico" type="image/x-icon" />

    <!-- Vendor styles -->
    <link rel="stylesheet" href="/vendors/material-design-iconic-font/css/material-design-iconic-font.min.css">
    <link rel="stylesheet" href="/vendors/animate.css/animate.min.css">
    <link rel="stylesheet" href="/vendors/jquery-scrollbar/jquery.scrollbar.css">
    <link rel="stylesheet" href="/vendors/select2/css/select2.min.css">
    <link rel="stylesheet" href="{{URL::asset('assets/css/custom.css')}}">

    <!-- App styles -->
    <link rel="stylesheet" href="{{ mix('css/app.css','web') }}">
    @stack('styles')
</head>

<body data-ma-theme="blue-grey">
    <main class="main">
        <div class="page-loader">
            <div class="page-loader__spinner">
                <svg viewBox="25 25 50 50">
                    <circle cx="50" cy="50" r="20" fill="none" stroke-width="2" stroke-miterlimit="10" />
                </svg>
            </div>
        </div>

        @include('web.partials.header')
        @include('web.partials.sidebar')
        @include('web.partials.chat')
        <section class="content">
                @yield('content')
        </section>
        @include('web.partials.footer')
    </main>

    <!-- Older IE warning message -->
    <!--[if IE]>
                <div class="ie-warning">
                    <h1>Warning!!</h1>
                    <p>You are using an outdated version of Internet Explorer, please upgrade to any of the following web browsers to access this website.</p>

                    <div class="ie-warning__downloads">
                        <a href="http://www.google.com/chrome">
                            <img src="img/browsers/chrome.png" alt="">
                        </a>

                        <a href="https://www.mozilla.org/en-US/firefox/new">
                            <img src="img/browsers/firefox.png" alt="">
                        </a>

                        <a href="http://www.opera.com">
                            <img src="img/browsers/opera.png" alt="">
                        </a>

                        <a href="https://support.apple.com/downloads/safari">
                            <img src="img/browsers/safari.png" alt="">
                        </a>

                        <a href="https://www.microsoft.com/en-us/windows/microsoft-edge">
                            <img src="img/browsers/edge.png" alt="">
                        </a>

                        <a href="http://windows.microsoft.com/en-us/internet-explorer/download-ie">
                            <img src="img/browsers/ie.png" alt="">
                        </a>
                    </div>
                    <p>Sorry for the inconvenience!</p>
                </div>
            <![endif]-->

    <!-- Javascript -->
    <!-- Vendors -->
    <script src="/vendors/jquery/jquery.min.js"></script>
    <script src="/vendors/popper.js/popper.min.js"></script>
    <script src="/vendors/bootstrap/js/bootstrap.min.js"></script>
    <script src="/vendors/jquery-scrollbar/jquery.scrollbar.min.js"></script>
    <script src="/vendors/jquery-scrollLock/jquery-scrollLock.min.js"></script>
    <script src="/vendors/bootstrap-notify/bootstrap-notify.min.js"></script>
    <script src="/vendors/select2/js/select2.full.min.js"></script>

    <script type="text/javascript" src="{{mix('/js/theme.js','web')}}"></script>
    <script type="text/javascript" src="{{mix('/js/app.js','web')}}"></script>
    @stack('scripts')
</body>

</html>
