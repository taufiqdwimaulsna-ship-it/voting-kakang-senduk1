# E-Voting Pemilihan Kakang Senduk Ponorogo

Aplikasi e-voting PHP native untuk pemilihan Kakang dan Senduk Ponorogo.

## Teknologi
- PHP Native dan PDO dengan prepared statements
- MySQL/MariaDB
- Bootstrap 5, Bootstrap Icons
- Vanilla JavaScript
- Chart.js
- SweetAlert2

## Struktur Utama
- `config/` - koneksi dan konfigurasi aplikasi
- `includes/` - header, navbar, sidebar, autentikasi, dan CSRF
- `auth/` - login, registrasi, dan logout
- `pages/` - halaman publik
- `admin/` - dashboard dan manajemen administrator
- `pemilih/` - dashboard, voting, riwayat, dan profil pemilih
- `proses/` - pemrosesan voting dan periode
- `assets/` - CSS, JavaScript, dan gambar
- `uploads/kontestan/` - foto kontestan

## Persiapan Database
Gunakan database `db_voting_kakang_senduk1`. Koneksi default menggunakan host `localhost`, pengguna `root`, dan password kosong. Sesuaikan `config/database.php` jika konfigurasi XAMPP berbeda.

Database aktual berisi tabel `users`, `kontestan`, `voting`, dan `periode_voting`. Pada pemeriksaan awal:
- `users` tidak memiliki akun.
- `kontestan` memiliki empat kontestan aktif.
- `voting` belum memiliki suara.
- `periode_voting` memiliki satu periode aktif untuk tanggal 1-31 Desember 2026.
- Tidak ada kolom yang ditambahkan atau struktur tabel yang diubah.
- Constraint `UNIQUE(user_id, kategori, periode_id)` mencegah pemilih memberikan dua suara untuk kategori yang sama pada periode yang sama.

Karena database belum memiliki akun admin, aplikasi tidak membuat akun admin baru atau password default. Gunakan akun admin yang sudah tersedia pada database; jika belum ada akun admin, administrator perlu memasukkan akun admin yang sah melalui proses administratif yang aman.

## Menjalankan di XAMPP
1. Pastikan Apache dan MySQL berjalan di XAMPP.
2. Simpan proyek pada `C:\xampp\htdocs\voting-kakang-senduk1`.
3. Buka `http://localhost/voting-kakang-senduk1/`.

## Penggunaan
- **Registrasi:** buka menu Registrasi untuk membuat akun pemilih.
- **Login:** masuk menggunakan email dan password akun yang terdaftar.
- **Admin:** kelola kontestan, pemilih, periode, hasil, dan profil dari dashboard admin.
- **Kontestan:** tambah foto maksimal 2 MB dengan format JPG, JPEG, PNG, atau WebP.
- **Periode:** buat periode, lalu aktifkan hanya dalam rentang tanggalnya. Sistem mencegah dua periode aktif.
- **Voting:** pemilih dapat memilih satu kontestan Kakang dan satu kontestan Senduk dalam periode aktif. Suara tidak dapat diubah.
- **Klasemen:** dapat dilihat dari halaman publik dan dihitung langsung dari tabel voting.
