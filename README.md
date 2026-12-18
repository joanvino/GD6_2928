## Catatan artisan serve dan composer run dev

Modul ini cukup memakai php artisan serve karena server Laravel sudah dapat dijalankan tanpa perlu menjalankan skrip dev melalui Composer.

## Versi Tools
- PHP: 8.4.27
- Composer: 2.10.3
- Laravel Installer: 5.32.0

## Laravel Fundamental

### 1. PHP lama masih terpakai

Masalahnya bukan berarti instalasi PHP baru gagal. Kemungkinan besar komputer memiliki lebih dari satu instalasi PHP, misalnya PHP bawaan XAMPP dan PHP yang baru dipasang. Terminal masih menemukan PHP XAMPP lebih dulu karena lokasinya berada di urutan atas pada variabel `PATH`.

Untuk memeriksanya, jalankan `where php` di Windows atau `which -a php` di macOS/Linux. Pastikan lokasi PHP yang versinya sesuai berada di urutan pertama pada `PATH`. Setelah mengubah `PATH`, tutup terminal dan buka kembali, lalu periksa dengan `php -v`. Jika versinya sudah benar, jalankan kembali `laravel new`.

### 2. Perintah `php artisan serve` tidak menemukan file `artisan`

Perintah tersebut dijalankan dari folder yang salah. File `artisan` berada di dalam folder proyek Laravel, yaitu `tiketwar`, bukan di folder repository paling luar.

Masuk terlebih dahulu ke folder proyek dengan `cd tiketwar`, kemudian jalankan `php artisan serve`. Perintah Artisan harus dijalankan dari direktori proyek Laravel yang memiliki file `artisan`.

### 3. `composer run dev` menampilkan error

Skrip `dev` pada `composer.json` menjalankan beberapa proses pengembangan, termasuk `npm run dev` untuk Vite. Jika saat membuat proyek Laravel mahasiswa memilih tidak memasang dependensi npm, atau Node.js dan npm belum tersedia, perintah tersebut akan gagal.

Untuk mengikuti praktikum ini, jalankan `php artisan serve` karena Vite belum diperlukan pada tahap tersebut. Jika ingin menggunakan `composer run dev`, pasang Node.js terlebih dahulu, pastikan npm tersedia, lalu jalankan `npm install` dari folder `tiketwar` agar dependensi proyek terpasang.

### 4. Ribuan file muncul di Git

Baris `/vendor` pada file `tiketwar/.gitignore` kemungkinan terhapus. Folder `vendor` berisi seluruh paket PHP yang dipasang Composer. Folder ini tidak perlu dimasukkan ke repository karena isinya dapat dibuat kembali melalui `composer install`.

Kembalikan baris `/vendor` ke `.gitignore`. Jika file-file di dalam `vendor` sudah telanjur masuk ke staging area, keluarkan dari index Git dengan menjalankan `git rm -r --cached tiketwar/vendor` dari folder repository. Perintah tersebut tidak menghapus file lokal, tetapi menghentikan Git melacak folder itu. Setelah itu, periksa kembali dengan `git status`.

### 5. Tanda titik koma yang hilang

Baris `return` belum diakhiri tanda titik koma (`;`). Dalam PHP, setiap pernyataan seperti `return` harus diakhiri dengan tanda tersebut. Jika tidak, PHP akan gagal membaca sintaks dan menampilkan *parse error*.

Perbaikannya:

```php
Route::get('/halo', function () {
    return 'Halo, selamat datang di TiketWar!';
});
```

### 6. Variabel `$id` tidak terdefinisi

Route sudah memiliki parameter `{id}`, tetapi fungsi yang menangani route tidak menerima parameter tersebut. Akibatnya, variabel `$id` belum tersedia ketika digunakan di dalam fungsi.

Tambahkan `$id` sebagai parameter fungsi:

```php
Route::get('/konser/{id}', function ($id) {
    return 'Detail konser nomor ' . $id;
});
```

Laravel akan mengirimkan nilai dari `{id}` pada URL ke parameter `$id` tersebut.

### 7. View `konser` tidak ditemukan

File view disimpan dengan nama `konser.php`, padahal view yang menggunakan sintaks Blade harus memiliki akhiran `.blade.php`. Karena itu, Laravel tidak menemukan view Blade yang dimaksud.

