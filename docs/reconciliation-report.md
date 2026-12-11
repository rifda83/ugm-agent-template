# Laporan Rekonsiliasi: Sumber Brand UGM (Langkah 0)

Tanggal: 9 Desember 2026
Sumber: `source/Visual Guidelines/` (hasil ekstraksi `Visual Guidelines-20261209T072516Z-1-001.zip`, 584 file)
Status: **menunggu persetujuan** sebelum Langkah 1 (pembuatan template).

> **Cakupan (keputusan 9 Des 2026):** Merchandise, Sport, dan Stationery Standard **di luar cakupan**, karena tidak diperlukan di aplikasi. Butir yang hanya bersumber dari ketiganya (W4, F2, L7, bordir, kop surat, K4) tidak dikerjakan.

Format sitasi: `[Dokumen, hlm. N]` = nomor halaman PDF menurut `prov.page_no` di JSON Docling. Singkatan: **SK** = SK Panduan Identitas Visual UGM; **BS** = Brand Standard-v.SK (lampiran yang sama tanpa halaman SK, nomor halamannya selisih 2).

---

## 1. Ringkasan

- 21 dokumen guideline: 2 dokumen induk (SK, BS), 15 cetakan halaman brand.ugm.ac.id, 4 standar turunan (Merchandise, Sport, Stationery, Panduan PPT).
- MD dan JSON berasal dari **satu** ekstraksi Docling. Keduanya konsisten satu sama lain; perbedaan muncul antara **dokumen**, bukan antara MD dan JSON.
- PDF SK berupa hasil pindai (tanpa lapisan teks), sehingga teks SK di MD/JSON adalah hasil OCR. PDF BS punya lapisan teks dan jadi pembanding terbaik untuk SK.
- **Tidak ada HEX/RGB di dokumen mana pun.** HEX berhasil diturunkan dari file SVG logo resmi (§3).
- Temuan: 9 tertangani, 8 perlu jawaban tim brand atau keputusan Anda (§7).

## 2. Hierarki sumber yang dipakai

1. SK Rektor No. 1398/UN1.P/SK/HUKOR/2017, 4 September 2017 [SK, hlm. 1–2]: dasar hukum, berlaku untuk "semua unit kerja di lingkungan UGM".
2. BS: teks lampiran yang terbaca bersih, untuk mengoreksi OCR SK.
3. Halaman brand.ugm.ac.id (15 dokumen): penjelas. Beberapa nilai hanya terbaca jelas di sini (mis. ukuran minimal).
4. Standar turunan per media.
5. ugm.ac.id: observasi pola UI saja (belum diambil, dijadwalkan di Langkah 1).

Bila ada konflik: dicatat di laporan ini, tidak diputuskan diam-diam.

## 3. Warna

| Warna | Pantone | CMYK | HEX digital (token) | Asal HEX | Pembanding: swatch situs / konversi sederhana |
|---|---|---|---|---|---|
| Biru UGM | P111-16C | 100/35/0/60 | **#004D71** | fill `SVG/Logo & wordmark.svg` | #004A74 / #004266 |
| Kuning UGM | P7-8C | 0/18/100/0 | **#FFCF27** | fill `SVG/Lambang UGM & wordmark.svg` | #FED400 / #FFD100 |
| Hitam | Process Black C | 0/0/0/100 | **#373435** | fill di semua SVG | #332C2B / #000000 |
| Abu tua (komplementer) | P179-13C | 0/0/0/82 | **#5B5858** | swatch situs (tidak ada di SVG) | — / #2E2E2E |
| Abu muda (komplementer) | P179-1C | 0/0/0/2 | **#FCFCFC** | swatch situs | — / #FAFAFA |
| Gold Foil (tersier, finishing) | — | — | **#C4AB61** (simulasi layar saja) | swatch situs | — |

Sumber Pantone/CMYK: [SK, hlm. 30], [BS, hlm. 28], [Pemakaian Warna, hlm. 1–2].
Aturan: cetak memakai Pantone/CMYK; layar memakai HEX/RGB. Alasan HEX diambil dari SVG: CorelDRAW mengonversi K100 menjadi #373435, artinya desainer memakai konversi berbasis profil warna. Dengan begitu token cocok persis dengan logo resmi yang dipakai agen.

