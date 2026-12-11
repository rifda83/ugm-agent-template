# UGM Web Kit (umum)

Kerangka halaman dan komponen dasar berciri UGM untuk **aplikasi web apa pun**: HTML statis, Laravel/Blade, Django, Express, WordPress, Moodle, dan aplikasi internal. Tanpa framework dan tanpa build step: cukup CSS, satu JS kecil, dan logo resmi.

Buka `index.html` di browser untuk melihat semua komponen (header, menu dengan submenu, breadcrumb, notifikasi, tombol, kartu, form, tabel, footer). Diuji pada 1280, 390 dan 320 px, 10 Des 2026; audit axe-core (WCAG 2.1 AA): 0 pelanggaran di kit, profil WordPress (Theme Unit Test), dan Laravel (termasuk Breeze dan Tailwind 4). Footer mengikuti pola search.ugm.ac.id (diamati 11 Des 2026) dengan latar biru UGM; lambang di footer rujukan **tidak** ditiru (lambang tidak untuk web), diganti logo Horizontal Stack-Up putih. Footer baru diuji 11 Des 2026 di kit (1280/900/390/320 px), Laravel, WordPress, Moodle 4.5/5.3, dan OJS 3.3: axe 0 pelanggaran.

- **Submenu:** `<ul>` di dalam `<li>` menu. Terbuka saat hover atau fokus keyboard, tanpa JS; di HP tampil bertingkat. Satu tingkat.
- **Tabel:** bungkus dengan `<div class="ugm-table-wrap" tabindex="0" role="region" aria-label="…">`. Tabel lebar bisa digulir di HP, dan area gulir wajib bisa difokus keyboard (WCAG); `tabindex` tidak bisa diberikan lewat CSS.
- **`.ugm-mobile-only`:** item menu yang hanya tampil di HP (mis. Profil/Keluar yang di layar lebar ada di header tools).

## Isi

| File | Fungsi |
|---|---|
| `css/tokens.css` | salinan identik `brand/tokens.css` (dicek `scripts/check_brand.py`) |
| `css/fonts.css` | Gama Serif (`fonts/*.woff`) |
| `css/ugm.css` | komponen `.ugm-*`; semua warna/huruf lewat `var(--ugm-*)` |
| `js/ugm.js` | tombol menu mobile |
| `img/` | logo putih resmi (salinan identik dari `assets/logo/`) |
| `index.html` | halaman contoh dan titik awal |

## Pakai di proyek

1. Salin folder `kit/` ke folder aset statis proyek (mis. `public/ugm/`).
2. Di layout utama, muat berurutan: Google Fonts (Albert Sans 400/600, Open Sans 600), `tokens.css`, `fonts.css`, `ugm.css`, lalu `ugm.js` di akhir `<body>`. Salin markup header dan footer dari `index.html`.
3. Ganti **hanya**: nama aplikasi di `.ugm-header__title`, isi menu, dan di footer: nama unit, alamat, kontak (email/telepon unit, bukan kontak UGM pusat), serta isi kolom tautan bila perlu (bawaannya tautan UGM seperti footer search.ugm.ac.id).
4. Gaya proyek sendiri diletakkan **setelah** `ugm.css` dan tetap memakai `var(--ugm-*)`.

| Platform | Di mana markup header/footer diletakkan |
|---|---|
| Laravel | **profil siap pakai**: `profiles/laravel/` |
| Django / Flask | `templates/base.html`; aset di folder `static/ugm/` |
| WordPress | **profil siap pakai**: `profiles/wordpress/` |
| Moodle | **profil siap pakai**: `profiles/moodle/` (tidak memakai `ugm.css`; lihat README-nya) |
| React / Vue | komponen `Header`/`Footer` dari markup yang sama; import CSS di entry point |
| OJS 3.3 | pakai `profiles/ojs-3.3/` (tema siap pasang) |

Memakai Bootstrap/Tailwind? Tetap bisa: muat `tokens.css` lalu petakan warna framework ke token (mis. Bootstrap `--bs-primary: var(--ugm-biru)`, Tailwind `colors: { 'ugm-biru': 'var(--ugm-biru)' }`). Header dan footer tetap dari kit ini.

## Jangan

- Mengganti file logo, memakai lambang, atau menyusun logo unit sendiri (nama unit cukup sebagai teks di header).
- Menulis HEX di luar `tokens.css` (`check_brand.py` menolak HEX di dalam `kit/`).
- Memakai kuning untuk teks di latar putih, atau `.ugm-btn--aksen` di latar putih.

## Catatan

- Warna `--ugm-status-galat` / `--ugm-status-sukses` adalah adaptasi teknis untuk form, bukan warna brand `[PERLU VALIDASI TIM BRAND UGM]`.
- Albert Sans dan Open Sans dimuat dari Google Fonts. Untuk aplikasi tanpa akses internet/CDN, unduh dan host sendiri (lisensi OFL).
