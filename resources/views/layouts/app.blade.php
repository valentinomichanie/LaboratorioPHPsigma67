<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>@yield('titulo', 'Laboratorio')</title>
</head>
<body>

@include('partials.header')

@yield('contenido')

@include('partials.footer')

</body>
</html>