| ID | Temuan | Status |
|---|---|---|
| W1 | Biru UGM ditulis **P117-16C** di paragraf [SK, hlm. 30 (OCR)], [Pemakaian Warna, hlm. 1], tetapi **P111-16C** di paragraf BS [BS, hlm. 28] dan di semua label swatch | **Tertangani**: P111-16C. P117 dicatat sebagai salah ketik di situs/OCR |
| W2 | Tidak ada HEX/RGB resmi | **Tertangani**: tabel di atas, diberi label "turunan dari aset resmi" |
| W3 | Abu `#606062` muncul di `SVG/Logo sekunder dan tersier.svg`, tidak cocok dengan swatch P179-13C (#5B5858) | Dicatat; token tetap #5B5858. Tanyakan ke tim brand |
| W4 | Warna yang boleh untuk merch/atribut: "biru, hitam, abu-abu, kuning dan putih" [Merchandise], [Sport]; sport merekomendasikan biru + kuning | Info, masuk guideline |

## 4. Tipografi

| Kategori | Typeface | Sumber |
|---|---|---|
| Utama | Gama Serif, Gama Sans | [SK, hlm. 31], [BS, hlm. 29] |
| Komplementer | Open Sans, Garamond, Montserrat, Caslon | idem |
| Office | Times New Roman, Calibri, Cambria, Segoe UI | idem |
| Web | PT Sans, Open Sans | [SK, hlm. 32], [BS, hlm. 30] |
| Wordmark lambang | Gama Serif, kapital | [Penggunaan Lambang UGM] |

| ID | Temuan | Status |
|---|---|---|
| F1 | Halaman web Tipografi kehilangan isi "Typeface Utama" dan tidak memuat "Web Typeface" [Tipografi, hlm. 1] | **Tertangani**: pakai SK/BS |
| F2 | Kop surat & amplop memakai **Arial 10 pt** untuk alamat [Stationery, hlm. 12–14], padahal Arial tidak ada di daftar typeface resmi | Konflik. Usulan: ikuti Stationery khusus kop/amplop |
| F3 | Font Gama: hak cipta "Universitas Gadjah Mada (Yogyakarta)", desainer "Ikhsan", versi 1.000 (2017), `fsType = 8` (editable embedding). **Tidak ada teks lisensi** (nameID 13/14 kosong). Tidak ada versi webfont | Perlu konfirmasi izin self-host web dan distribusi di ZIP |
| F4 | Isi `Font UGM/Gama-Serif dan Gama-Sans.rar` = 10 OTF yang sama (ukuran identik) dengan folder `Template PPT/Font…` | **Tertangani**: cukup satu salinan |

## 5. Logo dan lambang

### 5.1 Nilai yang terbaca

| Aturan | Nilai | Sumber |
|---|---|---|
| Variasi signature | Horizontal (1 baris), Horizontal Stack-Up (2 baris), Tengah (1 baris), Tengah Stack-Up (2 baris) | [Variasi Signature], [SK, hlm. 11–12] |
| Simbol | garis (diutamakan), blok (bila garis tidak terlihat jelas) | [SK, hlm. 9–10], [Signature Logo, hlm. 2] |
| Ukuran minimal | simbol ≥ **15 mm**; lebih kecil boleh "dalam kondisi tertentu" | [Panduan Penggunaan dan Penempatan Logo, hlm. 2] |
| Protective space | ≥ **1/4 tinggi logo** | [SK, hlm. 15], [Penempatan, hlm. 2] |
| Jarak ke tepi kertas | ≥ 15 mm | [SK, hlm. 16], [Material Cetak, hlm. 1] |
| Bersama logo mitra | hanya Horizontal, Horizontal Stack-Up, Tengah Stack-Up; rasio seimbang | [BS, hlm. 15], [Bersama Institusi Lain, hlm. 1] |
| Centered | sebisa mungkin Logo Tengah / Tengah Stack-Up | [SK, hlm. 16] |
| Lock-up sekunder/tersier | "UNIVERSITAS GADJAH MADA" + nama unit **Bold**, kapital; wordmark di sumbu tengah simbol (A = B) | [SK, hlm. 26–27], [Logo Sekunder dan Tersier, hlm. 2–3] |
| Bordir | simbol ≥ 7 cm, bordir komputer | [Merchandise, hlm. 11] |
| Kop surat | A4, lambang + wordmark, lambang 2 cm | [Stationery, hlm. 12–13] |

### 5.2 Matriks lambang vs logo (relevan untuk digital)

| Aplikasi | Lambang | Logo | Sumber |
|---|---|---|---|
| Publikasi Akademik (Jurnal, Paper, Buku) | Tidak diperbolehkan | Signature Logo | [SK, hlm. 24] |
| Website / Media Digital / Sosmed / Slide | Tidak diperbolehkan | Signature Logo | idem |
| Template presentasi, ID card, poster, banner | Tidak diperbolehkan | Signature Logo | [Stationery, hlm. 8] |
| Sertifikat dari Rektor/Rektorat, kop surat, amplop | 3D + wordmark | Tidak diperbolehkan | [SK, hlm. 24], [Stationery] |

Larangan umum: lambang tidak boleh disandingkan dengan logo [Penggunaan Lambang UGM].
**Konsekuensi untuk OJS, web, dan app: hanya Signature Logo; lambang dilarang.**

### 5.3 Temuan

| ID | Temuan | Status |
|---|---|---|
| L1 | Paragraf "Ukuran Minimal" di SK terekstrak terbalik dan tanpa angka [SK, hlm. 14] | **Tertangani**: nilai 15 mm dari [Penempatan, hlm. 2] |
| L2 | Label "Y" bertabrakan di gambar komposisi: Y = 1/4 X dipakai untuk **jarak** simbol–wordmark sekaligus untuk **tinggi huruf** (horizontal) [SK, hlm. 12], sedangkan teks lock-up menyebut tinggi huruf Y = 1/3 X [SK, hlm. 26]. Logo Tengah: jarak 1/6 X = Y [SK, hlm. 13] | Perlu tim brand. Agen tidak menyusun ulang logo resmi; angka hanya untuk lock-up unit |
| L3 | Lambang 2D hanya boleh **Putih, Perak, Emas** [SK, hlm. 7], [Lambang UGM, hlm. 3], tetapi lembar resmi `Lambang UGM & wordmark` dan `Lambang UGM-hitam.png` memuat versi **hitam** | Perlu tim brand. Sementara: versi hitam ditandai "jangan dipakai" |
| L4 | Tidak ada file lock-up kosong untuk unit. `Logo sekunder dan tersier.*` hanya berisi contoh (Fakultas Teknik, Pusat Studi Pancasila, Fakultas Hukum/PUKAT, Engineering Career Center), dengan catatan "logo unit boleh menggunakan logo blok ataupun logo garis" | Lock-up unit/jurnal harus disusun ⇒ L2 menjadi penting |
| L5 | Hubungan logo jurnal OJS dengan UGM tidak diatur secara eksplisit | Keputusan Anda (§7, K1) |
| L6 | Logo Tipografi "UGM" disebut di [SK, hlm. 28–29] dan matriks, tetapi **asetnya tidak ada** | Minta ke tim brand |
| L7 | Sport Logo (usulan 1 & 2) [Sport, hlm. 9–13]: **aset tidak ada**, statusnya masih "usulan" | Di luar cakupan awal |
| L8 | Supergraphic: paragraf rusak OCR [SK, hlm. 33], **aset tidak ada** | Tidak dipakai sampai aset tersedia |
| L9 | Favicon tidak diatur. Memotong logo dilarang [Larangan], tetapi merch mengizinkan "simbol tanpa wordmark" sebagai pengecualian [Merchandise] | Usulan: favicon = simbol garis utuh (tanpa wordmark), ditandai `[PERLU VALIDASI]` |

## 6. Inventaris aset

### 6.1 Logo & lambang (raster)

| File | Ukuran px | Isi |
|---|---|---|
| `Logo Horizontal.png` | 4189×750 | simbol garis + wordmark 1 baris |
| `Logo Horizontal Stack-Up.png` | 3546×1011 | simbol garis + wordmark 2 baris |
| `Logo Tengah.png` | 3043×1416 | simbol garis di atas, 1 baris |
| `Logo Tengah Stack-Up.png` | 2144×2226 | simbol garis di atas, 2 baris |
| `Logo Tengah Stack-Up-blok.png` | 1920×2018 | simbol **blok**, 2 baris |
| `Lambang UGM.png` | 1507×1573 | lambang **3D** berwarna |
| `Lambang UGM-emas.png` / `-putih.png` / `-hitam.png` | ±1727×1791 | lambang **2D** garis (hitam: lihat L3) |

Semua PNG berlatar transparan (RGBA), dengan warna logo biru #004D71.

### 6.2 Vektor

| Temuan | Status |
|---|---|
| A1. `SVG/*.svg` dan `PDF/*.pdf` masing-masing **satu lembar** berisi beberapa varian (viewBox 8500×11000 atau 11000×8500), **bukan file per logo**. Isinya: `Logo & wordmark` = 4 varian garis + 1 blok; `Lambang UGM & wordmark` = 3D, 2D (hitam/emas/putih), 4 versi lambang+wordmark; `Logo sekunder dan tersier` = lembar contoh | Langkah 1: buat SVG per varian dengan **memotong artboard (viewBox) saja**, tanpa mengubah path. Hasilnya diverifikasi visual terhadap PNG resmi |
| A2. EPS (sampai 15 MB) dan CDR: format kerja desainer | Tidak disalin ke template; dicatat di MANIFEST dengan path sumber |
| A3. `CDR/Backup_of_*.cdr` (3 file) | Diabaikan |

### 6.3 Lain-lain

| Temuan | Status |
|---|---|
| A4. 10 OTF duplikat `* 2.otf` (hash identik) | Diabaikan |
| A5. `.DS_Store` (2 file) | Diabaikan |
| A6. Template PPT: 3 generasi (Template 1 v1/v2; Template 2: 5 desain × Standard/Wide; **2026**: Opt-1/Opt-2 × Standard/Wide). Ukuran sampai 15 MB | Template hanya merujuk generasi **2026**; file tidak disalin, cukup path di MANIFEST |
| A7. Panduan PPT menjelaskan "5 pilihan desain", sesuai Template 2, bukan Template 2026 | Info |
| A8. Tidak ada: favicon, webfont WOFF2, logo tipografi, sport logo, supergraphic | Lihat L6–L9, F3 |

## 7. Butuh keputusan

### 7.1 Pertanyaan untuk tim brand (brand@ugm.ac.id)

Tidak memblokir Langkah 1; nilainya ditandai `[PERLU VALIDASI TIM BRAND UGM]` dulu.

1. L2: tinggi huruf wordmark = 1/4 X atau 1/3 X? Apa arti "Y" pada jarak simbol–wordmark?
2. L3: apakah lambang 2D hitam boleh dipakai?
3. W3: abu #606062 di SVG sekunder, salah atau varian resmi?
4. F3: izin memakai Gama Serif/Sans sebagai webfont (self-host) dan menyertakannya dalam ZIP.
5. L6, L8: file Logo Tipografi dan Supergraphic.
6. L9: aturan favicon / ikon aplikasi.
7. L5: apakah ada aturan atau contoh logo jurnal UGM?

### 7.2 Keputusan Anda (default saya dipakai bila disetujui)

| ID | Pertanyaan | Default |
|---|---|---|
| K1 | Header OJS: (a) signature logo UGM + nama jurnal sebagai teks HTML, atau (b) lock-up gaya sekunder "UNIVERSITAS GADJAH MADA / NAMA JURNAL" disusun agen? | **(a)**: tidak menyusun logo baru, aman dari L2 |
| K2 | Font web: PT Sans / Open Sans (Google Fonts, OFL) sebagai teks; Gama hanya lewat logo resmi | **Ya**, sampai F3 terjawab |
| K3 | Ukuran minimal digital: simbol ≥ 57 px (15 mm @ 96 dpi), ditandai "adaptasi" | **Ya** |
| K5 | Template ditujukan untuk unit internal UGM; aturan logo bersama mitra disertakan | **Ya** |

---

**Langkah berikutnya** (setelah disetujui): Langkah 1, yaitu `assets/` (SVG per varian, PNG, font tanpa duplikat), `MANIFEST.md` hasil skrip, `brand/tokens.css`, dan observasi ugm.ac.id.

---

## 8. Keputusan setelah laporan (9 Desember 2026)

| ID | Keputusan pengguna | Dampak di template |
|---|---|---|
| Cakupan | Merchandise, Sport, Stationery tidak dipakai; **PPT tetap** | `guidelines/04-ppt.md`, `assets/templates/ppt/` (2026) |
| K1 | Disetujui: header OJS = signature logo UGM + nama jurnal sebagai teks | `profiles/ojs-3.3/` |
| K2 (diubah) | Font teks aplikasi web **mengikuti ugm.ac.id**: Albert Sans (teks), Open Sans (judul) | `--ugm-font-teks`, `--ugm-font-judul` |
| F3 | **Gama Serif memang dipakai untuk brand UGM** → boleh dipakai sebagai webfont | `--ugm-font-brand`; WOFF di tema OJS; font ikut di ZIP |
| W (baru) | **Biru antarmuka mengikuti ugm.ac.id: #083D62** (bar menu #1A2C43) | `--ugm-biru`, `--ugm-biru-gelap`; logo tetap #004D71 (`--ugm-biru-logo`) |
| K3, K5 | Disetujui | 57 px; template untuk unit internal |

Pertanyaan ke tim brand yang masih terbuka: §7.1 butir 1–3 dan 5–7 (L2, L3, W3, L6/L8, L9, L5). Butir 4 (izin Gama) dijawab oleh F3 di atas.