Ubah nama file menjadi `konser.blade.php` dan pastikan file tersebut berada di `resources/views`. Dengan nama itu, Laravel dapat memproses sintaks seperti `{{ }}`, `@foreach`, dan perintah Blade lainnya.

### 8. Variabel `$daftarKonser` tidak terkirim ke view

Variabel `$daftarKonser` dibuat di luar fungsi anonim (*closure*), sedangkan fungsi route tidak otomatis dapat mengakses variabel dari luar ruang lingkupnya. Akibatnya, saat `compact('daftarKonser')` dipanggil, variabel tersebut belum dikenal di dalam closure.

Masukkan variabel itu ke dalam closure menggunakan `use`:

```php
Route::get('/konser', function () use ($daftarKonser) {
    return view('konser', compact('daftarKonser'));
})->name('konser.index');
```

Dengan begitu, `$daftarKonser` dapat digunakan di dalam fungsi route dan dikirim ke view.

### 9. Penutup `@endif` terlupa

Blok kondisi `@if` belum ditutup dengan `@endif`. Blade membutuhkan penutup untuk setiap blok kondisi agar dapat memproses template dengan benar.

Perbaikannya adalah menambahkan `@endif` setelah bagian `@else`:

```blade
@if ($konser['sisa'] > 0)
    <span class="badge bg-success">Tersedia</span>
@else
    <span class="badge bg-danger">Sold Out</span>
@endif
```

### 10. Layout tidak ditemukan

Nama folder yang digunakan adalah `layout`, sedangkan `@extends('layouts.main')` meminta Laravel mencari file di folder `layouts` (dengan huruf **s**).

Samakan nama folder dengan pemanggilan pada Blade. Cara yang sesuai dengan modul adalah mengubah folder menjadi `resources/views/layouts`, sehingga file layout berada di `resources/views/layouts/main.blade.php`.

### 11. Route `tentang` tidak terdefinisi

Halaman `/tentang` memang sudah dibuat, tetapi route tersebut belum diberi nama. Sementara itu, navbar memanggilnya menggunakan `route('tentang')`. Laravel mencari route berdasarkan nama dan tidak menemukannya.

Tambahkan nama route:

```php
Route::view('/tentang', 'about')->name('tentang');
```

Nama yang diberikan harus sama dengan nama yang dipakai pada `route('tentang')` di navbar.

### 12. Muncul error `Undefined array key 99`

Route langsung mengambil `$daftarKonser[$id]` tanpa memastikan bahwa indeks tersebut tersedia. Ketika pengguna membuka `/konser/99`, sedangkan indeks 99 tidak ada di dalam array, PHP menampilkan error *Undefined array key*.

Periksa terlebih dahulu apakah indeks tersebut tersedia. Jika tidak ada, tampilkan halaman 404:

```php
Route::get('/konser/{id}', function ($id) use ($daftarKonser) {
    abort_unless(isset($daftarKonser[$id]), 404);

    return view('konser-detail', [
        'id' => $id,
        'konser' => $daftarKonser[$id],
    ]);
})->whereNumber('id')->name('konser.detail');
```

Dengan pemeriksaan ini, URL yang mengarah ke data yang tidak tersedia akan menghasilkan 404, bukan error PHP.

### 13. CSS hilang di halaman detail

Alamat CSS ditulis relatif, yaitu `css/style.css`. Ketika halaman dibuka melalui `/konser/1`, browser dapat menganggap alamat tersebut sebagai `/konser/css/style.css`, padahal file CSS berada di folder `public/css`.

Gunakan helper `asset()` agar Laravel menghasilkan alamat aset yang benar:

```blade
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
```

Dengan begitu, file CSS tetap dapat ditemukan dari halaman beranda, daftar konser, maupun halaman detail.

---

## Laravel MVC, Migration, dan CRUD

### 1. Koneksi database ditolak

