<!DOCTYPE html>
<html lang="es">
<head>
    
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title')</title>
@vite(['resources/css/app.css', 'resources/css/style.css'])
</head>
<body>



<header>
    @include('_partials.nav')
    @yield('header')
</header>

    
<main>
    @yield('content')
    
</main>

@include('_partials.footer')
</body>
</html>