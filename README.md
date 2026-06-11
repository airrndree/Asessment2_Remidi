# SmartCampus Facility Report

Sistem Pelaporan Kerusakan Fasilitas Kampus Berbasis Web

---

## Struktur Project

```
smartcampus_facility/
├── index.php                  ← Front Controller (Router)
├── .htaccess                  ← URL Rewriting
├── smartcampus_facility.sql   ← Database SQL
├── config/
│   └── database.php           ← Konfigurasi koneksi DB
├── Models/
│   ├── UserModel.php
│   └── LaporanModel.php
├── Views/
│   ├── layouts/
│   │   ├── header.php
│   │   └── footer.php
│   ├── auth/
│   │   ├── login.php
│   │   └── register.php
│   ├── dashboard/
│   │   └── index.php
│   └── laporan/
│       ├── index.php
│       ├── tambah.php
│       └── edit.php
├── Controllers/
│   ├── AuthController.php
│   ├── DashboardController.php
│   └── LaporanController.php
├── Assets/
│   └── css/style.css
├── Uploads/                   ← Folder upload foto (auto-created)
├── api/
│   └── index.php              ← RESTful API
└── react-frontend/            ← React JS Frontend
    ├── package.json
    ├── public/index.html
    └── src/
        ├── index.js
        └── App.jsx
```

---

## Cara Instalasi

### 1. Setup PHP + MySQL (XAMPP)

1. Copy folder `smartcampus_facility` ke `C:\xampp\htdocs\`
2. Buka phpMyAdmin: `http://localhost/phpmyadmin`
3. Import file `smartcampus_facility.sql`
4. Akses aplikasi: `http://localhost/smartcampus_facility`

> **Catatan:** Pastikan mod_rewrite Apache aktif (sudah aktif default di XAMPP).

### 2. Setup React Frontend

```bash
cd react-frontend
npm install
npm start
```

React frontend berjalan di `http://localhost:3000` dan terhubung ke API di `http://localhost/smartcampus_facility/api`.

---

## RESTful API Endpoints

Base URL: `http://localhost/smartcampus_facility/api`

| Method | Endpoint | Keterangan |
|--------|----------|------------|
| GET | `/laporan` | Ambil semua laporan |
| GET | `/laporan/{id}` | Ambil laporan by ID |
| POST | `/laporan` | Tambah laporan baru (form-data + file) |
| PUT | `/laporan/{id}` | Update laporan (JSON body) |
| DELETE | `/laporan/{id}` | Hapus laporan |

### Contoh POST Body (form-data via Postman)

```
user_id             = 1
lokasi_fasilitas    = Gedung A
waktu_laporan       = 2024-01-15 09:30:00
jumlah_fasilitas_rusak = 3
deskripsi           = Proyektor mati dan AC bocor
foto_bukti          = [file upload]
```

### Contoh PUT Body (JSON)

```json
{
  "lokasi_fasilitas": "Ruang Kelas",
  "waktu_laporan": "2024-01-15 10:00:00",
  "jumlah_fasilitas_rusak": 2,
  "deskripsi": "Lampu kelas mati sebagian"
}
```

---

## Logika Status Kerusakan

Status ditentukan otomatis berdasarkan jumlah fasilitas rusak:

| Jumlah | Status |
|--------|--------|
| 1 – 2  | Ringan |
| 3 – 5  | Sedang |
| > 5    | Berat  |

---

## Fitur Yang Diimplementasikan

- ✅ PHP Native MVC
- ✅ MySQL Database
- ✅ Registrasi & Login dengan Session
- ✅ CRUD Laporan (CREATE, READ, UPDATE, DELETE)
- ✅ Upload Foto Bukti (JPG, JPEG, PNG, maks 5MB)
- ✅ Logika penentuan status otomatis
- ✅ Dashboard dengan statistik
- ✅ RESTful API (5 endpoints)
- ✅ Validasi input
- ✅ Responsive UI
- ✅ React JS Frontend terhubung ke API
