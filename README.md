# Unit Converter — Aplikasi Konversi Satuan Berbasis Laravel

Aplikasi web konversi satuan untuk kategori **Panjang (`length`)**, **Berat (`weight`)**, dan **Suhu (`temperature`)** yang dibangun menggunakan framework Laravel dengan pemrosesan sisi server, arsitektur berlapis (`Route`, `Form Request`, `Controller`, `Service`, dan `Blade`), validasi satuan dan batas fisik, serta pengujian otomatis.

- **Repositori Kode Sumber**: `https://github.com/nazmutoriqq/Unit-Converter`
- **URL Aplikasi Publik**: `https://unit-converter-production-6840f1fe.up.railway.app/`

## Tangkapan Layar Aplikasi

![Halaman Utama Unit Converter](app/Services/docs/beranda.png)
![Halaman Konversi Panjang](app/Services/docs/halaman%20panjang.png)
![Halaman Konversi Berat](app/Services/docs/halaman%20berat.png)
![Halaman Konversi Suhu](app/Services/docs/halaman%20suhu.png)

## 1. Fungsi Aplikasi dan Fitur Utama

- **Konversi Multi-Kategori**: Mendukung konversi untuk kategori `length`, `weight`, dan `temperature` dengan daftar satuan terstruktur yang dikelola melalui `UnitConverterService::getSupportedCategories()`.
- **Kalkulasi Berbasis Satuan Dasar dan Suhu**:
  - Kategori `length` dikonversi melalui satuan dasar meter (`m`).
  - Kategori `weight` dikonversi melalui satuan dasar kilogram (`kg`).
  - Kategori `temperature` dikonversi melalui skala Celsius (`celsius`, `fahrenheit`, dan `kelvin`).
- **Validasi Kategori dan Satuan**: `UnitConverterService::validateUnits()` melempar `InvalidArgumentException` apabila kategori, satuan asal (`fromUnit`), atau satuan tujuan (`toUnit`) tidak sesuai dengan kategori yang dipilih.
- **Pemformatan Hasil Presisi**: `UnitConverterService::formatResult($value, $precision = 6)` membulatkan nilai keluaran menggunakan `round($value, $precision)` dengan presisi bawaan 6 angka desimal.

## 2. Kategori dan Satuan yang Tersedia

| Kategori | Kode Kategori | Satuan yang Tersedia | Faktor / Skala Acuan |
|---|---|---|---|
| **Panjang** | `length` | `mm`, `cm`, `m`, `km`, `inch`, `foot`, `yard`, `mile` | Basis `m` (`1.0`), `km` = `1000.0`, `inch` = `0.0254`, `foot` = `0.3048`, `yard` = `0.9144`, `mile` = `1609.344` |
| **Berat** | `weight` | `mg`, `g`, `kg`, `ounce`, `pound` | Basis `kg` (`1.0`), `ounce` = `0.028349523125`, `pound` = `0.45359237` |
| **Suhu** | `temperature` | `celsius`, `fahrenheit`, `kelvin` | Transformasi melalui `celsius` (`K = C + 273.15`, `F = (C * 9/5) + 32`) |

## 3. Teknologi dan Versi

| Komponen | Teknologi / Paket | Persyaratan / Batas di Konfigurasi | Versi Aktual Terverifikasi |
|---|---|---|---|
| **Bahasa Pemrograman** | PHP | `^8.4` (`config.platform.php`: `8.5.0`) | `8.5.0` |
| **Backend Framework** | `laravel/framework` | `^13.17` | `13.46.0` |
| **Manajer Paket PHP** | Composer | Bawaan lingkungan | `2.11.4` |
| **Runtime Frontend** | Node.js | ESM (`"type": "module"`) | `v26.5.1` |
| **Frontend & CSS** | `vite` (`^8.0.0`), `tailwindcss` (`^4.0.0`), `@tailwindcss/vite` (`^4.0.0`), `laravel-vite-plugin` (`^3.1`) | Terkelola via `package.json` | Terpasang di `node_modules` |
| **Pengujian Otomatis** | `phpunit/phpunit` | `^12.5.12` | Terpasang via Composer |

## 4. Langkah Instalasi

1. **Unduh repositori proyek**:
   ```bash
   git clone [https://github.com/nazmutoriqq/Unit-Converter.git](https://github.com/nazmutoriqq/Unit-Converter.git)
   cd Unit-Converter

Pasang dependensi PHP dan frontend:

Bash
composer install
npm install
Siapkan berkas konfigurasi lingkungan (.env) dan kunci aplikasi:

Bash
cp .env.example .env
php artisan key:generate
(Pada Windows PowerShell, gunakan perintah Copy-Item .env.example .env).

Kompilasi aset frontend melalui Vite:

Bash
npm run build
5. Cara Menjalankan Aplikasi
Menjalankan server pengembangan Laravel:

Bash
php artisan serve
Menjalankan server PHP dan Vite bersamaan (sesuai skrip composer dev):

Bash
composer dev
Menjalankan Vite dev server saja:

Bash
npm run dev
6. Cara Menguji Aplikasi
Jalankan pengujian otomatis proyek menggunakan perintah berikut:

Bash
composer test
atau secara langsung melalui Artisan:

Bash
php artisan test

*Catatan kecil dari tampilan VS Code kamu:* di screenshot terlihat folder `docs` berada di `app/Services/docs/` dengan nama file `beranda.png`, `halaman panjang.png`, `halaman berat.png`, dan `halaman suhu.png`—tautan gambar di atas sudah disesuaikan dengan lokasi dan nama file tersebut. Jika nantinya file gambar dipindahkan ke `docs/` di root folder, tinggal ubah path-nya menjadi `docs/...`.