# Profil Laravel: layout UGM

Layout Blade dari `kit/`. Diuji pada **Laravel 13.46** (PHP 8, `php artisan serve`), 10 Des 2026: halaman contoh, validasi form galat/sukses, 1280 px dan 390 px, menu mobile. Diuji juga sebagai **aplikasi utuh yang dibangun agen dari template ini** (peminjaman ruang rapat: daftar ruang, formulir dengan cek bentrok jadwal, daftar peminjaman): axe 0 pelanggaran, 6 tes fitur lulus. Juga diuji dengan **Breeze 2.4 (Blade + Tailwind 3)**: daftar, masuk, dashboard, profil, keluar (desktop dan HP), dan dengan **Tailwind 4** bawaan Laravel 13 (tanpa Breeze).

## Isi

| Path | Salin ke proyek |
|---|---|
| `public/ugm/` | `public/ugm/` (salinan kit; jangan diedit) |
| `resources/views/layouts/ugm.blade.php` | `resources/views/layouts/`: layout tanpa Vite |
| `resources/views/layouts/ugm/` | partial bersama: `head`, `brand` (logo + nama aplikasi), `footer` |
| `config/ugm.php` | `config/`: menu utama dan isi footer (unit, alamat, kontak, kolom tautan) |
| `resources/views/ugm-contoh.blade.php`, `routes/ugm-contoh.php` | opsional: halaman contoh komponen + validasi |

## Proyek baru dari template

Template tetap di root, Laravel di subfolder:

```bash
composer create-project laravel/laravel aplikasi   # Windows + Docker bind mount: set COMPOSER_PROCESS_TIMEOUT=0 (unzip lambat)
```

**Laravel 12+ membawa `aplikasi/CLAUDE.md` dan `aplikasi/AGENTS.md` (Laravel Boost)** yang menyuruh agen memasang PHP di host dan `laravel/boost`. Agar aturan UGM tetap berlaku saat agen bekerja di `aplikasi/`, ganti isi keduanya:

```markdown
<!-- aplikasi/CLAUDE.md -->
@../AGENTS.md
@../SOUL.md

<!-- aplikasi/AGENTS.md -->
Aturan proyek ada di ../AGENTS.md (identitas visual UGM). Ikuti itu; jangan memasang paket atau tool tambahan tanpa diminta pengguna.
```

Lalu salin file profil ke `aplikasi/` seperti di bawah, hapus `resources/views/welcome.blade.php` bila tidak dipakai (berisi HEX bawaan Laravel; `check_brand.py` akan menandainya).

## Pakai

1. Salin file di atas. Nama aplikasi = `APP_NAME` di `.env`.
2. Isi `config/ugm.php`: menu (label → URL), lalu footer: `unit`, `alamat`, `email`, `telepon` milik unit, serta `footer_kolom` (judul → tautan; bawaannya tautan UGM seperti footer search.ugm.ac.id).
3. Setiap view: `@extends('layouts.ugm')`, isi `@section('content')`, opsional `@section('title')` dan `@section('tools')` (tautan kecil di kanan header, mis. Masuk/Keluar). Proyek dengan Vite/Tailwind: `@extends('layouts.ugm', ['vite' => true])`.
4. Halaman contoh (opsional): tambahkan `require __DIR__."/ugm-contoh.php";` di akhir `routes/web.php`, buka `/ugm-contoh`.

Pola form: bungkus isian dengan `.ugm-field` dan tambahkan `ugm-field--galat` + pesan `.ugm-field__error` lewat `@error` (lihat `ugm-contoh.blade.php`).

## Dengan Breeze / Tailwind (`breeze/`)

Setelah `composer require laravel/breeze --dev` dan `php artisan breeze:install blade`:

1. Salin isi profil seperti di atas (termasuk `public/ugm/`, `layouts/ugm/`, `config/ugm.php`).
2. Timpa dengan isi `breeze/`:
   - `resources/views/layouts/app.blade.php` dan `guest.blade.php`: header/footer UGM; menu pengguna Breeze (dropdown) di kanan header, dan di HP tautan Profil/Keluar masuk menu. `navigation.blade.php` Breeze tidak dipakai lagi.
   - `resources/views/components/primary-button.blade.php`: tombol biru UGM.
   - `tailwind.config.js`: font dan warna Tailwind diarahkan ke token (`bg-ugm-biru`, `text-ugm-kuning`, …). Warna `indigo` bawaan Breeze (fokus, tautan aktif) dipetakan ke biru UGM.
3. `npm install && npm run build`.
4. `breeze:install` menimpa `routes/web.php`: tambahkan lagi baris `require` halaman contoh bila dipakai.

CSS kit dimuat **setelah** Tailwind (`layouts/ugm/head.blade.php` dengan `['vite' => true]`) agar gaya dasar kit tidak dikalahkan preflight. Utilitas Tailwind tetap menang atas gaya elemen kit karena spesifisitasnya lebih tinggi.

## Dengan Tailwind 4 (`tailwind4/`, tanpa Breeze)

Laravel 13 memakai Tailwind 4 (konfigurasi di CSS, tanpa `tailwind.config.js`). Timpa `resources/css/app.css` dengan `tailwind4/resources/css/app.css`: blok `@theme inline` memetakan `font-sans`, `font-heading`, `font-brand` dan warna `ugm-biru`, `ugm-biru-gelap`, `ugm-kuning`, `ugm-hitam`, `ugm-abu-tua`, `ugm-abu-muda`, `ugm-putih`, `ugm-galat`, `ugm-sukses` ke token. Lalu `npm run build` dan pakai `@extends('layouts.ugm', ['vite' => true])`.

Diuji: `bg-ugm-biru`, `text-ugm-kuning`, `font-brand`, `hover:bg-ugm-biru-gelap` menghasilkan warna token; komponen kit (`.ugm-btn`, judul) tidak berubah oleh preflight Tailwind.

## Catatan

- Pesan validasi Bahasa Indonesia: Laravel tidak membawa `lang/id`. Tulis pesan per aturan (lihat `routes/ugm-contoh.php`) atau pasang paket terjemahan (`laravel-lang/lang`) bila pengguna setuju menambah dependensi.
- Tabel: pakai `<div class="ugm-table-wrap" tabindex="0" role="region" aria-label="…">` agar area gulir di HP bisa difokus keyboard.

- Jetstream/Livewire starter kit belum diuji (starter kit Livewire baru mendukung Laravel 12).
- Kit berubah → `python scripts/sync_kit.py` → salin ulang `public/ugm/` ke proyek.
