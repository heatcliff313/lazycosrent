# Review Plan — Lazy Cosrent

Rencana tindak lanjut berdasarkan 29 temuan code review. Checklist ini bersifat rencana; belum ada perubahan pada kode aplikasi.

## Critical

- [x] **1. Race condition pada pembuatan booking (double booking)**
  - **Lokasi:** `app/Http/Controllers/BookingController.php:34-57`
  - **Perbaikan:** Bungkus pengecekan konflik dan `Booking::create()` dalam `DB::transaction()` + lock pada baris katalog (`lockForUpdate()`), lalu cek ulang konflik sebelum insert. Pertimbangkan constraint database untuk mencegah overlap.

- [x] **2. Approve/reject tidak menjaga transisi status dan tidak mengecek bentrok ulang**
  - **Lokasi:** `app/Http/Controllers/Admin/BookingAdminController.php:26-42`
  - **Perbaikan:** Batasi transisi hanya dari status `menunggu`. Sebelum approve, lakukan pengecekan konflik tanggal dalam transaksi + lock; tolak approve jika bentrok dengan booking `disetujui` lain.

- [x] **3. Migrasi rusak untuk fresh install**
  - **Lokasi:** `database/migrations/2026_02_24_171742_create_bookings_table.php:23,25-29`, `database/migrations/2026_02_25_185759_add_status_and_bukti_to_bookings_table.php:16-22`, `database/migrations/2026_02_24_125638_create_katalogs_table.php:14`, `app/Models/Katalog.php:11`
  - **Perbaikan:** Hapus penambahan kolom duplikat `bukti_pembayaran` dan `status` dari salah satu migration. Perbaiki foreign key `katalog_id` agar mengarah ke tabel `katalog` (`->constrained('katalog')`) atau konsistenkan penamaan tabel menjadi `katalogs`.

- [x] **4. Bukti pembayaran disimpan di disk publik tanpa proteksi akses**
  - **Lokasi:** `app/Http/Controllers/BookingController.php:46-47,55`, `resources/views/admin/penyewaan/index.blade.php:119-123`
  - **Perbaikan:** Pindahkan penyimpanan bukti ke disk privat (`local`). Sajikan file melalui route/controller khusus admin dengan middleware `auth` + `admin` atau temporary URL, bukan `asset('storage/...')`.

- [x] **5. Booking yang di-email bisa salah orang (`Booking::latest()->first()`)**
  - **Lokasi:** `app/Http/Controllers/BookingController.php:50-61`
  - **Perbaikan:** Simpan hasil `Booking::create([...])` ke variabel `$booking`, lalu kirim `new BookingSuccessMail($booking)` menggunakan objek tersebut tanpa query `latest()->first()`.

## Logika Bisnis Penyewaan

- [x] **6. Tanggal lampau masih bisa dibooking dan validasi tanggal kurang ketat**
  - **Lokasi:** `app/Http/Controllers/BookingController.php:22-26`
  - **Perbaikan:** Tambahkan aturan `after_or_equal:today` (serta batas durasi maksimal bila ada) pada validasi server; jangan hanya mengandalkan `minDate` Flatpickr di frontend.

- [x] **7. Timezone aplikasi UTC tidak sesuai kebutuhan pengguna Indonesia**
  - **Lokasi:** `config/app.php:68`, `resources/views/booking/create.blade.php:163,169`
  - **Perbaikan:** Jadikan timezone configurable via env (`'timezone' => env('APP_TIMEZONE', 'Asia/Jakarta')`) dan tambahkan `APP_TIMEZONE=Asia/Jakarta` di `.env.example`.

- [x] **8. Pengiriman email sinkron dapat menggagalkan booking yang sudah tersimpan**
  - **Lokasi:** `app/Http/Controllers/BookingController.php:60-64`, `app/Mail/BookingSuccessMail.php:12-24`
  - **Perbaikan:** Implementasikan `ShouldQueue` pada `BookingSuccessMail` dan gunakan `->queue()`, atau tangani kegagalan email tanpa menggagalkan response. Pastikan file upload dibersihkan jika `Booking::create()` gagal.

- [x] **9. Harga/total tidak di-snapshot serta belum ada deposit, denda, ukuran, dan lifecycle pengembalian**
  - **Lokasi:** `app/Models/Booking.php:29-38`, `resources/views/emails/booking_success.blade.php:1-7`, `database/migrations/2026_02_24_171742_create_bookings_table.php:14-32`, `resources/views/katalog/show.blade.php:83-94`
  - **Perbaikan:** Tambahkan kolom `ukuran`, `harga_per_hari`, `total_biaya`, `deposit`, `denda`, `tanggal_kembali_aktual`, dan status lifecycle. Simpan snapshot harga saat booking dibuat dan gunakan nilai tersimpan untuk tampilan/email, bukan harga katalog terkini.

