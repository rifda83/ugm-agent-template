{{-- Logo UGM resmi (putih) + pemisah + nama aplikasi. Jangan ganti logo atau pakai lambang. --}}
<a class="ugm-header__logo" href="https://ugm.ac.id">
	<img src="{{ asset('ugm/img/logo-horizontal-stackup-putih.svg') }}" alt="Universitas Gadjah Mada" width="210" height="61">
</a>
<span class="ugm-header__divider" aria-hidden="true"></span>
<a class="ugm-header__title" href="{{ url('/') }}">{{ config('app.name') }}</a>
