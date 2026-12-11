# 03 · Sistem Lain

WordPress, Laravel, dan Moodle sudah punya profil di `profiles/`. Untuk sistem lain, **mulai dari `kit/`**: header, menu, footer, dan komponen siap pakai; `kit/README.md` menjelaskan letak markup per framework. Bagian di bawah ini adalah prinsip yang diterapkan kit (dan profil OJS 3.3), untuk dipakai bila kit tidak bisa dipakai apa adanya:

1. **Token.** Muat `brand/tokens.css` paling awal; semua gaya memakai `var(--ugm-*)`. Bila sistem memakai preprocessor yang butuh warna literal (LESS/SCSS), salin nilainya **satu kali** di satu file variabel dan tambahkan pengecekan seperti `scripts/check_brand.py` §4.
2. **Logo.** Header: `assets/logo/logo-horizontal-stackup-putih.svg` (atau `logo-horizontal-putih.svg` bila lebar) di bar `--ugm-biru`, tinggi ≥ 61 px, padding ≥ 1/4 tinggi. Footer: `logo-tengah-stackup-putih.svg`. Alt text: "Universitas Gadjah Mada". Logo ditautkan ke `https://ugm.ac.id`.
3. **Pola.** Header biru → bar navigasi `--ugm-biru-gelap` → konten putih 1200 px → footer biru pola search.ugm.ac.id: kolom identitas (logo Horizontal Stack-Up putih, nama unit, alamat, kontak), tiga kolom tautan berjudul kuning, bilah bawah © UGM + tautan (lihat `kit/index.html`).

## Catatan per sistem

| Sistem | Titik masuk | Catatan |
|---|---|---|
| WordPress | child theme; `wp_enqueue_style` untuk `tokens.css`; logo lewat `header.php` | jangan pakai Customizer untuk mengunggah logo UGM versi lain |
| Moodle | child theme Boost; SCSS preset (`$primary` = nilai `--ugm-biru`) + `tokens.css` di `extra_scss`/raw CSS | Boost butuh warna literal di SCSS (lihat poin 1) |
| Laravel / app internal | layout Blade: `<link>` ke `tokens.css`, komponen header/footer | jika memakai Tailwind, petakan `theme.extend.colors` ke `var(--ugm-*)` |
| Aplikasi desktop / dokumen | Gama Serif/Sans atau Office Typeface; warna dari token | cetak: Pantone/CMYK di `project.md` §3.1 |

Setelah membuat profil baru: simpan di `profiles/<sistem>/` beserta README (cara pasang, versi yang diuji, batasan), lalu tambahkan pengecekan salinannya ke `scripts/check_brand.py`.