- [x] **10. Tidak ada manajemen stok/jumlah unit kostum**
  - **Lokasi:** `database/migrations/2026_02_24_125638_create_katalogs_table.php:14-23`, `app/Http/Controllers/BookingController.php:34-40`
  - **Perbaikan:** Jika bisnis hanya 1 unit per item, dokumentasikan eksplisit. Jika tidak, tambahkan kolom `stok` atau tabel varian per ukuran dan hitung sisa stok pada rentang tanggal.

- [x] **11. Statistik "Total Penyewaan" salah hitung dan status `aktif` tidak pernah ada**
  - **Lokasi:** `app/Http/Controllers/DashboardController.php:15-17`, `resources/views/dashboard/index.blade.php:80-83`
  - **Perbaikan:** Definisikan ulang metrik total penyewaan (misal seluruh booking atau hanya `disetujui`), perbaiki query count, dan hapus/tambahkan status `aktif` sesuai lifecycle yang disepakati.

- [x] **12. Logika buffer 1 hari perlu dikonfirmasi dan didokumentasikan**
  - **Lokasi:** `app/Http/Controllers/BookingController.php:31-39,78-83`
  - **Perbaikan:** Konfirmasi aturan bisnis jeda H-1/H+1, jadikan konstanta/konfigurasi, dan tambahkan test untuk skenario batas tanggal agar konsisten antara `store()` dan `blockedDates()`.

## Keamanan & Validasi

- [x] **13. Email pada profil bisa diubah tanpa validasi unik/verifikasi**
  - **Lokasi:** `app/Http/Controllers/ProfileController.php:18-30`, `resources/views/profile/index.blade.php:54-60`
  - **Perbaikan:** Jika email tidak boleh diubah, abaikan di controller. Jika boleh, tambahkan `unique:users,email,{id}` dan verifikasi email; tambahkan juga batas panjang input.

- [x] **14. Tidak ada proteksi brute-force dan kebijakan password lemah**
  - **Lokasi:** `routes/web.php:16-20,89-99`, `app/Http/Controllers/AuthController.php:39-44,63-85`, `app/Http/Controllers/Auth/ForgotPasswordController.php:16-29`
  - **Perbaikan:** Tambahkan rate limiting/`throttle` pada login, register, dan forgot-password; samakan minimal password (misal `Password::min(8)`); tambahkan middleware `guest` pada halaman login/register.

- [x] **15. Pencarian katalog dapat menampilkan data soft-deleted**
  - **Lokasi:** `app/Http/Controllers/KatalogPublicController.php:14-19`
  - **Perbaikan:** Kelompokkan `where`/`orWhere` dalam closure bersarang agar tidak merusak global scope `SoftDeletes`, dan escape wildcard `%`/`_` dari input pencarian.

- [x] **16. `explode()` pada `deskripsi` nullable berpotensi error**
  - **Lokasi:** `resources/views/katalog/show.blade.php:71`, `database/migrations/2026_02_24_125638_create_katalogs_table.php:17`
  - **Perbaikan:** Gunakan `explode("\n", $katalog->deskripsi ?? '')` atau tampilkan kondisi kosong sebelum memproses deskripsi.

- [x] **17. Validasi admin katalog kurang lengkap dan file lama tidak dibersihkan**
  - **Lokasi:** `app/Http/Controllers/Admin/KatalogController.php:27-34,36-38,53-60,62-64,72-75`
  - **Perbaikan:** Tambahkan validasi `ukuran.* => in:S,M,L,XL,XXL`, `harga => integer|min:0`, `nama => max:255`, `deskripsi => max:...`. Hapus gambar lama dari storage saat update/destroy dengan mempertimbangkan relasi booking.

- [x] **18. Interpolasi flash message ke JavaScript**
  - **Lokasi:** `resources/views/layouts/app.blade.php:194-200`
  - **Perbaikan:** Ganti `alert("{{ session('success') }}")` dengan `alert(@json(session('success')))` atau gunakan komponen alert Bootstrap yang di-escape Blade.

## Database, Performa & Konfigurasi

- [x] **19. Migration `users` bermasalah: `is_admin` duplikat/tertinggal dan `phone` non-null tanpa default**
  - **Lokasi:** `database/migrations/2026_02_24_060742_add_is_admin_to_users_table.php:14-27`, `database/migrations/2026_02_24_061932_add_role_to_users_table.php:14-16`, `database/migrations/2026_02_24_042829_add_phone_to_users_table.php:14-16`, `database/seeders/DatabaseSeeder.php:20-23`, `database/factories/UserFactory.php:24-33`
  - **Perbaikan:** Hapus `is_admin` atau satukan ke `role`; lengkapi `down()` migration; buat `phone` nullable/default; tambahkan `phone` di factory; sediakan seeder akun admin yang aman.

