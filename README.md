# CekSehat Triage

Aplikasi web edukasi kesehatan preventif, triase gejala awal, dan eskalasi konsultasi yang dikembangkan untuk **Traspac Competition 2027**.

## Fitur Utama
- **Landing Page Interaktif (`/`):** Penjelasan alur kerja, skala triase (`LOW`, `MEDIUM`, `HIGH`), dan simulasi respons cepat tanpa harus login.
- **Triase Deterministik (`TriageService`):** Deteksi kata kunci tanda bahaya (*red flags*) di sisi server untuk konsistensi penilaian urgensi.
- **AI Preventif (`AiAgentService`):** Edukasi perawatan mandiri dan pencegahan awal menggunakan Groq API dengan *fallback* aman jika API tidak tersedia.
- **Alur Multi-Akun (Pasien & Konsultan):**
  - Pasien dapat mencatat keluhan, melihat riwayat pribadi, menyalin ringkasan triase, dan melakukan eskalasi.
  - Konsultan memiliki **antrean khusus** dengan filter (`Semua`, `Antre`, `Selesai`) untuk membalas sesi `ESCALATED` hingga berstatus `RESOLVED`.
- **Keamanan Autentikasi:** Password hashing (`min:8`, konfirmasi), *rate limiting* anti *brute-force* pada form masuk/daftar, regenerasi sesi, dan penguncian peran pasien di server.

## Tech Stack
- **Backend:** Laravel, Livewire
- **Frontend:** Blade, Tailwind CSS, Alpine.js (bawaan Livewire)
- **Database:** SQLite
- **AI Integration:** Groq API (`AI_API_KEY`, `AI_API_URL`, `AI_MODEL`)

## Cara Menjalankan di Lokal
1. Clone repository ini:
   ```bash
   git clone [https://github.com/luqman-Engginer/ceksehat-traspac.git](https://github.com/luqman-Engginer/ceksehat-traspac.git)
   cd ceksehat-traspac
