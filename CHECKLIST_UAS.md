# Checklist UAS Rekayasa Web — EnyaShoeCare

## Backend dan akses admin

- [x] Autentikasi admin manual berbasis session, tanpa starter kit auth.
- [x] Hash password, regenerasi session saat login, invalidasi session dan regenerasi CSRF token saat logout.
- [x] Middleware untuk melindungi dashboard, CRUD, upload, serta laporan.
- [x] Rate limit login dan pesan kredensial yang generik.
- [x] Pembuatan akun admin melalui Artisan command interaktif tanpa menyimpan password di source.
- [x] Layout admin reusable, responsive, sidebar, topbar, identitas, flash/error message, dan logout.
- [x] Ringkasan dashboard dihitung dari database.

## Modul konten

- [x] CRUD layanan, pencarian, filter, pagination, validasi, upload dan penggantian gambar.
- [x] CRUD artikel dengan slug unik, draft/published, pencarian, filter, thumbnail, dan pagination.
- [x] Draft artikel tidak tampil dan tidak dapat dibuka di halaman publik.
- [x] CRUD profil perusahaan, pemilihan profil aktif, dan fallback jika profil aktif tidak ada.
- [x] Informasi profil/kontak publik diambil dari database.
- [x] CRUD galeri before-after, upload/penggantian gambar, tanggal dan status publikasi.
- [x] Galeri draft tidak ditampilkan publik; tidak ada contoh gambar hasil kerja yang diklaim nyata.
- [x] Preview/cetak dan download PDF daftar layanan dengan identitas, nomor urut, tanggal, status, total, dan filter konsisten.

## Database dan keamanan

- [x] Migration tambahan tanpa menghapus migration/data lama.
- [x] Seeder layanan, artikel, dan profil dapat dijalankan berulang.
- [x] Validasi server-side, pembatasan MIME/ekstensi/ukuran file, nama file unik, escaping Blade, dan mass-assignment protection.
- [x] Penggantian/penghapusan konten menghapus file yang dikelola aplikasi tanpa menghapus aset bawaan.
- [x] Export SQLite SQL tanpa data akun admin/password.
- [x] Tidak menjalankan `migrate:fresh` pada database pengguna.

## QA dan penyerahan

- [x] Feature test auth, guest access, CRUD, upload, publikasi, seeder, integrasi publik, dan PDF.
- [x] Dokumentasi instalasi, admin, test, dan import SQL pada README.
- [x] Panduan demonstrasi video tersedia pada [DEMO_GUIDE.md](DEMO_GUIDE.md).
- [ ] Jalankan ulang semua check pada mesin pengumpulan setelah mengatur `.env` SQLite lokal.
- [ ] Tinjau dan tindak lanjuti advisory dependency sebelum deployment/rilis.
- [ ] Konfirmasi data profil dan gambar galeri yang akan digunakan untuk demo.
- [ ] Deployment Wasmer tidak dilakukan; tinjau kompatibilitas/persistence lebih lanjut sebelum publikasi.
