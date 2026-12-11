# Panduan Identitas Visual UGM untuk Proyek Digital

Versi template: 1.0 (9 Desember 2026). Dasar: Keputusan Rektor UGM No. 1398/UN1.P/SK/HUKOR/2017 tentang Panduan Identitas Visual UGM, ditetapkan 4 September 2017 [SK, hlm. 1–2].

Format sitasi: `[Dokumen, hlm. N]`. **SK** = SK Panduan Identitas Visual UGM; **BS** = Brand Standard-v.SK (lampiran yang sama). Rincian sumber dan konflik: `docs/reconciliation-report.md`.

Setiap bagian membedakan dua hal:
- **Aturan Baku Brand UGM**: dari dokumen resmi, tidak boleh diubah.
- **Adaptasi Teknis**: keputusan untuk layar/web yang tidak diatur dokumen; diberi label.

Cakupan: aplikasi web, jurnal OJS, aplikasi internal, dan presentasi. Merchandise, atribut olahraga, dan stationery cetak **di luar cakupan** template ini.

---

## 1. Pendahuluan dan tujuan

Panduan Identitas Visual "harus digunakan oleh semua unit kerja di lingkungan Universitas Gadjah Mada" [SK, hlm. 1, Diktum KEDUA]. Penggunaan logo yang teratur dan konsisten membangun brand UGM "sebagai salah satu universitas terbaik di Indonesia yang bersaing dalam kontestasi global" [SK, hlm. 5].

Tujuan template ini: setiap proyek digital UGM (jurnal, situs unit, aplikasi) dibangun dengan logo, warna, huruf, dan pola tata letak yang sama, sehingga terasa sebagai satu keluarga dengan ugm.ac.id. Pertanyaan brand: **brand@ugm.ac.id**. Unduhan logo resmi: brand.ugm.ac.id/logo.

## 2. Filosofi identitas visual

**Aturan Baku.** Lambang UGM berpusat pada surya (matahari) berlubang yang memancarkan lima kesatuan kumpulan sinar; tiap kesatuan terdiri dari sembilan belas sorot sinar, berwarna kuning emas. Dua lingkaran di tengah memuat tulisan GADJAH MADA (dalam) serta UNIVERSITAS dan JOGJAKARTA (luar). Lima kesatuan sinar membentuk Kartika (bintang segi lima). Lambang dilindungi lima songkok putih, topi kebesaran panglima [Lambang UGM (Academic Seal), hlm. 1–2]. Kesatuan sinar, segi kartika, songkok, dan tombak masing-masing berjumlah lima, melambangkan UGM sebagai Universitas Pancasila [SK, hlm. 6].

Logo UGM adalah **turunan dari Lambang**; lambang menjadi elemen terpenting di dalam logo [SK, hlm. 9]. Pada logo tipografi, biru melambangkan kebijaksanaan ilmu pengetahuan dan kuning emas melambangkan kejayaan dan kesejahteraan [SK, hlm. 28].

Implikasi: logo dan lambang adalah simbol institusi, bukan elemen dekoratif. Keduanya dipakai utuh, dari file resmi.

## 3. Sistem warna

### 3.1 Aturan Baku [SK, hlm. 30; BS, hlm. 28]

| Peran | Nama | Pantone | CMYK |
|---|---|---|---|
| Utama (diutamakan pada logo) | Biru UGM | P111-16C | C100 M35 Y0 K60 |
| Utama | Kuning UGM | P7-8C | C0 M18 Y100 K0 |
| Utama | Hitam | Process Black C | C0 M0 Y0 K100 |
| Komplementer untuk logo | Abu muda | P179-1C | C0 M0 Y0 K2 |
| Komplementer untuk logo | Abu tua | P179-13C | C0 M0 Y0 K82 |
| Tersier (finishing) | Gold Foil | — | — |

Catatan: SK (hasil OCR) dan halaman web menulis "P117-16C" di paragraf; BS dan semua label swatch menulis P111-16C. Yang dipakai: **P111-16C**.

### 3.2 Adaptasi Teknis: warna layar

Dokumen resmi tidak memuat HEX/RGB. Nilai layar ada di `brand/tokens.css`:
- **Biru antarmuka `--ugm-biru` #083D62** dan **`--ugm-biru-gelap` #1A2C43** mengikuti ugm.ac.id (keputusan 9 Des 2026).
- **`--ugm-biru-logo` #004D71, `--ugm-kuning` #FFCF27, `--ugm-hitam` #373435** diambil dari fill SVG logo resmi (konversi desainer UGM berbasis profil warna).
- Abu dan emas dari swatch brand.ugm.ac.id.
- `--ugm-status-galat` #B3261E dan `--ugm-status-sukses` #1E7B34: warna status form/notifikasi, **bukan warna brand** (tidak ada di guideline) `[PERLU VALIDASI TIM BRAND UGM]`. Lolos AA di latar putih.

