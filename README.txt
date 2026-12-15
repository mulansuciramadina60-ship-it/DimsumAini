UJICOBA WEBSITE DIMSUM AINI
Nama folder: tesuji_websiteaini

Pembaruan:
- Tombol WhatsApp pemesanan menuju 083110772017 (tautan wa.me memakai format 6283110772017).
- Tombol ada di halaman utama, checkout (membawa daftar menu dan total), dan konfirmasi pesanan.
- Menu bernama sama hanya ditampilkan sekali di halaman utama.
- Database menghapus duplikat nama menu dan menambahkan unique index.
- Ejaan Frozen Dimsun Goreng dibakukan menjadi Frozen Dimsum Goreng.

Instalasi XAMPP:
1. Ekstrak folder ini ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL.
3. Import database.sql melalui phpMyAdmin.
4. Pastikan nama database yang diimpor adalah dimsum_aini (sesuai config.php), atau sesuaikan DB_NAME pada config.php jika memakai nama database lain.
5. Buka http://localhost/tesuji_websiteaini/

Akun demo sesuai seed database:
Admin: admin@dimsumaini.test / password
Pembeli: pembeli@dimsumaini.test / password

Catatan: unggahan hanya berisi file PHP, SQL, dan TXT. Foto menu/logo tidak ikut terlampir. Salin folder foto asli ke assets/images menggunakan nama file yang tercantum pada tabel products. QRIS dan transfer bank masih metode demo, belum terhubung payment gateway.

- Barcode QRIS Aini Dimsum dari gambar yang diberikan ditampilkan saat pembeli memilih QRIS dan kembali ditampilkan pada halaman pesanan berhasil untuk pembayaran QRIS. File: assets/images/qris-aini.webp.

Pembaruan aset dari arsip dimsum_aini_website_diperbaiki.rar:
- 15 gambar menu makanan/dimsum dan 5 gambar minuman dipindahkan ke assets/images/.
- Database disiapkan untuk 15 menu makanan dan 5 menu minuman.
- Nama menu dibuat unik dan setiap produk menggunakan gambar berbeda.
- Fitur login, keranjang, checkout, WhatsApp, dan QRIS dipertahankan.
