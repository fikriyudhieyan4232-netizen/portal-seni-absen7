Siapkan proyek Laravel ini untuk deploy ke Vercel dari GitHub, dengan
database Supabase PostgreSQL dan Supabase Storage. Terminalnya Windows
PowerShell. Kerjakan hanya di folder proyek, jangan baca .env atau
.env.production, jangan jalankan migrate:fresh.
1. Saya setujui satu paket: league/flysystem-aws-s3-v3.
2. Buat api/index.php dan vercel.json dengan runtime vercel-php@0.7.4
   (PHP 8.3). File statis dan hasil build Vite harus bisa diakses.
3. Unggahan dan tampilan gambar harus memakai disk dari FILESYSTEM_DISK:
   "public" di lokal, "s3" di Vercel. Gambar contoh di public/images harus
   tetap tampil. Pastikan AWS_ENDPOINT dan AWS_URL dipakai di config.
4. Arahkan cache, compiled view, dan file sementara ke /tmp, log ke stderr,
   dan percayai proxy agar URL memakai https.
5. Jangan menaruh rahasia apa pun di vercel.json atau Git.
6. Jalankan tes dan npm run build, lalu jelaskan file yang diubah dan daftar
   nama environment variable yang harus saya isi di Vercel.