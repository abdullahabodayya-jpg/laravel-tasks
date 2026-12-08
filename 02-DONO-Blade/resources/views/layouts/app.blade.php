<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'DONO')</title>
  @yield('head')
  <link rel="stylesheet" href="{{ asset('assets/css/dono-demo.css') }}">
</head>
<body class="@yield('body_class')" data-theme="@yield('body_theme')">
  @yield('content')
  @yield('scripts')
  <script src="{{ asset('assets/js/dono-demo.js') }}" defer></script>
</body>
</html>
