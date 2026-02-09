<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
</head>
<body>
    <h1>{Logo here}</h1>
    <hr>
        @include('Layout.nav-link')
    </hr>
    <h2>@yield('heading')</h2>
    <p>@yield('content')
    </p>
</body>
</html>