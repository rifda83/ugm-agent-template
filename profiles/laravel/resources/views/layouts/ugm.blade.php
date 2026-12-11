{{-- Layout UGM tanpa Vite (dari kit/index.html). Pakai: @extends('layouts.ugm') + @section('content'). Opsional: @section('title'), @section('tools'). --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
	@include('layouts.ugm.head', ['vite' => $vite ?? false]) {{-- Vite/Tailwind: @extends('layouts.ugm', ['vite' => true]) --}}
	@stack('styles')
</head>
<body>
<a class="ugm-skip" href="#konten">Lompat ke konten</a>
<header class="ugm-header">
	<div class="ugm-container ugm-header__bar">
		@include('layouts.ugm.brand')
		@hasSection('tools')<div class="ugm-header__tools">@yield('tools')</div>@endif
		<button class="ugm-nav-toggle" aria-expanded="false" aria-controls="ugm-nav">Menu</button>
	</div>
	<nav class="ugm-nav" id="ugm-nav" aria-label="Menu utama">
		<div class="ugm-container">
			<ul>
				@foreach (config('ugm.menu', []) as $label => $href)
					<li><a href="{{ url($href) }}" @if (url()->current() === url($href)) aria-current="page" @endif>{{ $label }}</a></li>
				@endforeach
			</ul>
		</div>
	</nav>
</header>
<main id="konten" class="ugm-main">
	<div class="ugm-container">
		@yield('content')
	</div>
</main>
@include('layouts.ugm.footer')
@stack('scripts')
</body>
</html>
