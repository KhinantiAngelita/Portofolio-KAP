# Deploy Gratis & Dinamis: Vercel + Supabase (Rp 0/bulan)

Project **Kap.** sudah siap dideploy 100% dinamis (Landing Page + Admin CMS + Upload Gambar/CV + Contact Form) ke **Vercel** + **Supabase** tanpa kartu kredit.

---

## Langkah 1 — Buat Project Gratis di Supabase
1. Buka [supabase.com](https://supabase.com) → **Start your project** → login pakai GitHub.
2. Klik **New Project** → pilih region **Singapore (`ap-southeast-1`)** → buat password database (simpan password-nya).
3. **Ambil Koneksi Database (PostgreSQL)**:
   - Masuk ke **Project Settings → Database → Connection string → Transaction pooler (Port `6543`)**.
   - Catat: `Host`, `Port` (`6543`), `Database` (`postgres`), `User` (`postgres.xxxx`), dan `Password`.
4. **Buat Bucket Storage untuk Gambar & CV**:
   - Masuk ke menu **Storage → New bucket**.
   - Nama bucket: `kap-media`, centang **Public bucket** → **Save**.
   - Masuk ke **Storage → Settings → S3 Access Keys** → klik **New access key**.
   - Catat: `Access Key ID`, `Secret Access Key`, `Endpoint` (`https://<PROJECT_REF>.supabase.co/storage/v1/s3`), dan `Region` (`ap-southeast-1`).
   - Public URL prefix-nya adalah: `https://<PROJECT_REF>.supabase.co/storage/v1/object/public/kap-media`.

---

## Langkah 2 — Jalankan Migrasi Database Sekali dari Lokal
Di terminal lokal (`d:\Software\laragon\www\kap`), sementara arahkan `.env` (atau jalankan langsung dengan env Supabase) untuk membuat tabel & akun admin di Supabase:

```bash
php artisan migrate --force
php artisan db:seed --force
```

*(Setelah migrasi sukses, kamu bisa kembalikan `.env` lokal ke MySQL Laragon seperti biasa).*

---

## Langkah 3 — Push ke GitHub & Deploy ke Vercel
1. Push project ini ke repository GitHub kamu (file `.env` otomatis tidak ikut ter-push karena sudah di `.gitignore`).
2. Buka [vercel.com](https://vercel.com) → **Add New → Project** → pilih repo GitHub kamu.
3. Di bagian **Environment Variables**, masukkan variabel berikut:

```env
APP_NAME=Kap.
APP_ENV=production
APP_KEY=base64:ISI_DARI_APP_KEY_ENV_LOKAL_KAMU
APP_DEBUG=false
APP_URL=https://nama-project-kamu.vercel.app

DB_CONNECTION=pgsql
DB_HOST=aws-0-ap-southeast-1.pooler.supabase.com
DB_PORT=6543
DB_DATABASE=postgres
DB_USERNAME=postgres.PROJECT_REF_KAMU
DB_PASSWORD=PASSWORD_DB_SUPABASE_KAMU
DB_SSLMODE=require

MEDIA_DISK=s3
FILESYSTEM_DISK=public
AWS_ACCESS_KEY_ID=ACCESS_KEY_DARI_SUPABASE_S3
AWS_SECRET_ACCESS_KEY=SECRET_KEY_DARI_SUPABASE_S3
AWS_DEFAULT_REGION=ap-southeast-1
AWS_BUCKET=kap-media
AWS_ENDPOINT=https://PROJECT_REF_KAMU.supabase.co/storage/v1/s3
AWS_URL=https://PROJECT_REF_KAMU.supabase.co/storage/v1/object/public/kap-media
AWS_USE_PATH_STYLE_ENDPOINT=true

SESSION_DRIVER=cookie
CACHE_STORE=array
LOG_CHANNEL=stderr
```

4. Klik **Deploy** → tunggu ±1 menit → website dinamis + Admin Panel (`/admin/login`) kamu langsung **LIVE**!

---

## Catatan Migrasi Gambar Lokal yang Sudah Ada
Kalau kamu mau gambar portfolio yang sekarang ada di `storage/app/public/portfolio/` langsung muncul di Vercel, tinggal upload folder `portfolio/` (dan `certificates/` jika ada) ke bucket `kap-media` di menu **Supabase → Storage** dengan struktur folder yang sama (`portfolio/thumbnails/...`, `portfolio/slides/...`).
