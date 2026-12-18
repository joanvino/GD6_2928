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
Hasil uji (screenshot Postman): GET /api/konser, GET /api/konser?kota=Bandung, GET /api/konser?kota=Narnia ("data": []).