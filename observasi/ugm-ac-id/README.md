# Observasi ugm.ac.id

Diakses: **2026-12-09** (`https://ugm.ac.id/id/`, WordPress 6.1, tema `ugm-theme-2022`). Viewport 1440×900 dan 390×844.

> **Status: contoh pola UI, bukan aturan brand.** Bila bertentangan dengan `brand/tokens.css` atau `brand/logo-usage.md`, guideline yang menang.

File: `desktop-viewport.png`, `desktop-footer.png`, `mobile-viewport.png`.

## Pola yang ditiru

| Bagian | Pola |
|---|---|
| Header | Bar biru gelap penuh. Kiri: simbol putih + wordmark "UNIVERSITAS / GADJAH MADA" 2 baris (= Horizontal Stack-Up putih). Kanan atas: ikon sosmed, pilihan bahasa, cari. Kanan bawah: tautan audiens (Mahasiswa, Staff, Alumni, Perpustakaan, Email) |
| Navigasi utama | Bar kedua (lebih gelap) dengan menu teks putih tebal; item aktif kuning |
| Konten | Lebar konten ±1170 px di tengah; judul Open Sans 600, biru gelap |
| Aksen | Kuning untuk item aktif, tombol panah slider, label kategori |
| Footer | Latar biru gelap; ikon sosmed di atas; logo Tengah Stack-Up putih di tengah; alamat + kontak di tengah |

Isi footer (alamat resmi): Bulaksumur, Caturtunggal, Kec. Depok, Kabupaten Sleman, Daerah Istimewa Yogyakarta 55281 · E: info@ugm.ac.id · P: +62(274)588688 · F: +62(274)565223

## Perbedaan dengan guideline dan keputusan (9 Des 2026)

| Hal | ugm.ac.id | Guideline | Keputusan |
|---|---|---|---|
| Biru antarmuka | **#083D62**; bar menu #1A2C43 | #004D71 (fill SVG resmi, P111-16C) | **Ikuti ugm.ac.id** → `--ugm-biru`, `--ugm-biru-gelap`. File logo tetap #004D71 (`--ugm-biru-logo`) |
| Font teks | **Albert Sans** 400/600 | PT Sans / Open Sans (Web Typeface) | **Ikuti ugm.ac.id** untuk aplikasi web → `--ugm-font-teks` |
| Font judul | Open Sans 600 | Open Sans | sesuai → `--ugm-font-judul` |
| Wordmark header | teks HTML dengan webfont **Gama Serif** | Gama Serif = Typeface Utama | Gama Serif dipakai untuk brand → `--ugm-font-brand` |
| Kuning | #FDCB2C | #FFCF27 | selisih kecil |
| Teks tubuh | #141729 | #373435 (hitam brand) | — |
| Abu sekunder | #7A8A99 | #5B5858 | — |
