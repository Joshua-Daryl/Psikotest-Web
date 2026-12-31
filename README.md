# PsikoNusa — Platform Pemeriksaan Psikologi Online Resmi WNI

Website psikotes **Three-Layer Architecture** siap upload untuk dua segmen utama:
1. **CPMI / PMI & Mitra P3MI** — Surat Keterangan Psikologi Resmi (Bahasa Indonesia / Bilingual) dengan QR verifikasi.
2. **Pelajar & Profesional Global** — Laporan Asesmen Psikologi lengkap berbahasa Inggris (ID/EN).

## Tech Stack
- **Backend & UI**: Laravel 12 + Livewire 3 + Tailwind CSS v4 (Vite)
- **Database**: MySQL 8 (UTF8MB4, InnoDB, AES-256 encrypted PII untuk NIK/Paspor)
- **Cache, Session, Timer & Queue**: Redis (`predis/predis`)
- **Object Storage**: S3-compatible private storage (IDCloudHost / Cloudflare R2 / Biznet Neo / MinIO / AWS S3)
- **Payment Gateway**: Midtrans Snap (QRIS/VA/e-Wallet/CC), Xendit Invoice, PayPal (peserta luar negeri) + Mode Sandbox otomatis bila API key belum diisi
- **WhatsApp OTP & Notifikasi**: Fonnte & Meta WhatsApp Cloud API (dengan driver `log` untuk dev)
- **PDF & QR**: DomPDF (`barryvdh/laravel-dompdf`) + `simple-qrcode` (SVG base64 inline)
- **Excel/CSV Import & Export**: `openspout/openspout`
- **Infrastruktur**: VPS Indonesia + Nginx + PHP-FPM 8.3 + Supervisor + Cloudflare (HTTPS/TLS, Real IP forwarding)

## Arsitektur Three-Layer
1. **Presentation Layer**
   - `app/Livewire/` (Public, Auth, Participant, Psychologist, Partner, Admin)
   - `app/Http/Controllers/` (Webhook, DocumentDownload, ExamProctorApi, Export)
   - `app/Http/Middleware/` (`role`, `otp.verified`, `2fa`, `audit`, `SecurityHeaders`, `SetLocale`)
   - `resources/views/` & `resources/js/` (Tailwind + Exam Proctoring Guard JS)
2. **Business / Service Layer**
   - `app/Services/` (`PaymentGatewayService`, `ExamTimerService`, `ProctoringService`, `ScoringService`, `DocumentService`, `OtpService`, `WhatsAppService`, `TwoFactorService`, `StorageService`, `ExcelService`, `AuditService`)
   - `app/Jobs/` (`AutoScoreSessionJob`, `SendExamReminderJob`)
   - `app/Enums/` (`UserRole`, `ParticipantCategory`, `OrderStatus`, `ExamSessionStatus`, `ResultStatus`, `DocumentStatus`, `QuestionType`, `ViolationType`)
3. **Data Access / Persistence Layer**
   - `app/Repositories/Contracts/` & `app/Repositories/Eloquent/` (di-bind via `RepositoryServiceProvider`)
   - `app/Models/` & `database/migrations/` (20+ tabel MySQL 8)

## Deploy ke Railway

Railpack membangun aplikasi dan menjalankan `start-container.sh` (migrasi, data awal, scheduler, queue, web).
Butuh MySQL, Redis, dan volume di `/app/storage/app/private` (foto identitas dan PDF).

| Variable | Isi |
|---|---|
| `APP_KEY` | hasil `php artisan key:generate --show`. Jangan diganti setelah ada data (NIK terenkripsi) |
| `APP_URL` | `https://${{RAILWAY_PUBLIC_DOMAIN}}` |
| `DB_URL` | `${{MySQL.MYSQL_URL}}` |
| `REDIS_URL` | `${{Redis.REDIS_URL}}` |
| `ADMIN_EMAIL`, `ADMIN_PASSWORD` | super admin pertama (min. 12 karakter) |
| `FONNTE_TOKEN`, `WHATSAPP_DRIVER=fonnte` | wajib agar OTP terkirim |
| `MIDTRANS_SERVER_KEY`, `MIDTRANS_CLIENT_KEY`, `MIDTRANS_IS_PRODUCTION` | pembayaran |