Cetak selalu memakai Pantone/CMYK di 3.1.

Kontras (WCAG 2.1): semua kombinasi biru/putih, kuning di atas biru, dan hitam/putih lulus AA. **Kuning di atas putih gagal (1,48)**, jadi kuning hanya untuk aksen di latar biru/hitam.

## 4. Tipografi dan hierarki

### 4.1 Aturan Baku [SK, hlm. 31–32]

| Kategori | Typeface |
|---|---|
| Typeface Utama | **Gama Serif**, Gama Sans |
| Typeface Komplementer | Open Sans, Garamond, Montserrat, Caslon |
| Office Typeface | Times New Roman, Calibri, Cambria, Segoe UI |
| Web Typeface | PT Sans, Open Sans |

Wordmark "UNIVERSITAS GADJAH MADA" memakai Gama Serif, huruf kapital [SK, hlm. 8; Penggunaan Lambang UGM].

### 4.2 Adaptasi Teknis: web (keputusan 9 Des 2026, mengikuti ugm.ac.id)

| Peran | Font | Token |
|---|---|---|
| Teks, menu, antarmuka | Albert Sans 400/600 | `--ugm-font-teks` |
| Judul h1–h2 | Open Sans 600 | `--ugm-font-judul` |
| Judul display, nama jurnal/unit di header | Gama Serif | `--ugm-font-brand` |

Gama Serif/Sans tersedia di `assets/fonts/gama/` (OTF, © UGM); versi WOFF ada di tema OJS. Aplikasi non-web dan dokumen: Gama Serif/Sans, atau Office Typeface. Tinggi baris 1,4; lebar konten 1200 px (observasi ugm.ac.id).

## 5. Logo, lambang, dan identitas unit

### 5.1 Signature Logo [SK, hlm. 9–13; Variasi Signature Logo]

Empat variasi: **Horizontal** (tanpa batasan ruang), **Horizontal Stack-Up** (ruang terbatas), **Tengah** (penempatan di tengah), **Tengah Stack-Up** (rasio hampir 1:1). Simbol **garis** diutamakan; simbol **blok** untuk kondisi saat simbol garis tidak terlihat jelas [SK, hlm. 9–10]. Logo dipakai di seluruh komunikasi visual cetak dan non-cetak [Signature Logo UGM].

File dan pemilihannya: `brand/logo-usage.md`.

### 5.2 Ukuran, ruang, posisi

| Aturan | Nilai | Sumber |
|---|---|---|
| Ukuran minimal simbol | 15 mm; lebih kecil hanya dalam kondisi tertentu | [Panduan Penggunaan dan Penempatan Logo, hlm. 2] |
| Protective space | ≥ 1/4 tinggi logo, di semua variasi | [SK, hlm. 15] |
| Jarak ke tepi kertas | ≥ 15 mm | [SK, hlm. 16] |
| Penempatan centered | Logo Tengah / Tengah Stack-Up | [SK, hlm. 16] |
| Di atas foto/video | utamakan simbol blok, latar transparan; warna asli, atau hitam/putih bila tidak memungkinkan; hindari latar ramai | [BS, hlm. 20] |
| Bersama logo mitra | hanya Horizontal, Horizontal Stack-Up, Tengah Stack-Up; rasio seimbang | [Logo UGM Bersama Logo Institusi Lain] |

**Adaptasi Teknis:** 15 mm ≈ **57 px** di layar 96 dpi (`--ugm-logo-simbol-min`).

Komposisi (untuk audit lock-up, bukan untuk menyusun ulang logo resmi): jarak simbol–wordmark 1/4 X (horizontal) atau 1/6 X (tengah), spasi antarbaris 1/3 Y [SK, hlm. 12–13]. Penggunaan label "Y" di gambar bertabrakan `[PERLU VALIDASI TIM BRAND UGM]`.

### 5.3 Larangan [Larangan dalam Penggunaan Logo]

Dilarang: mengubah komposisi/memodifikasi logo, memakai simbol yang salah, mengubah rasio, memotong/memakai sebagian logo, mengubah posisi wordmark, dan mengganti warna. Empat simbol "UGM" yang beredar di internet **tidak memenuhi standar** (garis tak seimbang, sinar kurang dari 19, lingkaran pusat salah, simbol logam penanda gedung) [Larangan dalam Penggunaan Logo, hlm. 5; SK, hlm. 20]. Gunakan hanya file dari `assets/`.

### 5.4 Lambang (Academic Seal) [SK, hlm. 7–8, 24; Penggunaan Lambang UGM]

