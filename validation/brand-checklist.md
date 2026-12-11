# Checklist Kepatuhan Brand UGM

Isi sebelum menyatakan pekerjaan selesai. Setiap butir bisa dicek; sumber dalam kurung.

## Otomatis
- [ ] `python scripts/check_brand.py` (Windows: `py -3 scripts/check_brand.py`) → OK. Memeriksa juga salinan kit dan kode tampilan aplikasi
- [ ] Tidak ada HEX di kode aplikasi selain `tokens.css` (dan satu file variabel preprocessor yang dicek): `check_brand.py` memeriksa semua file tampilan di luar folder template, `vendor/`, `node_modules/` dan hasil build

## Logo
- [ ] Logo berasal dari `assets/logo/` tanpa diubah (dibandingkan dengan file; tidak digambar ulang) [Larangan]
- [ ] Varian sesuai konteks di `brand/logo-usage.md` (horizontal/stack-up/tengah; putih di latar gelap; blok di atas foto)
- [ ] Simbol ≥ 57 px di layar / ≥ 15 mm di cetak [Penempatan, hlm. 2]
- [ ] Ruang kosong ≥ 1/4 tinggi logo di semua sisi [SK, hlm. 15]
- [ ] Rasio logo tidak berubah (`width:auto` atau `height:auto`)
- [ ] Alt text "Universitas Gadjah Mada"
- [ ] Bersama logo mitra: hanya Horizontal / Horizontal Stack-Up / Tengah Stack-Up, ukuran seimbang

## Lambang
- [ ] Tidak ada lambang di web, aplikasi, slide, atau jurnal [SK, hlm. 24]
- [ ] Lambang tidak bersebelahan dengan logo [Penggunaan Lambang UGM]

## Warna & huruf
- [ ] Warna hanya dari `var(--ugm-*)`
- [ ] Kuning hanya di latar biru/hitam
- [ ] Teks lolos WCAG AA (cek dengan alat kontras)
- [ ] Audit otomatis axe-core (WCAG 2.1 AA) di halaman utama, desktop dan mobile: 0 pelanggaran. Biru UGM yang gelap membuat tautan sulit dibedakan dari teks: beri garis bawah pada tautan di dalam paragraf
- [ ] Web: Albert Sans (teks), Open Sans (judul), Gama Serif (brand/display)
- [ ] Cetak: Pantone/CMYK dari `project.md` §3.1

## Tata letak (web)
- [ ] Header `--ugm-biru` dengan logo putih; navigasi `--ugm-biru-gelap`; aktif/hover kuning
- [ ] Footer `--ugm-biru`: logo Horizontal Stack-Up putih 61 px, nama/alamat/kontak unit (bukan kontak UGM pusat), kolom tautan, bilah bawah © UGM
- [ ] Screenshot desktop (1280 px) dan mobile (390 px) dicek: tidak ada elemen meluber, menu mobile bisa dibuka

## Kejujuran
- [ ] Semua adaptasi di luar dokumen resmi diberi label; yang belum pasti ditandai `[PERLU VALIDASI TIM BRAND UGM]`
- [ ] Butir yang gagal dilaporkan ke pengguna beserta alasannya