- [x] **20. Performa: tanpa pagination, tanpa index komposit, dan penggunaan `whereDate`**
  - **Lokasi:** `app/Http/Controllers/Admin/BookingAdminController.php:12-14`, `app/Http/Controllers/Admin/AdminController.php:26-28`, `app/Http/Controllers/DashboardController.php:29-44`, `app/Http/Controllers/KatalogPublicController.php:18-19`, `app/Http/Controllers/BookingController.php:34-40,70-72`, `database/migrations/2026_02_24_171742_create_bookings_table.php:14-31`
  - **Perbaikan:** Gunakan `paginate()` pada listing, tambahkan index komposit `(katalog_id, status, tanggal_mulai, tanggal_selesai)` dan `(user_id, status)`, ganti `whereDate` dengan perbandingan kolom `date` langsung, serta gabungkan query count dashboard bila memungkinkan.

- [x] **21. N+1 laten pada accessor `total_biaya` dan akses relasi di email**
  - **Lokasi:** `app/Models/Booking.php:35-38`, `app/Http/Controllers/BookingController.php:59-61`, `resources/views/emails/booking_success.blade.php:6,10,16`
  - **Perbaikan:** Simpan total/harga pada kolom booking atau pastikan semua query memakai `with('katalog')`; muat relasi `katalog`/`user` sebelum mengirim email.

- [x] **22. Konfigurasi `.env.example` belum siap produksi dan kurang dokumentasi**
  - **Lokasi:** `.env.example:1-5,23-28,30-38,50-57`
  - **Perbaikan:** Dokumentasikan konfigurasi MySQL, tambahkan `APP_TIMEZONE`, daftar variabel produksi (`APP_DEBUG=false`, `SESSION_ENCRYPT=true`, `SESSION_SECURE_COOKIE=true`, mail/queue sesuai), dan pastikan langkah setup database sqlite/MySQL jelas.

- [x] **23. Detail minor database dan model**
  - **Lokasi:** `database/migrations/2026_02_24_171742_create_bookings_table.php:17-18`, `app/Models/Booking.php`
  - **Perbaikan:** Pertimbangkan `restrictOnDelete`/`nullOnDelete` untuk menjaga audit booking saat user/katalog dihapus permanen, dan tambahkan cast `'tanggal_mulai' => 'date'` serta `'tanggal_selesai' => 'date'` pada model `Booking`.

## Code Quality & Arsitektur

- [x] **24. Gunakan Form Request, Service, dan Policy untuk memisahkan logika bisnis**
  - **Lokasi:** `app/Http/Controllers/BookingController.php:19-65`, `app/Http/Controllers/AuthController.php:37-86`, `app/Http/Controllers/ProfileController.php:16-33`, `app/Http/Controllers/Admin/KatalogController.php:25-70`
  - **Perbaikan:** Ekstrak validasi ke Form Request, buat scope/service ketersediaan tanggal (`overlapping`/`isAvailableFor`) yang dipakai bersama `store()`, `blockedDates()`, dan approve, serta tambahkan Policy jika diperlukan.

- [x] **25. Route resource admin memanggil method `show` yang tidak ada**
  - **Lokasi:** `routes/web.php:47`, `app/Http/Controllers/Admin/KatalogController.php`
  - **Perbaikan:** Tambahkan method `show` pada `Admin\KatalogController` atau batasi route resource dengan `->except(['show'])`.

- [x] **26. Kode mati/duplikat dan inkonsistensi view admin**
  - **Lokasi:** `app/Http/Controllers/KatalogController.php`, `app/Http/Controllers/Admin/AdminController.php:39-62`, `resources/views/admin/layouts/admin.blade.php`, `resources/views/admin/partials/sidebar.blade.php:23-28`, `resources/views/admin/layouts/app.blade.php:86`
  - **Perbaikan:** Hapus controller/layout usang yang tidak terpakai, satukan logika approve/reject, perbaiki link sidebar `#`, dan betulkan pengecekan `routeIs('admin.katalog.index')`.

- [x] **27. Detail bukti pembayaran PDF tidak tampil sebagai gambar**
  - **Lokasi:** `resources/views/admin/penyewaan/index.blade.php:119-123`
  - **Perbaikan:** Deteksi MIME/ekstensi file: gunakan `<img>` untuk gambar dan link/`<iframe>` untuk PDF. Pertimbangkan lazy-load atau modal per booking agar DOM tidak membengkak.

- [x] **28. `blockedDates` hanya untuk user login dan tidak menangani sesi kedaluwarsa**
  - **Lokasi:** `routes/web.php:72-82`, `resources/views/booking/create.blade.php:158-174`
  - **Perbaikan:** Tangani `response.ok`/redirect di sisi JS, atau jadikan endpoint publik jika hanya mengembalikan tanggal terblokir dengan mempertimbangkan privasi jadwal.

- [x] **29. Cakupan test hampir nol**
  - **Lokasi:** `tests/Feature/ExampleTest.php`, `tests/Unit/ExampleTest.php`
  - **Perbaikan:** Tambahkan feature test untuk ketersediaan/bentrok tanggal (termasuk batas H-1/H+1), otorisasi admin vs user (403), transisi status booking, validasi input, upload bukti, dan reset password.
