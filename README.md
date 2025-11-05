
# Sistem Arsip FT UMY

Sistem Informasi Arsip ISO Fakultas Teknik UMY adalah Aplikasi Pengarsipan dokumen-dokumen milik fakultas teknik dan program studi di bawahnya.

#### Arsip yang diunggah ke aplikasi ini terdiri dari:
- Arsip Akademik
- SK dan Peraturan
- Kepegawaian
- Kemahasiswaan
- Keuangan
- Sarana Pra Sarana
- Alumni

##  
Pendahuluan Dokumen ini menjelaskan cara instalasi dan penggunaan aplikasi Sistem Arsip Digital. Aplikasi ini dikembangkan untuk mempermudah pengelolaan, penyimpanan, dan pencarian dokumen arsip secara digital.

#### Teknologi yang digunakan:*Laravel 10: Framework PHP untuk backend.
 - [Livewire v3](https://livewire.laravel.com/): Full-stack framework untuk Laravel yang memudahkan pembuatan antarmuka dinamis tanpa perlu JavaScript yang kompleks.
 - [Alpine.js](https://alpinejs.dev/start-here): Lightweight JavaScript framework untuk menambahkan fungsionalitas interaktif langsung di markup.
 - [PHP 8.3+](https://www.php.net/releases/8.1/en.php): Bahasa pemrograman yang digunakan.
 - [SQL Server](https://www.microsoft.com/en-us/sql-server/sql-server-downloads): Sistem manajemen database.
 - [Composer](https://getcomposer.org/): Dependency Manager untuk PHP.
 - [NPM](https://www.npmjs.com/): Package manager untuk Node.js.
 ##
Pra-Instalasi Pastikan server atau lingkungan lokal Anda telah memenuhi persyaratan berikut sebelum memulai instalasi.

#### Persyaratan Sistem: * PHP 8.1 atau lebih tinggi * Composer versi terbaru
- Node.js dan NPM versi terbaru

- MySQL versi 5.7 atau lebih tinggi

- Ekstensi PHP: Pastikan ekstensi berikut telah terinstal dan diaktifkan:
    - ```pdo_sqlsrv```
    - ```mbstring```
    - ```xml```
    - ```ctype```
    - ```tokenizer```
    - ```php-gd```
##
Panduan Instalasi Aplikasi Ikuti langkah-langkah di bawah ini untuk menginstal dan menjalankan aplikasi.

Langkah 1: Clone Repositori Kloning kode sumber aplikasi dari repositori Git ke dalam direktori lokal Anda.
```bash
git clone https://lsi-gitlab.umy.ac.id/abriansyah.adam.ft21/sistem-arsip-ft-umy.git Sistem-Arsip
cd Sistem-Arsip
```

Langkah 2: Instalasi Dependensi Instal dependensi PHP yang diperlukan.
```bash
composer install 
```

Langkah 3: Konfigurasi Lingkungan Buat file ```.env``` dengan menyalin file ```.env.example.```
```bash
cp .env.example .env
```

Langkah 4: Konfigurasi Database Buka file ```.env``` dan atur detail koneksi database Anda.
```bash
DB_CONNECTION=sqlsrv
DB_HOST=127.0.0.1 
DB_PORT=1443
DB_DATABASE=sistem_arsip
DB_USERNAME=arsipft
DB_PASSWORD=
```

Langkah 5: Generate Application Key Jalankan perintah ini untuk membuat kunci enkripsi aplikasi yang aman.
```bash
php artisan key:generate
```

Langkah 6: Jalankan Migrasi dan Seeder Jalankan migrasi database untuk membuat tabel-tabel yang diperlukan dan seeder untuk mengisi data awal.
```bash
php artisan migrate --seed
```

Langkah 7: Diperlukan Ghostscript untuk bisa mengaktifkan fitur kompresi pdf
```bash
# Ubuntu / Debian
sudo apt install ghostscript -y

# Cek apakah sudah terinstall
gs --version
```
Perintah ini akan membuat tabel seperti ```users```, ```arsips```, ```kategoris```, dan lainnya. Data pengguna default akan dibuat oleh seeder (misalnya, email: ```admin@mail.com```, password: ```password```).