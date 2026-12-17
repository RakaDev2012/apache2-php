# Apache 2 + PHP Docker image

Image siap deploy berbasis **Docker Official Image `php:8.6-apache`**, tag Apache untuk versi stabil terbaru. Tag minor ini mengikuti patch PHP 8.6 terbaru yang diterbitkan upstream. Image menggunakan konfigurasi PHP production, OPcache, dan modul Apache `rewrite`, `headers`, serta `expires`. Apache menerima trafik pada **TCP port 80**, sesuai pengaturan Docker Apps Altare.

## Isi repo

- `Dockerfile` — image aplikasi.
- `src/` — document root Apache (`/var/www/html`); ganti dengan berkas aplikasi Anda.
- `docker/php.ini` — konfigurasi PHP produksi awal.
- `docker-compose.yml` — uji lokal di port 8080.
- `.github/workflows/publish-image.yml` — build image `linux/amd64` dan publish ke GHCR saat push ke `main` atau tag versi.

## Uji lokal

Perlu Docker Engine dengan Compose plugin:

```sh
docker compose up --build -d
```

Buka <http://localhost:8080>. Untuk berhenti:

```sh
docker compose down
```

Build dan jalankan langsung tanpa Compose:

```sh
docker build -t apache2-php:latest .
docker run --rm -p 8080:80 apache2-php:latest
```

## Deploy ke Altare

1. Hubungkan repo GitHub ini ke GitHub Actions (workflow `Build and publish Docker image` perlu diizinkan berjalan), lalu push ke branch `main`. Workflow akan build dan menerbitkan image untuk `linux/amd64` ke GHCR:
   `ghcr.io/rakadev2012/apache2-php:latest`
2. Image GHCR saat ini sudah **Public**, sehingga Altare dapat pull tanpa kredensial registry. Jika visibilitas berubah, buka GitHub **Packages → apache2-php → Package settings** dan atur kembali ke **Public**. Jangan masukkan kode atau rahasia privat ke dalamnya.
3. Di Altare pilih **Apps → New app → Docker image**, masukkan `ghcr.io/rakadev2012/apache2-php:latest`, lalu **Check**.
4. Pilih **port `80`**, nama app, lokasi, dan ukuran; aktifkan **Update automatically** jika ingin Altare mengambil image baru saat tag berubah.
5. Ganti `src/` dengan aplikasi PHP Anda dan push lagi ke `main`. Setiap push akan memperbarui tag `latest`.

Bisa juga membuat app lewat CLI Altare setelah instalasi dan autentikasi `altr`:

```sh
altr docker create apache-php ghcr.io/rakadev2012/apache2-php:latest --port 80 --auto-update
```

Image berjalan di Apache pada port 80; jangan mengganti port Altare ke 8080 — 8080 hanya port host untuk pengujian lokal. Untuk image privat, Altare memerlukan login registry dengan token yang memiliki izin baca package.

## Data dan keamanan

Altare mengganti isi image saat deploy ulang. Berkas aplikasi yang dikemas di `src/` memang ikut versi image dan bukan penyimpanan permanen untuk upload. Simpan upload/data yang harus bertahan pada folder data persisten Altare (misalnya `/data`) atau layanan penyimpanan/database eksternal. Jangan menaruh rahasia di repo/image; atur sebagai environment variables di Altare.

Contoh halaman awal hanya menyatakan bahwa Apache/PHP aktif dan sengaja tidak menjalankan `phpinfo()` ke publik. Sesuaikan batas `memory_limit`, ukuran upload, dan ekstensi PHP di `docker/php.ini`/`Dockerfile` menurut aplikasi Anda.

## Catatan versi

Image menggunakan tag resmi Docker Hub `php:8.6-apache`, yang diperbarui upstream ke patch release PHP 8.6 terbaru. Untuk build yang dapat direproduksi secara persis, pin base image ke digest upstream yang telah Anda verifikasi.

Referensi: [PHP Official Image](https://hub.docker.com/_/php) · [Altare Docker Apps](https://docs.altare.gg/apps/docker)
