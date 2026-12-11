"""Bangun assets/MANIFEST.md dari file nyata di assets/. Jalankan ulang setiap kali aset berubah.
Usage: python scripts/build_manifest.py   (dari root template; butuh Pillow untuk dimensi PNG)
"""
import os, re, sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
ASSETS = os.path.join(ROOT, "assets")
SRC = "Visual Guidelines/Asset/Lambang dan Logo UGM"

# (pola path, kegunaan, asal, lisensi). Pola pertama yang cocok dipakai.
RULES = [
    (r"logo/.*-putih\.svg$", "Logo putih untuk latar gelap/foto (lihat brand/logo-usage.md)", f"turunan `{SRC}/SVG/Logo & wordmark.svg` (fill → #FFFFFF)", "Milik UGM; pemakaian sesuai Panduan Identitas Visual"),
    (r"logo/.*-hitam\.svg$", "Logo hitam untuk media satu warna", f"turunan `{SRC}/SVG/Logo & wordmark.svg` (fill → #373435)", "Milik UGM; pemakaian sesuai Panduan Identitas Visual"),
    (r"logo/.*\.svg$", "Logo resmi warna asli, vektor untuk layar", f"dipotong (viewBox) dari `{SRC}/SVG/Logo & wordmark.svg`", "Milik UGM; pemakaian sesuai Panduan Identitas Visual"),
    (r"logo/.*\.png$", "Logo resmi warna asli, raster resolusi tinggi", f"`{SRC}/*.png` (diganti nama)", "Milik UGM; pemakaian sesuai Panduan Identitas Visual"),
    (r"lambang/lambang-2d-hitam", "JANGAN DIPAKAI sampai dikonfirmasi (2D hanya putih/perak/emas, temuan L3)", f"`{SRC}/Lambang UGM-hitam.png`", "Milik UGM"),
    (r"lambang/", "Lambang: hanya dokumen resmi (ijazah, sertifikat Rektor, SK); DILARANG di web/app", f"`{SRC}/`", "Milik UGM"),
    (r"fonts/gama/", "Typeface Utama (Gama Serif/Sans) untuk desktop & PPT", "`Visual Guidelines/Asset/Template PPT/Font…` (tanpa duplikat)", "© UGM, fsType 8, tanpa teks lisensi `[PERLU VALIDASI TIM BRAND UGM]` untuk webfont & distribusi"),
    (r"templates/ppt/.*\.pptx$", "Template presentasi resmi 2026", "`Visual Guidelines/Asset/Template PPT/Template PPT 2026/`", "Milik UGM"),
    (r"templates/ppt/petunjuk", "Petunjuk penggunaan template PPT", "`Visual Guidelines/Guidelines/Panduan PPT/`", "Milik UGM"),
    (r"typography/", "Contoh specimen tipografi", "`Visual Guidelines/Asset/Tipografi/Tipografi.png`", "Milik UGM"),
    (r"reference/contoh-logo-sekunder", "Referensi visual lock-up fakultas/unit (contoh, bukan file siap pakai)", f"`{SRC}/PDF/Logo sekunder dan tersier.pdf`", "Milik UGM"),
]

def dims(path):
    if path.endswith(".png"):
        from PIL import Image
        with Image.open(path) as im:
            return f"{im.size[0]}×{im.size[1]} px"
    if path.endswith(".svg"):
        m = re.search(r'viewBox="([^"]+)"', open(path, encoding="utf-8").read(3000))
        if m:
            w, h = map(float, m.group(1).split()[2:])
            return f"rasio {w / h:.3f}"
    return "—"

def size(n):
    return f"{n / 1048576:.1f} MB" if n >= 1048576 else f"{n / 1024:.0f} KB"

rows, missing = [], []
for dp, _, fs in os.walk(ASSETS):
    for f in sorted(fs):
        p = os.path.join(dp, f)
        rel = os.path.relpath(p, ASSETS).replace(os.sep, "/")
        if rel == "MANIFEST.md":
            continue
        rule = next((r for r in RULES if re.search(r[0], rel)), None)
        if rule is None:
            missing.append(rel)
            continue
        rows.append(f"| `{rel}` | {f.rsplit('.', 1)[-1].upper()} | {dims(p)} | {size(os.path.getsize(p))} | {rule[1]} | {rule[2]} | {rule[3]} |")
if missing:  # setiap aset wajib punya kegunaan; jangan diam-diam lolos
    sys.exit("Aset tanpa aturan di RULES: " + ", ".join(missing))

out = f"""# MANIFEST Aset

Dibangkitkan oleh `scripts/build_manifest.py`; **jangan diedit manual**. Total: {len(rows)} file.
Aturan pemakaian: `brand/logo-usage.md`. Token warna/huruf: `brand/tokens.css`.

| Path | Format | Dimensi | Ukuran | Kegunaan | Asal | Lisensi |
|---|---|---|---|---|---|---|
""" + "\n".join(rows) + """

## Tidak disalin (tersedia di sumber asli `source/Visual Guidelines/Asset/`)

| File | Alasan |
|---|---|
| `Lambang dan Logo UGM/EPS/*.eps`, `CDR/*.cdr` | format kerja desainer untuk percetakan; besar (sampai 15 MB) |
| `CDR/Backup_of_*.cdr` | cadangan otomatis CorelDRAW |
| `SVG/Lambang UGM & wordmark.svg`, `SVG/Logo sekunder dan tersier.svg` | lembar multi-varian; lambang tidak dipakai di layar, sekunder hanya contoh |
| `Template PPT/Template 1`, `Template 2` | generasi lama; dipakai Template PPT 2026 |
| `Font UGM/*.rar`, `* 2.otf`, `.DS_Store` | duplikat / sampah sistem |
"""
open(os.path.join(ASSETS, "MANIFEST.md"), "w", encoding="utf-8").write(out)
print(f"MANIFEST.md: {len(rows)} file")