Hanya untuk keperluan resmi, legal, dan seremonial; tidak boleh dimodifikasi; **tidak boleh disandingkan dengan logo**; tidak boleh menjadi bagian logo lain. Lambang 2D hanya berwarna putih, perak, atau emas.

| Aplikasi | Lambang | Logo |
|---|---|---|
| Ijazah, sertifikat/piagam Rektor, akta, SK, MoU, peraturan | 3D + wordmark | Tidak boleh |
| **Website, media digital, sosial media, slide presentasi** | **Tidak boleh** | **Signature Logo** |
| **Publikasi akademik (jurnal, paper, buku)** | **Tidak boleh** | **Signature Logo** |
| Poster, brosur, banner | Tidak boleh | Signature Logo |
| Sampul tugas akhir | 2D putih/emas | Tidak boleh |

Matriks lengkap 17 aplikasi: [SK, hlm. 24].

### 5.5 Logo sekunder dan tersier (unit) [SK, hlm. 25–27]

Fakultas, pusat studi, organisasi mahasiswa, dan unit di bawah UGM dapat memakai logo lock-up: simbol + "UNIVERSITAS GADJAH MADA" + nama unit (**Bold**), kapital, wordmark di sumbu tengah simbol. Unit boleh memakai simbol garis atau blok. Contoh: `assets/reference/contoh-logo-sekunder-tersier.pdf`. Template ini tidak menyediakan file lock-up kosong, sehingga **agen tidak menyusun lock-up sendiri**. Untuk OJS: signature logo + nama jurnal sebagai teks.

Organisasi resmi (UKM, komunitas, program/event) boleh memakai signature logo atau simbol di dalam logo mereka, dengan syarat: tidak dipotong, tidak divariasikan, tidak diganti warnanya, dan wordmark tidak diubah [Panduan Penggunaan Simbol Logo UGM sebagai Bagian dari Logo Lain].

## 6. Elemen grafis dan supergraphic

Panduan menyebut Supergraphic [SK, hlm. 33], tetapi teksnya rusak dan asetnya tidak tersedia. **Jangan membuat supergraphic sendiri** sampai aset resmi diperoleh `[PERLU VALIDASI TIM BRAND UGM]`.

## 7. Pola layout dan komponen UI (Observasi ugm.ac.id, diakses 2026-12-09)

Bukan aturan brand; dipakai agar produk digital terasa satu keluarga dengan situs utama. Detail dan screenshot: `observasi/ugm-ac-id/`.

| Komponen | Pola |
|---|---|
| Header | Bar `--ugm-biru`; kiri: logo Horizontal Stack-Up **putih**; kanan: tautan utilitas |
| Navigasi | Bar kedua `--ugm-biru-gelap`; teks putih 600; aktif/hover kuning |
| Konten | Latar putih, lebar 1200 px, judul Open Sans 600 biru |
| Aksen | Kuning untuk item aktif, tombol panah, label kategori |
| Footer | Latar `--ugm-biru`; pola search.ugm.ac.id: logo Horizontal Stack-Up putih + nama unit, alamat, kontak; tiga kolom tautan (judul kuning); bilah bawah © UGM |

## 8. Adaptasi per sistem

| Sistem | Status | Panduan |
|---|---|---|
| **OJS 3.3** | Child theme Default, diuji dengan artikel, terbitan, dan logo jurnal | `profiles/ojs-3.3/README.md` |
| WordPress 6 | Tema klasik dari kit, diuji dengan Theme Unit Test | `profiles/wordpress/README.md` |
| Laravel 13 | Layout Blade dari kit (+ Breeze/Tailwind), diuji | `profiles/laravel/README.md` |
| Moodle 4.5 LTS dan 5.3 | Child theme Boost, diuji di kedua versi | `profiles/moodle/README.md` |
| Aplikasi web lain (HTML, Django, React/Vue, app internal) | Web kit umum, diuji 1280/390 px | `kit/README.md` |
| Presentasi | Template resmi 2026 | `guidelines/04-ppt.md` |

## 9. Protokol kepatuhan agen AI

1. Baca `AGENTS.md`, lalu `brand/tokens.css`, `brand/logo-usage.md`, dan profil platform.
2. Pakai aset resmi apa adanya. Nilai brand hanya dari token atau dokumen ini.
3. Hal yang tidak diatur: jangan dikarang. Tulis `[PERLU VALIDASI TIM BRAND UGM]` dan laporkan.
4. Sebelum menyatakan selesai: jalankan `python scripts/check_brand.py`, telusuri `validation/brand-checklist.md`, dan untuk web ambil screenshot desktop + mobile.
5. Laporkan aturan yang tidak bisa dipenuhi beserta alasannya.
