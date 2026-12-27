# CekSehat — Asisten Triase & Perawatan Mandiri Berbasis AI

> **Triase cepat, aman, dan tetap nyambung meski koneksi goyah.**  
> Aplikasi web kesehatan preventif yang menggabungkan evaluasi urgensi terstruktur, panduan Gemini AI dengan *fallback* otomatis, katalog kondisi & obat, log vital berkala, serta alur eskalasi ke konsultan.

---

## Kenapa CekSehat Dibuat?

Banyak pengguna mencari info gejala secara acak di internet—hasilnya sering bikin panik, tidak terstruktur, atau malah gagal saat jaringan bermasalah. **CekSehat** dirancang untuk kebutuhan penilaian/kompetisi dengan fokus pada:

- **Keamanan & Ketahanan Alur:** Autentikasi sesi Laravel yang rapi (`RateLimiter`, normalisasi email, regenerasi *session*), serta `AiAgentService` yang mengirim `x-goog-api-key`, punya *timeout* & *retry* guard, dan otomatis turun ke `buildStructuredFallback()` saat API kosong, *rate-limited*, atau *timeout*.
- **Triase Berlapis (`LOW` / `MEDIUM` / `HIGH`):** Pemetaan keluhan awal ke langkah 0–24 jam, *red flags* yang jelas, dan eskalasi ke antrean konsultan.
- **Workspace Terpadu:** Satu ruang kerja Livewire untuk konsultasi, riwayat/antrean sesi, panduan kesehatan, katalog kondisi & obat, serta pencatatan suhu/nyeri berkala.

---

## Fitur Utama

| Modul | Ringkasan |
|---|---|
| **Landing & Auth** | Halaman masuk (`/`), login (`/login`), registrasi (`/register`), dan logout (`/logout`) dengan proteksi *guest/auth* & *rate limiting*. |
| **Workspace Konsultasi (`/konsultasi`)** | Komponen Livewire `HealthConsultation` dengan *chat* triase, riwayat sesi, dan filter antrean (`ALL`, `ESCALATED`, `RESOLVED`). |
| **Gemini + Fallback Terstruktur** | Integrasi `gemini-2.5-flash` via `config/services.php`; bila gagal/offline tetap mengeluarkan format penilaian, langkah awal, *red flags*, dan pertanyaan lanjutan. |
| **Log Vital Berkala** | Catat suhu (`°C`), skala nyeri (`0–10`), dan catatan per konsultasi untuk dirangkum ke konteks AI maupun ringkasan triase. |
| **Katalog Mandiri & Obat** | Pencarian kondisi & filter urgensi (`HomeCareCatalog`) serta referensi aturan pakai obat dasar. |
| **Eskalasi & Balasan Konsultan** | Teruskan sesi ke antrean konsultan dan tanggapi kasus yang membutuhkan tindak lanjut manusia. |

---

## Arsitektur Singkat

```text
Browser (Blade + Tailwind + Livewire)
  ├── / , /login , /register , /logout  ──▶ AuthController & routes/web.php
  └── /konsultasi (auth)                 ──▶ HealthConsultation (Livewire)
                                               ├── TriageService (evaluasi urgensi)
                                               ├── AiAgentService (Gemini API + fallback)
                                               └── SQLite (users, consultations, messages, health_guides)
