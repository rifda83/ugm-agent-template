{{-- <head> bersama layout UGM. $vite = true bila proyek memakai Vite/Tailwind (kit dimuat sesudahnya agar menang atas preflight). --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@hasSection('title')@yield('title') · @endif{{ config('app.name') }} · Universitas Gadjah Mada</title>
{{-- shortcut: Albert Sans/Open Sans dari Google Fonts; host sendiri bila aplikasi tidak boleh memanggil CDN eksternal --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Albert+Sans:wght@400;600&family=Open+Sans:wght@600&display=swap">
@if ($vite ?? false)
	@vite(['resources/css/app.css', 'resources/js/app.js'])
@endif
<link rel="stylesheet" href="{{ asset('ugm/css/tokens.css') }}">
<link rel="stylesheet" href="{{ asset('ugm/css/fonts.css') }}">
<link rel="stylesheet" href="{{ asset('ugm/css/ugm.css') }}">
