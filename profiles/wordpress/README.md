# Profil WordPress: tema UGM Kit

Tema klasik yang memakai `kit/` apa adanya (salinan di `ugm-kit/ugm/`). Diuji pada **WordPress 6 (PHP 8.2)**, Docker `wordpress:6-php8.2-apache`, 10 Des 2026, dengan data resmi **Theme Unit Test** (±180 tulisan/halaman/gambar): beranda, tulisan, halaman, kategori, pencarian, 404, perataan gambar, menu bertingkat (hover dan keyboard), 1280 px dan 390 px.

## Pasang

1. Salin folder `ugm-kit/` ke `wp-content/themes/ugm-kit/` (atau ZIP folder itu lalu unggah lewat **Tampilan › Tema › Tambah Baru**).
2. **Tampilan › Tema** → aktifkan **UGM Kit**.
3. **Pengaturan › Umum › Judul Situs** = nama unit. Tampil sebagai teks Gama Serif di sebelah logo UGM.
4. **Tampilan › Menu** → buat menu, centang lokasi **Menu utama**. Mendukung satu tingkat submenu (dropdown); tingkat ketiga tidak ditampilkan.
5. **Tampilan › Sesuaikan › Identitas Situs** → **Alamat**, **Email unit**, dan **Telepon unit** di footer (judul situs tampil sebagai nama unit di footer).
6. (Opsional) **Tampilan › Menu** → menu untuk lokasi **Footer**: item teratas menjadi judul kolom, sub-item menjadi tautannya. Tanpa menu ini, footer menampilkan tautan UGM bawaan (pola footer search.ugm.ac.id).

## Isi tema

| File | Fungsi |
|---|---|
| `functions.php` | memuat kit, mendaftarkan menu utama dan footer, pengaturan identitas unit di footer |
| `header.php`, `footer.php`, `index.php` | markup kit; 404, arsip, pencarian |
| `style.css` | header tema + kelas wajib WordPress (`alignleft/right/center`, `wp-caption`, `sticky`, `screen-reader-text`) |
| `ugm/` | salinan kit (jangan diedit) |

## Yang tidak dilakukan tema ini

- Tidak ada pengaturan warna, logo, atau font: semuanya dari kit dan tidak untuk diubah di admin.
- Tidak ada dukungan editor situs (Full Site Editing) atau pola blok khusus. Konten blok Gutenberg biasa tetap tampil dengan huruf dan warna UGM.

## Perawatan

Kit berubah → `python scripts/sync_kit.py` (menyalin ulang `ugm-kit/ugm/`) → `python scripts/check_brand.py`.

## Uji lokal

```bash
docker compose -f docker-compose.test.yml -p ugmwp up -d       # http://localhost:8081, lalu instal lewat browser atau WP-CLI
docker compose -p ugmwp down -v
```