Ada dua penyebab yang paling mungkin. Pertama, MySQL di XAMPP belum dinyalakan. Kedua, pengaturan koneksi database pada file `.env` belum sesuai, misalnya `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, atau `DB_PASSWORD` salah. Database `tiketwar` juga harus sudah dibuat di MySQL.

Periksa satu per satu: nyalakan MySQL melalui XAMPP Control Panel, pastikan database `tiketwar` tersedia di phpMyAdmin, lalu cocokkan nilai `DB_` pada `.env` dengan pengaturan MySQL di komputer. Setelah mengubah `.env`, jalankan `php artisan config:clear`, kemudian coba kembali `php artisan migrate`.

### 2. Model belum memiliki `$fillable`

Laravel melindungi model dari *mass assignment*, yaitu pengisian banyak kolom sekaligus melalui `create()` atau `fill()`. Jika model belum mengizinkan kolom yang akan diisi, Laravel menolak proses tersebut dengan `MassAssignmentException`, seperti yang ditunjukkan pada soal.

Tambahkan properti `protected $fillable` pada model dan masukkan hanya kolom yang memang boleh diisi melalui proses tersebut. Contohnya, pada model `Konser`, cantumkan kolom yang memang boleh dikirim melalui form. Jangan memasukkan kolom yang seharusnya ditentukan oleh server.

Jika `$fillable` sudah tersedia tetapi kolom `tanggal` tidak dicantumkan, nilai `tanggal` akan diabaikan saat mass assignment. Dampaknya bergantung pada definisi kolom di database: jika wajib diisi dan tidak memiliki nilai bawaan, penyimpanan dapat gagal; jika nullable atau memiliki nilai default, database dapat menyimpan `NULL` atau nilai default tersebut. Pada konfigurasi Laravel yang mengaktifkan pencegahan atribut yang dibuang diam-diam, kondisi ini juga dapat memunculkan exception.

### 3. Form tambah konser menghasilkan `419 Page Expired`

Form menggunakan metode `POST`, tetapi tidak menyertakan token CSRF. Laravel memeriksa token tersebut pada permintaan yang mengubah data. Jika token tidak ada atau tidak valid, permintaan ditolak dan browser menampilkan halaman `419 Page Expired`.

Tambahkan `@csrf` di dalam form:

```blade
<form action="{{ route('konser.store') }}" method="POST">
    @csrf
    @include('partials.konser-fields')
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
```

Jangan mengatasi masalah ini dengan mematikan pemeriksaan CSRF. Pemeriksaan tersebut membantu mencegah situs lain mengirimkan permintaan atas nama pengguna yang sedang login. Untuk form login pada proyek ini, cukup sisipkan `@csrf` di dalam tag `<form>`.

### 4. Form ubah konser menghasilkan `405 Method Not Allowed`

Route untuk memperbarui konser menggunakan metode `PUT`, sedangkan form HTML hanya dapat mengirim metode `GET` atau `POST` secara langsung. Form pada soal mengirim `POST`, sehingga metodenya tidak cocok dengan route yang menunggu `PUT`.

Gunakan `@method('PUT')` setelah `@csrf`:

```blade
<form action="{{ route('konser.update', ['id' => $konser->id]) }}" method="POST">
    @csrf
    @method('PUT')
    @include('partials.konser-fields')
    <button type="submit" class="btn btn-primary">Perbarui</button>
