# PRD – Aplikasi Inventaris Barang 📦

## Tech Stack

- Frontend: Tailwind CSS, Alpine.js
- Backend: Laravel 12

---

## 1. Tujuan Aplikasi 🎯

Aplikasi Inventaris Barang bertujuan untuk menyediakan sistem pengelolaan inventaris yang terpusat, terstruktur, dan mudah digunakan. Aplikasi ini membantu pencatatan barang, pengelolaan stok masuk dan keluar, serta penyediaan ringkasan data inventaris secara real-time guna mengurangi kesalahan pencatatan manual dan meningkatkan efisiensi operasional.

---

## 2. Target User 👥

| Tipe User         | Deskripsi              | Hak Akses                               |
| ----------------- | ---------------------- | --------------------------------------- |
| Admin             | Pengelola utama sistem | Full akses (user, master data, laporan) |
| Staff             | Petugas inventaris     | Kelola barang dan stok                  |
| Viewer (opsional) | Pengamat data          | Read-only                               |

---

## 3. Feature MVP 🚀

### Fitur Utama

- Autentikasi (login & logout)
- Dashboard ringkasan inventaris
- Manajemen barang
- Manajemen kategori barang
- Manajemen lokasi penyimpanan
- Stok masuk dan stok keluar
- Riwayat transaksi stok

### Fitur Pendukung

- Pencarian data barang
- Filter berdasarkan kategori dan lokasi
- Validasi stok agar tidak minus
- Pagination data

---

## 4. Skema Database & Autentikasi 🗄️

### Autentikasi

- Menggunakan Laravel built-in authentication
- Session-based authentication
- Middleware auth dan role

### Tabel Database

#### users

- id
- name
- email
- password
- role (admin, staff)
- timestamps

#### categories

- id
- name
- description
- timestamps

#### locations

- id
- name
- description
- timestamps

#### items

- id
- code (unique)
- name
- category_id
- location_id
- stock
- unit
- description
- timestamps

#### stock_logs

- id
- item_id
- user_id
- type (in, out)
- quantity
- note
- timestamps

---

## 5. List Screen & Feature 🖥️

- Login
- Dashboard
- List barang
- Tambah dan edit barang
- Manajemen kategori
- Manajemen lokasi
- Stok masuk dan stok keluar
- Riwayat stok

---

## 6. Sprint Plan 🏃‍♂️

### Sprint 1 – Autentikasi & Dashboard

**Goal:** User dapat login dan melihat ringkasan inventaris.  
**Deliverables:** Login, logout, dan dashboard.

### Sprint 2 – Master Data

**Goal:** Admin dapat mengelola kategori dan lokasi.  
**Deliverables:** CRUD kategori dan lokasi.

### Sprint 3 – Manajemen Barang

**Goal:** User dapat mengelola data barang.  
**Deliverables:** CRUD barang, pencarian, dan filter.

### Sprint 4 – Stok Masuk & Keluar

**Goal:** User dapat mencatat pergerakan stok dengan aman.  
**Deliverables:** Transaksi stok dan histori.

### Sprint 5 – Riwayat & Finalisasi

**Goal:** Aplikasi siap sebagai MVP.  
**Deliverables:** Riwayat stok lengkap dan aplikasi stabil.

---

## 7. Struktur Direktori Project 📁

### Backend (Laravel)

```
app/
 ├── Http/
 ├── Models/
 ├── Services/
 └── Requests/
```

### Frontend

```
resources/
 ├── views/
 ├── css/
 └── js/
```
