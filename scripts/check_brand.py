"""Cek konsistensi inti brand. Usage: python scripts/check_brand.py (dari root template). Exit 1 bila ada yang gagal."""
import os, re, sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
read = lambda *p: open(os.path.join(ROOT, *p), encoding="utf-8").read()
fails = []

tokens = dict(re.findall(r"--(ugm-[\w-]+):\s*(#[0-9A-Fa-f]{6})", read("brand", "tokens.css")))

# 1. Token biru = fill logo resmi; varian putih/hitam hanya memuat warnanya sendiri
logo_dir = os.path.join(ROOT, "assets", "logo")
expect = {"": tokens["ugm-biru-logo"],"-putih": tokens["ugm-putih"], "-hitam": tokens["ugm-hitam"]}
for f in os.listdir(logo_dir):
    if f.endswith(".svg"):
        suffix = next((s for s in ("-putih", "-hitam") if f.endswith(s + ".svg")), "")
        found = {h.upper() for h in re.findall(r"#[0-9A-Fa-f]{6}", read("assets", "logo", f))}
        if found != {expect[suffix].upper()}:
            fails.append(f"{f}: warna {found}, diharapkan {expect[suffix]}")

# 2. Setiap file yang disebut di logo-usage.md ada
usage = read("brand", "logo-usage.md")
for name in set(re.findall(r"`((?:assets/[\w./-]+)|(?:logo-[\w-]+\.svg))`", usage)):
    path = os.path.join(ROOT, name) if name.startswith("assets/") else os.path.join(logo_dir, name)
    if not os.path.exists(path):
        fails.append(f"logo-usage.md menyebut file yang tidak ada: {name}")

# 3. MANIFEST mencakup semua aset
manifest = read("assets", "MANIFEST.md")
for dp, _, fs in os.walk(os.path.join(ROOT, "assets")):
    for f in fs:
        rel = os.path.relpath(os.path.join(dp, f), os.path.join(ROOT, "assets")).replace(os.sep, "/")
        if rel != "MANIFEST.md" and f"`{rel}`" not in manifest:
            fails.append(f"MANIFEST tidak memuat {rel}; jalankan scripts/build_manifest.py")

# 4. Tema OJS 3.3 memakai salinan identik + variabel LESS literal = token
theme = os.path.join("profiles", "ojs-3.3", "ugmTheme")
if os.path.isdir(os.path.join(ROOT, theme)):
    if read(theme, "styles", "tokens.css") != read("brand", "tokens.css"):
        fails.append(f"{theme}/styles/tokens.css berbeda dari brand/tokens.css; salin ulang")
    for f in os.listdir(os.path.join(ROOT, theme, "images")):
        if read(theme, "images", f) != read("assets", "logo", f):
            fails.append(f"{theme}/images/{f} berbeda dari assets/logo/{f}")
    php = read(theme, "UgmThemePlugin.inc.php")
    for var, tok in (("bg-base", "ugm-biru"), ("primary", "ugm-biru"), ("yes", "ugm-status-sukses"), ("no", "ugm-status-galat")):
        m = re.search(rf"@{var}:\s*(#[0-9A-Fa-f]{{6}})", php)
        if not m or m.group(1).upper() != tokens[tok].upper():
            fails.append(f"@{var} di UgmThemePlugin.inc.php ({m and m.group(1)}) != --{tok} ({tokens[tok]})")

# 4b. Web kit umum: salinan token/logo identik; tidak ada HEX di CSS/HTML/JS kit selain tokens.css
import filecmp
if os.path.isdir(os.path.join(ROOT, "kit")):
    if read("kit", "css", "tokens.css") != read("brand", "tokens.css"):
        fails.append("kit/css/tokens.css berbeda dari brand/tokens.css; salin ulang")
    for f in os.listdir(os.path.join(ROOT, "kit", "img")):
        if read("kit", "img", f) != read("assets", "logo", f):
            fails.append(f"kit/img/{f} berbeda dari assets/logo/{f}")
    for f in os.listdir(os.path.join(ROOT, "kit", "fonts")):
        if not filecmp.cmp(os.path.join(ROOT, "kit", "fonts", f), os.path.join(ROOT, theme, "fonts", f), shallow=False):
            fails.append(f"kit/fonts/{f} berbeda dari {theme}/fonts/{f}")
    for dp, _, fs in os.walk(os.path.join(ROOT, "kit")):
        for f in fs:
            if f.endswith((".css", ".html", ".js")) and f != "tokens.css":
                rel = os.path.relpath(os.path.join(dp, f), ROOT)
                for hx in re.findall(r"#[0-9A-Fa-f]{6}\b", read(rel)):
                    fails.append(f"{rel}: HEX {hx} di luar tokens.css; pakai var(--ugm-*)")

