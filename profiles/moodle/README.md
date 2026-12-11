# Profil Moodle: tema UGM (child theme Boost)

Diuji 10 Des 2026 pada **Moodle 4.5.16+ LTS** (PHP 8.3) dan **Moodle 5.3.2+** (PHP 8.4, struktur `public/`), PostgreSQL 17: halaman login, beranda, dashboard, halaman kursus, panel notifikasi, menu pengguna, 1280 / 700 / 390 px. Satu folder tema yang sama untuk kedua versi.

Berbeda dari profil lain, tema ini **tidak** memuat `kit/css/ugm.css`: gaya global kit (body, h1, form) akan bertabrakan dengan Bootstrap di Moodle. Yang dipakai: token (`style/tokens.css`), font, logo, dan pola header/footer kit.

## Isi `ugm/`

| File | Fungsi |
|---|---|
| `config.php`, `version.php`, `lib.php` | child theme Boost; layout diwarisi dari Boost |
| `scss/pre.scss` | variabel Bootstrap: `$primary` (literal, dicek sama dengan `--ugm-biru`), tinggi navbar 91 px, font |
| `scss/ugm.scss` | navbar biru, logo, footer UGM; semua warna `var(--ugm-*)` |
| `style/tokens.css` | salinan identik `brand/tokens.css` |
| `templates/theme_boost/navbar.mustache` | override: logo UGM putih + nama situs (Gama Serif) |
| `templates/theme_boost/footer.mustache` | override: footer UGM pola search.ugm.ac.id (logo, unit, alamat, kontak, kolom tautan, bilah bawah) sebelum footer Boost |
| `templates/core/login_panel.mustache` | Moodle 5.x: panel kiri login biru UGM (logo + nama situs), menggantikan foto dan statistik promosi Moodle |
| `classes/output/core_renderer.php` | URL logo, alamat, Google Fonts di `<head>`; logo UGM biru di form login bila admin belum mengunggah logo |
| `settings.php`, `lang/en/theme_ugm.php` | pengaturan footer: nama unit, alamat, email, telepon, kolom tautan |
| `pix/`, `fonts/` | logo putih resmi, Gama Serif, favicon (salinan favicon Boost; favicon UGM belum ditetapkan) |

## Pasang

1. Salin `ugm/` ke `theme/ugm/` (Moodle 4.x) atau `public/theme/ugm/` (Moodle 5.x).
2. Login admin → Moodle mendeteksi plugin baru → **Upgrade Moodle database now** (atau `php admin/cli/upgrade.php`).
3. **Site administration › Appearance › Themes** → pilih **UGM**.
4. **Site administration › Appearance › Themes › UGM** → isi nama unit, alamat, email, dan telepon di footer. **Kolom tautan di footer**: satu baris per tautan, `Judul kolom|Label|URL`; bawaannya tautan UGM.
5. Nama di navbar = **Short name for site** (Site administration › General › Site home settings).
6. Setelah mengubah file tema: **Purge all caches**, lalu hard refresh browser (Moodle sempat menyajikan CSS cadangan selama kompilasi).

## Keputusan dan batasan

- Navbar Moodle satu baris (tidak ada bar menu kedua seperti kit) karena layout Boost bergantung pada tinggi navbar tetap.
- **Logo navbar tampil mulai 768 px** (sama seperti brand Boost). Di bawahnya ikon Moodle (±214 px untuk admin) ditambah ikon plugin pihak ketiga (±34 px per plugin) tidak menyisakan ruang untuk logo 61 px (simbol ≥ 57 px), dan logo tidak boleh dikecilkan atau dipotong. Logo tetap tampil di footer. Diuji dengan plugin navbar tiruan (pola `render_navbar_output`) sebanyak 1–3 item pada 600–1280 px: tidak ada yang terpotong atau bertabrakan; sebelumnya, dengan batas 576 px, tombol "Edit mode" terdorong keluar layar.
- Panel notifikasi/pesan berada di dalam navbar; ikonnya dipaksa biru agar tidak putih di atas putih.
- Halaman login: logo UGM biru di atas form (4.5 dan 5.x). Di 5.x layar lebar, logo pindah ke panel kiri biru dan tidak digandakan. Logo yang diunggah admin (Appearance › Logos) tetap diutamakan.
- Moodle 5.x: komponen Moodle Design System memakai token font sendiri (`--mds-font-family-base`, Noto Sans); tema mengarahkannya ke font UGM. Nama pengguna dan label "Edit mode" di navbar dibuat putih.
- **Mode gelap** (Moodle 5.x, `theme_boost | enablecolourmodes`): judul biru dan teks hitam UGM hanya berlaku di mode terang; di mode gelap konten memakai palet Moodle (biru UGM di latar gelap kontrasnya 1,4). Navbar dan footer tetap biru UGM. Diuji: 0 teks di bawah kontras 4,5 di dashboard dan kursus.
- **RTL** (diuji dengan paket bahasa Arab di 5.3): Moodle membalik CSS tema otomatis; logo pindah ke kanan tanpa ikut terbalik, ruang kosong tetap 15 px. Teks Arab memakai font cadangan (Albert Sans tidak punya huruf Arab).
- Tautan di dalam teks pada area konten diberi garis bawah: biru UGM dan teks hitam UGM terlalu mirip (±1,1:1) untuk dibedakan dari warna saja (WCAG 1.4.1).
- **Audit aksesibilitas axe-core (WCAG 2.1 AA)** di login, dashboard, kursus, profil, dan beranda situs pada 4.5 dan 5.3: 0 pelanggaran.

## Uji lokal

Moodle 4.5 (di bawah). Moodle 5.x: pakai `docker-compose.test-5.yml` (port 8084, `APACHE_DOCUMENT_ROOT=/var/www/html/public`), unduh `stable503/moodle-latest-503.tgz`, dan jalankan installer yang sama dengan `--wwwroot=http://localhost:8084`.


```bash
docker compose -f docker-compose.test.yml -p ugmmoodle up -d
docker exec ugmmoodle-moodle-1 sh -c 'cd /var/www/html && curl -sSL https://download.moodle.org/download.php/direct/stable405/moodle-latest-405.tgz | tar xz --strip-components=1 && chown -R www-data:www-data /var/www/moodledata'
docker exec -u www-data ugmmoodle-moodle-1 php /var/www/html/admin/cli/install.php --wwwroot=http://localhost:8083 --dataroot=/var/www/moodledata --dbtype=pgsql --dbhost=db --dbname=moodle --dbuser=moodle --dbpass=moodle --fullname="Moodle Uji" --shortname=uji --adminuser=admin --adminpass='<kata-sandi>' --adminemail=admin@example.com --non-interactive --agree-license
docker exec -u www-data ugmmoodle-moodle-1 php /var/www/html/admin/cli/cfg.php --name=theme --set=ugm
docker compose -p ugmmoodle down -v
```
