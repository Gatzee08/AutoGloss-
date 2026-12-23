# AUTO GLOSS PAINT HUB

Proyek Aplikasi Penjualan Cat Mobil & Body Coating - Mata Kuliah Pemrograman Web (Semester 5).

---

## 📂 Struktur & Modul Perkuliahan

1. **`autogloss-laravel/` (Aplikasi Utama Berbasis Laravel Framework)**
   - **Materi Week 14 — SEO & Frontend Optimization (Pertemuan 14):**
     - Metadata unik per halaman (`<title>`, `<meta name="description">`, `<link rel="canonical">`, Open Graph, dan JSON-LD) pada [`layouts/app.blade.php`](autogloss-laravel/resources/views/layouts/app.blade.php).
     - Semantic HTML (`<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<footer>`) & hierarki heading terstruktur (`H1 -> H2 -> H3`) pada [`programs/index.blade.php`](autogloss-laravel/resources/views/programs/index.blade.php) & [`programs/show.blade.php`](autogloss-laravel/resources/views/programs/show.blade.php).
     - URL SEO deskriptif berbasis `slug` pada tabel `programs` (`2026_12_09_130000_add_slug_to_programs_table.php`) + redirect HTTP `301` otomatis dari `/programs/{id}` ke `/programs/{slug}`.
     - Optimasi gambar (`width`/`height` anti-CLS, `loading="lazy"`, `fetchpriority="high"`, `decoding="async"`, `alt` deskriptif) & non-blocking script `defer`.
     - Technical SEO: [`SeoController.php`](autogloss-laravel/app/Http/Controllers/SeoController.php) (`/sitemap.xml` dinamis, `/week14` Audit Hub), [`public/robots.txt`](autogloss-laravel/public/robots.txt), serta dukungan HTTPS di [`AppServiceProvider.php`](autogloss-laravel/app/Providers/AppServiceProvider.php).

   - **Materi Week 13 — CORS & API Integration (Pertemuan 13):**
     - Konfigurasi CORS di [`config/cors.php`](autogloss-laravel/config/cors.php) untuk mengizinkan origin frontend (`localhost:3000`, `127.0.0.1:5500`, `localhost:5173`, dll.) mengakses API Laravel tanpa error CORS.
     - Halaman Web CORS & API Integration Hub: `http://127.0.0.1:8000/week13` ([`Week13Controller.php`](autogloss-laravel/app/Http/Controllers/Week13Controller.php)).
     - Endpoint CRUD Program API terintegrasi JSON & `FormData` ([`Api/ProgramController.php`](autogloss-laravel/app/Http/Controllers/Api/ProgramController.php)) dengan proteksi JWT Bearer Token.
     - File koleksi Postman Week 13: [`AutoGloss_Week13_CORS_API_Integration.postman_collection.json`](autogloss-laravel/AutoGloss_Week13_CORS_API_Integration.postman_collection.json).
     - Dokumentasi lengkap materi Week 13: [README-WEEK13-CORS-API-INTEGRATION.md](autogloss-laravel/README-WEEK13-CORS-API-INTEGRATION.md).

   - **Materi Week 12 — File Storage & File Upload (Pertemuan 12):**
     - Penambahan kolom `image` pada tabel `programs` via migration & `$fillable` di model [`Program.php`](autogloss-laravel/app/Models/Program.php).
     - CRUD terintegrasi dengan form `multipart/form-data` ([`ProgramController.php`](autogloss-laravel/app/Http/Controllers/ProgramController.php)) & dukungan upload pada katalog Produk ([`ProductController.php`](autogloss-laravel/app/Http/Controllers/ProductController.php)).
     - Validasi file upload ketat (`required|image|max:2048`) dengan pesan error bahasa Indonesia.
     - Penyimpanan ke Laravel public storage (`storage/app/public/programs/`) dan penampilan gambar melalui symbolic link `public/storage` (`asset('storage/' . $program->image)`).
     - File koleksi Postman Week 12: [`AutoGloss_Week12_File_Upload.postman_collection.json`](autogloss-laravel/AutoGloss_Week12_File_Upload.postman_collection.json).
     - Dokumentasi lengkap materi Week 12: [README-WEEK12-FILE-STORAGE-UPLOAD.md](autogloss-laravel/README-WEEK12-FILE-STORAGE-UPLOAD.md).

   - **Materi Week 10 — From CRUD to Application Flow & REST API (Pertemuan 10):**
     - Penerapan arsitektur alur lengkap: `USER -> ROUTE -> CONTROLLER -> MODEL -> DATABASE -> VIEW -> USER`.
     - Controller REST API [`ProductApiController.php`](autogloss-laravel/app/Http/Controllers/Api/ProductApiController.php) memproses request HTTP, validasi, dan persistensi database.
     - Routing lengkap: `GET`, `POST`, `PUT/PATCH`, `DELETE`.
     - Validasi data: aturan `required`, batasan `max`, penanganan galat `422 Unprocessable Content`, dan penyimpanan data valid.
     - Respons JSON terstruktur & kode status HTTP yang tepat (`200 OK`, `201 Created`, `404 Not Found`, `422 Unprocessable Content`).
     - Halaman Web Interactive Flow & REST API Playground: `http://127.0.0.1:8000/week10`.
     - File koleksi Postman Week 10: [`AutoGloss_Week10_REST_API.postman_collection.json`](autogloss-laravel/AutoGloss_Week10_REST_API.postman_collection.json).
     - Dokumentasi lengkap materi Week 10: [README-WEEK10-APPLICATION-FLOW.md](autogloss-laravel/README-WEEK10-APPLICATION-FLOW.md).

   - **Materi Week 11 — JWT Authentication (Pertemuan 11):**
     - Endpoint login publik `POST /api/login` menghasilkan token JWT HS256 (`access_token`, `token_type: bearer`).
     - Middleware proteksi [`JwtMiddleware.php`](autogloss-laravel/app/Http/Middleware/JwtMiddleware.php) yang memvalidasi bearer token dan signature.
     - Protected route `GET /api/programs` sesuai alur pengujian Task 03 Slide 1 & 2.
     - Penolakan HTTP 401 saat token tidak ada (`Unauthorized`) atau token tidak valid (`Token invalid`).
     - Halaman live testing playground: `http://127.0.0.1:8000/jwt-testing`.
     - File koleksi Postman Week 11: [`AutoGloss_Week11_JWT.postman_collection.json`](autogloss-laravel/AutoGloss_Week11_JWT.postman_collection.json).
     - Dokumentasi lengkap materi Week 11: [README-WEEK11-JWT-AUTHENTICATION.md](autogloss-laravel/README-WEEK11-JWT-AUTHENTICATION.md).

   - **Materi Week 9 — Laravel CRUD + Eloquent ORM (Pertemuan 9):**
     - Migrasi 6 tabel (`categories`, `products`, `customers`, `orders`, `order_items`, `programs`).
     - Model Eloquent ORM dengan relasi One-to-Many (`hasMany`, `belongsTo`), agregasi, dan eager loading.
     - Resource Controller & Blade templating responsif bertema dark otomotif + Tailwind CSS + FontAwesome 6.
     - Dokumentasi lengkap materi Week 9: [README-WEEK9-CRUD-ORM.md](autogloss-laravel/README-WEEK9-CRUD-ORM.md).

