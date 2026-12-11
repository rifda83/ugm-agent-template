# 01 · Token Visual

Sumber nilai: **`brand/tokens.css`** (satu-satunya). Contoh pemakaian lengkap: `kit/css/ugm.css`. File ini menjelaskan cara memakainya; nilai HEX sengaja tidak diulang di sini agar tidak ada dua sumber.

## Pemakaian

```html
<link rel="stylesheet" href="brand/tokens.css">
<style>
  .site-header { background: var(--ugm-biru); color: var(--ugm-putih); }
  .nav-bar     { background: var(--ugm-biru-gelap); }
  .nav-bar a:hover, .nav-bar a[aria-current] { color: var(--ugm-kuning); }
  body         { font-family: var(--ugm-font-teks); line-height: var(--ugm-tinggi-baris); color: var(--ugm-hitam); }
  h1, h2       { font-family: var(--ugm-font-judul); font-weight: 600; color: var(--ugm-biru); }
  .brand-title { font-family: var(--ugm-font-brand); }
  .container   { max-width: var(--ugm-lebar-konten); margin-inline: auto; }
</style>
```

Font web: Albert Sans (400, 600) dan Open Sans (600) dari Google Fonts atau di-host sendiri; Gama Serif dari `assets/fonts/gama/` (konversi ke WOFF: lihat `profiles/ojs-3.3/ugmTheme/fonts/`).

## Peran token

| Token | Peran | Status |
|---|---|---|
| `--ugm-biru` | header, footer, judul, tautan, tombol utama | Adaptasi: mengikuti ugm.ac.id |
| `--ugm-biru-gelap` | bar navigasi kedua | Adaptasi: mengikuti ugm.ac.id |
| `--ugm-biru-logo` | warna di file logo; **jangan dipakai untuk mewarnai ulang** | Baku (P111-16C) |
| `--ugm-kuning` | aksen: item aktif, label, garis | Baku (P7-8C) |
| `--ugm-hitam` | teks | Baku (Process Black) |
| `--ugm-abu-tua` / `--ugm-abu-muda` | teks sekunder / latar seksi | Baku (P179-13C / P179-1C) |
| `--ugm-putih` | latar; teks dan logo di atas biru | Adaptasi |
| `--ugm-emas` | simulasi Gold Foil; bukan untuk teks | Adaptasi |
| `--ugm-status-galat` / `--ugm-status-sukses` | pesan galat/sukses di form dan notifikasi; selalu disertai teks | Adaptasi teknis, bukan warna brand `[PERLU VALIDASI]` |
| `--ugm-font-teks` / `-judul` / `-brand` | Albert Sans / Open Sans / Gama Serif | Adaptasi web (ugm.ac.id) + Baku (Gama) |
| `--ugm-logo-simbol-min` | 57 px | Adaptasi dari 15 mm |

## Larangan

- Tidak ada HEX di luar `tokens.css`. Butuh warna baru → tanyakan ke pengguna, jangan dikarang.
- Kuning tidak untuk teks/ikon di latar putih (kontras 1,48).
- Gradien, bayangan berwarna, dan warna di luar token tidak dipakai untuk elemen brand.
