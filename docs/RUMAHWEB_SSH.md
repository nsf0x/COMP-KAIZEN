# Panduan SSH Rumahweb

Panduan ini memakai Windows PowerShell untuk terhubung ke akun Rumahweb dan menjalankan perintah Laravel di `~/comp-kaizen-release`.

## 1. Koneksi dari komputer lokal

Jika SSH key dan port sudah diatur di `~/.ssh/config`, koneksi dapat dilakukan dengan:

```powershell
ssh kaik6159@202.10.43.133
```

Jika belum diatur, pastikan private key tersedia lalu gunakan port secara eksplisit:

```powershell
Test-Path "$env:USERPROFILE\Downloads\kaizen_rumahweb"
ssh -p 2223 -i "$env:USERPROFILE\Downloads\kaizen_rumahweb" kaik6159@202.10.43.133
```

Pada koneksi pertama, verifikasi fingerprint host melalui Rumahweb sebelum menyetujuinya. Jika private key dilindungi passphrase, masukkan passphrase saat diminta; jangan kirim atau simpan passphrase di chat atau perintah terminal.

## 2. Pastikan folder aplikasi

Setelah login ke server, jalankan:

```bash
cd ~/comp-kaizen-release
pwd
ls -la
test -f artisan && echo "Laravel project found"
php -v
COLUMNS=120 LINES=40 php artisan --version
```

`pwd` seharusnya menampilkan direktori home akun diikuti `/comp-kaizen-release`. Jika folder atau file `artisan` tidak ditemukan, berhenti dan periksa lokasi upload sebelum menjalankan perintah deploy.

## 3. Deploy perubahan GA4 dari GitHub

Perubahan GA4 hanya menyentuh konfigurasi dan view; tidak memerlukan maintenance mode atau migrasi database. Sebelum deploy, pastikan backup tersedia dan tinjau `git status -sb`. Pada server ini sebelumnya ada perubahan lokal cPanel di `public/.htaccess` serta gambar produk yang belum dilacak: jangan reset/clean atau menghapusnya. Perubahan GA4 tidak menyentuh file-file tersebut.

Jalankan setiap langkah dari sesi SSH:

```bash
cd ~/comp-kaizen-release
git status -sb
git diff --name-only
git fetch origin seo/stage-backdrop-landing
git diff --name-only HEAD origin/seo/stage-backdrop-landing
```

Tinjau perubahan branch yang akan digabung. Untuk perubahan GA4, file aplikasi yang relevan ialah `config/services.php` dan `resources/views/partials/google-analytics.blade.php`; `.env.example`, dokumentasi, dan tes tidak perlu diedit di server. Jika ada konflik atau perubahan lokal pada dua file aplikasi tersebut, berhenti dan minta bantuan sebelum merge. Jika aman, gabungkan branch:

```bash
git -c user.name="Rumahweb Deploy" -c user.email="deploy@localhost" --no-pager merge --no-ff --no-edit origin/seo/stage-backdrop-landing
```

Edit `.env` produksi melalui cPanel File Manager atau editor aman, tambahkan satu baris berikut, lalu simpan:

```dotenv
GA_MEASUREMENT_ID=G-XSCWM6X4JV
```

Jangan menaruh nilai Measurement ID di source code. Setelah merge dan perubahan `.env`, bersihkan cache konfigurasi dan view:

```bash
COLUMNS=120 LINES=40 php artisan config:clear --no-ansi && COLUMNS=120 LINES=40 php artisan view:clear --no-ansi
git log -1 --oneline
git status -sb
```

`COLUMNS` dan `LINES` diperlukan karena PHP CLI hosting menonaktifkan `proc_close()` dan Symfony Console selain itu gagal membaca ukuran terminal. Jika merge gagal, jalankan `git merge --abort` hanya bila Git melaporkan merge sedang berlangsung; jangan reset atau clean file. Perubahan GA4 ini tidak memerlukan `migrate`, `migrate:fresh`, `db:seed`, atau `composer install`.

Jika tidak tersedia SSH atau cPanel Terminal, unggah `config/services.php` dan `resources/views/partials/google-analytics.blade.php` lewat FTP/File Manager, lalu edit `.env`. Minta Rumahweb menjalankan dua perintah `config:clear` dan `view:clear` di atas; tanpa membersihkan cache konfigurasi, `.env` baru mungkin belum digunakan.

## 4. Periksa situs setelah update

Keluar dari SSH dengan `exit`, lalu buka dan uji:

- `https://kaizenkreasi.com/`
- `https://kaizenkreasi.com/kontak`
- `https://kaizenkreasi.com/robots.txt`
- `https://kaizenkreasi.com/sitemap.xml`

Pastikan form kontak, gambar, dan halaman admin berfungsi. Halaman terima kasih hanya akan terbuka setelah form berhasil dikirim.
