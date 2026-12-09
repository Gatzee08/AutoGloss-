# DOKUMENTASI MATERI WEEK 12: FILE STORAGE & FILE UPLOAD (LARAVEL)
**Mata Kuliah:** Pemrograman Web (Semester 5)  
**Aplikasi:** AutoGloss Paint Hub  
**Topik:** Pertemuan 12 — File Upload, Storage Disk, Validasi File, dan Display Image  

---

## 📌 Ringkasan Implementasi Tugas Week 12

Pada pertemuan 12, fitur manajemen **Program AutoGloss** (dan katalog **Produk**) dikembangkan secara terintegrasi untuk mendukung pengunggahan file gambar (*File Upload*), penyimpanan fisik terpisah pada *Laravel Storage Disk*, validasi file ketat, serta penampilan gambar menggunakan *Symbolic Link* (`public/storage`).

---

## 🛠️ Rincian 4 Task Utama (Sprint 10 / Slide 10)

### Task 01 · Database (`Add Image Field`)
- Dibuat migration [`2026_12_02_130000_add_image_to_programs_table.php`](file:///d:/KULIAH/SMESTER5/PEMROGRAMAN%20WEB/AutoGloss-/autogloss-laravel/database/migrations/2026_12_02_130000_add_image_to_programs_table.php) yang menambahkan kolom `image` bertipe `string` (`nullable`) ke tabel `programs`.
- Pada model [`Program.php`](file:///d:/KULIAH/SMESTER5/PEMROGRAMAN%20WEB/AutoGloss-/autogloss-laravel/app/Models/Program.php), field `'image'` ditambahkan ke `$fillable` beserta accessor `image_url`.

### Task 02 · Upload (`Build File Upload`)
- Form HTML pada [`resources/views/programs/create.blade.php`](file:///d:/KULIAH/SMESTER5/PEMROGRAMAN%20WEB/AutoGloss-/autogloss-laravel/resources/views/programs/create.blade.php) dan [`edit.blade.php`](file:///d:/KULIAH/SMESTER5/PEMROGRAMAN%20WEB/AutoGloss-/autogloss-laravel/resources/views/programs/edit.blade.php) dikonfigurasi dengan atribut `enctype="multipart/form-data"` serta input `<input type="file" name="image">`.
- Pada [`ProgramController.php`](file:///d:/KULIAH/SMESTER5/PEMROGRAMAN%20WEB/AutoGloss-/autogloss-laravel/app/Http/Controllers/ProgramController.php) (dan API [`Api/ProgramController.php`](file:///d:/KULIAH/SMESTER5/PEMROGRAMAN%20WEB/AutoGloss-/autogloss-laravel/app/Http/Controllers/Api/ProgramController.php)):
  ```php
  $file = $request->file('image');
  $path = $file->store('programs', 'public');
  ```
- File fisik tersimpan di `storage/app/public/programs/<nama-unik>`, sedangkan database hanya menyimpan path relatifnya (mis. `programs/abc123.jpg`).

### Task 03 · Validation (`Add File Validation`)
- Validasi diterapkan sebelum penyimpanan:
  ```php
  $request->validate([
      'name' => 'required|string|max:255',
      'description' => 'nullable|string',
      'image' => 'required|image|max:2048',
  ]);
  ```
- Menolak:
  1. Request tanpa file (`required`).
  2. File non-gambar seperti PDF/dokumen (`image`).
  3. Gambar dengan ukuran melebihi 2048 KB / 2 MB (`max:2048`).
- Pada operasi edit (`update`), rule `nullable|image|max:2048` digunakan agar pengguna tetap dapat memperbarui nama/deskripsi tanpa wajib mengunggah ulang gambar, sekaligus otomatis menghapus file lama jika gambar diganti.

### Task 04 · Display (`Display Uploaded Image`)
- Symbolic link `public/storage` -> `storage/app/public` dibuat melalui `php artisan storage:link`.
- Halaman [`resources/views/programs/index.blade.php`](file:///d:/KULIAH/SMESTER5/PEMROGRAMAN%20WEB/AutoGloss-/autogloss-laravel/resources/views/programs/index.blade.php) dan [`show.blade.php`](file:///d:/KULIAH/SMESTER5/PEMROGRAMAN%20WEB/AutoGloss-/autogloss-laravel/resources/views/programs/show.blade.php) menampilkan gambar via helper `asset('storage/' . $program->image)`.
- Katalog Produk ([`ProductController.php`](file:///d:/KULIAH/SMESTER5/PEMROGRAMAN%20WEB/AutoGloss-/autogloss-laravel/app/Http/Controllers/ProductController.php)) juga ditingkatkan agar mendukung upload gambar lokal (`storage/app/public/products`).

---

## ✅ Completion Checklist (8 Kriteria)

1. [x] Migration `image` tersedia.
2. [x] Form menerima input file (`multipart/form-data`, input `name="image"`).
3. [x] File divalidasi (`required|image|max:2048`).
4. [x] File tersimpan di storage (`storage/app/public/programs/...`).
5. [x] Path tersimpan di database (`programs.image`).
6. [x] Image tampil di halaman (`asset('storage/' . $program->image)`).
7. [x] CRUD lama tetap berjalan (Create, Read, Update, Delete untuk Programs, Products, Categories, Customers, Orders, API Week 10 & Week 11).
8. [x] Commit dan push dilakukan.

---

## 🚀 Cara Menjalankan & Menguji

1. **Jalankan Server & Buka Halaman Program (Week 12):**
   - Klik ganda [`jalankan-server.bat`](file:///d:/KULIAH/SMESTER5/PEMROGRAMAN%20WEB/AutoGloss-/jalankan-server.bat).
   - Buka browser ke **`http://127.0.0.1:8000/programs`** (menu **Program (W12)**).
   - Klik **Tambah Program & Upload Gambar** untuk menguji validasi & upload langsung dari form.
2. **Jalankan Pengujian Otomatis Terminal:**
   - Klik ganda [`test-week12.bat`](file:///d:/KULIAH/SMESTER5/PEMROGRAMAN%20WEB/AutoGloss-/test-week12.bat) untuk menguji seluruh skenario validasi, penyimpanan, tampilan, dan CRUD cleanup.
