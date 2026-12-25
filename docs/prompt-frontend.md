# Prompt Frontend (Tugas 8)

Jalankan satu tahap, cek hasilnya, lalu lanjut ke tahap berikutnya.

## Tahap 1: Fondasi
```
Baca AGENTS.md, docs/PRD.md, dan folder design/. Proyek Laravel 13 sudah ada.
Siapkan Tailwind lewat Vite dan pasang Alpine.js. Pindahkan warna dan font dari
design/tailwind.config.js dan design/DESIGN.md ke konfigurasi Tailwind versi
yang terpasang (cek resources/css/app.css). Buat layout Blade utama, komponen
navbar (menu hamburger dengan Alpine) dan footer sesuai desain. Belum perlu
halaman lain. Jelaskan file yang dibuat.
```

## Tahap 2: Data
```
Sesuai bagian Data di docs/PRD.md, buat migration, model, relasi, dan seeder
untuk artworks, exhibitions, artwork_exhibition, news, announcements,
study_programs, facilities, dan settings. Isi data contoh mengikuti teks di
design/. Salin gambar dari design/images/ ke public/images/. Status pameran
dihitung dari start_date dan end_date. Harus jalan di MySQL dan PostgreSQL.
```

## Tahap 3: Halaman publik
```
Buat route, controller, dan view Blade untuk: beranda, galeri karya (filter
kategori), detail karya, agenda pameran, detail pameran, daftar berita, dan
detail berita. Ikuti design/ untuk desktop dan mobile dalam satu view
responsif. Data diambil dari database, hanya yang sudah terbit. Jangan
menambah fitur di luar PRD. Belum perlu admin.
```

## Tahap 4: Pemeriksaan
```
Periksa semua halaman pada lebar 360 px dan 1366 px: tidak ada gulir ke
samping, tautan tidak rusak, gambar punya teks alt, menu mobile berfungsi.
Perbaiki yang salah dan sebutkan apa saja yang diubah.
```
