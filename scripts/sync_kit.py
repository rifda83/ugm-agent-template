"""Salin brand/tokens.css ke semua salinannya, lalu kit/{css,js,img,fonts} ke setiap salinan kit di proyek: profil maupun aplikasi (folder `ugm/` yang memuat css/ugm.css).
Jalankan setelah mengubah kit/ atau brand/tokens.css. Usage: python scripts/sync_kit.py"""
import glob, os, shutil

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
tok = os.path.join(ROOT, "brand", "tokens.css")
for dst in ("kit/css", "profiles/ojs-3.3/ugmTheme/styles", "profiles/moodle/ugm/style"):  # salinan token di luar folder ugm/
    if os.path.isdir(os.path.join(ROOT, dst)):
        shutil.copyfile(tok, os.path.join(ROOT, dst, "tokens.css"))
SKIP_DIRS = {".git", "node_modules", "vendor", "storage", "cache", "__pycache__", "dist", "build"}  # sama dengan check_brand.py
copies = []
for dp, dirs, fs in os.walk(ROOT):
    dirs[:] = [d for d in dirs if d not in SKIP_DIRS]
    if os.path.basename(dp) == "ugm" and os.path.isfile(os.path.join(dp, "css", "ugm.css")):
        copies.append(dp)
for dst in copies:
    for part in ("css", "js", "img", "fonts"):
        shutil.rmtree(os.path.join(dst, part), ignore_errors=True)
        shutil.copytree(os.path.join(ROOT, "kit", part), os.path.join(dst, part))
    print("disinkronkan:", os.path.relpath(dst, ROOT))