2. **`Pem. Web - Copy/` (Frontend SPA & Integrasi API Lintas Origin — Week 13)**
   - Antarmuka frontend terpisah (`index.html`, `admin.html`) yang terhubung ke Laravel REST API menggunakan **Fetch API**, **JSON**, **JWT Bearer Token**, **FormData**, dan **CORS** melalui [`js/api.js`](Pem.%20Web%20-%20Copy/js/api.js).
   - Menjalankan frontend di `http://localhost:3000` (via `jalankan-frontend.bat`) untuk membuktikan koneksi cross-origin ke `http://127.0.0.1:8000`.

---

## ⚡ Pintasan Menjalankan Aplikasi (Double-Click Batches)

1. **Jalankan Server Laravel & Frontend Cross-Origin:**
   - Klik ganda **`jalankan-server.bat`** (Laravel API di `http://127.0.0.1:8000`) dan **`jalankan-frontend.bat`** (Frontend SPA di `http://localhost:3000`), lalu buka di browser:
     - Frontend SPA (Cross-Origin): `http://localhost:3000`
     - Week 14 SEO & Frontend Optimization Audit Hub: `http://127.0.0.1:8000/week14`
     - Sitemap XML: `http://127.0.0.1:8000/sitemap.xml` | Robots: `http://127.0.0.1:8000/robots.txt`
     - Week 13 CORS & API Integration Hub: `http://127.0.0.1:8000/week13`
     - Dashboard Web: `http://127.0.0.1:8000`
     - Week 12 Program & File Upload: `http://127.0.0.1:8000/programs`
     - Week 10 Flow & REST API: `http://127.0.0.1:8000/week10`
     - Week 11 JWT Authentication: `http://127.0.0.1:8000/jwt-testing`
2. **Uji Otomatis Week 14 (SEO & Frontend Optimization):**
   - Klik ganda **`test-week14.bat`** untuk mengeksekusi 6 pengujian SEO, slug URL, sitemap, robots, dan optimasi frontend.
3. **Uji Otomatis Week 13 (CORS & API Integration):**
   - Klik ganda **`test-week13.bat`** untuk mengeksekusi 6 pengujian CORS, JWT, FormData, dan CRUD API via terminal.
2. **Uji Otomatis Week 12 (File Storage & Upload):**
   - Klik ganda **`test-week12.bat`** untuk mengeksekusi 5 pengujian validasi & upload via terminal.
3. **Uji Otomatis Week 10 (REST API CRUD):**
   - Klik ganda **`test-week10.bat`** untuk mengeksekusi 7 pengujian REST API via terminal.
3. **Uji Otomatis Week 11 (JWT Auth):**
   - Klik ganda **`test-jwt.bat`** untuk mengeksekusi 5 pengujian Task 03 via terminal.
4. **Migrasi & Seeding Database:**
   - Klik ganda **`migrate-database.bat`** untuk reset & seed ulang seluruh database.
