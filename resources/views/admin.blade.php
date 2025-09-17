<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title class="notranslate">@yield('title')</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    @include('layouts.partials.header-links')
</head>

<body>
    
    @include('layouts.partials.navbar')

    @yield('content')

    @include('layouts.partials.footer')
    @include('layouts.partials.footer-links')

</body>

</html>