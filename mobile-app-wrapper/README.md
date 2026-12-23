# Panduan Menggunakan Lazy Cosrent di Mobile App (Android & iOS)

Aplikasi website **Lazy Cosrent** kini telah dilengkapi dengan dukungan penuh untuk digunakan sebagai **Mobile App**. Terdapat 3 cara utama yang bisa Anda pilih sesuai kebutuhan:

---

## 🚀 Cara 1: PWA (Progressive Web App) - Paling Cepat & Praktis (Rekomendasi)

Website ini sudah diubah menjadi **PWA** lengkap dengan:
- Navigasi bawah khusus mobile (**Bottom Navigation Bar**: Beranda, Katalog, Pesanan, Profil).
- Tampilan **Full Screen Standalone** (tanpa bilah URL browser, seperti aplikasi native).
- Ikon aplikasi beresolusi tinggi (72px hingga 512px).
- Service Worker untuk caching cepat & halaman offline darurat.
- Banner otomatis **"Install Aplikasi Lazy Cosrent"**.

### Cara Menggunakan di HP:
1. Jalankan server Laravel:
   ```bash
   php artisan serve --host=0.0.2.0 --port=8000
   ```
2. Buka browser di HP (Chrome / Safari / Edge) menggunakan IP komputer Anda (misalnya `http://192.168.1.10:8000`) atau domain online Anda.
3. Di layar HP, akan muncul notifikasi/banner **"Install"** di bagian bawah, atau:
   - **Chrome (Android):** Tekan menu titik tiga (⋮) di kanan atas > pilih **"Instal Aplikasi"** / **"Tambahkan ke Layar Utama"**.
   - **Safari (iPhone/iPad):** Tekan tombol **Share** (kotak panah ke atas) > pilih **"Add to Home Screen"**.
4. Ikon **Lazy Cosrent** akan muncul di layar utama HP Anda dan dapat dibuka selayaknya aplikasi Android/iOS asli.

---

## 📦 Cara 2: Generate APK via PWABuilder (1-Klik Jadi APK)

Jika website Anda sudah diunggah ke hosting/server online (menggunakan HTTPS):
1. Kunjungi situs resmi dari Microsoft/Google: **[https://www.pwabuilder.com/](https://www.pwabuilder.com/)**
2. Masukkan URL website Anda (contoh: `https://lazycosrent.my.id`).
3. PWABuilder akan memvalidasi Manifest dan Service Worker yang sudah kita buat (skor 100%).
4. Klik **Package for Stores** > pilih **Android**.
5. Klik **Generate APK** untuk langsung mendownload file `.apk` siap pasang di HP Android, atau `.aab` untuk rilis di Google Play Store.

---

## 📱 Cara 3: Menggunakan Proyek Android Studio (WebView Native)

Kami telah menyiapkan kode sumber proyek Android Studio siap pakai di dalam folder:
`mobile-app-wrapper/android/`

### Fitur Proyek Android:
- **Pull to Refresh** (tarik layar ke bawah untuk reload halaman).
- **File Chooser Support**: Pengguna dapat memilih foto dari galeri atau kamera saat upload bukti transfer & identitas KTP.
- **Handling Tombol Back HP**: Menekan tombol kembali di HP akan mundur ke halaman sebelumnya (bukan langsung keluar aplikasi).
- **Integrasi WhatsApp**: Tautan nomor WhatsApp otomatis membuka aplikasi WhatsApp di HP.
- **Status Bar Bertema Pink**: Menyesuaikan branding Lazy Cosrent (`#ff4d88`).

### Langkah Menjalankan:
1. Buka **Android Studio**.
2. Pilih **Open** > arahkan ke folder `mobile-app-wrapper/android`.
3. Buka file `MainActivity.java` pada baris:
   ```java
   public static final String APP_URL = "http://10.0.2.2:8000";
   ```
   - Ganti dengan domain website online Anda, atau alamat IP komputer Anda (misal `http://192.168.1.10:8000`).
4. Hubungkan HP Android dengan kabel data (USB Debugging aktif) atau gunakan Emulator.
5. Klik tombol **Run (▶)** atau pilih **Build > Build Bundle(s) / APK(s) > Build APK(s)** untuk menghasilkan file `.apk`.

---

## ⚡ Cara 4: Menggunakan Capacitor

File `capacitor.config.json` sudah disediakan di root proyek. Jika Anda ingin mengemas web app menggunakan Capacitor:
1. Jalankan perintah:
   ```bash
   npm install @capacitor/core @capacitor/cli @capacitor/android
   npx cap add android
   npx cap open android
   ```
2. Android Studio akan terbuka secara otomatis untuk build APK.
