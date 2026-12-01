# Panduan SSH Rumahweb

Panduan ini memakai Windows PowerShell untuk terhubung ke akun Rumahweb dan menjalankan perintah Laravel di `~/comp-kaizen-release`.

## 1. Koneksi dari komputer lokal

Pastikan private key tersedia:

```powershell
Test-Path "$env:USERPROFILE\Downloads\kaizen_rumahweb"
```

Jika hasilnya `True`, sambungkan:

```powershell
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
php artisan --version
```

`pwd` seharusnya menampilkan direktori home akun diikuti `/comp-kaizen-release`. Jika folder atau file `artisan` tidak ditemukan, berhenti dan periksa lokasi upload sebelum menjalankan perintah deploy.

## 3. Update aplikasi

Sebelum memperbarui aplikasi live, buat dan pastikan backup database serta `storage/app/public` tersedia. Upload/sinkronkan berkas release ke `~/comp-kaizen-release` lebih dulu. Pastikan `.env` produksi sudah disiapkan melalui pengelola file yang aman; jangan menaruh password atau secret di perintah shell.

Asset frontend harus sudah dibuild secara lokal dan ikut diunggah. Dari SSH, jalankan:

```bash
cd ~/comp-kaizen-release
composer install --no-dev --optimize-autoloader --no-interaction
php artisan migrate --force
php artisan storage:link
php artisan optimize:clear
php artisan optimize
```

Migrasi untuk perubahan form ini hanya menambahkan kolom nullable tanggal dan lokasi acara. Pada update rutin, jangan menjalankan `migrate:fresh` atau `db:seed`, karena dapat menghapus atau mengubah data produksi. Jika sebuah perintah gagal, hentikan proses, periksa pesan error dan log Laravel, lalu tentukan langkah pemulihan sebelum melanjutkan.

## 4. Periksa situs setelah update

Keluar dari SSH dengan `exit`, lalu buka dan uji:

- `https://kaizenkreasi.com/`
- `https://kaizenkreasi.com/kontak`
- `https://kaizenkreasi.com/robots.txt`
- `https://kaizenkreasi.com/sitemap.xml`

Pastikan form kontak, gambar, dan halaman admin berfungsi. Halaman terima kasih hanya akan terbuka setelah form berhasil dikirim.
