{{-- Layout Breeze (pengguna login) versi UGM. Menggantikan layouts/app.blade.php + navigation.blade.php bawaan Breeze. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
	@include('layouts.ugm.head', ['vite' => true])
</head>
<body class="antialiased">
<a class="ugm-skip" href="#konten">Lompat ke konten</a>
<header class="ugm-header">
	<div class="ugm-container ugm-header__bar">
		@include('layouts.ugm.brand')
		<div class="ugm-header__tools">
			<x-dropdown align="right" width="48">
				<x-slot name="trigger">
					<button class="inline-flex items-center gap-1 font-semibold text-white hover:text-ugm-kuning focus:outline-none">
						{{ Auth::user()->name }} <span aria-hidden="true">▾</span>
					</button>
				</x-slot>
				<x-slot name="content">
					<x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
					<form method="POST" action="{{ route('logout') }}">
						@csrf
						<x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</x-dropdown-link>
					</form>
				</x-slot>
			</x-dropdown>
		</div>
		<button class="ugm-nav-toggle" aria-expanded="false" aria-controls="ugm-nav">Menu</button>
	</div>
	<nav class="ugm-nav" id="ugm-nav" aria-label="Menu utama">
		<div class="ugm-container">
			<ul>
				<li><a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif>{{ __('Dashboard') }}</a></li>
				{{-- Akun: di layar lebar ada di dropdown header; di HP header tools disembunyikan, jadi tampil di menu --}}
				<li class="ugm-mobile-only"><a href="{{ route('profile.edit') }}" @if (request()->routeIs('profile.edit')) aria-current="page" @endif>{{ __('Profile') }}</a></li>
				<li class="ugm-mobile-only">
					<form method="POST" action="{{ route('logout') }}">
						@csrf
						<a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">{{ __('Log Out') }}</a>
					</form>
				</li>
			</ul>
		</div>
	</nav>
</header>

@isset($header)
	<div class="bg-white shadow">
		<div class="ugm-container py-6">{{ $header }}</div>
	</div>
@endisset

<main id="konten" class="ugm-main">
	{{ $slot }}
</main>

@include('layouts.ugm.footer')
</body>
</html>
