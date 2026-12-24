# PRD: Portal Institut Seni dan Budaya Nusantara

Penyusun: Muhammad Yazid Fikri Yudhieyan (C030325032), Project 7

## 1. Latar belakang dan tujuan
Institut membutuhkan satu portal resmi untuk menyampaikan profil, berita, dan pengumuman, sekaligus memamerkan karya sivitas akademika dan agenda pameran. Admin harus bisa mengubah isinya tanpa menyentuh kode.

## 2. Pengguna dan hak akses
| Peran | Hak akses |
|---|---|
| Pengunjung (calon mahasiswa, mahasiswa, umum) | Membaca semua konten yang sudah terbit, tanpa login |
| Admin | Login, lalu tambah, lihat, ubah, hapus, dan terbitkan semua konten |

Tidak ada pendaftaran akun publik. Akun admin dibuat lewat seeder, dengan kata sandi diambil dari `.env`.

## 3. Fitur publik
1. Hero: nama institut, slogan, dan tombol menuju galeri.
2. Sambutan rektor: foto dan teks.
3. Berita: daftar dan halaman detail.
4. Pengumuman: daftar berdasarkan tanggal terbaru.
5. Visi dan misi.
6. Program studi: Seni Rupa Murni, Kriya Nusantara, Desain Komunikasi Visual, dan Seni Pertunjukan.
7. Fasilitas: studio, galeri, dan gedung pertunjukan.
8. **Galeri karya (modul khusus):** kartu karya, filter kategori, dan halaman detail.
9. **Agenda pameran (modul khusus):** status akan datang, berlangsung, atau selesai, serta halaman detail berisi karya yang dipamerkan.
10. Footer: alamat, kontak, dan media sosial.

## 4. Fitur admin
- Login dan logout.
- Dasbor berisi jumlah berita, karya, dan pameran.
- CRUD berita, pengumuman, program studi, dan fasilitas.
- CRUD karya, termasuk unggah gambar (JPG, PNG, atau WebP, maksimal 2 MB).
- CRUD pameran, termasuk memilih karya yang dipamerkan.
- Ubah sambutan dan visi-misi.

## 5. Data
| Tabel | Kolom utama |
|---|---|
| users | name, email, password |
| artworks | title, slug, artist_name, category, year, medium, description, image_path, is_published |
| exhibitions | title, slug, description, location, start_date, end_date, poster_path, is_published |
| artwork_exhibition | artwork_id, exhibition_id |
| news | title, slug, body, image_path, published_at |
| announcements | title, body, published_at |
| study_programs | name, degree, description |
| facilities | name, description, image_path |
| settings | key, value (sambutan, visi, misi, kontak) |

Status pameran dihitung dari `start_date` dan `end_date`, tidak disimpan di database.

## 6. Kebutuhan teknis
- Laravel 13, Blade, Tailwind CSS, Alpine.js.
- MySQL untuk lokal; PostgreSQL Supabase dan Vercel untuk online.
- Gambar versi online disimpan di Supabase Storage, karena penyimpanan file di Vercel tidak permanen.
- Validasi input di server, proteksi CSRF, dan rahasia hanya di `.env`.

## 7. Kriteria selesai
- [ ] Semua bagian publik tampil dengan data dari database.
- [ ] Tampilan rapi di lebar 360 px dan 1366 px, tanpa gulir ke samping.
- [ ] Filter kategori galeri berfungsi.
- [ ] Halaman admin tidak bisa dibuka tanpa login.
- [ ] CRUD karya dan pameran berjalan, dan hasilnya muncul di halaman publik.
- [ ] Konten yang belum terbit tidak terlihat pengunjung.
- [ ] Portal online dapat dibuka, dan `.env` tidak ada di GitHub.

## 8. Di luar lingkup
Pendaftaran mahasiswa online, pembayaran, penjualan karya, dan komentar pengunjung.