</form>
```

Laravel akan membaca input tersembunyi `_method` dan memperlakukan permintaan tersebut sebagai `PUT`.

### Pertanyaan Seeder

Jumlah data tetap 3 baris pada tabel `promotors` dan 5 baris pada tabel `konsers` karena perintah `php artisan migrate:fresh --seed` selalu menghapus tabel yang ada, menjalankan ulang seluruh migration, lalu menjalankan `DatabaseSeeder` dari awal. Seeder kemudian membuat kembali tiga promotor dan lima konser sesuai data yang ditulis di dalamnya.

Jadi, ketika perintah tersebut dijalankan berulang kali, data lama tidak menumpuk karena database selalu dibangun ulang terlebih dahulu. Berbeda halnya jika hanya menjalankan `php artisan db:seed` berulang kali: karena seeder menggunakan `create()`, data dapat bertambah duplikat jika tidak ada mekanisme untuk mencegahnya.

---

## Transaksi Pesanan

### 1. Total pesanan diambil dari form

Nilai `total` dikirim dari browser melalui input tersembunyi (*hidden input*). Walaupun tidak terlihat di halaman, pengguna tetap bisa mengubah nilainya melalui DevTools. Misalnya, pembeli memesan lima tiket tetapi mengubah nilai `total` menjadi 1. Jika server langsung memakai `$request->total`, pesanan dapat tersimpan dengan harga yang tidak semestinya.

Jangan mengirim atau mempercayai nilai `total` dari browser. Server harus menghitung total berdasarkan harga konser yang dibaca dari database dan jumlah tiket yang sudah divalidasi:

```php
'total' => $terkunci->harga * $data['jumlah'],
```

Dengan cara ini, pengguna hanya mengirim data yang diperlukan, sedangkan harga satuan dan total tetap ditentukan oleh server.

### 2. Pengecekan stok dilakukan tanpa penguncian

Nilai `$konser->sisa` pada soal berasal dari model yang sudah dibaca sebelum transaksi dimulai. Jika dua pembeli memesan tiket hampir bersamaan, keduanya bisa membaca stok terakhir yang sama, misalnya 1 tiket. Keduanya kemudian lolos pemeriksaan dan sama-sama membuat pesanan. Akibatnya, tiket bisa terjual melebihi stok (*overselling*).

Lakukan pemeriksaan stok di dalam `DB::transaction()` dan baca ulang data konser menggunakan `lockForUpdate()`. Jangan hanya mengunci baris lalu tetap memakai nilai model lama. Gunakan data dari baris yang baru dikunci untuk memeriksa stok, menghitung harga, membuat pesanan, dan mengurangi stok:

```php
$pesanan = DB::transaction(function () use ($konser, $data) {
    $terkunci = Konser::lockForUpdate()->findOrFail($konser->id);

    if ($data['jumlah'] > $terkunci->sisa) {
        throw ValidationException::withMessages([
            'jumlah' => 'Sisa tiket hanya ' . $terkunci->sisa . '.',
        ]);
    }

    $pesanan = Pesanan::create([
        'konser_id' => $terkunci->id,
        'nama_pemesan' => $data['nama_pemesan'],
        'email' => $data['email'],
        'jumlah' => $data['jumlah'],
        'harga_satuan' => $terkunci->harga,
        'total' => $terkunci->harga * $data['jumlah'],
        'status' => Pesanan::MENUNGGU_BAYAR,
    ]);

    $terkunci->decrement('sisa', $data['jumlah']);

    return $pesanan;
});
```

`lockForUpdate()` mengunci baris konser selama transaksi berlangsung, sehingga transaksi pembeli lain harus menunggu sebelum memeriksa stok pada baris yang sama. Karena pembuatan pesanan dan pengurangan stok berada dalam transaksi yang sama, keduanya ikut di-rollback jika terjadi kegagalan. Penguncian baris efektif pada database dan storage engine yang mendukung row-level locking (misalnya MySQL/InnoDB).

---

## Tugas Rumah: Laporan dan Ekspor PDF

### 3. Filter tanggal sampai tidak memasukkan pesanan hari itu

Kolom `created_at` menyimpan tanggal sekaligus jam. Ketika nilai tanggal seperti `2026-11-09` dibandingkan langsung dengan `created_at` menggunakan `<=`, tanggal tersebut dianggap sebagai `2026-11-09 00:00:00`. Pesanan yang dibuat pada hari yang sama setelah tengah malam, misalnya pukul 14.30, menjadi lebih besar daripada batas tersebut dan tidak ikut ditampilkan.

Gunakan `whereDate()` agar perbandingan hanya memperhatikan bagian tanggal:

```php
->when($request->query('sampai'), function ($query, $sampai) {
    $query->whereDate('created_at', '<=', $sampai);
})
```

Dengan begitu, seluruh pesanan pada tanggal yang dipilih tetap masuk, tanpa terpengaruh jam pembuatannya.

### 4. Tampilan PDF berantakan

View PDF masih menggunakan `@extends('layouts.main')`, sehingga Dompdf ikut merender bagian layout utama seperti navbar, footer, dan struktur halaman web yang sebenarnya tidak diperlukan dalam dokumen PDF. Selain itu, Bootstrap pada layout dimuat dari CDN. Dompdf tidak selalu dapat mengambil sumber CSS eksternal tersebut dan hanya mendukung sebagian fitur CSS; beberapa tata letak modern yang biasa berjalan di browser belum tentu dirender dengan benar. Akibatnya, tampilan PDF tidak mengikuti tampilan halaman web dan tabel dapat menjadi berantakan.

Buat view PDF yang berdiri sendiri, tanpa `@extends('layouts.main')`, navbar, atau footer. Gunakan struktur HTML yang sederhana dan tulis CSS yang diperlukan langsung di dalam tag `<style>`. Untuk tata letak tabel, gunakan properti CSS yang didukung Dompdf dan jangan bergantung pada Bootstrap dari CDN, Flexbox, atau Grid.

---

## API dan Autentikasi

### 1. API menerima semua isian dari pengguna

Pemanggilan `Pesanan::create($request->all())` memasukkan seluruh data yang dikirim klien ke proses penyimpanan. Padahal, pengguna tidak boleh menentukan sendiri nilai seperti `harga_satuan`, `total`, atau `status`. Jika kolom-kolom tersebut diizinkan pada `$fillable`, pengguna dapat mengirim harga 1, total 1, bahkan status `lunas`. Selain itu, kode tersebut tidak menjalankan alur transaksi yang seharusnya memeriksa dan mengurangi stok.

Validasi hanya data yang memang boleh dikirim oleh pelanggan, yaitu `nama_pemesan`, `email`, dan `jumlah`. Gunakan hasil validasi tersebut untuk membuat pesanan. Nilai `konser_id` diambil dari parameter route yang sudah dicocokkan Laravel dengan data konser; `harga_satuan` diambil dari kolom harga di database; `total` dihitung server sebagai harga dikali jumlah; dan `status` ditetapkan server sebagai `Pesanan::MENUNGGU_BAYAR`. Jangan memasukkan seluruh `$request->all()` ke `Pesanan::create()`.

Contoh pola yang aman:

```php
$data = $request->validate([
    'nama_pemesan' => ['required', 'string', 'max:100'],
    'email' => ['required', 'email', 'max:100'],
    'jumlah' => ['required', 'integer', 'min:1'],
]);

