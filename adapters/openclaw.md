# Adapter: OpenClaw / OpenCode

Status: **stub, belum divalidasi untuk tool ini.**

Muat instruksi berikut sebagai system prompt / project rules, dengan urutan:
1. `AGENTS.md`: aturan wajib (≤ 3.000 karakter, aman untuk batas konteks kecil)
2. `SOUL.md`: prinsip dan etika
3. Bila tool bisa membaca file: `brand/tokens.css`, `brand/logo-usage.md`, dan profil di `profiles/`

Tool tanpa akses file: tempelkan isi `AGENTS.md` lalu lampirkan `brand/tokens.css`.
Setelah divalidasi, catat di sini cara memuat instruksi yang benar untuk OpenClaw / OpenCode beserta versi yang diuji.
