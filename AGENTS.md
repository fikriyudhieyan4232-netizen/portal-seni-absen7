# AGENTS.md

## Proyek
Portal Institut Seni dan Budaya Nusantara. Sumber kebutuhan: `docs/PRD.md`. Jika permintaan bertentangan dengan PRD, tanyakan dulu.

## Stack
Laravel 13, Blade, Tailwind CSS, Alpine.js. MySQL (lokal), PostgreSQL Supabase dan Vercel (online). Jangan menambah framework atau paket tanpa persetujuan.

## Aturan kode
- Ikuti konvensi Laravel: resource controller, Form Request, Eloquent, migration.
- Gunakan layout dan komponen Blade agar markup tidak berulang.
- Nama kode dalam bahasa Inggris, teks antarmuka dalam bahasa Indonesia.
- Query harus jalan di MySQL dan PostgreSQL. Hindari SQL mentah.
- Desain mengacu pada folder `design/`. Cek lebar 360 px dan 1366 px.
- Gambar punya teks alt, kontras teks cukup, dan menu bisa dipakai dengan keyboard.

## Keamanan
- Jangan pernah commit `.env`, API key, atau password.
- Semua rute admin memakai middleware `auth`.
- Validasi semua input dan unggahan di server.

## Cara bekerja
- Kerjakan satu fitur per langkah, jelaskan rencananya sebelum menulis kode.
- Setelah selesai, jelaskan file yang diubah dan alasannya dengan bahasa sederhana.
- Jalankan pengujian atau cek manual sebelum menyatakan selesai.
