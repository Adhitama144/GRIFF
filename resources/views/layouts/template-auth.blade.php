<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Evote - @yield('title')</title>
    @include('layouts.script_js_css')
</head>

<body class="bg-gradient-primary">
    <div class="container">
        @yield('content')
    </div>
</body>

</html>