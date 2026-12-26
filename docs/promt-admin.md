Baca AGENTS.md dan docs/PRD.md. Buat login dan logout admin tanpa paket
tambahan, tanpa pendaftaran publik. Akun admin dibuat lewat seeder dengan
ADMIN_EMAIL dan ADMIN_PASSWORD dari .env (baca lewat config). Lindungi semua
rute /admin dengan middleware auth, batasi percobaan login, lalu buat dasbor
berisi jumlah berita, karya, dan pameran. Belum perlu CRUD. Jelaskan file
yang dibuat.