# Panduan Video Demo EnyaShoeCare

## Persiapan

1. Pastikan database sudah dimigrasikan dan di-seed, aset Vite berjalan, serta storage link dibuat.
2. Buat akun admin menggunakan `php artisan admin:create`; jangan tampilkan password saat screen recording.
3. Siapkan contoh foto layanan dan foto before-after yang benar-benar boleh dipublikasikan. Jangan menyebut foto ilustrasi sebagai hasil pekerjaan nyata.
4. Buka website publik dan dashboard admin pada browser. Tutup tab berisi `.env`, terminal yang menampilkan credential, atau informasi pribadi.

## Urutan rekaman

1. **Login administrator** — tunjukkan halaman login, masuk, dan pastikan password tidak terlihat.
2. **Dashboard** — perlihatkan statistik database, layanan terbaru, sidebar, dan akses cepat.
3. **Tambah data** — buat layanan atau artikel; tunjukkan validasi yang diperlukan dan notifikasi berhasil.
4. **Perubahan data publik** — buka halaman layanan/artikel publik untuk menunjukkan data terbaru; artikel draft tetap tersembunyi.
5. **Ubah data** — ubah harga/status layanan atau konten profil, lalu refresh website publik dan tunjukkan perubahan.
6. **Upload gambar** — pilih gambar yang sesuai, perlihatkan preview, simpan, dan verifikasi gambar terlihat pada daftar/website.
7. **Galeri before-after** — unggah foto dokumentasi yang benar, mulai dari draft, lalu publikasikan dan tunjukkan galeri publik.
8. **Cetak laporan PDF** — buka Laporan PDF, pilih filter bila diperlukan, preview/cetak, kemudian download PDF dan tampilkan isi laporan.
9. **Hapus data** — demonstrasikan dialog konfirmasi dan notifikasi sukses menggunakan record demo yang aman dihapus.
10. **Logout** — klik Logout dan tunjukkan bahwa halaman admin kembali meminta login.

## Catatan perekaman

- Gunakan data demo yang tidak berisi data pelanggan atau credential nyata.
- Tunjukkan bahwa perubahan administrator terlihat pada halaman publik.
- Jika hanya memakai gambar ilustrasi, beri label ilustrasi; jangan menampilkannya sebagai dokumentasi hasil pekerjaan.
- Akhiri rekaman setelah logout, tanpa menampilkan password atau file konfigurasi sensitif.
