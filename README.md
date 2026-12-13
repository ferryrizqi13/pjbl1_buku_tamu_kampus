// judul: prediksi input
// tujuan: mengetahui penggunaan name nama dan nama_lengkap

// hasil pengujian W12-01: Input: Nama: ferry, Email: sasadsfsd@gmail.com, Pesan: hii,,
Hasil yang diharapkan: Sistem menerima dan menampilkan data yang dimasukkan.
Hasil aktual: Sistem berhasil menampilkan nama, email, dan pesan dengan keterangan "Data berhasil diterima".
Status: Lulus.

// hasil pengujian W12-02: Input: Nama: 3 spasi, Email: sasadsfsd@gmail.com, Pesan: hii,,.
Hasil yang diharapkan: Sistem menolak nama yang hanya berisi spasi dan menampilkan pesan kesalahan.
Hasil aktual: Sistem menampilkan "Periksa kembali isian" dengan pesan "Nama wajib diisi, maksimal 80 karakter."
Status: Lulus.

// hasil pengujian W12-03: Input: Nama: Ferry, Email: sasadsfsd@gcom, Pesan: Halo hii,,.
Hasil yang diharapkan: Sistem menolak format email yang tidak valid dan menampilkan pesan kesalahan.
Hasil aktual: Sistem menampilkan "Periksa kembali isian" dengan pesan "Email belum valid atau terlalu panjang."
Status: Lulus.

// hasil pengujian W12-04: Input: Nama: Rani, Email: sasadsfsd@gmail.com, Pesan: 3 spasi.
Hasil yang diharapkan: Sistem menolak pesan yang hanya berisi spasi dan menampilkan pesan kesalahan.
Hasil aktual: Sistem menampilkan "Periksa kembali isian" dengan pesan "Pesan wajib diisi, maksimal 500 karakter."
Status: Lulus.

// hasil pengujian W12-05: Input: Nama: 80 huruf A, Email: sasadsfsd@gmail.com,  Pesan: hi,,.
Hasil yang diharapkan: Sistem menerima Nama yang berisi tepat 80 karakter dan menampilkan data berhasil diterima.
Hasil aktual: Sistem menerima data dan menampilkan halaman "Data berhasil diterima".
Status: Lulus.
Input: Nama: 81 huruf A, Email: rani@example.com, Pesan: Halo kampus.
Hasil yang diharapkan: Sistem menolak Nama yang melebihi batas maksimal 80 karakter dan menampilkan pesan kesalahan.
Hasil aktual: Sistem menampilkan "Periksa kembali isian" dengan pesan "Nama wajib diisi, maksimal 80 karakter."
Status: Lulus.

// hasil pengujian W12-06: W12-06A: Pengujian Pesan 500 Karakter
Input: Nama: Rani, Email: rani@example.com, Pesan: 500 huruf A.
Hasil yang diharapkan: Sistem menerima pesan yang berisi tepat 500 karakter dan menampilkan halaman "Data berhasil diterima".
Hasil aktual: Sistem menampilkan "Periksa kembali isian" dengan pesan "Pesan wajib diisi, maksimal 500 karakter."
Status: Gagal.
W12-06B: Pengujian Pesan 501 Karakter
Input: Nama: Rani, Email: rani@example.com, Pesan: 501 huruf A.
Hasil yang diharapkan: Sistem menolak pesan karena melebihi batas maksimal 500 karakter dan menampilkan pesan kesalahan.
Hasil aktual: Pengujian belum berhasil sesuai hasil yang diharapkan. Sistem masih menampilkan pesan kesalahan. 
Status: Gagal.

// hasil pengujian W12-07: W12-07A: Pengujian Email 120 Karakter
Input: Nama: Rani, Email: alamat email valid dengan panjang tepat 120 karakter, Pesan: Halo kampus.
Hasil yang diharapkan: Sistem menerima email yang memiliki panjang tepat 120 karakter dan menampilkan halaman "Data berhasil diterima".
Hasil aktual: Sistem menampilkan halaman "Data berhasil diterima" beserta Nama, Email, dan Pesan.
Status: Lulus.
W12-07B: Pengujian Email 121 Karakter
Input: Nama: Rani, Email: alamat email dengan panjang 121 karakter, Pesan: Halo kampus.
Hasil yang diharapkan: Sistem menolak email karena melebihi batas maksimal 120 karakter dan menampilkan pesan kesalahan.
Hasil aktual: Sistem menampilkan "Periksa kembali isian" dengan pesan "Email belum valid atau terlalu panjang."
Status: Lulus.

// hasil pengujian W12-08: W12-08: Pengujian Keamanan Input HTML
Input: Nama: Rani, Email: rani@example.com, Pesan: <b>Halo</b>.
Hasil yang diharapkan: Sistem menampilkan tag HTML sebagai teks biasa dan tidak menjalankan format HTML tersebut.
Hasil aktual: Sistem menampilkan teks <b>Halo</b> secara utuh sebagai teks biasa, bukan menampilkan tulisan Halo dalam format tebal.
Status: Lulus.
Kesimpulan: Pengamanan input HTML berjalan dengan baik. Sistem menggunakan htmlspecialchars() sehingga tag HTML ditampilkan sebagai teks biasa dan tidak dieksekusi oleh browser.

// Hasil pengujian W12-09: Uji Coba W12-09 – Mengakses proses.php Langsung dengan Metode GET
Input/Aksi: Membuka halaman proses.php secara langsung melalui address bar browser tanpa mengirim data melalui form.
Hasil yang diharapkan: Sistem menolak akses langsung menggunakan metode GET dan menampilkan pesan "Gunakan form untuk mengirim data."
Hasil aktual: Sistem menampilkan pesan "Gunakan form untuk mengirim data." dan menolak akses langsung ke halaman proses.php.
Status: Lulus.

