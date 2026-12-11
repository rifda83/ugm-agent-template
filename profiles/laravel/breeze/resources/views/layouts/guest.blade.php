{{-- Layout Breeze (login, daftar, reset sandi) versi UGM. Menggantikan layouts/guest.blade.php bawaan Breeze. --}}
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
	</div>
</header>

<main id="konten" class="ugm-main">
	<div class="ugm-container">
		<div class="w-full sm:max-w-md mx-auto px-6 py-6 bg-white shadow-md overflow-hidden sm:rounded-lg">
			{{ $slot }}
		</div>
	</div>
</main>

@include('layouts.ugm.footer')
</body>
</html>
