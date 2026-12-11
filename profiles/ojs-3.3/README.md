# Profil OJS 3.3: Tema UGM

Child theme dari Default theme OJS 3.3. Diuji pada **OJS 3.3.0.25** (Docker `pkpofficial/ojs:3_3_0-25`), 9–10 Des 2026: beranda, terbitan, halaman artikel (judul panjang, banyak penulis, abstrak, kata kunci), PDF artikel dan penampilnya, arsip, pencarian, logo jurnal yang diunggah; desktop 1280 px, tablet 800 px, mobile 390 px.

## Isi `ugmTheme/`

| File | Fungsi |
|---|---|
| `UgmThemePlugin.inc.php` | `setParent('defaultthemeplugin')`; mengisi variabel LESS parent (`@bg-base`, `@primary`, `@yes`, `@no` dengan nilai token; `@font`, `@font-heading`, `@font-site-title`); membuang font bawaan; menyembunyikan opsi tema yang bertentangan dengan brand; memuat font web, `tokens.css`, `ugm.css` |
| `styles/tokens.css` | salinan **identik** `brand/tokens.css` (dicek `scripts/check_brand.py`) |
| `styles/ugm.css` | penimpaan gaya: header, bar menu, tautan, footer, perbaikan mobile |
| `styles/gama.css` + `fonts/*.woff` | Gama Serif Regular/Bold |
| `images/` | logo putih resmi (salinan identik dari `assets/logo/`) |
| `templates/frontend/components/header.tpl` | override: logo UGM + pemisah + logo/nama jurnal |
| `templates/frontend/components/footer.tpl` | override: footer pola search.ugm.ac.id: logo + nama jurnal + isi footer jurnal, tiga kolom tautan UGM (diisi `UgmThemePlugin.inc.php`, label di `locale/`), bilah bawah © UGM + logo OJS |
| `version.xml`, `index.php`, `locale/{en_US,id_ID}/locale.po` | metadata plugin OJS 3.3 |

## Pasang di OJS

1. Salin folder `ugmTheme/` ke `plugins/themes/ugmTheme/` di instalasi OJS.
2. Daftarkan plugin: `php lib/pkp/tools/installPluginVersion.php plugins/themes/ugmTheme/version.xml`
3. Di jurnal: **Settings › Website › Plugins** → aktifkan **UGM Theme**.
4. **Settings › Website › Appearance › Theme** → pilih **UGM Theme** → Save.
5. Bila CSS lama masih tampil: hapus `cache/*.css` dan `cache/t_compile/*`.

## Yang diisi pengelola jurnal (bukan di tema)

| Setting OJS | Isi |
|---|---|
| Journal title | nama jurnal: tampil sebagai teks Gama Serif di sebelah logo UGM |
| Logo (Appearance › Setup) | **opsional**. Bila diunggah, menggantikan nama teks dan tampil setinggi 61 px di kanan pemisah. Pakai PNG transparan berwarna terang: logo berlatar putih tampil sebagai kotak putih di header biru. Jangan unggah logo UGM atau lambang di sini; logo UGM sudah dipasang tema |
| Page footer | alamat redaksi, ISSN, kontak, lisensi. Tampil di kolom kiri footer, di bawah logo UGM dan nama jurnal |

## Keputusan desain

- Opsi Default theme **Typography**, **Colour** (warna header), dan **Header Background Image** disembunyikan (`removeOption`). Huruf dan warna ditetapkan brand; foto di belakang logo putih melanggar aturan latar foto. Diuji: walau nilai lama (mis. Lato, merah) masih tersimpan, tampilan tetap UGM.

- Header: Horizontal Stack-Up **putih** (tinggi 61 px → simbol ≈ 59 px ≥ 57 px), protective space 15 px, ditautkan ke ugm.ac.id.
- Lambang tidak dipakai (jurnal = publikasi akademik + website → hanya Signature Logo [SK, hlm. 24]).
- Logo jurnal tidak digabung menjadi lock-up buatan (tidak ada file resmi; aturan komposisi masih ambigu).
- Albert Sans dan Open Sans dimuat dari Google Fonts (OFL). Untuk jurnal yang tidak boleh memanggil CDN eksternal, host sendiri kedua font itu.

## Uji lokal

```bash
docker compose -f docker-compose.test.yml -p ugmojs up -d
# instal lewat http://localhost:8080 (DB host: db, user/pass/nama: ojs), lalu langkah "Pasang di OJS" 2–4
docker compose -p ugmojs down -v   # hapus semua
```

## Batasan yang diketahui

- Teks logo jurnal yang panjang di mobile turun ke baris kedua (disengaja).
- `@primary` Default theme (`#006798`, dipakai ±25 aturan: tombol, hover, header penampil PDF) diganti biru UGM. Diuji: tombol PDF di halaman artikel, penampil PDF (pdf.js), dan audit kontras otomatis di 8 halaman publik: 0 teks di bawah 4,5.
- Galley HTML diuji: header penampil biru UGM; isi HTML penulis (di dalam iframe) memang tidak diberi gaya tema.
- **Audit aksesibilitas axe-core (WCAG 2.1 AA)** di 11 halaman publik (beranda, terbitan, artikel, galley PDF dan HTML, arsip, tentang, panduan penulis, pencarian, login, daftar): 0 pelanggaran.
- Grafik unduhan artikel (plugin Usage Statistics) belum terlihat berisi: datanya baru muncul setelah tugas terjadwal OJS memproses log akses.
- Ikon/favicon belum ditetapkan (`[PERLU VALIDASI TIM BRAND UGM]`). Unggah favicon lewat Appearance bila sudah ada.
