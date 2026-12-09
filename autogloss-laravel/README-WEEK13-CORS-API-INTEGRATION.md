# DOKUMENTASI MATERI WEEK 13: CORS & API INTEGRATION (AUTOGLOSS)
**Mata Kuliah:** Pemrograman Web (Semester 5)  
**Aplikasi:** AutoGloss Paint Hub  
**Topik:** Pertemuan 13 — CORS, Fetch API, JSON, JWT Bearer Token, FormData, dan CRUD API

---

## 📌 Ringkasan Implementasi 3 Tugas Utama Week 13

### 1. Task 01 · Mengatur CORS (`config/cors.php`)
- Dibuat [`autogloss-laravel/config/cors.php`](config/cors.php) untuk mengizinkan frontend lintas origin mengakses API Laravel:
  - `paths`: `['api/*', 'storage/*', 'sanctum/csrf-cookie']`
  - `allowed_methods`: `['*']`
  - `allowed_origins`: `http://localhost:3000`, `http://127.0.0.1:3000`, `http://localhost:5500`, `http://127.0.0.1:5500`, `http://localhost:5173`, `http://127.0.0.1:5173`, `http://localhost:8080`, `http://localhost:8000`, dan `env('FRONTEND_URL')`
  - `allowed_origins_patterns`: `['#^https?://(localhost|127\.0\.0\.1)(:\d+)?$#']`
  - `allowed_headers`: `['*']` (termasuk `Authorization` dan `Content-Type`)

### 2. Task 02 · Menghubungkan Program API (`Fetch API + JSON + JWT Bearer`)
- Dibuat client service [`Pem. Web - Copy/js/api.js`](../Pem.%20Web%20-%20Copy/js/api.js) (`LaravelApiService`) yang menghubungkan frontend terpisah (`Pem. Web - Copy/index.html` & `admin.html`) ke backend Laravel (`http://127.0.0.1:8000`).
- Autentikasi menggunakan `POST /api/login` (`user@example.com` / `password`), menyimpan `access_token`, lalu mengirimkan header `Authorization: Bearer <token>` pada setiap request ke endpoint yang dilindungi (`/api/programs`).

### 3. Task 03 · CRUD Lengkap melalui API (`GET`, `POST`, `PUT`, `DELETE`, `FormData`)
- Controller [`app/Http/Controllers/Api/ProgramController.php`](app/Http/Controllers/Api/ProgramController.php) mendukung:
  - `GET /api/programs` — menampilkan daftar program dari database beserta `image_url`.
  - `POST /api/programs` — menambah data baru baik menggunakan `application/json` maupun `FormData` (`multipart/form-data`) untuk unggah file gambar.
  - `PUT/PATCH /api/programs/{id}` (dan `POST /api/programs/{id}` dengan `_method=PUT` untuk `FormData`) — memperbarui data & mengganti gambar.
  - `DELETE /api/programs/{id}` — menghapus record & file gambar dari storage.
- Tersedia juga halaman interaktif di Laravel: **`http://127.0.0.1:8000/week13`**.

---

## ✅ Target Akhir Week 13 (Checklist)

- [x] Frontend terhubung dengan Laravel (`Pem. Web - Copy/js/api.js`, `store.js`, `admin.js`).
- [x] Data program tampil dari database (`GET /api/programs`).
- [x] Fitur tambah data berhasil (`POST /api/programs` JSON & `FormData`).
- [x] Fitur edit data berhasil (`PUT /api/programs/{id}` & `FormData` `_method=PUT`).
- [x] Fitur hapus data berhasil (`DELETE /api/programs/{id}`).
- [x] Login menggunakan API/JWT berhasil (`POST /api/login`).
- [x] API yang dilindungi bisa diakses dengan Bearer Token (`Authorization: Bearer <token>`).
- [x] Tidak ada error CORS (`config/cors.php`).

---

## 🚀 Cara Menjalankan Demo Cross-Origin

1. **Terminal 1 (Backend Laravel di port `8000`):**
   - Jalankan `jalankan-server.bat` (atau `php artisan serve --port=8000` di dalam `autogloss-laravel`).
2. **Terminal 2 (Frontend SPA di port `3000` — Cross-Origin):**
   - Jalankan `jalankan-frontend.bat` (atau `php -S localhost:3000` di dalam `Pem. Web - Copy`).
3. **Buka Browser:**
   - Frontend Cross-Origin: `http://localhost:3000` → menu **Program API** (atau `http://localhost:3000/admin.html` → tab **Program & API (W13)**).
   - Hub Week 13 di Laravel: `http://127.0.0.1:8000/week13`.
4. **Pengujian Otomatis:**
   - Jalankan `test-week13.bat` atau `php artisan test --filter=Week13CorsAndApiIntegrationTest`.
