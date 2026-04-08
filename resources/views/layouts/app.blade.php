<!doctype html>
<html class="no-js" lang="en">

<head>
    @include('layouts.partials.header')
</head>

<body>
    <!--[if lte IE 9]>
        <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
    <![endif]-->

    @yield('content')

    @include('layouts.partials.footer')
</body>

</html>
