{{-- Contoh halaman: komponen kit + validasi Laravel. Hapus bila tidak perlu. --}}
@extends('layouts.ugm')
@section('title', 'Contoh Komponen')
@section('content')
	<h1>Contoh Komponen</h1>

	@if (session('status'))
		<div class="ugm-alert ugm-alert--sukses" role="status"><strong>Berhasil</strong> {{ session('status') }}</div>
	@endif
	@if ($errors->any())
		<div class="ugm-alert ugm-alert--galat" role="alert"><strong>Gagal</strong> Periksa isian yang ditandai.</div>
	@endif

	<form method="post" action="{{ url('/ugm-contoh') }}" novalidate>
		@csrf
		<div class="ugm-field @error('nama') ugm-field--galat @enderror">
			<label for="nama">Nama lengkap</label>
			<input id="nama" name="nama" value="{{ old('nama') }}" autocomplete="name" @error('nama') aria-invalid="true" aria-describedby="nama-galat" @enderror>
			@error('nama')<p class="ugm-field__error" id="nama-galat">{{ $message }}</p>@enderror
		</div>
		<div class="ugm-field @error('email') ugm-field--galat @enderror">
			<label for="email">Email UGM</label>
			<input id="email" name="email" type="email" value="{{ old('email') }}" @error('email') aria-invalid="true" aria-describedby="email-galat" @enderror>
			@error('email')<p class="ugm-field__error" id="email-galat">{{ $message }}</p>@enderror
		</div>
		<button class="ugm-btn" type="submit">Kirim</button>
	</form>

	<h2>Tabel</h2>
	<div class="ugm-table-wrap" tabindex="0" role="region" aria-label="Tabel contoh">
		<table class="ugm-table">
			<thead><tr><th scope="col">No.</th><th scope="col">Nama</th><th scope="col">Unit</th></tr></thead>
			<tbody><tr><td>1</td><td>Contoh Satu</td><td>Fakultas A</td></tr><tr><td>2</td><td>Contoh Dua</td><td>Fakultas B</td></tr></tbody>
		</table>
	</div>
@endsection
