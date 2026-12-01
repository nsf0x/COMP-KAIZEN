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
php artisan --version
```

`pwd` seharusnya menampilkan direktori home akun diikuti `/comp-kaizen-release`. Jika folder atau file `artisan` tidak ditemukan, berhenti dan periksa lokasi upload sebelum menjalankan perintah deploy.

## 3. Deploy commit dari GitHub

Sebelum deploy, buat dan pastikan backup database serta `storage/app/public` tersedia. Pastikan branch produksi tidak memiliki perubahan lokal yang belum disimpan. `.env` produksi harus sudah disiapkan dan tidak ditimpa oleh proses merge.

Commit aplikasi yang sudah di-push adalah `b94f5f92040c3b8f093dfc1f9c38af8ef65d5291`. Berikut contoh urutan deploy dari sesi SSH pada server. Pemeriksaan worktree yang kotor akan menghentikan proses sebelum maintenance dimulai.

```bash
cd ~/comp-kaizen-release

git status -sb
git log -1 --oneline
git diff -- public/.htaccess
if [ -n "$(git status --porcelain)" ]; then
  echo "Worktree tidak bersih; simpan atau tinjau perubahan sebelum deploy."
  exit 1
fi

git fetch origin seo/stage-backdrop-landing || exit 1
if [ "$(git cat-file -t b94f5f92040c3b8f093dfc1f9c38af8ef65d5291 2>/dev/null)" != "commit" ]; then
  echo "Commit deploy tidak ditemukan setelah fetch."
  exit 1
fi

DISABLED="$(php -r 'echo ini_get("disable_functions");')"
artisan() {
  php -d "disable_functions=${DISABLED:+$DISABLED,}proc_open" artisan --no-ansi "$@"
}

if ! artisan down --retry=60; then
  echo "Gagal mengaktifkan maintenance; berhenti."
  exit 1
fi

if ! git -c user.name="Rumahweb Deploy" \
         -c user.email="deploy@localhost" \
         --no-pager merge --no-ff --no-edit origin/seo/stage-backdrop-landing; then
  echo "Merge gagal; batalkan merge lalu nyalakan situs kembali."
  if git merge --abort; then
    artisan up || echo "Gagal menonaktifkan maintenance; periksa aplikasi."
  else
    echo "Merge tidak dapat dibatalkan; situs tetap dalam maintenance untuk pemeriksaan."
  fi
  exit 1
fi

if ! git merge-base --is-ancestor b94f5f92040c3b8f093dfc1f9c38af8ef65d5291 HEAD; then
  echo "Commit deploy belum terpasang; situs tetap dalam maintenance."
  exit 1
fi

if ! artisan migrate --force; then
  echo "Migrasi gagal; situs tetap dalam maintenance untuk pemeriksaan."
  exit 1
fi

if ! artisan optimize:clear || ! artisan optimize; then
  echo "Optimasi gagal; situs tetap dalam maintenance untuk pemeriksaan."
  exit 1
fi

if ! artisan up; then
  echo "Gagal menonaktifkan maintenance; periksa aplikasi."
  exit 1
fi

git log -1 --oneline
```

Migrasi untuk perubahan form hanya menambahkan kolom nullable tanggal dan lokasi acara. Migrasi dijalankan setelah commit dipastikan terpasang dan sebelum cache dioptimasi. Jika migrasi atau optimasi gagal, aplikasi tetap dalam maintenance agar pemeriksaan dan pemulihan dapat dilakukan sebelum situs dibuka kembali. Jangan menjalankan `migrate:fresh` atau `db:seed` di produksi.

## 4. Periksa situs setelah update

Keluar dari SSH dengan `exit`, lalu buka dan uji:

- `https://kaizenkreasi.com/`
- `https://kaizenkreasi.com/kontak`
- `https://kaizenkreasi.com/robots.txt`
- `https://kaizenkreasi.com/sitemap.xml`

Pastikan form kontak, gambar, dan halaman admin berfungsi. Halaman terima kasih hanya akan terbuka setelah form berhasil dikirim.
