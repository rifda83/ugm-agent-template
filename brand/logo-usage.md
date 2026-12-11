# Pemakaian Logo: file mana untuk konteks apa

Semua file ada di `assets/logo/`. **Pakai file apa adanya.** Jangan menggambar ulang, memotong, mengubah rasio, mengubah posisi wordmark, atau mengganti warna selain biru/putih/hitam yang sudah disediakan [Larangan dalam Penggunaan Logo].

## 1. Pilih varian

| Konteks | File | Dasar |
|---|---|---|
| Header web/app, latar terang, ruang lebar | `logo-horizontal.svg` | dipakai bila tidak ada batasan ruang [Variasi Signature Logo] |
| Header sempit / mobile | `logo-horizontal-stackup.svg` | ruang terbatas [Variasi Signature Logo] |
| Header **latar biru gelap** (pola ugm.ac.id) | `logo-horizontal-putih.svg` / `logo-horizontal-stackup-putih.svg` | putih bila warna asli tidak memungkinkan [Penggunaan dalam Latar Foto] |
| Penempatan di tengah (halaman login, sampul) | `logo-tengah.svg`, `logo-tengah-stackup.svg` (+ `-putih`) | centered → Logo Tengah / Tengah Stack-Up [SK hlm. 16] |
| Di atas **foto/video** | `logo-tengah-stackup-blok.svg` (+ `-putih`/`-hitam`) | utamakan simbol blok, latar transparan [Penggunaan dalam Latar Foto] |
| Bersama logo mitra/sponsor | hanya `logo-horizontal*`, `logo-horizontal-stackup*`, `logo-tengah-stackup*`; rasio seimbang | [Logo UGM Bersama Logo Institusi Lain] |
| Dokumen cetak / butuh raster | PNG dengan nama sama | resolusi ≥ 1920 px |
| Slide presentasi | `assets/templates/ppt/ugm-2026-*.pptx` (jangan merakit slide sendiri) | [Panduan PPT] |

Hitam (`-hitam.svg`, #373435) hanya untuk media satu warna/gelap-di-terang bila biru tidak bisa dipakai.

## 2. Aturan wajib

- **Ukuran minimal:** simbol ≥ 15 mm (cetak) ≈ **57 px** di layar (`--ugm-logo-simbol-min`). Lebih kecil hanya "dalam kondisi tertentu" [Penempatan, hlm. 2].
- **Protective space:** ruang kosong ≥ **1/4 tinggi logo** di semua sisi [SK hlm. 15]. File SVG sudah terpotong rapat (padding 0,02 inci), jadi ruang kosong harus diberikan lewat CSS.
- **Cetak:** jarak logo ke tepi kertas ≥ 15 mm [SK hlm. 16].
- **Simbol garis diutamakan**; blok hanya bila garis tidak terlihat jelas (foto, ukuran kecil, latar ramai) [SK hlm. 9–10].
- **Kontras:** jangan menaruh logo di latar yang ramai atau kurang kontras [Latar Foto].

## 3. Lambang (Academic Seal): bukan untuk web/app

`assets/lambang/` **tidak boleh** dipakai di website, media digital, sosmed, slide, atau publikasi akademik (termasuk jurnal OJS) [SK hlm. 24]. Lambang juga tidak boleh disandingkan dengan logo [Penggunaan Lambang UGM]. Lambang hanya untuk dokumen resmi seperti ijazah, sertifikat/piagam dari Rektor, SK, dan MoU (versi 3D + wordmark), serta sampul tugas akhir (2D putih/emas).

- `lambang-2d-hitam.png`: **jangan dipakai** sampai dikonfirmasi; aturan 2D hanya putih/perak/emas [SK hlm. 7] (temuan L3).

## 4. Belum tersedia / perlu validasi

| Kebutuhan | Status |
|---|---|
| Favicon / ikon app | `[PERLU VALIDASI TIM BRAND UGM]`. Usulan: simbol garis utuh tanpa wordmark (L9) |
| Logo jurnal / unit (lock-up sekunder) | Tidak ada file kosong; contoh di `assets/reference/contoh-logo-sekunder-tersier.pdf`. Default OJS: signature logo + nama jurnal sebagai teks HTML (K1) |
| Logo Tipografi "UGM", supergraphic | aset tidak tersedia (L6, L8) |