$pesanan = DB::transaction(function () use ($konser, $data) {
    $terkunci = Konser::lockForUpdate()->findOrFail($konser->id);

    if ($data['jumlah'] > $terkunci->sisa) {
        throw ValidationException::withMessages([
            'jumlah' => 'Sisa tiket hanya ' . $terkunci->sisa . '.',
        ]);
    }

    $pesanan = Pesanan::create([
        'konser_id' => $terkunci->id,
        'nama_pemesan' => $data['nama_pemesan'],
        'email' => $data['email'],
        'jumlah' => $data['jumlah'],
        'harga_satuan' => $terkunci->harga,
        'total' => $terkunci->harga * $data['jumlah'],
        'status' => Pesanan::MENUNGGU_BAYAR,
    ]);

    $terkunci->decrement('sisa', $data['jumlah']);

    return $pesanan;
});
```

Dengan cara ini, klien tidak dapat memaksakan konser, harga, total, atau status pesanan. Proses pembuatan pesanan dan pengurangan stok juga berjalan dalam satu transaksi dan memakai stok terbaru setelah baris dikunci.

### 2. Postman menerima halaman HTML, bukan JSON `401`

Middleware `auth` menangani pengguna yang belum login. Jika permintaan dianggap berasal dari browser biasa, Laravel dapat mengarahkan pengguna ke halaman login. Karena Postman pada soal tidak mengirim header `Accept: application/json`, Laravel tidak mendapat petunjuk bahwa klien mengharapkan balasan JSON.

Tambahkan header berikut pada request Postman:

```http
Accept: application/json
```

Dengan header tersebut, Laravel memahami bahwa klien mengharapkan JSON. Jika pengguna belum terautentikasi, respons yang diterima adalah `401 Unauthorized` dalam format JSON, bukan pengalihan ke halaman login. Tanpa header itu, Postman dapat mengikuti pengalihan dan akhirnya menampilkan halaman HTML dengan status `200`.

### 3. Form login selalu menghasilkan `419 Page Expired`

Form login menggunakan metode `POST`, tetapi tidak menyertakan token CSRF. Laravel memeriksa token tersebut untuk memastikan permintaan berasal dari form yang sah. Karena token tidak dikirim, permintaan ditolak dan menghasilkan `419 Page Expired`.

Tambahkan `@csrf` di dalam form:

```blade
<form action="{{ route('login.proses') }}" method="POST">
    @csrf
    <input type="email" name="email">
    <input type="password" name="password">
    <button type="submit">Masuk</button>
