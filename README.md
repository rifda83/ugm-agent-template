# UGM Agent Template

Folder awal untuk setiap proyek digital Universitas Gadjah Mada yang dikerjakan bersama agen AI (Claude Code dan lainnya). Isinya membuat hasil kerja tetap berciri UGM dan sesuai Panduan Identitas Visual (SK Rektor 1398/UN1.P/SK/HUKOR/2017).

## Untuk apa

Agen AI cenderung mengarang warna, memakai logo UGM hasil unduhan acak, atau menaruh lambang di situs web. Template ini memberi agen satu sumber kebenaran: token warna/huruf (`brand/tokens.css`), aset resmi, aturan singkat (`AGENTS.md`), dan skrip audit. Hasilnya, jurnal OJS, situs WordPress, aplikasi Laravel, Moodle, atau aplikasi web lain langsung tampil dengan header, menu, dan footer bergaya ugm.ac.id.

## Status pengujian

| Platform | Versi diuji | Cara uji |
|---|---|---|
| OJS | 3.3.0-25 | `profiles/ojs-3.3/docker-compose.test.yml` |
| WordPress | 6 (Theme Unit Test) | `profiles/wordpress/docker-compose.test.yml` |
| Laravel | 13 (Blade, Breeze/Tailwind 3, Tailwind 4) | lihat `profiles/laravel/README.md` |
| Moodle | 4.5 LTS, 5.3 (termasuk mode gelap dan RTL) | `profiles/moodle/docker-compose.test*.yml` |
| Web kit | 1280 px dan 390 px | buka `kit/index.html` |

Semua platform diaudit dengan axe-core (WCAG 2.1 AA): 0 pelanggaran. Uji dogfood: agen baru membangun aplikasi Laravel peminjaman ruang dari template ini dan lolos `check_brand.py`. Kredensial di file `docker-compose.test*.yml` hanya untuk uji lokal.

## Cara pakai

1. Salin (`git clone`, atau ekstrak ZIP) folder ini menjadi **root proyek baru**. Aplikasi dibuat di subfolder, mis. `aplikasi/` (`composer create-project laravel/laravel aplikasi`), sehingga file template dan file framework tidak bercampur dan `CLAUDE.md` UGM tetap termuat saat agen dibuka di root.
   - Framework yang membuat `CLAUDE.md`/`AGENTS.md` sendiri (Laravel 12+ dengan Laravel Boost): ganti isi keduanya di subfolder aplikasi dengan rujukan ke aturan UGM (lihat `profiles/laravel/README.md`).
2. Buka dengan Claude Code: `CLAUDE.md` otomatis memuat `AGENTS.md` + `SOUL.md`. Jalankan `/init-project`.
   OJS 3.3, WordPress, Laravel, Moodle: pakai profil di `profiles/`. Aplikasi web lain: mulai dari `kit/` (lihat `kit/README.md`).
3. Agen lain: lihat `adapters/` (muat `AGENTS.md` sebagai instruksi sistem).
4. Sebelum rilis: `/audit-brand` atau `python scripts/check_brand.py` + `validation/brand-checklist.md`.

## Isi

| Path | Isi |
|---|---|
| `AGENTS.md`, `SOUL.md`, `CLAUDE.md` | instruksi agen (universal ≤ 3.000 karakter; Claude Code) |
| `project.md` | panduan lengkap bersitasi: warna, tipografi, logo, lambang, pola UI |
| `brand/tokens.css` | **satu-satunya** sumber warna/huruf layar |
| `brand/logo-usage.md` | file logo mana untuk konteks apa |
| `assets/` | logo (PNG, SVG biru/putih/hitam), lambang, font Gama, template PPT 2026; daftar di `assets/MANIFEST.md` |
| `kit/` | **web kit umum** (HTML/CSS/JS tanpa framework): header, menu, footer, tombol, kartu, form, tabel; dipakai di platform web apa pun |
| `guidelines/` | 01 token · 03 sistem lain · 04 presentasi |
| `profiles/ojs-3.3/` | **tema OJS 3.3 siap pasang** (diuji) |
| `profiles/wordpress/` | tema WordPress dari kit (diuji WP 6) |
| `profiles/laravel/` | layout Blade + config menu/alamat, varian Breeze (Tailwind 3) dan Tailwind 4 (diuji Laravel 13) |
| `profiles/moodle/` | child theme Boost (diuji Moodle 4.5 LTS dan 5.3) |
| `observasi/ugm-ac-id/` | screenshot dan catatan pola ugm.ac.id (2026-12-09) |
| `validation/brand-checklist.md` | checklist kepatuhan |
| `scripts/` | `check_brand.py` (template + kode aplikasi), `sync_kit.py`, `build_manifest.py`, `package_zip.py` |
| `docs/reconciliation-report.md` | asal setiap nilai brand, konflik antar dokumen, dan pertanyaan untuk tim brand |
| `.claude/` | izin minimal (aset & token dilindungi) dan perintah `/init-project`, `/audit-brand` |

## Perawatan

- Aset berubah → `python scripts/build_manifest.py` lalu `python scripts/check_brand.py`.
- Token berubah → salin juga ke `profiles/ojs-3.3/ugmTheme/styles/tokens.css` (dan `@bg-base` di `UgmThemePlugin.inc.php` bila `--ugm-biru` berubah); `check_brand.py` akan gagal bila lupa.
- Kit atau token berubah → `python scripts/sync_kit.py` (menyalin ulang ke semua profil).
- Kemas: `python scripts/package_zip.py` (opsi `--tanpa-ppt` untuk ZIP ±10 MB).

## Hal terbuka (tanyakan ke brand@ugm.ac.id)

Tanda `[PERLU VALIDASI TIM BRAND UGM]` di dokumen. Ringkasnya: komposisi lock-up unit (label "Y"), lambang 2D hitam, favicon/ikon aplikasi, file logo tipografi dan supergraphic.

## Hak cipta

Semua logo, lambang, dan font Gama adalah milik Universitas Gadjah Mada; pemakaian tunduk pada Panduan Identitas Visual UGM. Template OJS mengandung salinan template GPL v3 dari PKP.
