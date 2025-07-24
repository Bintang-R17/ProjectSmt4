# PROJECTSMT4

Aplikasi ini adalah Sistem Informasi Manajemen Klinik berbasis web yang dibangun menggunakan PHP. Aplikasi ini mencakup fitur-fitur seperti manajemen data pasien, dokter, jadwal konsultasi, rekam medis, analisis hasil lab dengan bantuan AI, dan pembayaran.

## Struktur Folder

Berikut adalah penjelasan untuk setiap folder dalam proyek ini:

- **`api/`**: Berisi file-file endpoint API yang digunakan untuk komunikasi data, misalnya antara frontend dan backend, seperti pengambilan data pasien atau analisis AI.
- **`assets/`**: Menyimpan semua file statis yang tidak diproses oleh PHP.
    - **`css/`**: File-file stylesheet (CSS) untuk mengatur tampilan dan layout halaman.
    - **`img/`**: Gambar-gambar yang digunakan di dalam aplikasi, seperti logo.
    - **`js/`**: File-file JavaScript untuk interaktivitas di sisi klien, seperti validasi form dan pemanggilan API.
- **`autoload/`**: Terdapat file untuk melakukan autoloading class atau fungsi yang dibutuhkan di seluruh aplikasi, sehingga tidak perlu melakukan `include` atau `require` file secara manual.
- **`config/`**: Menyimpan file-file konfigurasi penting.
    - **`database.php`**: Konfigurasi untuk koneksi ke database.
    - **`session.php`**: Pengaturan terkait manajemen sesi pengguna.
- **`controller/`**: Merupakan bagian dari pola desain MVC (Model-View-Controller). Folder ini berisi logika bisnis aplikasi, mengatur alur data antara `model` dan `view`.
- **`database/`**: Berisi file dump SQL (`.sql`) yang digunakan untuk membuat atau mengisi struktur database awal.
- **`model/`**: Bagian dari pola MVC. Berisi file-file yang merepresentasikan struktur data dan bertanggung jawab untuk berinteraksi dengan database (query, insert, update, delete).
- **`services/`**: Berisi kelas-kelas atau fungsi yang menyediakan layanan spesifik atau integrasi dengan pihak ketiga, seperti layanan AI dari Groq atau gateway pembayaran.
- **`vendor/`**: Folder ini dikelola oleh Composer (manajer dependensi untuk PHP). Berisi semua pustaka (library) dari pihak ketiga yang digunakan dalam proyek, seperti Midtrans untuk pembayaran.
- **`view/`**: Bagian dari pola MVC. Berisi file-file yang bertanggung jawab untuk menampilkan antarmuka pengguna (UI). File-file di sini biasanya berupa campuran HTML dan PHP untuk menampilkan data.
    - **`admin/`**, **`dokter/`**, **`pasien/`**, **`petugas/`**: Folder-folder ini berisi halaman-halaman spesifik sesuai dengan peran (role) pengguna.
    - **`partials/`**: Berisi potongan-potongan UI yang dapat digunakan kembali di banyak halaman, seperti header, footer, atau navbar.
- **`index.php`**: File ini adalah titik masuk (entry point) utama dari seluruh aplikasi. Semua permintaan (request) biasanya akan diarahkan melalui file ini terlebih dahulu.
- **`composer.json`** & **`composer.lock`**: File konfigurasi untuk Composer. `composer.json` mendefinisikan dependensi proyek, sedangkan `composer.lock` mencatat versi pasti dari setiap dependensi yang diinstal.
- **`readme.md`**: File ini, berisi dokumentasi dan penjelasan mengenai proyek.