Daftarkan `https://<domain>/api/webhooks/midtrans` sebagai Payment Notification URL di Midtrans.
Di produksi, akun staf wajib mengaktifkan 2FA saat pertama login, simulasi pembayaran dan PayPal nonaktif.

## Akun Demo (hanya `APP_ENV=local`)
| Peran | Email | Password |
|---|---|---|
| Super Admin | `superadmin@psikonusa.id` | `Admin#Psiko2026!` |
| Admin Lembaga | `admin@psikonusa.id` | `Admin#Psiko2026!` |
| Staf Keuangan | `finance@psikonusa.id` | `Finance#Psiko2026!` |
| Psikolog 1 (SIPP aktif) | `psikolog1@psikonusa.id` | `Psikolog#2026!` |
| Psikolog 2 (EN/Student) | `psikolog2@psikonusa.id` | `Psikolog#2026!` |
| Mitra P3MI | `mitra@nkm-p3mi.id` | `Mitra#Psiko2026!` |
| Peserta CPMI | `peserta.cpmi@example.com` | `Peserta#2026!` |
| Peserta Pelajar (EN) | `student@example.com` | `Peserta#2026!` |

> **Wajib ganti seluruh kata sandi dan kunci `.env` sebelum go-live produksi.**

## Cara Deploy ke VPS Indonesia (Siap Upload)

### Opsi A — Native VPS (Ubuntu 22.04/24.04 + Nginx + PHP 8.3 + MySQL 8 + Redis)
```bash
git clone ... /var/www/psikonusa   # atau upload ZIP & ekstrak
cd /var/www/psikonusa
cp .env.example .env
# Edit .env: DB_*, REDIS_*, AWS_* (S3), MIDTRANS_*/XENDIT_*, FONNTE_TOKEN, APP_URL
chmod +x deploy.sh deploy/backup-daily.sh
./deploy.sh
```
Tambahkan worker Supervisor dari `deploy/supervisor/psikonusa-worker.conf` dan crontab:
```cron
* * * * * cd /var/www/psikonusa && php artisan schedule:run >> /dev/null 2>&1
0 2 * * * /var/www/psikonusa/deploy/backup-daily.sh >> /var/log/psikonusa-backup.log 2>&1
```

### Opsi B — Docker Compose (App + Queue + Scheduler + Nginx + MySQL 8 + Redis + MinIO S3)
```bash
cp .env.example .env
# Sesuaikan DB_HOST=mysql, REDIS_HOST=redis, AWS_ENDPOINT=http://minio:9000
docker compose up -d --build
docker compose exec app composer install --no-dev --optimize-autoloader
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed --force
npm ci && npm run build   # jalankan di host/node container untuk build public/build
```

### Konfigurasi Cloudflare & Webhook
1. Aktifkan **SSL/TLS Full (Strict)** dan **Always Use HTTPS** di Cloudflare.
2. Daftarkan endpoint webhook pembayaran:
   - Midtrans: `https://domain-anda.id/api/webhooks/midtrans`
   - Xendit: `https://domain-anda.id/api/webhooks/xendit`
3. Verifikasi surat keterangan publik: `https://domain-anda.id/verifikasi`

## Kepatuhan & Catatan Penting
- Seluruh bank soal bawaan di `TestPackageAndQuestionSeeder` adalah **soal orisinal bebas hak cipta** (sesuai catatan risiko lisensi alat tes).
- Sebelum peluncuran publik, lakukan validasi format surat keterangan resmi dengan psikolog ber-SIPP, ketentuan terbaru KP2MI/BP2MI, serta konsultasi hukum terkait kepatuhan UU PDP No. 27/2022.
# Psikotest-Web