</form>
```

Jangan mematikan middleware atau pemeriksaan CSRF hanya agar form bisa dikirim. Tindakan itu mengurangi perlindungan aplikasi terhadap *Cross-Site Request Forgery* (CSRF).

### 4. Login dibuat sendiri tanpa mekanisme autentikasi Laravel

Ada beberapa masalah pada kode tersebut.

- Kata sandi dibandingkan langsung menggunakan `$user->password !== $request->password`. Jika kata sandi di database disimpan dengan hash seperti yang semestinya, perbandingan langsung ini tidak akan cocok. Kode seperti itu hanya dapat bekerja jika kata sandi disimpan sebagai teks biasa, dan hal tersebut berbahaya karena kata sandi dapat terbaca jika database bocor.
- Pesan kesalahan untuk email yang tidak terdaftar berbeda dengan pesan untuk kata sandi yang salah. Perbedaan ini dapat dimanfaatkan untuk menebak email mana yang terdaftar (*user enumeration*).
- Input belum divalidasi, sehingga format dan kelengkapan email maupun kata sandi tidak diperiksa lebih dulu.
- Setelah login berhasil, session tidak diregenerasi. Ini melewatkan langkah perlindungan terhadap *session fixation*.

Gunakan validasi input, lalu `Auth::attempt()` agar Laravel memeriksa kredensial dengan mekanisme hash yang benar. Berikan satu pesan kesalahan umum untuk email atau kata sandi yang salah agar keberadaan alamat email tidak mudah ditebak. Setelah autentikasi berhasil, regenerasi session dan arahkan pengguna ke halaman yang semula ingin dibuka dengan `redirect()->intended('/pesanan')`:

```php
$request->session()->regenerate();
return redirect()->intended('/pesanan');
```

Dengan begitu, proses login mengikuti mekanisme autentikasi Laravel, mengganti ID session setelah login, dan mengembalikan admin ke halaman tujuan semula jika ada.

### 5. Tombol admin disembunyikan, tetapi halamannya masih bisa dibuka

Direktif `@auth` hanya mengatur apakah tombol atau menu ditampilkan kepada pengguna yang sudah login. Direktif tersebut tidak melindungi URL di server. Jika route pengelolaan konser tetap terbuka, pengunjung yang belum login masih bisa mengetik alamat seperti `/konser/create` secara langsung.

Lindungi route admin menggunakan middleware `auth`, misalnya dengan mengelompokkan route `create`, `store`, `edit`, `update`, dan `destroy` ke dalam:

```php
Route::middleware('auth')->group(function () {
    // Route pengelolaan konser dan fitur admin lainnya.
});
```

Menu dan tombol boleh tetap disembunyikan dengan `@auth` agar tampilan lebih sesuai, tetapi perlindungan yang sebenarnya harus dilakukan oleh middleware pada route. Setelah memindahkan route, periksa dengan `php artisan route:list` untuk memastikan tidak ada route admin lama yang tertinggal di luar grup.

---

## React dan Integrasi dengan Laravel

### 1. Kotak pencarian tidak bisa diketik

Input menggunakan `value={kataKunci}`, sehingga nilainya dikendalikan oleh state React. Namun, tidak ada `onChange` untuk memperbarui state ketika pengguna mengetik. Akibatnya, setiap kali komponen dirender ulang, React tetap memasang nilai lama ke dalam input. Itulah sebabnya kotak pencarian tidak berubah dan Console memberi peringatan tentang `value` tanpa `onChange`.

Tambahkan `onChange` untuk memperbarui state:

```jsx
<input
    type="search"
    className="cari"
    placeholder="Cari nama konser"
    value={kataKunci}
    onChange={(e) => setKataKunci(e.target.value)}