# 4c. Setiap salinan kit di proyek (folder ugm/ berisi css/ugm.css: profil maupun aplikasi) identik dengan kit/
SKIP_DIRS = {".git", "node_modules", "vendor", "storage", "cache", "__pycache__", "dist", "build"}
def walk(top):
    for dp, dirs, fs in os.walk(top):
        dirs[:] = [d for d in dirs if d not in SKIP_DIRS]
        yield dp, dirs, fs
kit_copies = [dp for dp, dirs, fs in walk(ROOT)
              if os.path.basename(dp) == "ugm" and os.path.isfile(os.path.join(dp, "css", "ugm.css"))]
for dst in kit_copies:
    for part in ("css", "js", "img", "fonts"):
        a, b = os.path.join(ROOT, "kit", part), os.path.join(dst, part)
        names = sorted(os.listdir(a))
        bad = names != sorted(os.listdir(b)) if os.path.isdir(b) else True
        bad = bad or any(filecmp.cmpfiles(a, b, names, shallow=False)[1:])
        if bad:
            fails.append(f"{os.path.relpath(b, ROOT)} berbeda dari kit/{part}; jalankan scripts/sync_kit.py")

# 4d. Tema Moodle: salinan token/logo/font identik + $primary = --ugm-biru
mtheme = os.path.join("profiles", "moodle", "ugm")
if os.path.isdir(os.path.join(ROOT, mtheme)):
    if read(mtheme, "style", "tokens.css") != read("brand", "tokens.css"):
        fails.append(f"{mtheme}/style/tokens.css berbeda dari brand/tokens.css; salin ulang")
    for f in os.listdir(os.path.join(ROOT, mtheme, "pix")):
        if f.endswith(".svg") and read(mtheme, "pix", f) != read("assets", "logo", f):
            fails.append(f"{mtheme}/pix/{f} berbeda dari assets/logo/{f}")
    for f in os.listdir(os.path.join(ROOT, mtheme, "fonts")):
        if not filecmp.cmp(os.path.join(ROOT, mtheme, "fonts", f), os.path.join(ROOT, "kit", "fonts", f), shallow=False):
            fails.append(f"{mtheme}/fonts/{f} berbeda dari kit/fonts/{f}")
    m = re.search(r"\$primary:\s*(#[0-9A-Fa-f]{6})", read(mtheme, "scss", "pre.scss"))
    if not m or m.group(1).upper() != tokens["ugm-biru"].upper():
        fails.append(f"$primary di {mtheme}/scss/pre.scss ({m and m.group(1)}) != --ugm-biru ({tokens['ugm-biru']})")

# 6. Kode aplikasi proyek (di luar folder template): tidak ada HEX di file tampilan; warna lewat var(--ugm-*).
#    Folder template, salinan kit, vendor, node_modules dan hasil build tidak diperiksa.
TEMPLATE_DIRS = {"assets", "brand", "docs", "kit", "observasi", "profiles", "scripts", "validation", "guidelines", "adapters", ".claude"}
VIEW_EXT = (".blade.php", ".html", ".htm", ".vue", ".jsx", ".tsx", ".svelte", ".twig", ".tpl", ".mustache")
STYLE_EXT = (".css", ".scss", ".sass", ".less")
app_files = 0
for name in os.listdir(ROOT):
    top = os.path.join(ROOT, name)
    if not os.path.isdir(top) or name in TEMPLATE_DIRS or name in SKIP_DIRS:
        continue
    for dp, dirs, fs in walk(top):
        dirs[:] = [d for d in dirs if os.path.join(dp, d) not in kit_copies]
        for f in fs:
            if not f.endswith(VIEW_EXT + STYLE_EXT) or f.endswith(".min.css"):
                continue
            path = os.path.join(dp, f)
            rel = os.path.relpath(path, ROOT).replace(os.sep, "/")
            text = open(path, encoding="utf-8", errors="replace").read()
            if f == "tokens.css" and text == read("brand", "tokens.css"):
                continue
            app_files += 1
            pattern = r"#[0-9A-Fa-f]{6}\b|#[0-9A-Fa-f]{3}\b" if f.endswith(STYLE_EXT) else r"#[0-9A-Fa-f]{6}\b"
            found = sorted(set(re.findall(pattern, text)))
            if found:
                fails.append(f"{rel}: HEX {', '.join(found[:4])}{' …' if len(found) > 4 else ''} di kode aplikasi; pakai var(--ugm-*) atau hapus berkas bawaan framework yang tidak dipakai")
if app_files:
    print(f"kode aplikasi: {app_files} file tampilan diperiksa, {len(kit_copies)} salinan kit")

# 5. File agen universal harus ringkas (≤ 3.000 karakter)
for f in ("AGENTS.md", "SOUL.md"):
    n = len(read(f))
    print(f"{f}: {n} karakter")
    if n > 3000:
        fails.append(f"{f} {n} karakter > 3000")

print("\n".join(fails) or "OK: token, logo, logo-usage, MANIFEST, tema OJS, web kit, profil WordPress/Laravel/Moodle, kode aplikasi, panjang AGENTS/SOUL konsisten")
sys.exit(1 if fails else 0)
