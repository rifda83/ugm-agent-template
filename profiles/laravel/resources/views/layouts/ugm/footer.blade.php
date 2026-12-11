{{-- Footer UGM (pola search.ugm.ac.id, latar biru): identitas unit + kolom tautan + bilah bawah. Isi dari config/ugm.php. --}}
<footer class="ugm-footer">
	<div class="ugm-container ugm-footer__grid">
		<div>
			<a class="ugm-footer__logo" href="https://ugm.ac.id">
				<img src="{{ asset('ugm/img/logo-horizontal-stackup-putih.svg') }}" alt="Universitas Gadjah Mada" width="210" height="61">
			</a>
			<p class="ugm-footer__unit">{{ config('ugm.unit') }}</p>
			<address>
				@foreach (config('ugm.alamat', []) as $baris)<p>{{ $baris }}</p>@endforeach
				@if (config('ugm.email') || config('ugm.telepon'))
				<ul class="ugm-footer__kontak">
					@if (config('ugm.email'))<li class="ugm-ikon-email"><span class="ugm-sr-only">Email:</span> <a href="mailto:{{ config('ugm.email') }}">{{ config('ugm.email') }}</a></li>@endif
					@if (config('ugm.telepon'))<li class="ugm-ikon-telepon"><span class="ugm-sr-only">Telepon:</span> {{ config('ugm.telepon') }}</li>@endif
				</ul>
				@endif
			</address>
		</div>
		@foreach (config('ugm.footer_kolom', []) as $judul => $tautan)
		<div>
			<h2 class="ugm-footer__judul">{{ $judul }}</h2>
			<ul>
				@foreach ($tautan as $label => $url)<li><a href="{{ $url }}">{{ $label }}</a></li>@endforeach
			</ul>
		</div>
		@endforeach
	</div>
	<div class="ugm-footer__bawah">
		<div class="ugm-container">
			<p>© {{ date('Y') }} Universitas Gadjah Mada</p>
			<ul>
				@foreach (config('ugm.footer_bawah', []) as $label => $url)<li><a href="{{ $url }}">{{ $label }}</a></li>@endforeach
			</ul>
		</div>
	</div>
</footer>
<script src="{{ asset('ugm/js/ugm.js') }}"></script>
