## Catatan artisan serve dan composer run dev

Modul ini cukup memakai php artisan serve karena server Laravel sudah dapat dijalankan tanpa perlu menjalankan skrip dev melalui Composer.

## Versi Tools
- PHP: 8.4.27
- Composer: 2.10.3
- Laravel Installer: 5.32.0

Jawaban Unguided Modul 8
Soal 1 – Filter konser berdasarkan kota

Pertanyaan: Mengapa filter ini aman dari SQL injection?
Jawaban: Query Builder/Eloquent memakai prepared statement dengan parameter terikat (bound parameter). Nilai kota dikirim ke database terpisah dari teks SQL, sehingga selalu diperlakukan sebagai data, bukan sebagai perintah SQL. Input seperti ' OR 1=1 -- hanya dicari sebagai nama kota dan tidak ditemukan.
![Bukti Soal 1](ss%20modul%208/Bukti%20soal%201.png)

Soal 2 – Token dengan ability terbatas

Pertanyaan: Apa bedanya 401 dan 403, dan token mana yang menghasilkan masing-masing?
Jawaban: 401 (Unauthorized) berarti server tidak mengenali identitas: token tidak ada, salah, kedaluwarsa, atau sudah dicabut. 403 (Forbidden) berarti identitas dikenali tetapi tidak berhak. Tanpa token, atau token yang sudah dicabut, menghasilkan 401. Token lain dengan ability konser:baca menghasilkan 403 di /api/admin/pesanan, sedangkan token dari /api/login (ability pesanan:baca) menghasilkan 200.
![Bukti Soal 2](ss%20modul%208/Bukti%20soal%202.png)

Soal 3 – Token kedaluwarsa

Pertanyaan: Mengapa token yang tidak pernah kedaluwarsa berbahaya bila bocor?
Jawaban: Siapa pun yang memegang token itu bisa bertindak sebagai admin, dan akses itu tidak berhenti sendiri. Token yang bocor (log, riwayat, screenshot, perangkat yang dicuri) tetap bisa dipakai bertahun-tahun sampai ada yang sadar dan mencabutnya. Masa berlaku membatasi jendela penyalahgunaan.
![Bukti Soal 3](ss%20modul%208/Bukti%20soal%203.png)

Soal 4 – Ganti kata sandi admin

Pertanyaan: Apa dampaknya bila migrate:fresh --seed dijalankan lagi setelah sandi diganti?
Jawaban: migrate:fresh menghapus semua tabel, lalu AdminSeeder membuat ulang admin dengan ADMIN_PASSWORD dari .env. Sandi baru hilang dan sandi kembali ke nilai lama di .env. Seluruh data lain juga ikut terhapus dan di-seed ulang.
![Bukti Soal 4](ss%20modul%208/Bukti%20soal%204.png)

Soal 5 – API CRUD konser

Pertanyaan: Mengapa hapus memakai 204, dan mengapa konser dengan pesanan tidak boleh dihapus begitu saja?
Jawaban: 204 No Content berarti operasi berhasil dan memang tidak ada isi untuk dikembalikan, sedangkan 200 biasanya membawa isi. Konser yang sudah punya pesanan tidak boleh dihapus karena pesanan (data transaksi pelanggan, termasuk yang sudah lunas) akan kehilangan induknya sehingga data keuangan rusak. Foreign key restrictOnDelete juga akan menolaknya dengan error database, jadi lebih baik dicek dulu dan dijawab 409 yang jelas.
![Bukti Soal 5](ss%20modul%208/Bukti%20soal%205.png)

Soal 6 – API bayar dan batal

Pertanyaan: Mengapa status diperiksa di dalam transaksi setelah lockForUpdate?
Jawaban: Pemeriksaan status harus dilakukan setelah baris dikunci agar tidak terjadi race condition. Jika status diperiksa sebelum penguncian, dua permintaan yang berjalan bersamaan dapat membaca status menunggu_bayar dan sama-sama memproses pembatalan, sehingga stok dikembalikan dua kali. Dengan lockForUpdate, permintaan kedua harus menunggu hingga transaksi pertama selesai. Setelah itu, permintaan kedua membaca status terbaru, yaitu batal, sehingga pembatalan ditolak dengan kode HTTP 409.
![Bukti Soal 6](ss%20modul%208/Bukti%20soal%206.png)

Soal 7 – API laporan

Jawaban: Database mampu mengolah data secara langsung dengan bantuan indeks dan fungsi agregasi, sehingga aplikasi hanya menerima hasil akhirnya. Sementara itu, penggunaan PHP mengharuskan seluruh data diambil terlebih dahulu ke memori untuk diproses satu per satu. Akibatnya, waktu pemrosesan menjadi lebih lama dan penggunaan memori meningkat, terutama ketika jumlah data semakin banyak.
![Bukti Soal 7](ss%20modul%208/Bukti%20soal%207.png)