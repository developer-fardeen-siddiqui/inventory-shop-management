<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<meta name="csrf-token" content="{{ csrf_token() }}">

<title>@yield('title', 'Dashboard') | {{ config('app.name') }}</title>

@vite('resources/scss/admin/admin.scss')

@stack('styles')