/>
```

Dengan begitu, nilai input selalu mengikuti state `kataKunci` dan dapat berubah saat pengguna mengetik.

### 2. Alamat API tidak terbaca

Nama variabel pada file `.env` adalah `API_URL`, sedangkan kode React membaca `import.meta.env.VITE_API_URL`. Vite hanya mengekspos variabel lingkungan yang diawali `VITE_` ke kode sisi browser. Karena nama variabelnya tidak sesuai, `VITE_API_URL` menjadi `undefined`.

Akibatnya, alamat yang dibentuk oleh `fetch` bukan alamat API Laravel yang benar. Pada kondisi soal, permintaan justru dijawab oleh server Vite dengan halaman `index.html` dan status `200`. Saat kode mencoba membaca JSON dari halaman HTML tersebut, hasil parsing menjadi `null`, lalu muncul error `Cannot read properties of null`.

Ubah nama variabel di file `.env` menjadi:

```env
VITE_API_URL=http://127.0.0.1:8000/api
```

Pastikan file `.env` berada di folder `tiketwar-react`, sejajar dengan `package.json`. Setelah mengubah `.env`, hentikan lalu jalankan kembali server Vite agar variabel dibaca ulang. Jangan menaruh kata sandi atau kunci rahasia di variabel `VITE_`, karena nilainya dapat diakses dari browser.

### 3. Permintaan API berjalan tanpa henti

`useEffect` pada soal tidak memiliki argumen kedua berupa larik dependensi. Tanpa larik tersebut, efek akan dijalankan setiap kali komponen selesai dirender. Di dalam efek, `setDaftar(data)` mengubah state dan menyebabkan komponen dirender ulang. Render ulang itu menjalankan efek lagi, sehingga permintaan API terus berulang.

Jika data cukup diambil ketika halaman pertama kali dibuka, tambahkan larik dependensi kosong:

```jsx
useEffect(() => {
    getDaftarKonser().then((data) => setDaftar(data));
}, []);
```

Larik kosong membuat efek dijalankan ketika komponen dipasang, bukan pada setiap render. Catatan: proyek menggunakan `StrictMode`, sehingga pada mode pengembangan efek dapat terlihat dijalankan dua kali untuk membantu menemukan masalah efek samping. Itu berbeda dari permintaan tanpa henti akibat tidak adanya larik dependensi.

### 4. Halaman detail selalu menampilkan “Konser tidak ditemukan”

Nama parameter pada route adalah `:konserId`, tetapi komponen `DetailKonser.jsx` membaca `const { id } = useParams()`. Nama yang dibaca tidak sama dengan nama pada route, sehingga nilai `id` menjadi `undefined`.

Ketika `getKonser(id)` dipanggil, aplikasi akhirnya meminta alamat seperti `/konser/undefined`. API tidak menemukan konser dengan alamat tersebut dan mengembalikan `404`, sehingga halaman menampilkan pesan “Konser tidak ditemukan”.

Samakan nama parameter pada route dengan nama yang dibaca oleh `useParams`. Sesuai kode komponen pada modul, route dapat ditulis:

```jsx
<Route path="/konser/:id" element={<DetailKonser />} />
```

Dengan begitu, `const { id } = useParams()` akan menerima ID konser dari URL.

### 5. Semua isian form dianggap kosong dan API membalas `422`

Baris `Content-Type: application/json` pada fungsi `request()` terhapus. Walaupun isi form sudah diubah menjadi string JSON menggunakan `JSON.stringify(data)`, server tetap perlu menerima penanda bahwa isi request tersebut berformat JSON. Tanpa header itu, Laravel dapat gagal membaca nilai di dalam body sebagai data JSON. Akibatnya, validasi menganggap isian wajib belum dikirim dan membalas `422`.

Pulihkan header `Content-Type` ketika request memiliki body:

```js
headers: {
    Accept: 'application/json',
    ...(options.body ? { 'Content-Type': 'application/json' } : {}),
},
```

Header `Accept` memberi tahu server bahwa aplikasi mengharapkan balasan JSON, sedangkan `Content-Type` menjelaskan format data yang dikirim. Keduanya memiliki fungsi yang berbeda.

### 6. Server Laravel berjalan, tetapi React tidak dapat terhubung karena CORS

Pada soal, `allowed_origins` hanya berisi `http://localhost:3000`, sedangkan aplikasi React yang dibuat dengan Vite berjalan pada port `5173`. Karena origin React tidak tercantum dalam daftar yang diizinkan, respons Laravel tidak menyertakan izin CORS yang sesuai. Browser kemudian memblokir JavaScript React untuk membaca respons tersebut.

Masalah ini bukan berarti server Laravel mati. Postman tetap dapat menerima respons karena Postman tidak menerapkan kebijakan CORS seperti browser. Membuka alamat API secara langsung di tab browser juga bukan pengujian lintas origin yang sama dengan permintaan dari aplikasi React.

Sesuaikan `allowed_origins` di `tiketwar/config/cors.php` dengan alamat tempat React berjalan:

```php
'allowed_origins' => [
    'http://localhost:5173',
    'http://127.0.0.1:5173',
],
```

Setelah mengubah konfigurasi, bersihkan cache konfigurasi bila diperlukan dengan `php artisan config:clear`, lalu muat ulang aplikasi React. Pastikan juga origin yang digunakan di browser benar-benar sama dengan salah satu alamat yang diizinkan.