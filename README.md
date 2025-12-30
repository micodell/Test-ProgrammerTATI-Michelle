## Test-ProgrammerTATI-Michelle
<p>
Projek ini ditujukan untuk technical test intern pada TATI Indonesia.
Projek ini dibuat mengikuti soal "Tugas Intern_Programmer .pdf" yang diberikan.
Berikut adalah overview dari projek ini:
</p>

- Menggunakan Laravel dengan bantuan Laravel Breeze untuk penanganan Autentikasi.
- Styling menggunakan TailwindCSS dan bantuan template layout dari Breeze.
- User harus login terlebih dahulu untuk masuk ke projek ini.
- Tidak ada pilihan sign-up karena asumsi bahwa projek aplikasi ini hanya dapat diakses oleh mereka yang telah ditambahkan secara resmi dari pusat.
- Route yang dapat dikunjungi ada:
    - dashboard: manajemen logs harian (soal no 1)
    - provinsi: CRUD provinsi yang bekerja menggunakan '/api/provinsi' (soal no 2)
    - cek-kinerja: fungsi penentu predikat kinerja pegawai (soal no 3)
    - tools: fungsi print hello world sesuai input (soal no 4)

<br>

### How To Run
Yang perlu dilakukan untuk menjalankan program ini:
- `composer install`
- `npm install` atau sesuaikan node package manager yang digunakan
- copy '.env.example' menjadi '.env' dan paste-kan env yang sesuai
- `php artisan key:generate`
- `php artisan migrate --seed`
- `php artisan serve` dan `npm run dev` atau atau sesuaikan node package manager yang digunakan. Jika menggunakan NPM, bisa gunakan `composer run dev` untuk kombinasi keduanya.

<br><br><hr>
<footer>
Jika ada yang ingin ditanyakan dari hasil kerja saya, bisa langsung hubungi saya melalui alamat email yang sama ataupun kontak saya yang tertera pada footer email. Terima kasih :)
</footer>