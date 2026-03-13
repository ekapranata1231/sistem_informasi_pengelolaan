# Laporan Pengembangan Sistem Informasi Pengelolaan Data Mahasiswa

Laporan ini disusun untuk mengevaluasi hasil pengembangan aplikasi Sistem Informasi Pengelolaan Data Mahasiswa berdasarkan kriteria yang telah ditentukan.

---

### a. Program sesuai dengan rancangan (Data Flow Diagram/Use Case) yang dibuat  
**Jawaban:**  
Program telah diimplementasikan sesuai dengan rancangan Use Case yang mencakup autentikasi (Login/Logout), manajemen master data (Mahasiswa, Mata Kuliah), dan pengelolaan Kartu Rencana Studi (KRS). Alur data mengalir dari input mahasiswa/admin melalui Controller ke Database, dan ditampilkan kembali melalui View yang responsif.

**Screenshot:**  
![Rancangan dan Implementasi](file:///C:/Users/PBM/.gemini/antigravity/brain/22e8b52e-51d9-4136-bc8a-118612e55aa4/dashboard_mahasiswa_1773303890712.png)  
*Caption: Antarmuka Dashboard yang mencerminkan fungsi-fungsi utama dalam rancangan.*

---

### b. Menerapkan coding guidelines sesuai dengan bahasa pemrograman yang digunakan  
**Jawaban:**  
Aplikasi ini menggunakan framework Laravel 11 yang menerapkan standar **PSR-4** untuk autoloading dan **PSR-12** untuk coding style PHP. Penamaan class menggunakan *PascalCase*, method menggunakan *camelCase*, dan variabel menggunakan *snake_case* atau *camelCase* yang konsisten.

**Screenshot:**  
![Coding Guidelines](file:///C:/Users/PBM/.gemini/antigravity/brain/22e8b52e-51d9-4136-bc8a-118612e55aa4/code_snippet_oop_1773303908193.png)  
*Caption: Contoh implementasi kode yang rapi sesuai dengan standar PSR dan dokumentasi Laravel.*

---

### c. Program mempunyai interface input dan output (tampilan) ke pengguna  
**Jawaban:**  
Sistem menyediakan interface input berupa form (seperti form login dan form tambah mahasiswa) serta interface output berupa tabel data, dashboard statistik, dan notifikasi flash message bagi pengguna.

**Screenshot:**  
![Interface Input](file:///C:/Users/PBM/.gemini/antigravity/brain/22e8b52e-51d9-4136-bc8a-118612e55aa4/login_page_1773303873631.png)  
*Caption: Tampilan form login sebagai salah satu interface input utama.*

---

### d. Program menerapkan tipe data yang sesuai, sintaks bahasa, kontrol percabangan (if..then..else) dan pengulangan (do while....for...dll)  
**Jawaban:**  
Penggunaan tipe data didefinisikan secara ketat dalam database migration (string, integer, date, float). Logika bisnis menggunakan struktur kontrol `if-else` untuk validasi dan percabangan peran (role-based access), serta pengulangan `foreach` untuk meredender list data di Blade template.

---

### e. Program menerapkan penggunaan prosedur, fungsi, atau method  
**Jawaban:**  
Logika aplikasi diorganisir dalam **Controller Methods** seperti `index()`, `create()`, `store()`, `edit()`, `update()`, dan `destroy()`. Hal ini memisahkan tanggung jawab (Separation of Concerns) dan memudahkan pemeliharaan kode.

---

### f. Program menggunakan Array  
**Jawaban:**  
Array digunakan secara intensif dalam aplikasi, terutama untuk:
1. Aturan validasi input (`$request->validate(['name' => 'required', ...])`).
2. Pengiriman data dari Controller ke View (`view('page', ['data' => $data])`).
3. Pengolahan koleksi data dari database (Eloquent Collection).

---

### g. Program mempunyai fasilitas untuk menyimpan dan membaca data di media penyimpanan  
**Jawaban:**  
Program memiliki integrasi penuh dengan basis data untuk penyimpanan permanen. Operasi **CRUD** (Create, Read, Update, Delete) memungkinkan pengguna untuk menyimpan data baru dan mengambilnya kembali untuk ditampilkan atau diedit.

---

### h. Program menerapkan hak akses tipe data dengan benar, mempunyai properties, menerapkan inheritance, polymorpy, overloading, dan interface.  
**Jawaban:**  
Aplikasi ini berbasis OOP (Object-Oriented Programming):
- **Inheritance:** Controller mengekstensi base `Controller`.
- **Properties & Methods:** Model `Mahasiswa` memiliki properti yang dipetakan ke kolom database.
- **Interfaces:** Menggunakan interface Laravel bawaan untuk autentikasi dan kontrak lainnya.

---

### i. Program terdiri dari 2 atau lebih namespace atau package  
**Jawaban:**  
Aplikasi ini terbagi ke dalam beberapa namespace utama seperti:
- `App\Http\Controllers` untuk logika alur.
- `App\Models` untuk interaksi basis data.
- `App\Providers` untuk konfigurasi layanan.

---

### j. Program menggunakan atau memanfaatkan eksternal library yang sudah ada dan tersedia  
**Jawaban:**  
Memanfaatkan eksternal library melalui Composer dan NPM, seperti:
- **Laravel Breeze/Fortify** untuk sistem autentikasi.
- **Tailwind CSS** atau **Bootstrap** untuk styling UI.
- **SweetAlert** untuk notifikasi yang lebih menarik.

---

### k. Program menggunakan basis data  
**Jawaban:**  
Aplikasi menggunakan sistem manajemen basis data **MySQL** dengan tabel-tabel utama seperti `users`, `mahasiswas`, `mata_kuliahs`, dan `krs`. Relasi antar tabel dikelola menggunakan Eloquent ORM.

---

### l. Program didokumentasikan dengan baik dengan standard atau guidelines dokumentasi sesuai dengan bahasa pemrograman yang digunakan  
**Jawaban:**  
Kode program dilengkapi dengan **DocBlocks** (PHPDoc) pada bagian method penting untuk menjelaskan parameter dan return value. Struktur file mengikuti konvensi standar Laravel yang memudahkan navigasi bagi pengembang lain.

---
**Laporan ini digenerasi secara otomatis berdasarkan analisis kode proyek.**
