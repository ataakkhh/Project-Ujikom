Optimized tool selectionSaya akan menganalisis website ini untuk Anda. Mari saya periksa file-file penting terlebih dahulu.

Read [](file:///e%3A/XAMPP/htdocs/atha/README.md)

Read [](file:///e%3A/XAMPP/htdocs/atha/index.php#1-1), lines 1 to 50

Read [](file:///e%3A/XAMPP/htdocs/atha/db/database.sql)

Read [](file:///e%3A/XAMPP/htdocs/atha/auth.php)

Read [](file:///e%3A/XAMPP/htdocs/atha/booking.php#1-1), lines 1 to 100

## 📋 Penjelasan Website "Sewa Pemandian & Spa"

Website ini adalah **sistem booking online untuk layanan pemandian dan spa**. Berikut penjelasan lengkapnya:

### **1. Tujuan Website**

Website ini memungkinkan pelanggan untuk melakukan pemesanan (booking) layanan spa dan pemandian secara online dengan mudah dan cepat.

---

### **2. Fitur Utama**

**🏠 Halaman Utama (Home)**

- Menampilkan informasi umum tentang bisnis spa
- Navigasi ke berbagai halaman

**👥 Sistem Login & Registrasi**

- Pelanggan dapat mendaftar akun baru
- Login untuk mengakses fitur booking
- Data pengguna disimpan di database dengan password terenkripsi

**📅 Sistem Booking (Multi-Step)**
Website menggunakan sistem booking bertahap:

| Step       | Deskripsi                                     |
| ---------- | --------------------------------------------- |
| **Step 1** | Isi data pribadi (Nama, Email, Nomor Telepon) |
| **Step 2** | Pilih layanan, tanggal, dan waktu booking     |
| **Step 3** | Review dan konfirmasi pesanan                 |

**💆 Layanan yang Ditawarkan:**

1. **Pemandian Air Hangat** - Rp 150.000/60 menit
2. **Spa Aromaterapi** - Rp 250.000/90 menit
3. **Pijat Tradisional** - Rp 200.000/75 menit

**ℹ️ Halaman Lainnya**

- **Service** - Menampilkan daftar layanan
- **About** - Informasi tentang bisnis
- **Testimonials** - Ulasan pelanggan
- **Logout** - Keluar dari akun

---

### **3. Struktur Database**

**Tabel: `users`** (Menyimpan data pengguna)

- ID, Nama, Email, Password, Tanggal Registrasi

**Tabel: `bookings`** (Menyimpan data pemesanan)

- ID, User ID, Nama, Email, Telepon, Layanan
- Tanggal, Waktu, Status (pending/confirmed/completed/cancelled)
- Harga, Timestamp

---

### **4. Struktur File**

```
📁 PHP Files (Backend)
├── index.php → Halaman utama
├── login.php → Login pengguna
├── register.php → Registrasi akun baru
├── booking.php → Sistem booking
├── service.php → Daftar layanan
├── about.php → Tentang kami
├── testimonials.php → Testimoni pelanggan
├── auth.php → Autentikasi & keamanan
└── logout.php → Keluar akun

📁 Database
├── db.php → Koneksi database
└── database.sql → Schema database

📁 Assets
├── css/style.css → Styling
└── js/script.js → Interaktivitas
```

---

### **5. Keamanan**

- ✅ Sistem login yang aman dengan session
- ✅ Password terenkripsi di database
- ✅ Validasi input data
- ✅ Proteksi halaman (hanya pengguna login yang bisa booking)

---

### **6. Workflow Pengguna**

```
Kunjungi Website → Register/Login → Pilih Layanan →
Isi Data Pribadi → Pilih Tanggal & Waktu →
Review Booking → Konfirmasi → Selesai
```

Singkatnya, ini adalah aplikasi web profesional untuk mengelola booking spa dengan database, autentikasi pengguna, dan sistem pembayaran terpadu! 🌸
