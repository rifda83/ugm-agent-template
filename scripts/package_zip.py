"""Kemas template menjadi ZIP di folder induk. Usage: python scripts/package_zip.py [--tanpa-ppt]
--tanpa-ppt membuang assets/templates/ppt/*.pptx (≈ 33 MB) untuk proyek yang tidak butuh presentasi.
"""
import datetime, os, sys, zipfile

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
skip_ppt = "--tanpa-ppt" in sys.argv
name = f"ugm-agent-template-{datetime.date.today():%Y%m%d}{'-tanpa-ppt' if skip_ppt else ''}.zip"
out = os.path.join(os.path.dirname(ROOT), name)

n = 0
with zipfile.ZipFile(out, "w", zipfile.ZIP_DEFLATED) as z:
    for dp, dirs, fs in os.walk(ROOT):
        dirs[:] = [d for d in dirs if d not in ("__pycache__", ".git")]
        for f in fs:
            rel = os.path.relpath(os.path.join(dp, f), ROOT).replace(os.sep, "/")
            if f == ".DS_Store" or (skip_ppt and rel.startswith("assets/templates/ppt/") and f.endswith(".pptx")):
                continue
            z.write(os.path.join(dp, f), "ugm-agent-template/" + rel)
            n += 1
print(f"{out}: {n} file, {os.path.getsize(out) / 1048576:.1f} MB")
